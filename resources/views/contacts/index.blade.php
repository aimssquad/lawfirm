@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
<div x-data="contactsData()" x-init="loadContacts()">
    <div class="px-4 py-5 sm:p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Contacts</h1>
            <a href="/contacts/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add Contact</a>
        </div>

        <!-- Search and Filters -->
        <div class="mb-4 flex gap-4">
            <input type="text" x-model="search" @input="loadContacts()" placeholder="Search contacts..." 
                   class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <select x-model="typeFilter" @change="loadContacts()" 
                    class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">All Types</option>
                <option value="person">Person</option>
                <option value="company">Company</option>
            </select>
        </div>

        <!-- Contacts Table -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                <template x-for="contact in contacts" :key="contact.id">
                    <li>
                        <a :href="`/contacts/${contact.id}`" class="block hover:bg-gray-50">
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-white font-medium" x-text="contact.name.charAt(0).toUpperCase()"></span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900" x-text="contact.name"></div>
                                            <div class="text-sm text-gray-500" x-text="contact.email || 'No email'"></div>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                              :class="contact.type === 'person' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'"
                                              x-text="contact.type"></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </li>
                </template>
            </ul>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-between" x-show="pagination">
            <button @click="loadContacts(pagination.current_page - 1)" 
                    :disabled="!pagination.prev_page_url"
                    class="px-4 py-2 border rounded disabled:opacity-50">Previous</button>
            <span class="text-sm text-gray-700" x-text="`Page ${pagination.current_page} of ${pagination.last_page}`"></span>
            <button @click="loadContacts(pagination.current_page + 1)" 
                    :disabled="!pagination.next_page_url"
                    class="px-4 py-2 border rounded disabled:opacity-50">Next</button>
        </div>
    </div>
</div>

<script>
function contactsData() {
    return {
        contacts: [],
        pagination: null,
        search: '',
        typeFilter: '',
        async loadContacts(page = 1) {
            try {
                const params = { page };
                if (this.search) params.search = this.search;
                if (this.typeFilter) params.type = this.typeFilter;
                
                const response = await API.getContacts(params);
                this.contacts = response.data.data || [];
                this.pagination = response.data;
            } catch (error) {
                console.error('Error loading contacts:', error);
                alert('Failed to load contacts');
            }
        }
    }
}
</script>
@endsection

