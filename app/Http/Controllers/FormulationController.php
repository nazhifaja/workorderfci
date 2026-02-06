<?php

namespace App\Http\Controllers;

use App\Models\Formulasi;
use App\Models\FormulationItem;
use App\Models\Product;
use Illuminate\Http\Request;

class FormulationController extends Controller
{
    /**
     * Display a listing of formulations
     */
    public function index()
    {
        $formulations = Formulasi::with('items.product')->orderBy('version')->get();
        return view('produksi.formulation.index', compact('formulations'));
    }

    /**
     * Show the form for creating a new formulation
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('produksi.formulation.create', compact('products'));
    }

    /**
     * Store a newly created formulation
     */
    public function store(Request $request)
    {
        $request->validate([
            'version' => 'required|string|max:100|unique:formulasi,version',
            'note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.note' => 'nullable|string',
        ]);

        // Create formulation
        $formulation = Formulasi::create([
            'version' => $request->version,
            'note' => $request->note,
        ]);

        // Create formulation items
        foreach ($request->items as $item) {
            FormulationItem::create([
                'formulation_id' => $formulation->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'note' => $item['note'] ?? null,
            ]);
        }

        return redirect()->route('produksi.formulation.index')->with('success', 'Formulasi berhasil dibuat!');
    }

    /**
     * Show the form for editing a formulation
     */
    public function edit($id)
    {
        $formulation = Formulasi::with('items')->findOrFail($id);
        $products = Product::orderBy('name')->get();
        return view('produksi.formulation.edit', compact('formulation', 'products'));
    }

    /**
     * Update the specified formulation
     */
    public function update(Request $request, $id)
    {
        $formulation = Formulasi::findOrFail($id);

        $request->validate([
            'version' => 'required|string|max:100|unique:formulasi,version,' . $id,
            'note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.note' => 'nullable|string',
        ]);

        // Update formulation
        $formulation->update([
            'version' => $request->version,
            'note' => $request->note,
        ]);

        // Delete old items and create new ones
        FormulationItem::where('formulation_id', $id)->delete();

        foreach ($request->items as $item) {
            FormulationItem::create([
                'formulation_id' => $formulation->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'note' => $item['note'] ?? null,
            ]);
        }

        return redirect()->route('produksi.formulation.index')->with('success', 'Formulasi berhasil diperbarui!');
    }

    /**
     * Remove the specified formulation
     */
    public function destroy($id)
    {
        $formulation = Formulasi::findOrFail($id);
        
        // Items will be deleted automatically due to cascade
        $formulation->delete();

        return redirect()->route('produksi.formulation.index')->with('success', 'Formulasi berhasil dihapus!');
    }

    /**
     * Get formulation items as JSON (for AJAX)
     */
    public function getItems($id)
    {
        $formulation = Formulasi::with('items.product')->findOrFail($id);
        
        $items = $formulation->items->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name ?? 'Unknown',
                'quantity' => $item->quantity,
                'note' => $item->note,
            ];
        });

        return response()->json($items);
    }
}
