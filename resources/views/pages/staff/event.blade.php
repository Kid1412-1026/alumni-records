<x-layouts.app :title="__('Event')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="max-w-6xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Events</h1>

        @if (session('alert'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    showAlert(
                        '{{ session('alert.type') }}',
                        '{{ session('alert.title') }}',
                        '{{ session('alert.message') }}'
                    );
                });
            </script>
        @endif

        <!-- Alpine.js Add Event Form Toggle -->
        <div x-data="{ open: false }" class="mb-6">
            <button @click="open = !open" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                <span x-show="!open">➕ Add Event</span>
                <span x-show="open">✖ Close Form</span>
            </button>

            <button onclick="sendEmail()" id="sendEmailBtn"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                📧 Send Email
            </button>

            <form x-show="open" x-transition method="POST" enctype="multipart/form-data"
                action="{{ route('staff.event.store') }}"
                class="mt-4 space-y-4 bg-white dark:bg-gray-900 p-6 rounded-lg shadow border dark:border-gray-700">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                    <input type="text" name="title"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white">
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date</label>
                        <input type="date" name="event_date"
                            class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Start Time</label>
                        <input type="time" name="start_time"
                            class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">End Time</label>
                        <input type="time" name="end_time"
                            class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Location</label>
                    <input type="text" name="location"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                    <textarea name="description" rows="3" class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Poster</label>
                    <input type="file" name="poster" accept="image/*"
                        class="w-full mt-1 p-2 border rounded dark:bg-gray-800 dark:text-white">
                </div>

                <div>
                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                        Submit Event
                    </button>
                </div>
            </form>
        </div>

        <!-- Display Events -->
        <div x-data="{ tab: 'upcoming', editModal: null }" class="space-y-6">

            <!-- Tab Buttons -->
            <div class="flex space-x-4 border-b dark:border-gray-600">
                <button @click="tab = 'upcoming'"
                    :class="tab === 'upcoming' ? 'border-b-2 border-blue-600 font-semibold text-blue-600' : ''"
                    class="px-4 py-2 focus:outline-none">Upcoming Events</button>
                <button @click="tab = 'archived'"
                    :class="tab === 'archived' ? 'border-b-2 border-blue-600 font-semibold text-blue-600' : ''"
                    class="px-4 py-2 focus:outline-none">Archived Events</button>
            </div>

            <!-- Upcoming Events Tab -->
            <div x-show="tab === 'upcoming'" x-transition x-cloak>
                @if ($events->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">No upcoming events found.</p>
                @else
                    <div class="space-y-4">
                        @foreach ($events as $event)
                            <div class="p-4 border rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800 relative">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                                            {{ $event->title }}</h2>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $event->event_date }} –
                                            {{ $event->location }}</p>
                                        <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $event->description }}</p>
                                        <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $event->start_time }} -
                                            {{ $event->end_time }}</p>
                                        @if ($event->poster)
                                            <div class="mt-4 flex justify-center">
                                                <img src="{{ asset('storage/' . $event->poster) }}" alt="Event Poster"
                                                    class="w-[600px] h-[600px] object-cover rounded-md">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="space-x-2">
                                        <!-- Edit button -->
                                        <button @click="editModal = {{ $event->id }}"
                                            class="text-blue-600 hover:underline">Edit</button>

                                        <!-- Delete form -->
                                        <form id="delete-form-{{ $event->id }}"
                                            action="{{ route('staff.events.destroy', $event->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('delete-form-{{ $event->id }}')"
                                                class="text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Edit Modal -->
                                <div x-show="editModal === {{ $event->id }}" x-cloak
                                    class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
                                    <div @click.away="editModal = null"
                                        class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-lg space-y-4">
                                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">Edit Event</h3>
                                        <form action="{{ route('staff.events.update', $event->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="space-y-2">
                                                <label class="block text-sm">Title</label>
                                                <input type="text" name="title" value="{{ $event->title }}"
                                                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white"
                                                    required>

                                                <label class="block text-sm">Description</label>
                                                <textarea name="description" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white" required>{{ $event->description }}</textarea>

                                                <label class="block text-sm">Location</label>
                                                <input type="text" name="location" value="{{ $event->location }}"
                                                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white"
                                                    required>

                                                <label class="block text-sm">Date</label>
                                                <input type="date" name="event_date"
                                                    value="{{ $event->event_date }}"
                                                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white"
                                                    required>

                                                <div class="flex gap-2">
                                                    <div class="flex-1">
                                                        <label class="block text-sm">Start Time</label>
                                                        <input type="time" name="start_time"
                                                            value="{{ $event->start_time }}"
                                                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white"
                                                            required>
                                                    </div>

                                                    <div class="flex-1">
                                                        <label class="block text-sm">End Time</label>
                                                        <input type="time" name="end_time"
                                                            value="{{ $event->end_time }}"
                                                            class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>

                                            <label class="block text-sm">Poster</label>
                                            <input type="file" name="poster"
                                                class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">

                                            @if ($event->poster)
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-600 dark:text-gray-400">Current Poster:
                                                    </p>
                                                    <img src="{{ asset('storage/' . $event->poster) }}"
                                                        alt="Event Poster" class="w-32 mt-1">
                                                </div>
                                            @endif

                                            <div class="mt-4 flex justify-end space-x-2">
                                                <button type="button" @click="editModal = null"
                                                    class="px-4 py-2 rounded bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white">Cancel</button>
                                                <button type="submit"
                                                    class="px-4 py-2 rounded bg-blue-600 text-white">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Archived Events Tab -->
            <div x-show="tab === 'archived'" x-transition x-cloak>
                @if ($archivedEvents->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">No archived events found.</p>
                @else
                    <div class="space-y-4">
                        @foreach ($archivedEvents as $event)
                            <div
                                class="p-4 border rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800 relative">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                                            {{ $event->title }}</h2>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $event->event_date }} –
                                            {{ $event->location }}</p>
                                        <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $event->description }}</p>
                                        <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $event->start_time }} -
                                            {{ $event->end_time }}</p>

                                        @if ($event->poster)
                                            <div class="mt-4 flex justify-center">
                                                <img src="{{ asset('storage/' . $event->poster) }}"
                                                    alt="Event Poster"
                                                    class="w-[600px] h-[600px] object-cover rounded-md">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="space-x-2">
                                        <!-- Delete form -->
                                        <form id="delete-form-{{ $event->id }}"
                                            action="{{ route('staff.events.destroy', $event->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('delete-form-{{ $event->id }}')"
                                                class="text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
</x-layouts.app>
