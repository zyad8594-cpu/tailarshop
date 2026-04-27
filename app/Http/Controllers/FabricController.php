<?php

namespace App\Http\Controllers;

use App\Models\Fabric;
use Illuminate\Http\Request;

class FabricController extends Controller
{
    public function index()
    {
        $fabrics = Fabric::latest()->get();
        return view('fabrics.index', compact('fabrics'));
    }

    public function create()
    {
        return view('fabrics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fabric_name' => 'required|string|max:100',
            'color' => 'nullable|string|max:50',
            'price_per_meter' => 'required|numeric',
            'stock_quantity' => 'required|numeric',
            'supplier' => 'nullable|string|max:100',
            'reorder_level' => 'required|numeric',
        ]);

        Fabric::create($validated);

        return redirect()->route('fabrics.index')->with('success', 'تمت إضافة القماش بنجاح');
    }
}
