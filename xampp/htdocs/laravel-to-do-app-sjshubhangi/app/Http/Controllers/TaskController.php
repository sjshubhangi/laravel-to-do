<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
	 * Display the list of tasks with optional filtering.
	 * Filters supported: all, open, overdue.
	 * Ordering ensures due-date tasks appear first, then by creation time.
	 */
    public function index(Request $request)
	{
	    $status = $request->query('status');

	    $query = Task::query();

	    // Filtering
	    if ($status === 'open') {
	        $query->where('done', false);
	    }

	    if ($status === 'overdue') {
	        $query->where('done', false)
	              ->whereNotNull('due_date')
	              ->whereDate('due_date', '<', now()->toDateString());
	    }

	    // Ordering
	    $tasks = $query
	        ->orderByRaw("CASE WHEN due_date IS NOT NULL THEN 0 ELSE 1 END")
	        ->orderBy('due_date', 'asc')
	        ->orderBy('created_at', 'desc')
	        ->orderBy('done', 'asc')
	        ->get();

	    return view('tasks.index', compact('tasks', 'status'));
	}

	/**
	 * Store a newly created task.
	 * Uses separate field names (new_description, new_due_date)
	 * to avoid conflict with edit form old() values.
	 */
	public function store(StoreTaskRequest $request)
	{
	    $task = Task::create($request->validated());

	    return redirect()->route('tasks.index', [
		    'status' => $request->query('status'),
		])->with('new_task_id', $task->id);

	}

	/**
	 * Update an existing task.
	 * Field names are intentionally different (edit_description, edit_due_date)
	 * to prevent Laravel's old() helper from filling the Add Task form
	 * when edit validation fails.
	 *
	 * Manual mapping is required because the DB column names differ.
	 */
    public function update(UpdateTaskRequest $request, Task $task)
	{
	    $task->update([
	        'description' => $request->edit_description,
	        'due_date'    => $request->edit_due_date,
	    ]);

	    return redirect()->route('tasks.index', [
	        'status' => $request->query('status')
	    ]);
	}


    /**
	 * Mark a task as completed.
	 * Separate route keeps REST structure clean and avoids mixing concerns.
	 */
    public function markDone(Request $request, Task $task)
    {
        $task->update(['done' => true]);

        return redirect()->route('tasks.index', [
            'status' => $request->query('status')
        ]);
    }



}
