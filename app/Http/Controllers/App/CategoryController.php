<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()->orderBy('type')->orderBy('name')->get();

        return view('app.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('app.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:income,expense'],
            'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        Category::create($data);

        return redirect()->route('app.categories.index');
    }

    public function edit(Category $category)
    {
        if ($category->household_id === null) {
            abort(403);
        }

        return view('app.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        if ($category->household_id === null) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:income,expense'],
            'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $category->update($data);

        return redirect()->route('app.categories.index');
    }

    public function destroy(Category $category)
    {
        if ($category->household_id === null) {
            abort(403);
        }

        $category->delete();

        return redirect()->route('app.categories.index');
    }
}
