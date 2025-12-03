@extends('layouts.app')

@section('title', 'Log Activity')

@section('content')
<div x-data="activityForm()" x-init="loadMatters()" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Log Activity</h1>
    
    <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Type *</label>
                <select x-model="form.type" @change="form.type === 'time' ? form.amount = null : form.hours = null" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="time">Time</option>
                    <option value="expense">Expense</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Matter *</label>
                <select x-model="form.matter_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Select Matter</option>
                    <template x-for="matter in matters" :key="matter.id">
                        <option :value="matter.id" x-text="matter.title"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Date *</label>
                <input type="date" x-model="form.date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description *</label>
                <textarea x-model="form.description" required rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
            <div x-show="form.type === 'time'">
                <label class="block text-sm font-medium text-gray-700">Hours *</label>
                <input type="number" step="0.25" x-model="form.hours" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div x-show="form.type === 'expense'">
                <label class="block text-sm font-medium text-gray-700">Amount *</label>
                <input type="number" step="0.01" x-model="form.amount" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" x-model="form.billable" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Billable</span>
                </label>
            </div>
        </div>

        <div x-show="error" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" x-text="error"></div>

        <div class="mt-6 flex gap-4">
            <button type="submit" :disabled="loading" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Log Activity</button>
            <a href="/activities" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
function activityForm() {
    return {
        form: {
            type: 'time',
            matter_id: '',
            date: new Date().toISOString().split('T')[0],
            description: '',
            hours: null,
            amount: null,
            billable: true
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
        async handleSubmit() {
            this.error = '';
            this.loading = true;
            try {
                await API.createActivity(this.form);
                window.location.href = '/activities';
            } catch (error) {
                this.error = error.message || 'Failed to log activity';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

