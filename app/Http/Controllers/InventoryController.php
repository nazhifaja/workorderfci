<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Workorder;
use App\Models\WorkorderItem;
use App\Models\WarehouseTransfer;
use App\Models\WarehouseTransferItem;
use App\Models\History;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function dashboard()
    {
        // Get all products with stock information
        $products = Product::orderBy('name')->get();

        // Get all work orders from production with related data
        $workorders = Workorder::with([
            'endProduct',
            'formula',
            'items.product',
            'items.transferItems',
            'transfers',
            'release',
            'result'
        ])->orderBy('id', 'desc')->get();

        // Get warehouse transfers with items
        $transfers = WarehouseTransfer::with([
            'workorder.endProduct',
            'items.product',
            'fromRack',
            'toRack'
        ])->orderBy('id', 'desc')->get();

        // Get transfer history (movement history)
        $transferHistory = History::with(['product', 'rack'])
            ->where('history_type', 'TRANSFER')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        // Calculate material requirements summary (aggregate by product)
        $materialRequirements = WorkorderItem::with('product')
            ->selectRaw('product_id, SUM(requested_qty) as total_requested')
            ->whereHas('workorder', function($q) {
                $q->whereDoesntHave('result'); // Only from incomplete workorders
            })
            ->groupBy('product_id')
            ->get()
            ->map(function($item) {
                // Calculate total sent for this product across all workorders
                $totalSent = WarehouseTransferItem::where('product_id', $item->product_id)->sum('sent_qty');
                return [
                    'product' => $item->product,
                    'total_requested' => $item->total_requested,
                    'total_sent' => $totalSent,
                    'remaining' => $item->total_requested - $totalSent,
                ];
            });

        // Calculate statistics
        $stats = [
            'total_products' => $products->count(),
            'total_stock' => $products->sum('actual_stock'),
            'low_stock' => $products->filter(fn($p) => ($p->actual_stock ?? 0) < 100)->count(),
            'total_workorders' => $workorders->count(),
            'pending_workorders' => $workorders->filter(fn($wo) => !$wo->release && !$wo->result)->count(),
            'in_progress' => $workorders->filter(fn($wo) => $wo->release && !$wo->result)->count(),
            'completed' => $workorders->filter(fn($wo) => $wo->result)->count(),
            'total_transfers' => $transfers->count(),
            'unfulfilled_items' => $materialRequirements->filter(fn($m) => $m['remaining'] > 0)->count(),
        ];

        // Get notifications (unfulfilled work orders + pending transfers info)
        $notifications = [];
        
        // Unfulfilled work orders
        foreach ($workorders as $wo) {
            if (!$wo->result) { // Work order not completed
                foreach ($wo->items as $item) {
                    $totalSent = $item->transferItems->sum('sent_qty');
                    if ($totalSent < $item->requested_qty) {
                        $notifications[] = [
                            'type' => 'warning',
                            'message' => "Work Order {$wo->lot_number}: Material {$item->product->name} masih kurang " . ($item->requested_qty - $totalSent) . " unit",
                            'workorder_id' => $wo->id,
                        ];
                    }
                }
            }
        }

        return view('inventory.dashboard', compact(
            'products',
            'workorders', 
            'transfers', 
            'transferHistory',
            'materialRequirements', 
            'stats', 
            'notifications'
        ));
    }

    /**
     * Show form to create a new warehouse transfer
     */
    public function createTransfer()
    {
        // Get pending work orders (not completed and not yet transferred)
        $workorders = Workorder::with([
            'endProduct',
            'formula',
            'items.product',
            'items.transferItems'
        ])
        ->whereDoesntHave('result') // Not completed
        ->whereDoesntHave('transfers') // Not yet transferred
        ->orderBy('id', 'desc')
        ->get();

        // Get all racks for selection
        $racks = Rack::all();

        // Get all products for reference
        $products = Product::orderBy('name')->get();

        return view('inventory.create_transfer', compact('workorders', 'racks', 'products'));
    }

    /**
     * Store a new warehouse transfer
     */
    public function storeTransfer(Request $request)
    {
        $request->validate([
            'workorder_ids' => 'required|array|min:1',
            'workorder_ids.*' => 'exists:workorders,id',
            'from_rack_id' => 'required|exists:racks,id',
            'to_rack_id' => 'required|exists:racks,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.sent_qty' => 'required|numeric|min:0',
            'items.*.workorder_item_id' => 'nullable|exists:workorder_items,id',
        ]);

        try {
            DB::beginTransaction();

            // For each selected workorder, create a transfer document
            // Or create one transfer with reference to multiple workorders
            // Here we create one transfer per workorder for proper tracking
            
            $workorderIds = $request->workorder_ids;
            $items = $request->items;
            
            // Group items by workorder_id if they have workorder_item_id, otherwise use first workorder
            foreach ($workorderIds as $workorderId) {
                // Generate reference number
                $reference = 'TRF-' . date('Ymd') . '-' . str_pad($workorderId, 4, '0', STR_PAD_LEFT);
                
                // Create transfer document
                $transfer = WarehouseTransfer::create([
                    'date' => now(),
                    'from_rack_id' => $request->from_rack_id,
                    'to_rack_id' => $request->to_rack_id,
                    'reference' => $reference,
                    'workorder_id' => $workorderId,
                ]);

                // Filter items for this workorder
                $workorderItems = WorkorderItem::where('workorder_id', $workorderId)->get();
                
                foreach ($items as $item) {
                    // Check if this item belongs to this workorder
                    $woItem = $workorderItems->firstWhere('product_id', $item['product_id']);
                    
                    if ($woItem && $item['sent_qty'] > 0) {
                        // Create transfer item
                        WarehouseTransferItem::create([
                            'warehouse_transfer_id' => $transfer->id,
                            'product_id' => $item['product_id'],
                            'sent_qty' => $item['sent_qty'],
                            'workorder_item_id' => $woItem->id,
                        ]);

                        // Update product stock (reduce from inventory)
                        $product = Product::find($item['product_id']);
                        if ($product) {
                            $product->actual_stock = ($product->actual_stock ?? 0) - $item['sent_qty'];
                            $product->save();
                        }

                        // Create history record
                        History::create([
                            'product_id' => $item['product_id'],
                            'rack_id' => $request->to_rack_id,
                            'quantity' => -$item['sent_qty'],
                            'history_type' => 'TRANSFER',
                            'created_at' => now(),
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('inventory.dashboard')
                ->with('success', 'Pengiriman barang berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat pengiriman: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Get workorder items for AJAX request
     */
    public function getWorkorderItems($id)
    {
        $workorder = Workorder::with([
            'items.product',
            'items.transferItems'
        ])->findOrFail($id);

        $items = $workorder->items->map(function($item) {
            $totalSent = $item->transferItems->sum('sent_qty');
            $remaining = $item->requested_qty - $totalSent;
            
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name ?? 'Unknown',
                'requested_qty' => $item->requested_qty,
                'total_sent' => $totalSent,
                'remaining' => $remaining,
                'stock' => $item->product->actual_stock ?? 0,
            ];
        });

        return response()->json([
            'workorder' => [
                'id' => $workorder->id,
                'lot_number' => $workorder->lot_number,
            ],
            'items' => $items,
        ]);
    }

    /**
     * Add stock to a product (simple stock addition)
     */
    public function addStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Update product stock
            $product = Product::findOrFail($request->product_id);
            $product->actual_stock = ($product->actual_stock ?? 0) + $request->quantity;
            $product->save();

            // Create history record
            History::create([
                'product_id' => $request->product_id,
                'rack_id' => null,
                'quantity' => $request->quantity,
                'history_type' => 'STOCK_IN',
                'notes' => $request->notes ?? 'Penambahan stok manual',
                'created_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('inventory.dashboard')
                ->with('success', "Berhasil menambah stok {$product->name} sebanyak {$request->quantity} unit!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambah stok: ' . $e->getMessage());
        }
    }

    /**
     * Mark workorder as completed (processed by inventory)
     * This sets the status to "Selesai" in produksi page
     */
    public function completeWorkorder($id)
    {
        try {
            $workorder = Workorder::with('items.transferItems')->findOrFail($id);

            // Check if workorder already has a result
            if ($workorder->result) {
                return redirect()->route('inventory.dashboard')
                    ->with('warning', 'Work Order ini sudah ditandai selesai!');
            }

            // Check if all items have been transferred
            $allItemsTransferred = true;
            foreach ($workorder->items as $item) {
                $totalSent = $item->transferItems->sum('sent_qty');
                if ($totalSent < $item->requested_qty) {
                    $allItemsTransferred = false;
                    break;
                }
            }

            if (!$allItemsTransferred) {
                return redirect()->route('inventory.dashboard')
                    ->with('error', 'Tidak semua material telah dikirim. Silahkan periksa kembali kebutuhan material.');
            }

            DB::beginTransaction();

            // Create result record to mark workorder as completed
            $result = Result::create([
                'workorder_id' => $workorder->id,
                'date' => now(),
            ]);

            DB::commit();

            return redirect()->route('inventory.dashboard')
                ->with('success', 'Work Order ' . $workorder->lot_number . ' berhasil ditandai selesai!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyelesaikan work order: ' . $e->getMessage());
        }
    }
}
