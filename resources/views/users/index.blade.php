@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div x-data="usersData()" x-init="loadUsers()" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Users</h1>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            <template x-for="user in users" :key="user.id">
                <li class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div>
                                <div class="text-sm font-medium text-gray-900" x-text="user.name"></div>
                                <div class="text-sm text-gray-500" x-text="user.email"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                  :class="{
                                      'bg-purple-100 text-purple-800': user.role === 'admin',
                                      'bg-blue-100 text-blue-800': user.role === 'lawyer',
                                      'bg-gray-100 text-gray-800': user.role === 'staff'
                                  }"
                                  x-text="user.role"></span>
                            <a :href="`/users/${user.id}`" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                        </div>
                    </div>
                </li>
            </template>
        </ul>
    </div>
</div>

<script>
function usersData() {
    return {
        users: [],
        async loadUsers() {
            try {
                const response = await API.getUsers();
                this.users = response.data.data || [];
            } catch (error) {
                console.error('Error loading users:', error);
            }
        }
    }
}
</script>
@endsection

