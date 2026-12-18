<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // rules for store and update
    private array $rules = [
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'integer|min:0',
    ];

    // GET all items
    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    // POST new item
    public function store(Request $request)
    {
        // sends 422 if not valid
        $data = $request->validate($this->rules);
        $item = Item::create($data);

        // refresh to get the default stock
        return response()->json($item->refresh(), 201);
    }

    // GET one item
    public function show(string $id)
    {
        // sends 404 if not found
        $item = Item::findOrFail($id);

        return response()->json($item);
    }

    // PUT update item
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $data = $request->validate($this->rules);
        $item->update($data);

        return response()->json($item);
    }

    // DELETE item
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }
}