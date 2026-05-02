<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function index()
    {
        $items = MenuItem::latest()->get();
        return view('admin.menu.index', compact('items'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'category'    => 'required|in:burger,pizza,pasta,fries',
        ]);

        $imagePath = $request->file('image')->store('menu', 'public');

        MenuItem::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imagePath,
            'category'    => $request->category,
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Item added!');
    }

    public function edit(MenuItem $menuItem)
    {
        return view('admin.menu.edit', compact('menuItem'));
    }

    public function update(Request $request, MenuItem $menuItem)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'price'       => 'required|numeric',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'category'    => 'required|in:burger,pizza,pasta,fries',
    ]);

    if ($request->hasFile('image')) {
        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }
        $imagePath = $request->file('image')->store('menu', 'public');
        $menuItem->image = $imagePath;
    }

    $menuItem->update([
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'category'    => $request->category,
        'image'       => $menuItem->image,
    ]);

    return redirect()->route('admin.menu.index')->with('success', 'Item updated!');
}

    public function destroy(MenuItem $menuItem)
{
    if ($menuItem->image) {
        Storage::disk('public')->delete($menuItem->image);
    }
    $menuItem->delete();
    return redirect()->route('admin.menu.index')->with('success', 'Item deleted!');
}
}