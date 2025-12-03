@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div x-data="tasksData()" x-init="loadTasks()" class="px-4 py-5 sm:p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tasks</h1>
        <a href="/tasks/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Create Task</a>
    </div>

    <div class="mb-4">
        <select x-model="filter" @change="loadTasks()" class="rounded-md border-gray-300 shadow-sm">
            <option value="">All Tasks</option>
            <option value="completed">Completed</option>
            <option value="upcoming">Upcoming</option>
            <option value="overdue">Overdue</option>
        </select>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            <template x-for="task in tasks" :key="task.id">
                <li class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-gray-900" x-text="task.title"></div>
                            <div class="text-sm text-gray-500" x-text="task.matter?.title || 'No matter'"></div>
                            <div class="text-xs text-gray-400 mt-1" x-text="task.due_date ? new Date(task.due_date).toLocaleDateString() : 'No due date'"></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                  :class="{
                                      'bg-green-100 text-green-800': task.status === 'completed',
                                      'bg-yellow-100 text-yellow-800': task.status === 'pending',
                                      'bg-blue-100 text-blue-800': task.status === 'in_progress',
                                      'bg-red-100 text-red-800': task.status === 'overdue'
                                  }"
                                  x-text="task.status"></span>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800"
                                  x-text="task.priority"></span>
                            <a :href="`/tasks/${task.id}`" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                            <a :href="`/tasks/${task.id}/edit`" class="text-gray-600 hover:text-gray-800 text-sm">Edit</a>
                        </div>
                    </div>
                </li>
            </template>
        </ul>
    </div>
</div>

<script>
function tasksData() {
    return {
        tasks: [],
        filter: '',
        async loadTasks() {
            try {
                const params = {};
                if (this.filter) params.filter = this.filter;
                const response = await API.getTasks(params);
                this.tasks = response.data.data || [];
            } catch (error) {
                console.error('Error loading tasks:', error);
            }
        }
    }
}
</script>
@endsection

