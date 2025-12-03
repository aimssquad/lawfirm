@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div x-data="dashboardData()" x-init="loadDashboard()">
    <div class="px-4 py-5 sm:p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard</h1>
        
        <!-- Loading State -->
        <div x-show="loading" class="text-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gray-900 mx-auto"></div>
            <p class="mt-4 text-gray-500">Loading...</p>
        </div>
        
        <!-- Error State -->
        <div x-show="error && !loading" class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded">
            <p class="text-sm text-red-700" x-text="error"></p>
        </div>
        
        <!-- Dashboard Content -->
        <div x-show="!loading && !error && data" class="space-y-6">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Today's Tasks</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2" x-text="data?.today_tasks || 0"></p>
            </div>
            
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Today's Events</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2" x-text="data?.today_events || 0"></p>
            </div>
            
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Billable Hours</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2" x-text="(data?.billable_hours?.today || 0) + ' hrs'"></p>
            </div>
            
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Unpaid Bills</h3>
                <p class="text-3xl font-bold text-gray-900 mt-2" x-text="data?.bills_summary?.unpaid?.count || 0"></p>
            </div>
        </div>
        
        <!-- Bills Summary -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Bills Summary</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Unpaid</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="data?.bills_summary?.unpaid?.count || 0"></p>
                    <p class="text-sm text-gray-600" x-text="'$' + (parseFloat(data?.bills_summary?.unpaid?.amount || 0).toFixed(2))"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Overdue</p>
                    <p class="text-2xl font-bold text-red-600" x-text="data?.bills_summary?.overdue?.count || 0"></p>
                    <p class="text-sm text-gray-600" x-text="'$' + (parseFloat(data?.bills_summary?.overdue?.amount || 0).toFixed(2))"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Draft</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="data?.bills_summary?.draft?.count || 0"></p>
                </div>
            </div>
        </div>
        
        <!-- Recent Activities -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Activities</h2>
            <div x-show="!data?.recent_activities || data.recent_activities.length === 0" class="text-gray-500 text-center py-8">
                No recent activities
            </div>
            <ul class="space-y-4" x-show="data?.recent_activities && data.recent_activities.length > 0">
                <template x-for="(activity, index) in data.recent_activities" :key="index">
                    <li class="border-b border-gray-200 pb-4 last:border-0">
                        <p class="text-sm text-gray-900" x-text="activity.description || 'No description'"></p>
                        <p class="text-xs text-gray-500 mt-1" x-text="activity.matter?.title || 'No matter'"></p>
                        <p class="text-xs text-gray-400 mt-1" x-text="activity.date ? new Date(activity.date).toLocaleDateString() : ''"></p>
                    </li>
                </template>
            </ul>
        </div>
        </div>
    </div>
</div>

<script>
function dashboardData() {
    return {
        data: null,
        loading: true,
        error: null,
        async loadDashboard() {
            this.loading = true;
            this.error = null;
            
            try {
                if (typeof API === 'undefined') {
                    throw new Error('API not loaded');
                }
                
                const response = await API.getDashboard();
                
                if (response && response.data) {
                    this.data = response.data;
                } else {
                    throw new Error('Invalid response');
                }
            } catch (error) {
                this.error = error.message || 'Failed to load dashboard';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

