<x-layouts.app :title="__('Dashboard')">
    <!-- Total Alumni Card -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-medium text-gray-700 dark:text-gray-200">Total Registered Alumni</h2>
                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ $totalAlumni }}</p>
            </div>
            <div class="text-blue-500 dark:text-blue-400">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0
                             4 4 0 018 0zm6 0a4 4 0 01-8 0m8 0a4 4 0 00-8 0" />
                </svg>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Alumni Intake Chart -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h3 class="text-md font-semibold text-gray-700 dark:text-gray-200 mb-4">Alumni Intake (Last 5 Years)</h3>
            <canvas id="alumniChart" height="200"></canvas>
        </div>

        <!-- Alumni Location Chart -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h3 class="text-md font-semibold text-gray-700 dark:text-gray-200 mb-4">Alumni by Location</h3>
            <canvas id="locationChart" height="200"></canvas>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function initializeCharts() {
            // Check if we're on the dashboard page (canvas elements exist)
            const alumniCanvas = document.getElementById('alumniChart');
            const locationCanvas = document.getElementById('locationChart');

            if (!alumniCanvas || !locationCanvas) {
                return; // Exit if not on dashboard page
            }

            // Destroy existing charts if they exist
            if (window.alumniChart && typeof window.alumniChart.destroy === 'function') {
                window.alumniChart.destroy();
            }
            if (window.locationChart && typeof window.locationChart.destroy === 'function') {
                window.locationChart.destroy();
            }

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? '#374151' : '#e5e7eb';
            const textColor = isDark ? '#d1d5db' : '#1f2937';

            // === Alumni Intake Line Chart ===
            window.alumniChart = new Chart(alumniCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($yearlyAlumni->pluck('intake_year')) !!},
                    datasets: [{
                        label: 'Alumni',
                        data: {!! json_encode($yearlyAlumni->pluck('total')) !!},
                        borderColor: isDark ? '#60a5fa' : '#2563eb',
                        backgroundColor: isDark ? '#60a5fa55' : '#2563eb33',
                        tension: 0.4,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: textColor,
                                stepSize: 1,
                                callback: function(value) {
                                    // Show only integers
                                    return Number.isInteger(value) ? value : null;
                                }
                            },
                            grid: {
                                color: gridColor
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        }
                    }
                }
            });

            // === Alumni Location Pie Chart ===
            window.locationChart = new Chart(locationCanvas.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: {!! json_encode(array_keys($locationData)) !!},
                    datasets: [{
                        label: 'Alumni by Location',
                        data: {!! json_encode(array_values($locationData)) !!},
                        backgroundColor: [
                            '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1',
                            '#14b8a6', '#8b5cf6', '#f43f5e', '#22c55e', '#eab308',
                            '#0ea5e9', '#a855f7', '#ec4899', '#34d399', '#f87171',
                            '#4ade80', '#60a5fa', '#c084fc'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: textColor
                            }
                        }
                    }
                }
            });
        }

        // Initialize on DOM ready and on Livewire navigation
        document.addEventListener("DOMContentLoaded", initializeCharts);
        document.addEventListener("livewire:navigated", initializeCharts);
    </script>

</x-layouts.app>
