<?php

namespace App\Http\Controllers\Api;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends BaseController
{
    public function index(Request $request)
    {
        $query = Contact::with('creator');

        // Search filter
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Type filter
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $contacts = $query->latest()->paginate(15);

        return $this->success($contacts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:person,company',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $contact = Contact::create([
            ...$request->only(['type', 'name', 'email', 'phone', 'address', 'notes']),
            'created_by' => $request->user()->id,
        ]);

        return $this->success($contact->load('creator'), 'Contact created successfully', 201);
    }

    public function show(string $id)
    {
        $contact = Contact::with(['creator', 'matters'])->findOrFail($id);
        return $this->success($contact);
    }

    public function update(Request $request, string $id)
    {
        $contact = Contact::findOrFail($id);

        $request->validate([
            'type' => 'sometimes|in:person,company',
            'name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $contact->update($request->only(['type', 'name', 'email', 'phone', 'address', 'notes']));

        return $this->success($contact->load('creator'), 'Contact updated successfully');
    }

    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return $this->success(null, 'Contact deleted successfully');
    }
}
