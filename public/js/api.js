// API Helper for Law Firm Management System
const API = {
    baseURL: '/api',
    token: null,
    
    init() {
        // Load token from localStorage on initialization
        this.token = localStorage.getItem('auth_token') || null;
        console.log('API initialized, token loaded:', this.token ? 'Token present' : 'No token');
    },

    setToken(token) {
        this.token = token;
        localStorage.setItem('auth_token', token);
        console.log('Token saved to localStorage:', token ? 'Token saved' : 'No token');
    },

    clearToken() {
        this.token = null;
        localStorage.removeItem('auth_token');
    },

    getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        return metaTag ? metaTag.getAttribute('content') : null;
    },

    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        
        // Ensure token is loaded from localStorage
        if (!this.token) {
            this.token = localStorage.getItem('auth_token') || null;
        }
        
        const config = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            ...options,
        };

        // Add CSRF token if available
        const csrfToken = this.getCsrfToken();
        if (csrfToken) {
            config.headers['X-CSRF-TOKEN'] = csrfToken;
        }

        // Add Authorization header if token exists
        if (this.token) {
            config.headers['Authorization'] = `Bearer ${this.token}`;
            console.log('Adding Authorization header with token');
        } else {
            console.log('No token available for request');
        }

        try {
            console.log('Making API request to:', url, 'with headers:', config.headers);
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
                console.error('API Error Response:', data);
                throw new Error(data.message || 'An error occurred');
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },

    // Auth methods
    async login(email, password) {
        // First, get CSRF cookie from Sanctum
        try {
            await fetch('/sanctum/csrf-cookie', {
                credentials: 'same-origin',
            });
        } catch (e) {
            console.log('CSRF cookie fetch failed, continuing...');
        }

        const data = await this.request('/auth/login', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
        if (data.data.token) {
            this.setToken(data.data.token);
        }
        return data;
    },

    async logout() {
        await this.request('/auth/logout', { method: 'POST' });
        this.clearToken();
    },

    async getUser() {
        return this.request('/auth/user');
    },

    // Contacts
    async getContacts(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/contacts?${query}`);
    },

    async getContact(id) {
        return this.request(`/contacts/${id}`);
    },

    async createContact(data) {
        return this.request('/contacts', {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },

    async updateContact(id, data) {
        return this.request(`/contacts/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    async deleteContact(id) {
        return this.request(`/contacts/${id}`, { method: 'DELETE' });
    },

    // Matters
    async getMatters(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/matters?${query}`);
    },

    async getMatter(id) {
        return this.request(`/matters/${id}`);
    },

    async createMatter(data) {
        return this.request('/matters', {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },

    async updateMatter(id, data) {
        return this.request(`/matters/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    async deleteMatter(id) {
        return this.request(`/matters/${id}`, { method: 'DELETE' });
    },

    // Tasks
    async getTasks(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/tasks?${query}`);
    },

    async getTask(id) {
        return this.request(`/tasks/${id}`);
    },

    async createTask(data) {
        return this.request('/tasks', {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },

    async updateTask(id, data) {
        return this.request(`/tasks/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    // Calendar
    async getEvents(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/calendar/events?${query}`);
    },

    async createEvent(data) {
        return this.request('/calendar/events', {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },

    // Activities
    async getActivities(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/activities?${query}`);
    },

    async getActivity(id) {
        return this.request(`/activities/${id}`);
    },

    async createActivity(data) {
        return this.request('/activities', {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },

    // Bills
    async getBills(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/bills?${query}`);
    },

    async createBill(data) {
        return this.request('/bills', {
            method: 'POST',
            body: JSON.stringify(data),
        });
    },

    // Dashboard
    async getDashboard() {
        return this.request('/dashboard');
    },

    // Additional helper methods
    async updateTask(id, data) {
        return this.request(`/tasks/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    async deleteTask(id) {
        return this.request(`/tasks/${id}`, { method: 'DELETE' });
    },

    async updateEvent(id, data) {
        return this.request(`/calendar/events/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    async deleteEvent(id) {
        return this.request(`/calendar/events/${id}`, { method: 'DELETE' });
    },

    async updateActivity(id, data) {
        return this.request(`/activities/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    async deleteActivity(id) {
        return this.request(`/activities/${id}`, { method: 'DELETE' });
    },

    async updateBill(id, data) {
        return this.request(`/bills/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    async getBill(id) {
        return this.request(`/bills/${id}`);
    },

    // Users
    async getUsers(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/users?${query}`);
    },

    async getUser(id) {
        return this.request(`/users/${id}`);
    },

    // Settings
    async getSettings(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request(`/settings?${query}`);
    },

    async getSettingsByGroup(group) {
        return this.request(`/settings/group/${group}`);
    },

    async updateSetting(key, value) {
        return this.request(`/settings/${key}`, {
            method: 'PUT',
            body: JSON.stringify({ value }),
        });
    },

    async updateSettingsBulk(settings) {
        return this.request('/settings/bulk', {
            method: 'POST',
            body: JSON.stringify({ settings }),
        });
    },
};

// Initialize API on load - ensure token is loaded from localStorage
if (typeof API !== 'undefined' && API.init) {
    API.init();
}

