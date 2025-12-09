<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\User;
use App\Models\Room;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // Get students without active assignments
        $availableStudents = User::where('role', 'student')
            ->whereDoesntHave('student', function($query) {
                $query->where('status', 'active');
            })
            ->get();

        if ($availableStudents->count() >= 3) {
            $rooms = Room::where('is_active', true)->get();

            // Pending applications
            Application::create([
                'user_id' => $availableStudents[0]->id,
                'room_id' => $rooms->random()->id,
                'reason' => 'I am a transfer student from another university and need accommodation near campus. I am looking for a quiet place to study and prepare for my final year examinations.',
                'preferred_start_date' => now()->addDays(7),
                'preferred_end_date' => now()->addDays(187),
                'status' => 'pending',
            ]);

            Application::create([
                'user_id' => $availableStudents[1]->id,
                'room_id' => null, // No room preference
                'reason' => 'I am currently living far from campus and commuting takes 3 hours each day. This significantly affects my study time and participation in extracurricular activities. I would greatly benefit from dormitory accommodation.',
                'preferred_start_date' => now()->addDays(14),
                'preferred_end_date' => now()->addDays(200),
                'status' => 'pending',
            ]);

            // Approved application (if more students available)
            if ($availableStudents->count() > 2) {
                Application::create([
                    'user_id' => $availableStudents[2]->id,
                    'room_id' => $rooms->random()->id,
                    'reason' => 'As an international student, I need on-campus housing to better integrate with the university community and have easier access to academic resources.',
                    'preferred_start_date' => now()->addDays(30),
                    'preferred_end_date' => now()->addDays(210),
                    'status' => 'approved',
                    'manager_notes' => 'Application approved. Room assigned based on availability.',
                ]);
            }

            // Rejected application (if more students available)
            if ($availableStudents->count() > 3) {
                Application::create([
                    'user_id' => $availableStudents[3]->id,
                    'room_id' => $rooms->random()->id,
                    'reason' => 'I want to live in the dormitory because it would be more convenient for me and I can save money on transportation costs.',
                    'preferred_start_date' => now()->addDays(5),
                    'preferred_end_date' => now()->addDays(35),
                    'status' => 'rejected',
                    'manager_notes' => 'Application does not meet minimum stay requirements. Please reapply with a longer stay period.',
                ]);
            }
        }
    }
}