<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\CalendarEvent;
use App\Models\Activity;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends BaseController
{
    public function index(Request $request)
    {
        $user = $request->user();
        $now = now();

        // Today's tasks
        $todayTasks = Task::where('assigned_to', $user->id)
            ->where('status', '!=', 'completed')
            ->whereDate('due_date', $now->toDateString())
            ->count();

        // Today's events
        $todayEvents = CalendarEvent::whereHas('attendees', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->orWhere('created_by', $user->id)
        ->whereDate('start_date', $now->toDateString())
        ->count();

        // Upcoming deadlines (tasks due in next 7 days)
        $upcomingDeadlines = Task::where('assigned_to', $user->id)
            ->where('status', '!=', 'completed')
            ->whereBetween('due_date', [$now->toDateString(), $now->copy()->addDays(7)->toDateString()])
            ->count();

        // Billable hours summary
        $billableHours = [
            'today' => Activity::where('user_id', $user->id)
                ->where('type', 'time')
                ->where('billable', true)
                ->whereDate('date', $now->toDateString())
                ->sum('hours') ?? 0,
            'week' => Activity::where('user_id', $user->id)
                ->where('type', 'time')
                ->where('billable', true)
                ->whereBetween('date', [$now->copy()->startOfWeek()->toDateString(), $now->copy()->endOfWeek()->toDateString()])
                ->sum('hours') ?? 0,
            'month' => Activity::where('user_id', $user->id)
                ->where('type', 'time')
                ->where('billable', true)
                ->whereMonth('date', $now->month)
                ->whereYear('date', $now->year)
                ->sum('hours') ?? 0,
        ];

        // Bills summary
        $billsSummary = [
            'unpaid' => [
                'count' => Bill::where('status', 'unpaid')->count(),
                'amount' => Bill::where('status', 'unpaid')->sum('total_amount') - Bill::where('status', 'unpaid')->sum('paid_amount'),
            ],
            'overdue' => [
                'count' => Bill::where('status', 'unpaid')
                    ->where('due_date', '<', $now->toDateString())
                    ->count(),
                'amount' => Bill::where('status', 'unpaid')
                    ->where('due_date', '<', $now->toDateString())
                    ->sum(DB::raw('total_amount - paid_amount')),
            ],
            'draft' => [
                'count' => Bill::where('status', 'draft')->count(),
            ],
        ];

        // Recent activities
        $recentActivities = Activity::with(['matter', 'user'])
            ->latest('date')
            ->limit(10)
            ->get();

        // Financial KPIs
        $financialKPIs = [
            'daily' => [
                'revenue' => Bill::whereDate('issue_date', $now->toDateString())
                    ->where('status', 'paid')
                    ->sum('paid_amount') ?? 0,
            ],
            'weekly' => [
                'revenue' => Bill::whereBetween('issue_date', [
                    $now->copy()->startOfWeek()->toDateString(),
                    $now->copy()->endOfWeek()->toDateString()
                ])
                ->where('status', 'paid')
                ->sum('paid_amount') ?? 0,
            ],
            'monthly' => [
                'revenue' => Bill::whereMonth('issue_date', $now->month)
                    ->whereYear('issue_date', $now->year)
                    ->where('status', 'paid')
                    ->sum('paid_amount') ?? 0,
            ],
            'yearly' => [
                'revenue' => Bill::whereYear('issue_date', $now->year)
                    ->where('status', 'paid')
                    ->sum('paid_amount') ?? 0,
            ],
        ];

        return $this->success([
            'today_tasks' => $todayTasks,
            'today_events' => $todayEvents,
            'upcoming_deadlines' => $upcomingDeadlines,
            'billable_hours' => $billableHours,
            'bills_summary' => $billsSummary,
            'recent_activities' => $recentActivities,
            'financial_kpis' => $financialKPIs,
        ]);
    }
}
