<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alumni;

class AlumniSeeder extends Seeder
{
    public function run(): void
    {
        Alumni::create([
            'name' => 'John Doe',
            'matric_number' => 'BI21110296',
            'personal_email' => 'john.doe@example.com',
            'phone' => '0123456789',
            'degree' => 'Bachelor of Computer Science',
            'intake_year' => 2018,
            'current_employed_pose' => 'Software Engineer',
            'current_company' => 'Tech Solutions Sdn Bhd',
            'company_location' => 'Kuala Lumpur, Malaysia',
            'job_description' => 'Responsible for backend API development using Laravel.',
            'salary' => 5500.00,
            'social_media' => 'https://linkedin.com/in/johndoe',
            'image' => 'alumni/johndoe.jpg',
            'user_id' => 2,
        ]);

        // Add more dummy alumni if needed...
    }
}

