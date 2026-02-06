<?php

namespace App\Http\Controllers;

use App\Models\Workorder;
use App\Models\WorkorderItem;
use App\Models\Product;
use App\Models\Formulasi;
use App\Models\History;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProduksiController extends Controller
{
    public function dashboard()
    {
        // Get all workorders with related data
        $workorders = Workorder::with([
            'endProduct',
            'formula',
            'items.product',
            'items.transferItems',
            'transfers.items.product',
            'transfers.fromRack',
            'transfers.toRack',
            'release',
            'result'
        ])->orderBy('id', 'desc')->get();

        // Get transfer history (type = TRANSFER)
        $transferHistory = History::with(['product', 'rack'])
            ->where('history_type', 'TRANSFER')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Calculate statistics
        $stats = [
            'total_workorders' => $workorders->count(),
            'pending' => $workorders->filter(fn($wo) => !$wo->release && !$wo->result)->count(),
            'in_progress' => $workorders->filter(fn($wo) => $wo->release && !$wo->result)->count(),
            'completed' => $workorders->filter(fn($wo) => $wo->result)->count(),
        ];

        return view('produksi.dashboard', compact('workorders', 'transferHistory', 'stats'));
    }

    public function createWorkorder()
    {
        // Get all products for end product selection
        $products = Product::orderBy('name')->get();
        
        // Get all formulas
        $formulas = Formulasi::orderBy('version')->get();

        // Generate auto lot number
        $lotNumber = $this->generateLotNumber();

        return view('produksi.create-workorder', compact('products', 'formulas', 'lotNumber'));
    }

    /**
     * Generate automatic lot number with format: LOT-YYYY-DDMM-XXX
     * YYYY = Year
     * DD = Day
     * MM = Month
     * XXX = Sequential number for the day
     */
    private function generateLotNumber(): string
    {
        $now = Carbon::now();
        $year = $now->format('Y');
        $day = $now->format('d');
        $month = $now->format('m');
        
        // Pattern to search for today's lot numbers
        $prefix = "LOT-{$year}-{$day}{$month}-";
        
        // Find the highest sequence number for today
        $lastWorkorder = Workorder::where('lot_number', 'like', $prefix . '%')
            ->orderBy('lot_number', 'desc')
            ->first();

        if ($lastWorkorder) {
            // Extract the sequence number from the last lot number
            $lastLotNumber = $lastWorkorder->lot_number;
            $lastSequence = (int) substr($lastLotNumber, -3);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }

        // Format with leading zeros (3 digits)
        $sequenceFormatted = str_pad($newSequence, 3, '0', STR_PAD_LEFT);

        return $prefix . $sequenceFormatted;
    }

    public function storeWorkorder(Request $request)
    {
        $request->validate([
            'lot_number' => 'required|string|max:100',
            'end_products_id' => 'required|exists:products,id',
            'formula_id' => 'nullable|exists:formulasi,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.requested_qty' => 'required|integer|min:1',
            'items.*.note' => 'nullable|string',
        ]);

        // Check if lot number exists, regenerate if needed
        $lotNumber = $request->lot_number;
        if (Workorder::where('lot_number', $lotNumber)->exists()) {
            $lotNumber = $this->generateLotNumber();
        }

        // Create workorder
        $workorder = Workorder::create([
            'lot_number' => $lotNumber,
            'end_products_id' => $request->end_products_id,
            'formula_id' => $request->formula_id,
        ]);

        // Create workorder items
        foreach ($request->items as $item) {
            WorkorderItem::create([
                'workorder_id' => $workorder->id,
                'product_id' => $item['product_id'],
                'requested_qty' => $item['requested_qty'],
                'note' => $item['note'] ?? null,
            ]);
        }

        return redirect()->route('produksi.dashboard')->with('success', 'Work Order berhasil dibuat!');
    }

    public function deleteWorkorder($id)
    {
        $workorder = Workorder::with(['release', 'result'])->findOrFail($id);

        // Only allow deletion if workorder is still pending (no release and no result)
        if ($workorder->release || $workorder->result) {
            return redirect()->route('produksi.dashboard')
                ->with('error', 'Work Order yang sudah dirilis atau selesai tidak dapat dihapus!');
        }

        // Delete workorder items first
        WorkorderItem::where('workorder_id', $id)->delete();

        // Delete the workorder
        $workorder->delete();

        return redirect()->route('produksi.dashboard')->with('success', 'Work Order berhasil dihapus!');
    }

    public function releaseWorkorder($id)
    {
        try {
            $workorder = Workorder::with('release')->findOrFail($id);

            // Check if already released
            if ($workorder->release) {
                return redirect()->route('produksi.dashboard')
                    ->with('warning', 'Work Order ini sudah dirilis!');
            }

            // Create release record
            \App\Models\Release::create([
                'workorder_id' => $workorder->id,
                'date' => now(),
            ]);

            return redirect()->route('produksi.dashboard')
                ->with('success', 'Work Order ' . $workorder->lot_number . ' berhasil dirilis!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal me-release work order: ' . $e->getMessage());
        }
    }
}
