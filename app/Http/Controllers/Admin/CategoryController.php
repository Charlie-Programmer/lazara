<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        Category::create($data);

        return back()->with('status', "Category \"{$data['name']}\" added.");
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);

        $category->update($data);

        return back()->with('status', "Category renamed to \"{$data['name']}\".");
    }

    public function destroy(Category $category)
    {
        // Protect categories that still have products
        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => "\"{$category->name}\" still has {$category->products()->count()} product(s). Move them to another category first.",
            ]);
        }

        $name = $category->name;
        $category->delete();

        return back()->with('status', "Category \"{$name}\" deleted.");
    }
}