// API Helper for Law Firm Management System
const API = {
    baseURL: '/api',
    token: localStorage.getItem('auth_token') || null,

    setToken(token) {
        this.token = token;
        localStorage.setItem('auth_token', token);
    },

    clearToken() {
        this.token = null;
        localStorage.removeItem('auth_token');
    },

    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        const config = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            ...options,
        };

        if (this.token) {
            config.headers['Authorization'] = `Bearer ${this.token}`;
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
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

