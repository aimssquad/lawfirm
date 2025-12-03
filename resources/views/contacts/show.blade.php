@extends('layouts.app')

@section('title', 'Contact Details')

@section('content')
<div x-data="contactData()" x-init="loadContact({{ $id }})" class="px-4 py-5 sm:p-6">
    <div x-show="contact">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900" x-text="contact?.name"></h1>
            <div class="flex gap-2">
                <a :href="`/contacts/${contact?.id}/edit`" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Edit</a>
                <button @click="handleDelete()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Delete</button>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="contact?.type"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="contact?.email || 'N/A'"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="contact?.phone || 'N/A'"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="contact?.address || 'N/A'"></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Notes</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="contact?.notes || 'No notes'"></dd>
                </div>
            </dl>
        </div>

        <!-- Matters -->
        <div class="mt-6 bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Matters</h2>
            <ul class="divide-y divide-gray-200">
                <template x-for="matter in contact?.matters || []" :key="matter.id">
                    <li class="py-3">
                        <a :href="`/matters/${matter.id}`" class="text-blue-600 hover:text-blue-800" x-text="matter.title"></a>
                    </li>
                </template>
                <li x-show="!contact?.matters || contact.matters.length === 0" class="py-3 text-gray-500">No matters found</li>
            </ul>
        </div>
    </div>
</div>

<script>
function contactData() {
    return {
        contact: null,
        async loadContact(id) {
            try {
                const response = await API.getContact(id);
                this.contact = response.data;
            } catch (error) {
                console.error('Error loading contact:', error);
                alert('Failed to load contact');
            }
        },
        async handleDelete() {
            if (confirm('Are you sure you want to delete this contact?')) {
                try {
                    await API.deleteContact(this.contact.id);
                    window.location.href = '/contacts';
                } catch (error) {
                    alert('Failed to delete contact');
                }
            }
        }
    }
}
</script>
@endsection

