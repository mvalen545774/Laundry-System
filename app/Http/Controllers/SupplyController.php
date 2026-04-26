<?php

namespace App\Http\Controllers;

use App\Models\Supply;
use Illuminate\Http\Request;

class SupplyController extends Controller
{
    public function index()
    {
        $supplies = Supply::latest()->paginate(10);
        return view('supplies.index', compact('supplies'));
    }

    public function create()
    {
        return view('supplies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'supply_name' => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string|max:50',
        ]);

        Supply::create([
            'supply_name' => $request->supply_name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'unit'        => $request->unit,
        ]);

        return redirect()->route('supplies.index')
                         ->with('success', 'Supply added successfully!');
    }

    public function edit(Supply $supply)
    {
        return view('supplies.edit', compact('supply'));
    }

    public function update(Request $request, Supply $supply)
    {
        $request->validate([
            'supply_name' => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'unit'        => 'required|string|max:50',
        ]);

        $supply->update([
            'supply_name' => $request->supply_name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'unit'        => $request->unit,
        ]);

        return redirect()->route('supplies.index')
                         ->with('success', 'Supply updated successfully!');
    }

    public function destroy(Supply $supply)
    {
        $supply->delete();
        return redirect()->route('supplies.index')
                         ->with('success', 'Supply deleted successfully!');
    }
}