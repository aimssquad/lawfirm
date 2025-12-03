<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Law Firm Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" x-data="registerForm()">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Register New User
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Admin only - Create a new user account
                </p>
            </div>
            <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input id="name" name="name" type="text" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               x-model="form.name">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               x-model="form.email">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               x-model="form.password">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               x-model="form.password_confirmation">
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                        <select id="role" name="role" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                x-model="form.role">
                            <option value="admin">Admin</option>
                            <option value="lawyer">Lawyer</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input id="phone" name="phone" type="text" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               x-model="form.phone">
                    </div>
                </div>

                <div x-show="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <span x-text="error"></span>
                </div>

                <div x-show="success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <span x-text="success"></span>
                </div>

                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            :disabled="loading">
                        <span x-show="!loading">Register</span>
                        <span x-show="loading">Registering...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function registerForm() {
            return {
                form: {
                    name: '',
                    email: '',
                    password: '',
                    password_confirmation: '',
                    role: 'staff',
                    phone: ''
                },
                error: '',
                success: '',
                loading: false,
                async handleRegister() {
                    this.error = '';
                    this.success = '';
                    this.loading = true;
                    try {
                        await API.request('/auth/register', {
                            method: 'POST',
                            body: JSON.stringify(this.form)
                        });
                        this.success = 'User registered successfully!';
                        this.form = {
                            name: '',
                            email: '',
                            password: '',
                            password_confirmation: '',
                            role: 'staff',
                            phone: ''
                        };
                    } catch (error) {
                        this.error = error.message || 'Registration failed';
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>

