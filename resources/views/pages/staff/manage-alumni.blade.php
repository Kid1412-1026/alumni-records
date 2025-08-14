<x-layouts.app :title="__('Manage Alumni')">
    <!-- Total Alumni Card -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-medium text-gray-700 dark:text-gray-200">Total Registered Alumni</h2>
                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                    {{ $alumni->count() }}
                </p>
            </div>
            <div class="text-blue-500 dark:text-blue-400">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0
                             4 4 0 018 0zm6 0a4 4 0 01-8 0m8 0a4 4 0 00-8 0" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <form method="GET" action="{{ route('staff.manage-alumni') }}"
            class="grid grid-cols-1 md:grid-cols-[repeat(4,_1fr)_auto_auto] gap-4 items-end">

            <!-- Degree -->
            <div>
                <label for="degree" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Degree</label>
                <select name="degree" id="degree"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">-- All --</option>
                    @foreach ($degrees as $degree)
                        <option value="{{ $degree }}" {{ request('degree') == $degree ? 'selected' : '' }}>
                            {{ $degree }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Company Location -->
            <div>
                <label for="company_location" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Company
                    Location</label>
                <select name="company_location" id="company_location"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">-- All --</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location }}"
                            {{ request('company_location') == $location ? 'selected' : '' }}>
                            {{ $location }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Salary Range -->
            <div>
                <label for="salary_range" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Salary
                    Range</label>
                <select name="salary_range" id="salary_range"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">-- All --</option>
                    <option value="0-999" {{ request('salary_range') == '0-999' ? 'selected' : '' }}>RM 0 - 999
                    </option>
                    <option value="1000-1999" {{ request('salary_range') == '1000-1999' ? 'selected' : '' }}>RM 1000 -
                        1999</option>
                    <option value="2000-2999" {{ request('salary_range') == '2000-2999' ? 'selected' : '' }}>RM 2000 -
                        2999</option>
                    <option value="3000-3999" {{ request('salary_range') == '3000-3999' ? 'selected' : '' }}>RM 3000 -
                        3999</option>
                    <option value="4000-4999" {{ request('salary_range') == '4000-4999' ? 'selected' : '' }}>RM 4000 -
                        4999</option>
                    <option value="5000-above" {{ request('salary_range') == '5000-above' ? 'selected' : '' }}>RM 5000
                        and above</option>
                </select>
            </div>

            <!-- Intake Year -->
            <div>
                <label for="intake_year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Intake
                    Year</label>
                <select name="intake_year" id="intake_year"
                    class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white">
                    <option value="">-- All --</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}" {{ request('intake_year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Apply Button -->
            <div>
                <button type="submit" class="w-32 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Apply
                </button>
            </div>

            <!-- Clear Button -->
            <div>
                <a href="{{ route('staff.manage-alumni') }}"
                    class="block w-32 text-center bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Alumni List Table -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 overflow-x-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Alumni List</h3>
            <div x-data="{ showExport: false }" class="mb-6">
                <!-- Export Toggle Button -->
                <button @click="showExport = !showExport"
                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Export to PDF
                </button>

                <!-- Expandable Export Section -->
                <div x-show="showExport" x-transition
                    class="mt-4 bg-white dark:bg-[#1f1f1f] p-4 rounded border border-gray-300 dark:border-gray-700 shadow">
                    <form method="GET" action="{{ route('staff.alumni.export.pdf') }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Year Dropdown -->
                            <div>
                                <label for="year"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Year</label>
                                <select name="year" id="year"
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-[#0f0f0f] text-gray-900 dark:text-gray-100">
                                    <option value="">-- All Years --</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Degree Dropdown -->
                            <div>
                                <label for="degree"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Degree</label>
                                <select name="degree" id="degree"
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-[#0f0f0f] text-gray-900 dark:text-gray-100">
                                    <option value="">-- All Degrees --</option>
                                    @foreach ($degrees as $degree)
                                        <option value="{{ $degree }}">{{ $degree }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end gap-2">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                                Export
                            </button>
                            <button type="button" @click="showExport = false"
                                class="bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-white px-4 py-2 rounded">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <table class="min-w-full text-sm text-left text-gray-500 dark:text-gray-300">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Matric Number</th>
                    <th class="px-4 py-2">Personal Email</th>
                    <th class="px-4 py-2">Phone</th>
                    <th class="px-4 py-2">Degree</th>
                    <th class="px-4 py-2">Intake Year</th>
                    <th class="px-4 py-2">Current Position</th>
                    <th class="px-4 py-2">Current Company</th>
                    <th class="px-4 py-2">Company Location</th>
                    <th class="px-4 py-2">Job Description</th>
                    <th class="px-4 py-2">Salary</th>
                    <th class="px-4 py-2">Social Media</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alumni as $index => $alum)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $alum->name }}</td>
                        <td class="px-4 py-2">{{ $alum->matric_number }}</td>
                        <td class="px-4 py-2">{{ $alum->personal_email }}</td>
                        <td class="px-4 py-2">{{ $alum->phone }}</td>
                        <td class="px-4 py-2">{{ $alum->degree }}</td>
                        <td class="px-4 py-2">{{ $alum->intake_year }}</td>
                        <td class="px-4 py-2">{{ $alum->current_employed_pose }}</td>
                        <td class="px-4 py-2">{{ $alum->current_company }}</td>
                        <td class="px-4 py-2">{{ $alum->company_location }}</td>
                        <td class="px-4 py-2">{{ $alum->job_description }}</td>
                        <td class="px-4 py-2">RM {{ $alum->salary }}</td>
                        <td class="px-4 py-2">
                            @if ($alum->social_media)
                                <a href="{{ $alum->social_media }}" class="text-blue-500 underline" target="_blank">
                                    View
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="px-4 py-2 text-center text-gray-500 dark:text-gray-400">
                            No alumni found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
