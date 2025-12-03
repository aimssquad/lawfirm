@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div x-data="settingsData()" x-init="loadSettings()" class="px-4 py-5 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Settings</h1>

    <div class="bg-white shadow rounded-lg">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button @click="activeTab = 'firm'" 
                        :class="activeTab === 'firm' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm">
                    Firm Information
                </button>
                <button @click="activeTab = 'mail'" 
                        :class="activeTab === 'mail' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm">
                    Mail Settings
                </button>
                <button @click="activeTab = 'appearance'" 
                        :class="activeTab === 'appearance' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm">
                    Appearance
                </button>
            </nav>
        </div>

        <div class="p-6">
            <!-- Firm Information Tab -->
            <div x-show="activeTab === 'firm'" class="space-y-6">
                <h2 class="text-lg font-medium mb-4">Firm Information</h2>
                
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Firm Name *</label>
                        <input type="text" x-model="settings.firm_name" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Firm Email</label>
                        <input type="email" x-model="settings.firm_email" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Firm Phone</label>
                        <input type="text" x-model="settings.firm_phone" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Firm Website</label>
                        <input type="text" x-model="settings.firm_website" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Firm Address</label>
                        <textarea x-model="settings.firm_address" rows="3" 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tax ID</label>
                        <input type="text" x-model="settings.firm_tax_id" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Firm Logo</label>
                        <input type="file" @change="handleLogoUpload" accept="image/*" 
                               class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <div x-show="settings.firm_logo" class="mt-2">
                            <img :src="logoUrl" alt="Logo" class="h-20 w-auto">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mail Settings Tab -->
            <div x-show="activeTab === 'mail'" class="space-y-6">
                <h2 class="text-lg font-medium mb-4">Mail Settings</h2>
                
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">From Name *</label>
                        <input type="text" x-model="settings.mail_from_name" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">From Email *</label>
                        <input type="email" x-model="settings.mail_from_email" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Email Signature</label>
                        <textarea x-model="settings.mail_signature" rows="4" 
                                  placeholder="Best Regards,&#10;Law Firm Management Team"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        <p class="mt-1 text-sm text-gray-500">Use \n for line breaks</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Bill Email Subject Template</label>
                        <input type="text" x-model="settings.bill_email_subject" 
                               placeholder="Invoice #{bill_number} from {firm_name}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <p class="mt-1 text-sm text-gray-500">Available variables: {bill_number}, {firm_name}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Task Reminder Subject</label>
                        <input type="text" x-model="settings.task_reminder_subject" 
                               placeholder="Task Reminder: {task_title}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <p class="mt-1 text-sm text-gray-500">Available variables: {task_title}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Event Reminder Subject</label>
                        <input type="text" x-model="settings.event_reminder_subject" 
                               placeholder="Event Reminder: {event_title}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <p class="mt-1 text-sm text-gray-500">Available variables: {event_title}</p>
                    </div>
                </div>
            </div>

            <!-- Appearance Tab -->
            <div x-show="activeTab === 'appearance'" class="space-y-6">
                <h2 class="text-lg font-medium mb-4">Appearance</h2>
                
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Primary Color</label>
                        <input type="color" x-model="settings.primary_color" 
                               class="mt-1 block w-full h-10 rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Secondary Color</label>
                        <input type="color" x-model="settings.secondary_color" 
                               class="mt-1 block w-full h-10 rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <div x-show="success" class="mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" x-text="success"></div>
            <div x-show="error" class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" x-text="error"></div>

            <!-- Save Button -->
            <div class="mt-6">
                <button @click="saveSettings()" :disabled="loading" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded disabled:opacity-50">
                    <span x-show="!loading">Save Settings</span>
                    <span x-show="loading">Saving...</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function settingsData() {
    return {
        activeTab: 'firm',
        settings: {},
        success: '',
        error: '',
        loading: false,
        async loadSettings() {
            try {
                const response = await API.request('/settings');
                const settingsArray = response.data || [];
                // Convert array to object with key-value pairs
                this.settings = {};
                settingsArray.forEach(setting => {
                    this.settings[setting.key] = setting.value;
                });
            } catch (error) {
                console.error('Error loading settings:', error);
                this.error = 'Failed to load settings';
            }
        },
        get logoUrl() {
            if (this.settings.firm_logo) {
                return '/storage/' + this.settings.firm_logo;
            }
            return null;
        },
        async handleLogoUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.loading = true;
                this.error = '';
                this.success = '';
                
                try {
                    const formData = new FormData();
                    formData.append('value', file);
                    
                    const response = await fetch('/api/settings/firm_logo', {
                        method: 'PUT',
                        headers: {
                            'Authorization': 'Bearer ' + API.token,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        this.settings.firm_logo = data.data.value;
                        this.success = 'Logo uploaded successfully';
                        setTimeout(() => this.success = '', 3000);
                    } else {
                        this.error = data.message || 'Failed to upload logo';
                    }
                } catch (error) {
                    this.error = 'Failed to upload logo';
                } finally {
                    this.loading = false;
                }
            }
        },
        async saveSettings() {
            this.error = '';
            this.success = '';
            this.loading = true;
            
            try {
                const settingsToUpdate = {};
                Object.keys(this.settings).forEach(key => {
                    if (key !== 'firm_logo') { // Logo is handled separately
                        settingsToUpdate[key] = this.settings[key];
                    }
                });

                await API.request('/settings/bulk', {
                    method: 'POST',
                    body: JSON.stringify({ settings: settingsToUpdate })
                });
                
                this.success = 'Settings saved successfully';
                setTimeout(() => this.success = '', 3000);
            } catch (error) {
                this.error = error.message || 'Failed to save settings';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endsection

