<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends BaseController
{
    public function index(Request $request)
    {
        $query = Task::with(['matter', 'assignedTo', 'creator']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by assigned user
        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Filter by matter
        if ($request->has('matter_id')) {
            $query->where('matter_id', $request->matter_id);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter: completed, upcoming, overdue
        if ($request->has('filter')) {
            $filter = $request->filter;
            if ($filter === 'completed') {
                $query->where('status', 'completed');
            } elseif ($filter === 'upcoming') {
                $query->where('status', '!=', 'completed')
                      ->where('due_date', '>=', now());
            } elseif ($filter === 'overdue') {
                $query->where('status', '!=', 'completed')
                      ->where('due_date', '<', now());
            }
        }

        $tasks = $query->latest()->paginate(15);

        return $this->success($tasks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'matter_id' => 'nullable|exists:matters,id',
            'assigned_to' => 'required|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'sometimes|in:low,medium,high',
        ]);

        $task = Task::create([
            ...$request->only(['title', 'description', 'matter_id', 'assigned_to', 'due_date', 'priority']),
            'created_by' => $request->user()->id,
            'status' => 'pending',
        ]);

        return $this->success($task->load(['matter', 'assignedTo', 'creator']), 'Task created successfully', 201);
    }

    public function show(string $id)
    {
        $task = Task::with(['matter', 'assignedTo', 'creator'])->findOrFail($id);
        return $this->success($task);
    }

    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'matter_id' => 'nullable|exists:matters,id',
            'assigned_to' => 'sometimes|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'sometimes|in:low,medium,high',
            'status' => 'sometimes|in:pending,in_progress,completed,overdue',
        ]);

        $data = $request->only(['title', 'description', 'matter_id', 'assigned_to', 'due_date', 'priority', 'status']);

        // If marking as completed, set completed_at
        if ($request->status === 'completed' && $task->status !== 'completed') {
            $data['completed_at'] = now();
        }

        $task->update($data);

        return $this->success($task->load(['matter', 'assignedTo', 'creator']), 'Task updated successfully');
    }

    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return $this->success(null, 'Task deleted successfully');
    }
}
