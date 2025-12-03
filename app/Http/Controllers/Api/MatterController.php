<?php

namespace App\Http\Controllers\Api;

use App\Models\Matter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MatterController extends BaseController
{
    public function index(Request $request)
    {
        $query = Matter::with(['client', 'responsibleLawyer', 'creator']);

        // Search filter
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('matter_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('practice_area', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Practice area filter
        if ($request->has('practice_area')) {
            $query->where('practice_area', $request->practice_area);
        }

        // Responsible lawyer filter
        if ($request->has('lawyer_id')) {
            $query->where('responsible_lawyer_id', $request->lawyer_id);
        }

        $matters = $query->latest()->paginate(15);

        return $this->success($matters);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'client_id' => 'required|exists:contacts,id',
            'practice_area' => 'nullable|string|max:255',
            'stage' => 'nullable|string|max:255',
            'status' => 'sometimes|in:open,closed,on_hold',
            'responsible_lawyer_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'opened_date' => 'nullable|date',
        ]);

        // Generate matter number
        $matterNumber = 'MAT-' . strtoupper(Str::random(8));

        $matter = Matter::create([
            'matter_number' => $matterNumber,
            ...$request->only(['title', 'client_id', 'practice_area', 'stage', 'status', 'responsible_lawyer_id', 'description', 'opened_date']),
            'created_by' => $request->user()->id,
        ]);

        return $this->success($matter->load(['client', 'responsibleLawyer', 'creator']), 'Matter created successfully', 201);
    }

    public function show(string $id)
    {
        $matter = Matter::with([
            'client',
            'responsibleLawyer',
            'creator',
            'tasks',
            'calendarEvents',
            'activities',
            'bills'
        ])->findOrFail($id);

        return $this->success($matter);
    }

    public function update(Request $request, string $id)
    {
        $matter = Matter::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'client_id' => 'sometimes|exists:contacts,id',
            'practice_area' => 'nullable|string|max:255',
            'stage' => 'nullable|string|max:255',
            'status' => 'sometimes|in:open,closed,on_hold',
            'responsible_lawyer_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'opened_date' => 'nullable|date',
            'closed_date' => 'nullable|date',
        ]);

        $matter->update($request->only([
            'title', 'client_id', 'practice_area', 'stage', 'status',
            'responsible_lawyer_id', 'description', 'opened_date', 'closed_date'
        ]));

        return $this->success($matter->load(['client', 'responsibleLawyer', 'creator']), 'Matter updated successfully');
    }

    public function destroy(string $id)
    {
        $matter = Matter::findOrFail($id);
        $matter->delete();

        return $this->success(null, 'Matter deleted successfully');
    }

    public function timeline(string $id)
    {
        $matter = Matter::findOrFail($id);
        
        // Get all related activities
        $timeline = [
            'matter' => $matter->load(['client', 'responsibleLawyer']),
            'tasks' => $matter->tasks()->with('assignedTo')->orderBy('created_at')->get(),
            'events' => $matter->calendarEvents()->orderBy('start_date')->get(),
            'activities' => $matter->activities()->with('user')->orderBy('date')->get(),
            'bills' => $matter->bills()->orderBy('issue_date')->get(),
        ];

        return $this->success($timeline);
    }
}
