@extends('layouts.app')

@section('title', 'Activities')

@section('content')
<div x-data="activitiesData()" x-init="loadActivities()" class="px-4 py-5 sm:p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Activities</h1>
        <a href="/activities/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Log Activity</a>
    </div>

    <div class="mb-4 flex gap-4">
        <select x-model="typeFilter" @change="loadActivities()" class="rounded-md border-gray-300 shadow-sm">
            <option value="">All Types</option>
            <option value="time">Time</option>
            <option value="expense">Expense</option>
        </select>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            <template x-for="activity in activities" :key="activity.id">
                <li class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-900" x-text="activity.description"></div>
                            <div class="text-sm text-gray-500" x-text="activity.matter?.title"></div>
                            <div class="text-xs text-gray-400 mt-1" x-text="new Date(activity.date).toLocaleDateString()"></div>
                        </div>
                        <div class="text-right">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                  :class="activity.type === 'time' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'"
                                  x-text="activity.type"></span>
                            <div class="text-sm font-medium mt-1" x-text="activity.type === 'time' ? activity.hours + ' hrs' : '$' + activity.amount"></div>
                        </div>
                    </div>
                </li>
            </template>
        </ul>
    </div>
</div>

<script>
function activitiesData() {
    return {
        activities: [],
        typeFilter: '',
        async loadActivities() {
            try {
                const params = {};
                if (this.typeFilter) params.type = this.typeFilter;
                const response = await API.getActivities(params);
                this.activities = response.data.data || [];
            } catch (error) {
                console.error('Error loading activities:', error);
            }
        }
    }
}
</script>
@endsection

