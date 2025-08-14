<x-layouts.app :title="__('My Details')">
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

    <div x-data="{ showEdit: false }">
        @if ($alumni)
            <!-- Alumni Details Card -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6 relative">
                <!-- Edit Button -->
                <button @click="showEdit = !showEdit"
                    class="absolute top-4 right-4 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded shadow">
                    <span x-text="showEdit ? 'Cancel' : 'Edit Details'"></span>
                </button>

                <!-- Profile Section -->
                <div class="flex items-center space-x-4">
                    @if ($alumni->image)
                        <img src="{{ asset('storage/' . $alumni->image) }}" alt="Profile"
                            class="w-24 h-24 rounded-full object-cover border-2 border-blue-500">
                    @else
                        <div
                            class="w-24 h-24 rounded-full bg-gray-300 dark:bg-gray-700 flex items-center justify-center text-gray-600 dark:text-gray-300">
                            <span class="text-xl font-bold">{{ strtoupper(substr($alumni->name, 0, 1)) }}</span>
                        </div>
                    @endif

                    <div>
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $alumni->name }}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Matric No: {{ $alumni->matric_number }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Email: {{ $alumni->personal_email }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Phone: {{ $alumni->phone }}</p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-300">
                    <div><strong>Degree:</strong> {{ $alumni->degree }}</div>
                    <div><strong>Intake Year:</strong> {{ $alumni->intake_year }}</div>
                    <div><strong>Job Position:</strong> {{ $alumni->current_employed_pose ?? 'N/A' }}</div>
                    <div><strong>Company:</strong> {{ $alumni->current_company ?? 'N/A' }}</div>
                    <div><strong>Location:</strong> {{ $alumni->company_location ?? 'N/A' }}</div>
                    <div><strong>Salary:</strong> RM {{ $alumni->salary ?? 'N/A' }}</div>
                    <div><strong>Social Media:</strong> {{ $alumni->social_media ?? 'N/A' }}</div>
                </div>

                @if ($alumni->job_description)
                    <div class="mt-4">
                        <strong>Job Description:</strong>
                        <p class="text-sm mt-1 text-gray-700 dark:text-gray-300">{{ $alumni->job_description }}</p>
                    </div>
                @endif
            </div>

            <!-- Editable Form Section -->
            <div x-show="showEdit" x-transition class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mt-4">
                <form action="{{ route('alumni.update', $alumni->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Personal Email --}}
                        <div>
                            <label class="block text-sm font-medium">Personal Email</label>
                            <input type="email" name="personal_email" value="{{ $alumni->personal_email }}"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">
                        </div>

                        {{-- Phone Number --}}
                        <div>
                            <label class="block text-sm font-medium">Phone Number</label>
                            <input type="text" name="phone" value="{{ $alumni->phone }}"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">
                        </div>

                        {{-- Intake Year --}}
                        <div>
                            <label class="block text-sm font-medium">Intake Year</label>
                            <input type="number" name="intake_year" value="{{ $alumni->intake_year }}"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">
                        </div>

                        {{-- Current Company --}}
                        <div>
                            <label class="block text-sm font-medium">Current Company</label>
                            <input type="text" name="current_company" value="{{ $alumni->current_company }}"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">
                        </div>

                        {{-- Current Position --}}
                        <div>
                            <label class="block text-sm font-medium">Current Position</label>
                            <input type="text" name="current_employed_pose"
                                value="{{ $alumni->current_employed_pose }}"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">
                        </div>

                        {{-- Social Media --}}
                        <div>
                            <label class="block text-sm font-medium">Social Media</label>
                            <input type="text" name="social_media" value="{{ $alumni->social_media }}"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">
                        </div>

                        {{-- Company Location (Radio) --}}
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium mb-1">Company Location</label>
                            @php
                                $states = [
                                    'Johor',
                                    'Kedah',
                                    'Kelantan',
                                    'Melaka',
                                    'Negeri Sembilan',
                                    'Pahang',
                                    'Pulau Pinang',
                                    'Perak',
                                    'Perlis',
                                    'Sabah',
                                    'Sarawak',
                                    'Selangor',
                                    'Terengganu',
                                    'Kuala Lumpur',
                                    'Labuan',
                                    'Putrajaya',
                                    'Others',
                                ];
                            @endphp

                            <div class="space-y-1">
                                @foreach ($states as $state)
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="company_location" value="{{ $state }}"
                                            {{ $alumni->company_location === $state ? 'checked' : '' }}
                                            onclick="toggleOtherLocation(this)"
                                            class="mr-2 text-blue-600 focus:ring-blue-500">
                                        {{ $state }}
                                    </label><br>
                                @endforeach
                            </div>

                            {{-- Custom input field for "Others" --}}
                            <div id="other-location-wrapper"
                                class="{{ $alumni->company_location === 'Others' ? '' : 'hidden' }} mt-2">
                                <input type="text" name="custom_company_location" id="other_location_input"
                                    placeholder="Enter other location"
                                    value="{{ $alumni->custom_company_location ?? '' }}"
                                    class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm px-2 py-1">
                            </div>
                        </div>

                        {{-- Salary (Radio) --}}
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium">Salary (RM)</label>
                            @php
                                $salaries = [
                                    '0-999' => 'RM 0 - 999',
                                    '1000-1999' => 'RM 1000 - 1999',
                                    '2000-2999' => 'RM 2000 - 2999',
                                    '3000-3999' => 'RM 3000 - 3999',
                                    '4000-4999' => 'RM 4000 - 4999',
                                    '5000-above' => 'RM 5000 and above',
                                ];
                            @endphp

                            <div class="space-y-1 mt-1">
                                @foreach ($salaries as $value => $label)
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="salary" value="{{ $value }}"
                                            {{ $alumni->salary === $value ? 'checked' : '' }}
                                            class="mr-2 text-blue-600 focus:ring-blue-500">
                                        {{ $label }}
                                    </label><br>
                                @endforeach
                            </div>
                        </div>

                        {{-- Profile Image --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium">Profile Image</label>
                            @if ($alumni->image)
                                <div class="mt-2 mb-2">
                                    <img src="{{ asset('storage/' . $alumni->image) }}" alt="Current Image"
                                        class="w-24 h-24 object-cover rounded-full border border-gray-300 dark:border-gray-600">
                                </div>
                            @endif
                            <input type="file" name="image" class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                        </div>

                        {{-- Job Description --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium">Job Description</label>
                            <textarea name="job_description" rows="4"
                                class="w-full mt-1 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-[#1f1f1f] text-sm">{{ $alumni->job_description }}</textarea>
                        </div>
                    </div>

                    <div class="mt-6 text-right">
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow text-sm">
                            Save Changes
                        </button>
                    </div>
                </form>
            @else
                <div class="mt-10 w-full bg-white dark:bg-[#1a1a1a] p-6 rounded-lg shadow">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-4-6V7m0 0a4 4 0 10-8 0 4 4 0 008 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold mb-2 text-center text-gray-800 dark:text-gray-100">
                        Your record is not found.
                    </h2>
                    <p class="text-sm mb-6 text-center text-gray-600 dark:text-gray-400">
                        Please fill in the form below to create a new alumni record.
                    </p>

                    <h2 class="text-xl font-semibold mb-4">Alumni Information Form</h2>

                    <form method="POST" action="{{ route('alumni.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium mb-1">Full Name</label>
                                <input type="text" id="name" name="name" required
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Matric Number -->
                            <div>
                                <label for="matric_number" class="block text-sm font-medium mb-1">Matric
                                    Number</label>
                                <input type="text" id="matric_number" name="matric_number" required
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Personal Email -->
                            <div>
                                <label for="personal_email" class="block text-sm font-medium mb-1">Personal
                                    Email</label>
                                <input type="email" id="personal_email" name="personal_email" required
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label for="phone" class="block text-sm font-medium mb-1">Phone Number</label>
                                <input type="text" id="phone" name="phone" required
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Degree -->
                            <div>
                                <label for="degree" class="block text-sm font-medium mb-1">Degree</label>
                                <select id="degree" name="degree" required
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                                    <option value="">-- Select Degree --</option>
                                    <option
                                        value="UH6481001 Bachelor of Computer Science (Hons) in Software Engineering">
                                        UH6481001 Bachelor of Computer Science (Hons) in Software Engineering</option>
                                    <option
                                        value="UH6481002 Bachelor of Computer Science (Hons) in Network Engineering">
                                        UH6481002 Bachelor of Computer Science (Hons) in Network Engineering</option>
                                    <option
                                        value="UH6481003 Bachelor of Computer Science (Hons) in Multimedia Technology">
                                        UH6481003 Bachelor of Computer Science (Hons) in Multimedia Technology</option>
                                    <option
                                        value="UH6481004 Bachelor of Computer Science (Hons) in Business Computing">
                                        UH6481004 Bachelor of Computer Science (Hons) in Business Computing</option>
                                    <option value="UH6481005 Bachelor of Computer Science (Hons) in Data Science">
                                        UH6481005 Bachelor of Computer Science (Hons) in Data Science</option>
                                </select>
                            </div>

                            <!-- Intake Year -->
                            <div>
                                <label for="intake_year" class="block text-sm font-medium mb-1">Intake Year</label>
                                <input type="number" id="intake_year" name="intake_year" required
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Current Company -->
                            <div>
                                <label for="current_company" class="block text-sm font-medium mb-1">Current
                                    Company</label>
                                <input type="text" id="current_company" name="current_company"
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Current Position -->
                            <div>
                                <label for="current_employed_pose" class="block text-sm font-medium mb-1">Current
                                    Position</label>
                                <input type="text" id="current_employed_pose" name="current_employed_pose"
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Company Location (full width) -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-1">Company Location</label>
                                @php
                                    $states = [
                                        'Johor',
                                        'Kedah',
                                        'Kelantan',
                                        'Melaka',
                                        'Negeri Sembilan',
                                        'Pahang',
                                        'Pulau Pinang',
                                        'Perak',
                                        'Perlis',
                                        'Sabah',
                                        'Sarawak',
                                        'Selangor',
                                        'Terengganu',
                                        'Kuala Lumpur',
                                        'Labuan',
                                        'Putrajaya',
                                        'Others',
                                    ];
                                @endphp

                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    @foreach ($states as $state)
                                        <div class="flex items-center">
                                            <input type="radio" id="loc_{{ Str::slug($state) }}"
                                                name="company_location" value="{{ $state }}" class="mr-2"
                                                onchange="toggleOtherLocation(this)">
                                            <label for="loc_{{ Str::slug($state) }}">{{ $state }}</label>
                                        </div>
                                    @endforeach
                                </div>

                                <div id="other-location-wrapper" class="mt-2 hidden">
                                    <input type="text" id="other_location_input" name="other_location"
                                        placeholder="Please specify other location"
                                        class="w-full mt-1 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                                </div>
                            </div>

                            <!-- Salary -->
                            <div>
                                <label for="salary" class="block text-sm font-medium mb-1">Salary Range</label>
                                <select id="salary" name="salary"
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                                    <option value="" disabled selected>Select salary range</option>
                                    <option value="0-999">RM 0 - 999</option>
                                    <option value="1000-1999">RM 1000 - 1999</option>
                                    <option value="2000-2999">RM 2000 - 2999</option>
                                    <option value="3000-3999">RM 3000 - 3999</option>
                                    <option value="4000-4999">RM 4000 - 4999</option>
                                    <option value="5000-above">RM 5000 and above</option>
                                </select>
                            </div>

                            <!-- Social Media -->
                            <div>
                                <label for="social_media" class="block text-sm font-medium mb-1">Social Media Profile
                                    Link</label>
                                <input type="url" id="social_media" name="social_media"
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2">
                            </div>

                            <!-- Profile Image -->
                            <div>
                                <label for="profile_image" class="block text-sm font-medium mb-1">Profile
                                    Image</label>
                                <input type="file" id="profile_image" name="profile_image" accept="image/*"
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                            </div>

                            <!-- Job Description (full width) -->
                            <div class="md:col-span-2">
                                <label for="job_description" class="block text-sm font-medium mb-1">Job
                                    Description</label>
                                <textarea id="job_description" name="job_description"
                                    class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#0f0f0f] px-3 py-2"></textarea>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                                Submit
                            </button>
                        </div>
                    </form>

                </div>
        @endif
    </div>

    <script>
        function toggleOtherLocation(radio) {
            const wrapper = document.getElementById('other-location-wrapper');
            const otherInput = document.getElementById('other_location_input');

            if (radio.value === 'Others') {
                wrapper.classList.remove('hidden');
            } else {
                wrapper.classList.add('hidden');
                otherInput.value = ''; // Clear if user changes away
            }
        }
    </script>
</x-layouts.app>

