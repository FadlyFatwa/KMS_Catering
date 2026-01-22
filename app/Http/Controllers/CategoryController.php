<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        return view('category.index', [
            'categories' => Category::all()
        ]);
    }

    public function create() {
        return view('category.create');
    }

    public function store(Request $request) {
        Category::create($request->only('nama','deskripsi'));
        return redirect()->route('category.index');
    }

    public function edit(Category $category) {
        return view('category.edit', compact('category'));
    }

    public function update(Request $request, Category $category) {
        $category->update($request->only('nama','deskripsi'));
        return redirect()->route('category.index');
    }

    public function destroy(Category $category) {
        $category->delete();
        return back();
    }
}
