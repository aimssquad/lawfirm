@extends('layouts.app')

@section('title', 'Calendar')

@section('content')
<div x-data="calendarData()" x-init="loadEvents()" class="px-4 py-5 sm:p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Calendar</h1>
        <button @click="showCreateModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Create Event</button>
    </div>

    <div class="mb-4 flex gap-4">
        <select x-model="view" @change="loadEvents()" class="rounded-md border-gray-300 shadow-sm">
            <option value="month">Month</option>
            <option value="week">Week</option>
            <option value="day">Day</option>
        </select>
        <input type="date" x-model="selectedDate" @change="loadEvents()" class="rounded-md border-gray-300 shadow-sm">
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="space-y-4">
            <template x-for="event in events" :key="event.id">
                <div class="border-l-4 border-blue-500 pl-4 py-2">
                    <div class="text-sm font-medium text-gray-900" x-text="event.title"></div>
                    <div class="text-xs text-gray-500" x-text="new Date(event.start_date).toLocaleString()"></div>
                    <div class="text-xs text-gray-400" x-text="event.matter?.title || 'No matter'"></div>
                </div>
            </template>
            <div x-show="events.length === 0" class="text-gray-500 text-center py-8">No events found</div>
        </div>
    </div>

    <!-- Create Event Modal -->
    <div x-show="showCreateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click.away="showCreateModal = false">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg font-bold mb-4">Create Event</h3>
            <form @submit.prevent="handleCreateEvent">
                <div class="space-y-4">
                    <input type="text" x-model="eventForm.title" placeholder="Title" required class="w-full rounded-md border-gray-300">
                    <input type="datetime-local" x-model="eventForm.start_date" required class="w-full rounded-md border-gray-300">
                    <input type="datetime-local" x-model="eventForm.end_date" required class="w-full rounded-md border-gray-300">
                    <textarea x-model="eventForm.description" placeholder="Description" class="w-full rounded-md border-gray-300"></textarea>
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create</button>
                    <button type="button" @click="showCreateModal = false" class="bg-gray-300 px-4 py-2 rounded">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function calendarData() {
    return {
        events: [],
        view: 'month',
        selectedDate: new Date().toISOString().split('T')[0],
        showCreateModal: false,
        eventForm: {
            title: '',
            start_date: '',
            end_date: '',
            description: ''
        },
        async loadEvents() {
            try {
                const params = { view: this.view, date: this.selectedDate };
                const response = await API.getEvents(params);
                this.events = response.data || [];
            } catch (error) {
                console.error('Error loading events:', error);
            }
        },
        async handleCreateEvent() {
            try {
                await API.createEvent(this.eventForm);
                this.showCreateModal = false;
                this.eventForm = { title: '', start_date: '', end_date: '', description: '' };
                this.loadEvents();
            } catch (error) {
                alert('Failed to create event');
            }
        }
    }
}
</script>
@endsection

