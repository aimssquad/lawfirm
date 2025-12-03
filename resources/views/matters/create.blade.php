@extends('layouts.app')

@section('title', 'Create Matter')

@section('content')
<div x-data="matterForm()" x-init="loadClients()" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Matter</h1>
    
    <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Title *</label>
                <input type="text" x-model="form.title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Client *</label>
                <select x-model="form.client_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Select Client</option>
                    <template x-for="client in clients" :key="client.id">
                        <option :value="client.id" x-text="client.name"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Practice Area</label>
                <input type="text" x-model="form.practice_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select x-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                    <option value="on_hold">On Hold</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea x-model="form.description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
        </div>

        <div x-show="error" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" x-text="error"></div>

        <div class="mt-6 flex gap-4">
            <button type="submit" :disabled="loading" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Create Matter</button>
            <a href="/matters" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
function matterForm() {
    return {
        form: {
            title: '',
            client_id: '',
            practice_area: '',
            status: 'open',
            description: ''
        },
        clients: [],
        error: '',
        loading: false,
        async loadClients() {
            try {
                const response = await API.getContacts();
                this.clients = response.data.data || [];
            } catch (error) {
                console.error('Error loading clients:', error);
            }
        },
        async handleSubmit() {
            this.error = '';
            this.loading = true;
            try {
                await API.createMatter(this.form);
                window.location.href = '/matters';
            } catch (error) {
                this.error = error.message || 'Failed to create matter';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

