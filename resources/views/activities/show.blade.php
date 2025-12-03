@extends('layouts.app')

@section('title', 'Activity Details')

@section('content')
<div x-data="activityData()" x-init="loadActivity({{ $id }})" class="px-4 py-5 sm:p-6">
    <div x-show="activity">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Activity Details</h1>
            <div class="flex gap-2">
                <a :href="`/activities/${activity?.id}/edit`" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Edit</a>
                <a href="/activities" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Back</a>
            </div>
        </div>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800"
                              x-text="activity?.type"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="activity?.date ? new Date(activity.date).toLocaleDateString() : ''"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Hours</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="activity?.hours || 0"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Billable</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                              :class="activity?.billable ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                              x-text="activity?.billable ? 'Yes' : 'No'"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Matter</dt>
                    <dd class="mt-1">
                        <a :href="`/matters/${activity?.matter_id}`" class="text-sm text-blue-600 hover:underline" x-text="activity?.matter?.title || 'No matter'"></a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">User</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="activity?.user?.name || 'N/A'"></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="activity?.description || 'No description'"></dd>
                </div>
                <div x-show="activity?.expense_amount">
                    <dt class="text-sm font-medium text-gray-500">Expense Amount</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="'$' + (activity?.expense_amount || 0).toFixed(2)"></dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<script>
function activityData() {
    return {
        activity: null,
        async loadActivity(id) {
            try {
                const response = await API.getActivities();
                const activities = response.data.data || [];
                this.activity = activities.find(a => a.id === id);
            } catch (error) {
                console.error('Error loading activity:', error);
            }
        }
    }
}
</script>
@endsection

