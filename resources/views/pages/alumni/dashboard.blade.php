<x-layouts.app :title="__('Dashboard')">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-medium text-gray-700 dark:text-gray-200 mb-4">Contact Staff</h2>

        @if ($staff->count())
            @foreach ($staff as $member)
                <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700 last:border-0">
                    <p class="text-gray-600 dark:text-gray-300">
                        <strong>Name:</strong> {{ $member->name }}
                    </p>
                    <p class="text-gray-600 dark:text-gray-300">
                        <strong>Email:</strong> {{ $member->email }}
                    </p>
                </div>
            @endforeach
        @else
            <p class="text-gray-500 dark:text-gray-400">No staff contacts available.</p>
        @endif
    </div>

    <!-- Upcoming Events in Next 7 Days -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-medium text-gray-700 dark:text-gray-200 mb-4">Upcoming Events in Next 7 Days</h2>

        @if ($upcomingEvents->isEmpty())
            <p class="text-gray-500 dark:text-gray-400">No upcoming events in next 7 days.</p>
        @else
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($upcomingEvents as $event)
                    <li class="py-4" x-data="{ open: false }">
                        <!-- Main Info Always Visible -->
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $event->title }}
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                                    &bull;
                                    {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') }} -
                                    {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') }}
                                </p>
                                <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $event->description }}
                                </p>
                            </div>

                            <!-- Toggle Icon -->
                            <button @click="open = !open"
                                class="ml-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>

                        <!-- Expandable Section -->
                        <div x-show="open" x-transition class="mt-3 text-sm text-gray-700 dark:text-gray-300">
                            @if ($event->location)
                                <p><strong>Location:</strong> {{ $event->location }}</p>
                            @endif

                            @if ($event->poster)
                                <div class="mt-2">
                                    <strong>Poster:</strong><br>
                                    <img src="{{ asset('storage/' . $event->poster) }}" alt="Event Poster"
                                        class="mt-1 max-w-xs rounded-lg shadow">
                                </div>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

</x-layouts.app>
