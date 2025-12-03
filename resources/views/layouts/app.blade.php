<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Law Firm Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50">
    <div id="app" x-data="{ user: null, loading: true, firmName: '' }" x-init="
        async function init() {
            // Ensure API is initialized and token is loaded
            if (typeof API !== 'undefined' && API.init) {
                API.init();
            }
            
            // Check if we have a token
            const token = localStorage.getItem('auth_token');
            const isLoginPage = window.location.pathname === '/login';
            
            // If no token and not on login page, redirect to login
            if (!token && !isLoginPage) {
                console.log('No token found, redirecting to login');
                window.location.href = '/login';
                return;
            }
            
            // If on login page and have token, redirect to dashboard
            if (token && isLoginPage) {
                console.log('Token found on login page, redirecting to dashboard');
                window.location.href = '/dashboard';
                return;
            }
            
            // If no token on login page, just show the page
            if (!token && isLoginPage) {
                loading = false;
                return;
            }
            
            // Try to load user data
            try {
                console.log('Loading user data...');
                const response = await API.getUser();
                console.log('User data loaded:', response);
                if (response && response.data && response.data.user) {
                    user = response.data.user;
                    // Load firm name from settings
                    try {
                        const settingsResponse = await API.getSettings({group: 'firm'});
                        const firmSetting = settingsResponse.data.find(s => s.key === 'firm_name');
                        if (firmSetting) firmName = firmSetting.value;
                    } catch (e) {
                        console.log('Settings not loaded');
                    }
                } else {
                    throw new Error('Invalid user data');
                }
            } catch (error) {
                console.error('Failed to load user:', error);
                // Clear invalid token
                localStorage.removeItem('auth_token');
                API.clearToken();
                // Redirect to login if not already there
                if (window.location.pathname !== '/login') {
                    window.location.href = '/login';
                }
            } finally {
                loading = false;
            }
        }
        init();
    ">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b" x-show="!loading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="/dashboard" class="text-xl font-bold text-blue-600" x-text="firmName || 'Law Firm'"></a>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <a href="/dashboard" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Dashboard</a>
                            <a href="/contacts" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Contacts</a>
                            <a href="/matters" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Matters</a>
                            <a href="/tasks" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Tasks</a>
                            <a href="/calendar" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Calendar</a>
                            <a href="/activities" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Activities</a>
                            <a href="/bills" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Bills</a>
                            <a href="/settings" x-show="user?.role === 'admin'" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Settings</a>
                        </div>
                    </div>
                    <div class="flex items-center" x-show="user">
                        <span class="text-gray-700 text-sm mr-4" x-text="user?.name"></span>
                        <button @click="API.logout().then(() => window.location.href='/login')" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">Logout</button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8" x-show="!loading">
            @yield('content')
        </main>

        <!-- Loading Spinner -->
        <div x-show="loading" class="flex items-center justify-center min-h-screen">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        </div>
    </div>

    @yield('scripts')
</body>
</html>

