@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div x-data="userData()" x-init="loadUser({{ $id }})" class="px-4 py-5 sm:p-6">
    <div x-show="user">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900" x-text="user?.name"></h1>
            <a href="/users" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Back</a>
        </div>
        
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="user?.email"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Role</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                              :class="{
                                  'bg-purple-100 text-purple-800': user?.role === 'admin',
                                  'bg-blue-100 text-blue-800': user?.role === 'lawyer',
                                  'bg-gray-100 text-gray-800': user?.role === 'staff'
                              }"
                              x-text="user?.role"></span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="user?.phone || 'N/A'"></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created At</dt>
                    <dd class="mt-1 text-sm text-gray-900" x-text="user?.created_at ? new Date(user.created_at).toLocaleDateString() : ''"></dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<script>
function userData() {
    return {
        user: null,
        async loadUser(id) {
            try {
                const response = await API.getUser(id);
                this.user = response.data;
            } catch (error) {
                console.error('Error loading user:', error);
            }
        }
    }
}
</script>
@endsection

