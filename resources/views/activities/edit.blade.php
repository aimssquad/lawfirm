@extends('layouts.app')

@section('title', 'Edit Activity')

@section('content')
<div x-data="activityForm()" x-init="loadActivity({{ $id }})" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Activity</h1>
    
    <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Type *</label>
                <select x-model="form.type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="time">Time</option>
                    <option value="expense">Expense</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Date *</label>
                <input type="date" x-model="form.date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Hours</label>
                <input type="number" step="0.25" x-model="form.hours" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Matter</label>
                <select x-model="form.matter_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">No Matter</option>
                    <template x-for="matter in matters" :key="matter.id">
                        <option :value="matter.id" x-text="matter.title"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Billable</label>
                <input type="checkbox" x-model="form.billable" class="mt-1 rounded border-gray-300">
            </div>
            <div x-show="form.type === 'expense'">
                <label class="block text-sm font-medium text-gray-700">Expense Amount</label>
                <input type="number" step="0.01" x-model="form.expense_amount" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea x-model="form.description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
        </div>

        <div x-show="error" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" x-text="error"></div>

        <div class="mt-6 flex gap-4">
            <button type="submit" :disabled="loading" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded disabled:opacity-50">
                <span x-show="!loading">Update Activity</span>
                <span x-show="loading">Updating...</span>
            </button>
            <a :href="`/activities/${activityId}`" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
function activityForm() {
    return {
        activityId: {{ $id }},
        form: {
            type: 'time',
            date: '',
            hours: 0,
            matter_id: '',
            billable: false,
            expense_amount: 0,
            description: ''
        },
        matters: [],
        error: '',
        loading: false,
        async loadMatters() {
            try {
                const response = await API.getMatters();
                this.matters = response.data.data || [];
            } catch (error) {
                console.error('Error loading matters:', error);
            }
        },
        async loadActivity(id) {
            try {
                await this.loadMatters();
                const response = await API.getActivities();
                const activities = response.data.data || [];
                const activity = activities.find(a => a.id === id);
                if (activity) {
                    this.form = {
                        type: activity.type,
                        date: activity.date ? activity.date.split('T')[0] : '',
                        hours: activity.hours || 0,
                        matter_id: activity.matter_id || '',
                        billable: activity.billable || false,
                        expense_amount: activity.expense_amount || 0,
                        description: activity.description || ''
                    };
                }
            } catch (error) {
                console.error('Error loading activity:', error);
            }
        },
        async handleSubmit() {
            this.error = '';
            this.loading = true;
            try {
                await API.updateActivity(this.activityId, this.form);
                window.location.href = `/activities/${this.activityId}`;
            } catch (error) {
                this.error = error.message || 'Failed to update activity';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

