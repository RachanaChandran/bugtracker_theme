<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subCategories = SubCategory::with('category')->get();
        return view('sub_category.index', compact('subCategories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('sub_category.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'icon' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048'        ]);
    
        $iconPath = $request->file('icon')->store('icons', 'public');
    
        SubCategory::create([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'icon' => $iconPath,
        ]);
    
        return redirect()->route('sub_categories.index')->with('success', 'Subcategory added successfully.');
    }

    public function edit(SubCategory $subCategory)
    {
        $categories = Category::all();
        return view('sub_category.edit', compact('subCategory', 'categories'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:category,id',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
    
        $subCategory = SubCategory::findOrFail($id);
        $subCategory->name = $request->input('name');
        $subCategory->parent_id = $request->input('parent_id');
    
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('icons', 'public');
            $subCategory->icon = $iconPath;
        }
    
        $subCategory->save();
    
        return redirect()->route('sub_categories.index')->with('success', 'Sub-Category updated successfully');
    }

    public function destroy($id)
{
    $subCategory = SubCategory::find($id);
    if ($subCategory) {
        $subCategory->delete();
        return response()->json(['success' => true]);
    } else {
        return response()->json(['success' => false]);
    }
}
}
