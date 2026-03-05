<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TodoController extends Controller
{
    public function index()
    {
        $todolist = Todo::with(['project', 'user'])->latest()->get();

        return Inertia::render('Dashboard', [
            'todolist' => $todolist,
        ]);
    }

    public function create()
    {
        return Inertia::render('todo/create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required',
            'status' => 'required',
            'due_date' => 'nullable|date',
        ]);
        Todo::create([
            'title' => $validated['title'],
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'due_date' => $validated['due_date'],
            'user_id' => auth()->id(),
            'project_id' => 1,
        ]);

        return redirect()->route('dashboard');

    }
}
