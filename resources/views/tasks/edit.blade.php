@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div x-data="taskForm()" x-init="loadTask({{ $id }})" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Task</h1>
    
    <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Title *</label>
                <input type="text" x-model="form.title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select x-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="overdue">Overdue</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Priority</label>
                <select x-model="form.priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" x-model="form.due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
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
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea x-model="form.description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
        </div>

        <div x-show="error" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" x-text="error"></div>

        <div class="mt-6 flex gap-4">
            <button type="submit" :disabled="loading" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded disabled:opacity-50">
                <span x-show="!loading">Update Task</span>
                <span x-show="loading">Updating...</span>
            </button>
            <a :href="`/tasks/${taskId}`" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
function taskForm() {
    return {
        taskId: {{ $id }},
        form: {
            title: '',
            status: 'pending',
            priority: 'medium',
            due_date: '',
            matter_id: '',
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
        async loadTask(id) {
            try {
                await this.loadMatters();
                const response = await API.getTasks();
                const tasks = response.data.data || [];
                const task = tasks.find(t => t.id === id);
                if (task) {
                    this.form = {
                        title: task.title,
                        status: task.status,
                        priority: task.priority,
                        due_date: task.due_date ? task.due_date.split('T')[0] : '',
                        matter_id: task.matter_id || '',
                        description: task.description || ''
                    };
                }
            } catch (error) {
                console.error('Error loading task:', error);
            }
        },
        async handleSubmit() {
            this.error = '';
            this.loading = true;
            try {
                await API.updateTask(this.taskId, this.form);
                window.location.href = `/tasks/${this.taskId}`;
            } catch (error) {
                this.error = error.message || 'Failed to update task';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

