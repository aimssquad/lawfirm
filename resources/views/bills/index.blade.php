@extends('layouts.app')

@section('title', 'Bills')

@section('content')
<div x-data="billsData()" x-init="loadBills()" class="px-4 py-5 sm:p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Bills</h1>
        <a href="/bills/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Create Bill</a>
    </div>

    <div class="mb-4 flex gap-4">
        <select x-model="filter" @change="loadBills()" class="rounded-md border-gray-300 shadow-sm">
            <option value="">All Bills</option>
            <option value="draft">Draft</option>
            <option value="unpaid">Unpaid</option>
            <option value="overdue">Overdue</option>
            <option value="paid">Paid</option>
        </select>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            <template x-for="bill in bills" :key="bill.id">
                <li>
                    <a :href="`/bills/${bill.id}`" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-gray-900" x-text="bill.bill_number"></div>
                                    <div class="text-sm text-gray-500" x-text="bill.client?.name"></div>
                                    <div class="text-xs text-gray-400 mt-1" x-text="bill.matter?.title"></div>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                          :class="{
                                              'bg-gray-100 text-gray-800': bill.status === 'draft',
                                              'bg-yellow-100 text-yellow-800': bill.status === 'unpaid',
                                              'bg-red-100 text-red-800': bill.status === 'overdue',
                                              'bg-green-100 text-green-800': bill.status === 'paid'
                                          }"
                                          x-text="bill.status"></span>
                                    <div class="text-sm font-medium mt-1" x-text="'$' + parseFloat(bill.total_amount).toFixed(2)"></div>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            </template>
        </ul>
    </div>
</div>

<script>
function billsData() {
    return {
        bills: [],
        filter: '',
        async loadBills() {
            try {
                const params = {};
                if (this.filter) params.filter = this.filter;
                const response = await API.getBills(params);
                this.bills = response.data.data || [];
            } catch (error) {
                console.error('Error loading bills:', error);
            }
        }
    }
}
</script>
@endsection

