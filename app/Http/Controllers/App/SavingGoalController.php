<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use Illuminate\Http\Request;

class SavingGoalController extends Controller
{
    public function index()
    {
        $savingGoals = SavingGoal::query()->orderBy('created_at', 'desc')->get();

        return view('app.saving-goals.index', compact('savingGoals'));
    }

    public function create()
    {
        return view('app.saving-goals.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric'],
            'current_amount' => ['nullable', 'numeric'],
            'target_date' => ['nullable', 'date'],
        ]);

        $data['current_amount'] = $data['current_amount'] ?? 0;

        SavingGoal::create($data);

        return redirect()->route('app.saving-goals.index');
    }

    public function edit(SavingGoal $savingGoal)
    {
        return view('app.saving-goals.edit', compact('savingGoal'));
    }

    public function update(Request $request, SavingGoal $savingGoal)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric'],
            'current_amount' => ['nullable', 'numeric'],
            'target_date' => ['nullable', 'date'],
        ]);

        $savingGoal->update($data);

        return redirect()->route('app.saving-goals.index');
    }

    public function destroy(SavingGoal $savingGoal)
    {
        $savingGoal->delete();

        return redirect()->route('app.saving-goals.index');
    }
}
