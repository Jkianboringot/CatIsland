<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
use App\Models\Room;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $studentUsers = User::where('role', 'student')->get();
        $rooms = Room::where('is_active', true)->get();

        // Assign some students to rooms
        $assignments = [
            // Room 101 - 4 capacity
            ['user_index' => 0, 'room_name' => 'Room 101', 'days_offset' => -30, 'days_duration' => 180],
            ['user_index' => 1, 'room_name' => 'Room 101', 'days_offset' => -20, 'days_duration' => 150],
            ['user_index' => 2, 'room_name' => 'Room 101', 'days_offset' => -15, 'days_duration' => 120],
            
            // Room 102 - 4 capacity
            ['user_index' => 3, 'room_name' => 'Room 102', 'days_offset' => -25, 'days_duration' => 200],
            ['user_index' => 4, 'room_name' => 'Room 102', 'days_offset' => -10, 'days_duration' => 90],
            
            // Room 201 - 2 capacity (FULL)
            ['user_index' => 5, 'room_name' => 'Room 201', 'days_offset' => -40, 'days_duration' => 250],
            ['user_index' => 6, 'room_name' => 'Room 201', 'days_offset' => -35, 'days_duration' => 240],
            
            // Room 301 - 6 capacity
            ['user_index' => 7, 'room_name' => 'Room 301', 'days_offset' => -5, 'days_duration' => 60],
        ];

        foreach ($assignments as $assignment) {
            if (isset($studentUsers[$assignment['user_index']])) {
                $user = $studentUsers[$assignment['user_index']];
                $room = Room::where('name', $assignment['room_name'])->first();

                if ($room) {
                    Student::create([
                        'user_id' => $user->id,
                        'full_name' => $user->name,
                        'contact_number' => '+63 9' . rand(100000000, 999999999),
                        'room_id' => $room->id,
                        'stay_start' => now()->addDays($assignment['days_offset']),
                        'stay_end' => now()->addDays($assignment['days_offset'] + $assignment['days_duration']),
                        'status' => 'active',
                    ]);
                }
            }
        }

        // Create student records without room assignments for remaining users
        foreach ($studentUsers as $index => $user) {
            if ($index >= 8) { // Skip already assigned users
                Student::create([
                    'user_id' => $user->id,
                    'full_name' => $user->name,
                    'contact_number' => '+63 9' . rand(100000000, 999999999),
                    'room_id' => null,
                    'stay_start' => null,
                    'stay_end' => null,
                    'status' => 'pending',
                ]);
            }
        }
    }
}