<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\Student;
use App\Models\Application;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        if ($user->isManager()) {
            return $this->renderManagerDashboard();
        }
        
        return $this->renderStudentDashboard();
    }

    private function renderManagerDashboard()
    {
        $totalRooms = Room::count();
        $totalStudents = Student::where('status', 'active')->count();
        $totalApplications = Application::where('status', 'pending')->count();
        
        // Calculate total capacity and occupancy
        $totalCapacity = Room::sum('max_capacity');
        $totalOccupancy = Room::sum('current_occupancy');
        $occupancyRate = $totalCapacity > 0 ? round(($totalOccupancy / $totalCapacity) * 100, 2) : 0;
        
        // Get rooms with occupancy data for chart
        $roomsData = Room::select('name', 'max_capacity', 'current_occupancy')
            ->get()
            ->map(function($room) {
                return [
                    'name' => $room->name,
                    'max' => $room->max_capacity,
                    'current' => $room->current_occupancy,
                    'percentage' => $room->occupancy_percentage,
                ];
            });
        
        // Recent applications
        $recentApplications = Application::with(['user', 'room'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        
        // Students with expiring stays (within 30 days)
        $expiringStudents = Student::with(['user', 'room'])
            ->where('status', 'active')
            ->whereNotNull('stay_end')
            ->whereBetween('stay_end', [now(), now()->addDays(30)])
            ->orderBy('stay_end')
            ->get();

        return view('livewire.dashboard', [
            'totalRooms' => $totalRooms,
            'totalStudents' => $totalStudents,
            'totalApplications' => $totalApplications,
            'occupancyRate' => $occupancyRate,
            'totalCapacity' => $totalCapacity,
            'totalOccupancy' => $totalOccupancy,
            'roomsData' => $roomsData,
            'recentApplications' => $recentApplications,
            'expiringStudents' => $expiringStudents,
            'isManager' => true,
        ]);
    }

    private function renderStudentDashboard()
    {
        $user = Auth::user();
        
        // Get student record
        $student = Student::where('user_id', $user->id)->first();
        
        // Get latest application
        $latestApplication = Application::where('user_id', $user->id)
            ->latest()
            ->first();
        
        // Check if can apply (no pending application and no active student record)
        $canApply = !$latestApplication || 
                    ($latestApplication->status !== 'pending' && 
                     (!$student || $student->status !== 'active'));

        return view('livewire.dashboard', [
            'student' => $student,
            'latestApplication' => $latestApplication,
            'canApply' => $canApply,
            'isManager' => false,
        ]);
    }
}