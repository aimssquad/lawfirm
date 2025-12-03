@extends('layouts.app')

@section('title', 'Bill Details')

@section('content')
<div x-data="billData()" x-init="loadBill({{ $id }})" class="px-4 py-5 sm:p-6">
    <div x-show="bill">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900" x-text="bill?.bill_number"></h1>
            <div class="flex gap-2">
                <button x-show="bill?.status === 'draft'" @click="approveBill()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Approve</button>
                <button x-show="bill?.status !== 'draft'" @click="sendBill()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Send</button>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Client</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="bill?.client?.name"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Matter</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="bill?.matter?.title"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                              :class="{
                                  'bg-gray-100 text-gray-800': bill?.status === 'draft',
                                  'bg-yellow-100 text-yellow-800': bill?.status === 'unpaid',
                                  'bg-red-100 text-red-800': bill?.status === 'overdue',
                                  'bg-green-100 text-green-800': bill?.status === 'paid'
                              }"
                              x-text="bill?.status"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Amount</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900" x-text="'$' + parseFloat(bill?.total_amount || 0).toFixed(2)"></dd>
                </div>
            </dl>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-medium mb-4">Bill Items</h2>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <template x-for="item in bill?.items || []" :key="item.id">
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900" x-text="item.description"></td>
                            <td class="px-6 py-4 text-sm text-gray-900" x-text="item.quantity"></td>
                            <td class="px-6 py-4 text-sm text-gray-900" x-text="'$' + parseFloat(item.rate).toFixed(2)"></td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900" x-text="'$' + parseFloat(item.amount).toFixed(2)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function billData() {
    return {
        bill: null,
        async loadBill(id) {
            try {
                const response = await API.request(`/bills/${id}`);
                this.bill = response.data;
            } catch (error) {
                console.error('Error loading bill:', error);
            }
        },
        async approveBill() {
            try {
                await API.request(`/bills/${this.bill.id}/approve`, {method: 'POST'});
                this.loadBill(this.bill.id);
            } catch (error) {
                alert('Failed to approve bill');
            }
        },
        async sendBill() {
            try {
                await API.request(`/bills/${this.bill.id}/send`, {method: 'POST'});
                alert('Bill sent successfully');
            } catch (error) {
                alert('Failed to send bill');
            }
        }
    }
}
</script>
@endsection

