<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->tasks()->with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('is_completed', $request->input('status') === 'completed');
        }

        $tasks = $query->orderBy('is_completed')->orderBy('due_date')->get();
        $categories = Auth::user()->categories()->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function create()
    {
        $categories = Auth::user()->categories()->get();

        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        Auth::user()->tasks()->create($validated);

        return redirect()->route('tasks.index')->with('status', 'Task added.');
    }

    public function edit(Task $task)
    {
        $this->authorizeOwner($task);

        $categories = Auth::user()->categories()->get();

        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeOwner($task);

        $validated = $this->validated($request);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('status', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeOwner($task);

        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Task deleted.');
    }

    public function toggle(Task $task)
    {
        $this->authorizeOwner($task);

        $task->update([
            'is_completed' => ! $task->is_completed,
            'completed_at' => $task->is_completed ? null : now(),
        ]);

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);
    }

    private function authorizeOwner(Task $task): void
    {
        abort_if($task->user_id !== Auth::id(), 403);
    }
}
