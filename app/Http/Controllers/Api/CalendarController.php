<?php

namespace App\Http\Controllers\Api;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;

class CalendarController extends BaseController
{
    public function index(Request $request)
    {
        $query = CalendarEvent::with(['matter', 'creator', 'attendees']);

        // Date range filter
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('start_date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // View filter: day, week, month
        if ($request->has('view')) {
            $view = $request->view;
            $now = now();
            
            if ($view === 'day') {
                $query->whereDate('start_date', $request->date ?? $now->toDateString());
            } elseif ($view === 'week') {
                $start = $request->start_date ?? $now->startOfWeek()->toDateString();
                $end = $request->end_date ?? $now->endOfWeek()->toDateString();
                $query->whereBetween('start_date', [$start, $end]);
            } elseif ($view === 'month') {
                $start = $request->start_date ?? $now->startOfMonth()->toDateString();
                $end = $request->end_date ?? $now->endOfMonth()->toDateString();
                $query->whereBetween('start_date', [$start, $end]);
            }
        }

        // Matter filter
        if ($request->has('matter_id')) {
            $query->where('matter_id', $request->matter_id);
        }

        $events = $query->orderBy('start_date')->get();

        return $this->success($events);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'all_day' => 'sometimes|boolean',
            'matter_id' => 'nullable|exists:matters,id',
            'location' => 'nullable|string|max:255',
            'reminder_minutes' => 'nullable|integer',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $event = CalendarEvent::create([
            ...$request->only([
                'title', 'description', 'start_date', 'end_date', 'all_day',
                'matter_id', 'location', 'reminder_minutes'
            ]),
            'created_by' => $request->user()->id,
        ]);

        // Attach attendees
        if ($request->has('attendees')) {
            $event->attendees()->attach($request->attendees);
        }

        return $this->success($event->load(['matter', 'creator', 'attendees']), 'Event created successfully', 201);
    }

    public function show(string $id)
    {
        $event = CalendarEvent::with(['matter', 'creator', 'attendees'])->findOrFail($id);
        return $this->success($event);
    }

    public function update(Request $request, string $id)
    {
        $event = CalendarEvent::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'all_day' => 'sometimes|boolean',
            'matter_id' => 'nullable|exists:matters,id',
            'location' => 'nullable|string|max:255',
            'reminder_minutes' => 'nullable|integer',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $event->update($request->only([
            'title', 'description', 'start_date', 'end_date', 'all_day',
            'matter_id', 'location', 'reminder_minutes'
        ]));

        // Update attendees
        if ($request->has('attendees')) {
            $event->attendees()->sync($request->attendees);
        }

        return $this->success($event->load(['matter', 'creator', 'attendees']), 'Event updated successfully');
    }

    public function destroy(string $id)
    {
        $event = CalendarEvent::findOrFail($id);
        $event->delete();

        return $this->success(null, 'Event deleted successfully');
    }
}
