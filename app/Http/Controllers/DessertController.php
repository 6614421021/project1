<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;

class DessertController extends Controller
{
    // ======================
    // INDEX
    // ======================
    public function index(Request $request)
    {
        $dessert = Dessert::all();

        // ถ้าเรียกผ่าน API
        if ($request->is('api/*')) {
            return response()->json($dessert, 200);
        }

        // ถ้าเรียกผ่าน Web
        return view('dessert.index', compact('dessert'));
    }

    // ======================
    // CREATE (WEB เท่านั้น)
    // ======================
    public function create()
    {
        return view('dessert.create');
    }

    // ======================
    // STORE
    // ======================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'flavor' => 'required',
            'size' => 'required',
            'calories' => 'required|integer',
            'is_available' => 'required|in:0,1',
            'image' => 'required',
            'production_date' => 'required|date',
            'expiry_date' => 'required|date',
            'origin' => 'required'
        ]);

        $dessert = Dessert::create($validated);

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Created successfully',
                'data' => $dessert
            ], 201);
        }

        return redirect()->route('dessert.index')
            ->with('success','Created successfully');
    }

    // ======================
    // SHOW
    // ======================
    public function show(Request $request, Dessert $dessert)
    {
        if ($request->is('api/*')) {
            return response()->json($dessert, 200);
        }

        return view('dessert.show', compact('dessert'));
    }

    // ======================
    // EDIT (WEB เท่านั้น)
    // ======================
    public function edit(Dessert $dessert)
    {
        return view('dessert.edit', compact('dessert'));
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, Dessert $dessert)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'flavor' => 'required',
            'size' => 'required',
            'calories' => 'required|integer',
            'is_available' => 'required|in:0,1',
            'image' => 'required',
            'production_date' => 'required|date',
            'expiry_date' => 'required|date',
            'origin' => 'required'
        ]);

        $dessert->update($validated);

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Updated successfully',
                'data' => $dessert
            ], 200);
        }

        return redirect()->route('dessert.index')
            ->with('success','Updated successfully');
    }

    // ======================
    // DESTROY
    // ======================
    public function destroy(Request $request, Dessert $dessert)
    {
        $dessert->delete();

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Deleted successfully'
            ], 200);
        }

        return redirect()->route('dessert.index')
            ->with('success','Deleted successfully');
    }
}