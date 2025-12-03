@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
<div x-data="contactForm()" x-init="loadContact({{ $id }})" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Contact</h1>
    
    <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Type</label>
                <select x-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="person">Person</option>
                    <option value="company">Company</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Name *</label>
                <input type="text" x-model="form.name" required 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" x-model="form.email" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" x-model="form.phone" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Address</label>
                <textarea x-model="form.address" rows="3" 
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea x-model="form.notes" rows="3" 
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
        </div>

        <div x-show="error" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <span x-text="error"></span>
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" :disabled="loading" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded disabled:opacity-50">
                <span x-show="!loading">Update Contact</span>
                <span x-show="loading">Updating...</span>
            </button>
            <a :href="`/contacts/${contactId}`" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
function contactForm() {
    return {
        contactId: {{ $id }},
        form: {
            type: 'person',
            name: '',
            email: '',
            phone: '',
            address: '',
            notes: ''
        },
        error: '',
        loading: false,
        async loadContact(id) {
            try {
                const response = await API.getContact(id);
                this.form = {
                    type: response.data.type,
                    name: response.data.name,
                    email: response.data.email || '',
                    phone: response.data.phone || '',
                    address: response.data.address || '',
                    notes: response.data.notes || ''
                };
            } catch (error) {
                console.error('Error loading contact:', error);
            }
        },
        async handleSubmit() {
            this.error = '';
            this.loading = true;
            try {
                await API.updateContact(this.contactId, this.form);
                window.location.href = `/contacts/${this.contactId}`;
            } catch (error) {
                this.error = error.message || 'Failed to update contact';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

