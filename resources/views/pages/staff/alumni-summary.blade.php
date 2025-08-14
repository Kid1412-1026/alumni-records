<x-layouts.app :title="__('Alumni Summary')">

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-medium text-gray-700 dark:text-gray-200 mb-4">
            Alumni Summary
        </h2>

        {{-- Filters --}}
        <div class="flex flex-wrap gap-4 mb-4">
            <select id="degree"
                class="border p-2 rounded bg-white text-gray-800 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                <option value="">All Degrees</option>
                @foreach ($degrees as $degree)
                    <option value="{{ $degree }}">{{ $degree }}</option>
                @endforeach
            </select>

            <select id="year"
                class="border p-2 rounded bg-white text-gray-800 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                <option value="">Recent 5 Years</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>

            <select id="location"
                class="border p-2 rounded bg-white text-gray-800 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                <option value="">All Location</option>
                @foreach ($locations as $location)
                    <option value="{{ $location }}">{{ $location }}</option>
                @endforeach
            </select>

            <select id="salary"
                class="border p-2 rounded bg-white text-gray-800 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                <option value="">All Salary Range</option>
                <option value="0-999">RM 0 - 999</option>
                <option value="1000-1999">RM 1000 - 1999</option>
                <option value="2000-2999">RM 2000 - 2999</option>
                <option value="3000-3999">RM 3000 - 3999</option>
                <option value="4000-4999">RM 4000 - 4999</option>
                <option value="5000-above">RM 5000 and above</option>
            </select>
        </div>

        {{-- Chart --}}
        <canvas id="alumniSummary" height="100" style="display:none;"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Declare globally to avoid redeclaration
        window.alumniChartInstance = window.alumniChartInstance || null;
        window.isInitializingChart = window.isInitializingChart || false;

        function initializeAlumniCharts() {
            const canvas = document.getElementById('alumniSummary');
            if (!canvas || window.isInitializingChart) return;

            window.isInitializingChart = true;

            // Destroy all existing charts on this canvas
            try {
                // Get all chart instances and destroy any using this canvas
                Object.values(Chart.instances).forEach(chart => {
                    if (chart.canvas === canvas) {
                        chart.destroy();
                    }
                });

                if (window.alumniChartInstance) {
                    window.alumniChartInstance.destroy();
                    window.alumniChartInstance = null;
                }
            } catch (error) {
                console.log('Chart cleanup error:', error);
            }

            const filters = {
                degree: document.getElementById('degree')?.value || '',
                year: document.getElementById('year')?.value || '',
                location: document.getElementById('location')?.value || '',
                salary: document.getElementById('salary')?.value || ''
            };

            fetch(`/staff/alumni/chart-data?${new URLSearchParams(filters)}`)
                .then(res => res.json())
                .then(data => {
                    if (!data.length) {
                        canvas.style.display = 'none';
                        window.isInitializingChart = false; // Reset flag
                        return;
                    } else {
                        canvas.style.display = 'block';
                    }

                    const intakeYears = [...new Set(data.map(d => d.intake_year))].sort();
                    const degrees = [...new Set(data.map(d => d.degree))].sort();
                    const locations = [...new Set(data.map(d => d.company_location))].sort();
                    const salaryRanges = [...new Set(data.map(d => d.salary))].sort();

                    const colorPalette = [
                        '#3b82f6', '#ef4444', '#facc15', '#10b981', '#8b5cf6',
                        '#f97316', '#22d3ee', '#e11d48', '#14b8a6', '#f43f5e'
                    ];

                    // Build datasets
                    const datasets = [];

                    // Helper to filter data based on selected fields
                    function filterData(d, filters) {
                        return (!filters.degree || d.degree === filters.degree) &&
                               (!filters.location || d.company_location === filters.location) &&
                               (!filters.salary || d.salary === filters.salary) &&
                               (!filters.year || d.intake_year === filters.year);
                    }

                    // Determine which grouping to use based on filters
                    const groupByField = !filters.degree ? 'degree'
                                       : !filters.location ? 'company_location'
                                       : !filters.salary ? 'salary'
                                       : 'combined';

                    const groups = groupByField === 'combined'
                        ? [`${filters.location} - ${filters.salary}`]
                        : [...new Set(data.map(d => d[groupByField]))];

                    groups.forEach((group, idx) => {
                        const points = intakeYears.map(year => {
                            const match = data
                                .filter(d => filterData(d, filters) &&
                                             (groupByField === 'combined'
                                              ? true
                                              : d[groupByField] === group) &&
                                             d.intake_year === year)
                                .reduce((sum, d) => sum + d.count, 0);
                            return match;
                        });
                        if (!points.every(v => v === 0)) {
                            datasets.push({
                                label: group,
                                data: points,
                                backgroundColor: colorPalette[idx % colorPalette.length],
                                stack: groupByField
                            });
                        }
                    });

                    // Build dynamic chart title
                    const selectedFilters = [];
                    if (filters.degree) selectedFilters.push(`Degree: ${filters.degree}`);
                    if (filters.year) selectedFilters.push(`Year: ${filters.year}`);
                    if (filters.location) selectedFilters.push(`Location: ${filters.location}`);
                    if (filters.salary) selectedFilters.push(`Salary: RM ${filters.salary}`);
                    const chartTitle = selectedFilters.length
                        ? `Alumni by ${selectedFilters.join(' and ')}`
                        : 'Alumni Summary';

                    // Initialize Chart
                    window.alumniChartInstance = new Chart(canvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: intakeYears,
                            datasets
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: chartTitle,
                                    font: { size: 18 },
                                    color: '#ffffff'
                                },
                                legend: {
                                    position: 'bottom',
                                    labels: { color: '#ffffff', boxWidth: 20, font: { size: 14 } }
                                }
                            },
                            scales: {
                                x: {
                                    stacked: true,
                                    title: { display: true, text: 'Intake Year', color: '#ffffff' },
                                    ticks: { color: '#ffffff' }
                                },
                                y: {
                                    stacked: true,
                                    beginAtZero: true,
                                    title: { display: true, text: 'Number of Alumni', color: '#ffffff' },
                                    ticks: {
                                        color: '#ffffff',
                                        precision: 0, // integers only
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });

                    window.isInitializingChart = false;
                })
                .catch(error => {
                    console.error('Error loading chart data:', error);
                    window.isInitializingChart = false;
                });
        }

        // Attach filter listeners safely
        function attachFilters() {
            document.querySelectorAll('#degree, #year, #location, #salary').forEach(el => {
                el.removeEventListener('change', initializeAlumniCharts);
                el.addEventListener('change', initializeAlumniCharts);
            });
        }

        // Initialize charts
        document.addEventListener("DOMContentLoaded", () => {
            initializeAlumniCharts();
            attachFilters();
        });
        document.addEventListener("livewire:navigated", () => {
            initializeAlumniCharts();
            attachFilters();
        });
    </script>

</x-layouts.app>










