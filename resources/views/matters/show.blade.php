@extends('layouts.app')

@section('title', 'Matter Details')

@section('content')
<div x-data="matterData()" x-init="loadMatter({{ $id }})" class="px-4 py-5 sm:p-6">
    <div x-show="matter">
        <h1 class="text-2xl font-bold text-gray-900 mb-6" x-text="matter?.title"></h1>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Matter Number</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="matter?.matter_number"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Client</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="matter?.client?.name"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                              :class="{
                                  'bg-green-100 text-green-800': matter?.status === 'open',
                                  'bg-gray-100 text-gray-800': matter?.status === 'closed',
                                  'bg-yellow-100 text-yellow-800': matter?.status === 'on_hold'
                              }"
                              x-text="matter?.status"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Practice Area</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="matter?.practice_area || 'N/A'"></dd>
                </div>
            </dl>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium mb-4">Tasks</h2>
                <ul class="divide-y divide-gray-200">
                    <template x-for="task in matter?.tasks || []" :key="task.id">
                        <li class="py-2">
                            <div class="text-sm font-medium" x-text="task.title"></div>
                            <div class="text-xs text-gray-500" x-text="task.status"></div>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium mb-4">Bills</h2>
                <ul class="divide-y divide-gray-200">
                    <template x-for="bill in matter?.bills || []" :key="bill.id">
                        <li class="py-2">
                            <a :href="`/bills/${bill.id}`" class="text-sm font-medium text-blue-600" x-text="bill.bill_number"></a>
                            <div class="text-xs text-gray-500" x-text="bill.status"></div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function matterData() {
    return {
        matter: null,
        async loadMatter(id) {
            try {
                const response = await API.getMatter(id);
                this.matter = response.data;
            } catch (error) {
                console.error('Error loading matter:', error);
            }
        }
    }
}
</script>
@endsection

