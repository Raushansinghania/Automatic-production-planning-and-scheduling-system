<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::latest()->paginate(20);
        return view('materials.index', compact('materials'));
    }

    public function create()
    {
        return view('materials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku'  => 'required|string|unique:materials,sku',
            'unit' => 'required|string',
            'stock_level' => 'required|numeric',
            'min_stock_level' => 'required|numeric',
        ]);

        Material::create($request->all());

        return redirect()->route('materials.index')->with('success', 'Material added to inventory.');
    }

    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku'  => 'required|string|unique:materials,sku,' . $material->id,
            'unit' => 'required|string',
            'stock_level' => 'required|numeric',
            'min_stock_level' => 'required|numeric',
        ]);

        $material->update($request->all());

        return redirect()->route('materials.index')->with('success', 'Inventory updated.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('materials.index')->with('success', 'Material removed.');
    }
}
