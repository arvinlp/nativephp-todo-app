<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $req)
    {
        $filter = $req->query('filter', 'all');
        $query = Todo::query()->orderBy('created_at','desc');

        if ($filter === 'done') $query->where('is_done', true);
        if ($filter === 'pending') $query->where('is_done', false);

        $todos = $query->get();
        return view('todos.index', compact('todos','filter'));
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date'
        ]);

        $todo = Todo::create(array_merge($data,['is_done'=>false]));
        return redirect()->back()->with('status','Task added');
    }

    public function update(Request $req, Todo $todo)
    {
        $data = $req->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'is_done' => 'nullable|boolean'
        ]);

        $todo->update($data);
        return redirect()->back()->with('status','Task updated');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->back()->with('status','Task deleted');
    }

    public function toggle(Todo $todo)
    {
        $todo->is_done = !$todo->is_done;
        $todo->save();
        return redirect()->back();
    }
}
