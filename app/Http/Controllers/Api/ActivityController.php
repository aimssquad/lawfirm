<?php

namespace App\Http\Controllers\Api;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends BaseController
{
    public function index(Request $request)
    {
        $query = Activity::with(['matter', 'user']);

        // Type filter
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Matter filter
        if ($request->has('matter_id')) {
            $query->where('matter_id', $request->matter_id);
        }

        // User filter
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Date range filter
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Billable filter
        if ($request->has('billable')) {
            $query->where('billable', $request->billable === 'true');
        }

        $activities = $query->latest('date')->paginate(15);

        return $this->success($activities);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:time,expense',
            'matter_id' => 'required|exists:matters,id',
            'date' => 'required|date',
            'description' => 'required|string',
            'billable' => 'sometimes|boolean',
            'hours' => 'required_if:type,time|nullable|numeric|min:0',
            'amount' => 'required_if:type,expense|nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $activity = Activity::create([
            ...$request->only([
                'type', 'matter_id', 'date', 'description', 'billable',
                'hours', 'amount', 'tax', 'category'
            ]),
            'user_id' => $request->user()->id,
        ]);

        return $this->success($activity->load(['matter', 'user']), 'Activity logged successfully', 201);
    }

    public function show(string $id)
    {
        $activity = Activity::with(['matter', 'user'])->findOrFail($id);
        return $this->success($activity);
    }

    public function update(Request $request, string $id)
    {
        $activity = Activity::findOrFail($id);

        $request->validate([
            'type' => 'sometimes|in:time,expense',
            'matter_id' => 'sometimes|exists:matters,id',
            'date' => 'sometimes|date',
            'description' => 'sometimes|string',
            'billable' => 'sometimes|boolean',
            'hours' => 'nullable|numeric|min:0',
            'amount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $activity->update($request->only([
            'type', 'matter_id', 'date', 'description', 'billable',
            'hours', 'amount', 'tax', 'category'
        ]));

        return $this->success($activity->load(['matter', 'user']), 'Activity updated successfully');
    }

    public function destroy(string $id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return $this->success(null, 'Activity deleted successfully');
    }
}
