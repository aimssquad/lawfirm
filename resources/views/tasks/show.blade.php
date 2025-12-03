@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div x-data="taskData()" x-init="loadTask({{ $id }})" class="px-4 py-5 sm:p-6">
    <div x-show="task">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900" x-text="task?.title"></h1>
            <div class="flex gap-2">
                <a :href="`/tasks/${task?.id}/edit`" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Edit</a>
                <a href="/tasks" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Back</a>
            </div>
        </div>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                              :class="{
                                  'bg-green-100 text-green-800': task?.status === 'completed',
                                  'bg-yellow-100 text-yellow-800': task?.status === 'pending',
                                  'bg-blue-100 text-blue-800': task?.status === 'in_progress',
                                  'bg-red-100 text-red-800': task?.status === 'overdue'
                              }"
                              x-text="task?.status"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Priority</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800"
                              x-text="task?.priority"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Due Date</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="task?.due_date ? new Date(task.due_date).toLocaleDateString() : 'No due date'"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Assigned To</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="task?.assigned_user?.name || 'Unassigned'"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Matter</dt>
                    <dd class="mt-1">
                        <a :href="`/matters/${task?.matter_id}`" class="text-sm text-blue-600 hover:underline" x-text="task?.matter?.title || 'No matter'"></a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created At</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="task?.created_at ? new Date(task.created_at).toLocaleDateString() : ''"></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="task?.description || 'No description'"></dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<script>
function taskData() {
    return {
        task: null,
        async loadTask(id) {
            try {
                const response = await API.getTask(id);
                this.task = response.data;
            } catch (error) {
                console.error('Error loading task:', error);
            }
        }
    }
}
</script>
@endsection

