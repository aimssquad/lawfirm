@extends('layouts.app')

@section('title', 'Matters')

@section('content')
<div x-data="mattersData()" x-init="loadMatters()" class="px-4 py-5 sm:p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Matters</h1>
        <a href="/matters/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Create Matter</a>
    </div>

    <div class="mb-4 flex gap-4">
        <input type="text" x-model="search" @input="loadMatters()" placeholder="Search matters..." 
               class="flex-1 rounded-md border-gray-300 shadow-sm">
        <select x-model="statusFilter" @change="loadMatters()" class="rounded-md border-gray-300 shadow-sm">
            <option value="">All Status</option>
            <option value="open">Open</option>
            <option value="closed">Closed</option>
            <option value="on_hold">On Hold</option>
        </select>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            <template x-for="matter in matters" :key="matter.id">
                <li>
                    <a :href="`/matters/${matter.id}`" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-gray-900" x-text="matter.matter_number"></div>
                                    <div class="text-sm text-gray-500" x-text="matter.title"></div>
                                    <div class="text-xs text-gray-400 mt-1" x-text="matter.client?.name"></div>
                                </div>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                      :class="{
                                          'bg-green-100 text-green-800': matter.status === 'open',
                                          'bg-gray-100 text-gray-800': matter.status === 'closed',
                                          'bg-yellow-100 text-yellow-800': matter.status === 'on_hold'
                                      }"
                                      x-text="matter.status"></span>
                            </div>
                        </div>
                    </a>
                </li>
            </template>
        </ul>
    </div>
</div>

<script>
function mattersData() {
    return {
        matters: [],
        search: '',
        statusFilter: '',
        async loadMatters(page = 1) {
            try {
                const params = { page };
                if (this.search) params.search = this.search;
                if (this.statusFilter) params.status = this.statusFilter;
                const response = await API.getMatters(params);
                this.matters = response.data.data || [];
            } catch (error) {
                console.error('Error loading matters:', error);
            }
        }
    }
}
</script>
@endsection

