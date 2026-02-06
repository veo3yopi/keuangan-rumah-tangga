<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::query()->with('category')->orderByDesc('month_year')->get();
        $categories = Category::query()->where('type', 'expense')->orderBy('name')->get();

        return view('app.budgets.index', compact('budgets', 'categories'));
    }

    public function create()
    {
        $categories = Category::query()->where('type', 'expense')->orderBy('name')->get();

        return view('app.budgets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'amount_limit' => ['required', 'numeric'],
            'month_year' => ['required', 'date'],
        ]);

        Budget::create($data);

        return redirect()->route('app.budgets.index');
    }

    public function edit(Budget $budget)
    {
        $categories = Category::query()->where('type', 'expense')->orderBy('name')->get();

        return view('app.budgets.edit', compact('budget', 'categories'));
    }

    public function update(Request $request, Budget $budget)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'amount_limit' => ['required', 'numeric'],
            'month_year' => ['required', 'date'],
        ]);

        $budget->update($data);

        return redirect()->route('app.budgets.index');
    }

    public function destroy(Budget $budget)
    {
        $budget->delete();

        return redirect()->route('app.budgets.index');
    }
}
