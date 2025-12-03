@extends('layouts.app')

@section('title', 'Create Bill')

@section('content')
<div x-data="billForm()" x-init="loadMatters(); loadClients()" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Bill</h1>
    
    <form @submit.prevent="handleSubmit" class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Matter *</label>
                <select x-model="form.matter_id" @change="loadMatterActivities()" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Select Matter</option>
                    <template x-for="matter in matters" :key="matter.id">
                        <option :value="matter.id" x-text="matter.title"></option>
                    </template>
                </select>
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
                <label class="block text-sm font-medium text-gray-700">Issue Date *</label>
                <input type="date" x-model="form.issue_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Due Date *</label>
                <input type="date" x-model="form.due_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-medium mb-4">Bill Items</h3>
            <div class="space-y-4">
                <template x-for="(item, index) in form.items" :key="index">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-5 border p-4 rounded">
                        <div class="sm:col-span-2">
                            <input type="text" x-model="item.description" placeholder="Description" required class="w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <input type="number" step="0.01" x-model="item.quantity" placeholder="Qty" required @input="calculateItemAmount(index)" class="w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <input type="number" step="0.01" x-model="item.rate" placeholder="Rate" required @input="calculateItemAmount(index)" class="w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium" x-text="'$' + (item.amount || 0).toFixed(2)"></span>
                            <button type="button" @click="form.items.splice(index, 1)" class="text-red-600">×</button>
                        </div>
                    </div>
                </template>
                <button type="button" @click="form.items.push({description: '', quantity: 1, rate: 0, amount: 0})" class="text-blue-600">+ Add Item</button>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea x-model="form.notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
        </div>

        <div x-show="error" class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" x-text="error"></div>

        <div class="flex gap-4">
            <button type="submit" :disabled="loading" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Create Bill</button>
            <a href="/bills" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>

<script>
function billForm() {
    return {
        form: {
            matter_id: '',
            client_id: '',
            issue_date: new Date().toISOString().split('T')[0],
            due_date: new Date(Date.now() + 30*24*60*60*1000).toISOString().split('T')[0],
            notes: '',
            items: [{description: '', quantity: 1, rate: 0, amount: 0}]
        },
        matters: [],
        clients: [],
        activities: [],
        error: '',
        loading: false,
        async loadMatters() {
            try {
                const response = await API.getMatters();
                this.matters = response.data.data || [];
            } catch (error) {
                console.error('Error loading matters:', error);
            }
        },
        async loadClients() {
            try {
                const response = await API.getContacts();
                this.clients = response.data.data || [];
            } catch (error) {
                console.error('Error loading clients:', error);
            }
        },
        async loadMatterActivities() {
            if (!this.form.matter_id) return;
            try {
                const response = await API.getActivities({matter_id: this.form.matter_id});
                this.activities = response.data.data || [];
            } catch (error) {
                console.error('Error loading activities:', error);
            }
        },
        calculateItemAmount(index) {
            const item = this.form.items[index];
            item.amount = (parseFloat(item.quantity) || 0) * (parseFloat(item.rate) || 0);
        },
        async handleSubmit() {
            this.error = '';
            this.loading = true;
            try {
                await API.createBill(this.form);
                window.location.href = '/bills';
            } catch (error) {
                this.error = error.message || 'Failed to create bill';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

