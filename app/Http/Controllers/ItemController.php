<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('admin.item.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('cat_name', 'asc')->get();
        return view('admin.item.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active'   => 'required|boolean',
            'img'         => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('img/items'), $imageName);

            $validatedData['img'] = $imageName;
        }

        Item::create($validatedData);

        return redirect()->route('items.index')->with('success', 'Item created successfully');
    }

    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Item::find($id);
        $categories = Category::orderBy('cat_name', 'asc')->get();
        return view('admin.item.edit', compact('item', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active'   => 'required|boolean',
            'img'         => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

        if ($request->hasFile('img')) {

            // Hapus gambar lama
            $oldImage = public_path('img/items/' . $item->img);

            if (!empty($item->img) && file_exists($oldImage)) {
                unlink($oldImage);
            }

            // Upload gambar baru
            $image = $request->file('img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('img/items'), $imageName);

            $validated['img'] = $imageName;
        }

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item updated successfully');
    }

    public function destroy(string $id)
    {
        $item = Item::find($id);

        // Hapus gambar lama
        $oldImage = public_path('img/items/' . $item->img);

        if (!empty($item->img) && file_exists($oldImage)) {
            unlink($oldImage);
        }

        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $item->is_active = $request->has('is_active') ? 1 : 0;
        $item->save();

        return back()->with('success', 'Successfully updated status');
    }
}
