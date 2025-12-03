<?php

namespace App\Http\Controllers\Api;

use App\Models\Bill;
use App\Models\BillItem;
use App\Mail\BillMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BillController extends BaseController
{
    public function index(Request $request)
    {
        $query = Bill::with(['matter', 'client', 'creator', 'items']);

        // Status filter
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter: draft, unpaid, overdue, paid
        if ($request->has('filter')) {
            $filter = $request->filter;
            if ($filter === 'draft') {
                $query->where('status', 'draft');
            } elseif ($filter === 'unpaid') {
                $query->where('status', 'unpaid');
            } elseif ($filter === 'overdue') {
                $query->where('status', 'overdue')
                      ->orWhere(function($q) {
                          $q->where('status', 'unpaid')
                            ->where('due_date', '<', now());
                      });
            } elseif ($filter === 'paid') {
                $query->where('status', 'paid');
            }
        }

        // Matter filter
        if ($request->has('matter_id')) {
            $query->where('matter_id', $request->matter_id);
        }

        // Client filter
        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $bills = $query->latest()->paginate(15);

        return $this->success($bills);
    }

    public function store(Request $request)
    {
        $request->validate([
            'matter_id' => 'required|exists:matters,id',
            'client_id' => 'required|exists:contacts,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.activity_id' => 'nullable|exists:activities,id',
        ]);

        // Generate bill number
        $billNumber = 'BILL-' . strtoupper(Str::random(8));

        // Calculate total
        $totalAmount = collect($request->items)->sum(function($item) {
            return $item['quantity'] * $item['rate'];
        });

        $bill = Bill::create([
            'bill_number' => $billNumber,
            'matter_id' => $request->matter_id,
            'client_id' => $request->client_id,
            'issue_date' => $request->issue_date,
            'due_date' => $request->due_date,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
            'status' => 'draft',
            'created_by' => $request->user()->id,
        ]);

        // Create bill items
        foreach ($request->items as $item) {
            BillItem::create([
                'bill_id' => $bill->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'rate' => $item['rate'],
                'amount' => $item['quantity'] * $item['rate'],
                'activity_id' => $item['activity_id'] ?? null,
            ]);
        }

        return $this->success($bill->load(['matter', 'client', 'creator', 'items']), 'Bill created successfully', 201);
    }

    public function show(string $id)
    {
        $bill = Bill::with(['matter', 'client', 'creator', 'items.activity', 'transactions'])->findOrFail($id);
        return $this->success($bill);
    }

    public function update(Request $request, string $id)
    {
        $bill = Bill::findOrFail($id);

        // Can only update draft bills
        if ($bill->status !== 'draft') {
            return $this->error('Only draft bills can be updated', 400);
        }

        $request->validate([
            'matter_id' => 'sometimes|exists:matters,id',
            'client_id' => 'sometimes|exists:contacts,id',
            'issue_date' => 'sometimes|date',
            'due_date' => 'sometimes|date|after_or_equal:issue_date',
            'notes' => 'nullable|string',
            'items' => 'sometimes|array|min:1',
            'items.*.description' => 'required_with:items|string',
            'items.*.quantity' => 'required_with:items|numeric|min:0',
            'items.*.rate' => 'required_with:items|numeric|min:0',
            'items.*.activity_id' => 'nullable|exists:activities,id',
        ]);

        $data = $request->only(['matter_id', 'client_id', 'issue_date', 'due_date', 'notes']);

        // Update items if provided
        if ($request->has('items')) {
            // Delete existing items
            $bill->items()->delete();

            // Create new items
            foreach ($request->items as $item) {
                BillItem::create([
                    'bill_id' => $bill->id,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'rate' => $item['rate'],
                    'amount' => $item['quantity'] * $item['rate'],
                    'activity_id' => $item['activity_id'] ?? null,
                ]);
            }

            // Recalculate total
            $data['total_amount'] = $bill->items()->sum('amount');
        }

        $bill->update($data);

        return $this->success($bill->load(['matter', 'client', 'creator', 'items']), 'Bill updated successfully');
    }

    public function destroy(string $id)
    {
        $bill = Bill::findOrFail($id);

        // Can only delete draft bills
        if ($bill->status !== 'draft') {
            return $this->error('Only draft bills can be deleted', 400);
        }

        $bill->delete();

        return $this->success(null, 'Bill deleted successfully');
    }

    public function approve(Request $request, string $id)
    {
        $bill = Bill::findOrFail($id);

        if ($bill->status !== 'draft') {
            return $this->error('Only draft bills can be approved', 400);
        }

        $bill->update(['status' => 'unpaid']);

        return $this->success($bill->load(['matter', 'client', 'creator', 'items']), 'Bill approved successfully');
    }

    public function send(Request $request, string $id)
    {
        $bill = Bill::with(['matter', 'client', 'items'])->findOrFail($id);

        if ($bill->status === 'draft') {
            return $this->error('Bill must be approved before sending', 400);
        }

        // Update status to unpaid if it's draft
        if ($bill->status === 'draft') {
            $bill->update(['status' => 'unpaid']);
        }

        // Get client email
        $clientEmail = $bill->client->email;
        if (!$clientEmail) {
            return $this->error('Client email not found', 400);
        }

        try {
            // Send email to client
            Mail::to($clientEmail)->send(new BillMail($bill));
            
            return $this->success($bill->load(['matter', 'client', 'creator', 'items']), 'Bill sent successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to send email: ' . $e->getMessage(), 500);
        }
    }

    public function statement(string $id)
    {
        $bill = Bill::with(['matter', 'client', 'items', 'transactions'])->findOrFail($id);

        $statement = [
            'bill' => $bill,
            'outstanding_amount' => $bill->total_amount - $bill->paid_amount,
            'transactions' => $bill->transactions,
        ];

        return $this->success($statement);
    }
}
