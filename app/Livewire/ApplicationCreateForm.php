<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\Room;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ApplicationCreateForm extends Component
{
    public $room_id = '';
    public $reason = '';
    public $preferred_start_date = '';
    public $preferred_end_date = '';

    protected $rules = [
        'room_id' => ['nullable', 'exists:rooms,id'],
        'reason' => ['required', 'string', 'min:50', 'max:1000'],
        'preferred_start_date' => ['required', 'date', 'after:today'],
        'preferred_end_date' => ['required', 'date', 'after:preferred_start_date'],
    ];

    protected $messages = [
        'reason.required' => 'Please provide a reason for your application.',
        'reason.min' => 'Please provide at least 50 characters explaining why you need dormitory accommodation.',
        'preferred_start_date.required' => 'Preferred start date is required.',
        'preferred_start_date.after' => 'Start date must be in the future.',
        'preferred_end_date.required' => 'Preferred end date is required.',
        'preferred_end_date.after' => 'End date must be after start date.',
    ];

    public function mount()
    {
        // Check if user already has a pending application
        $existingApplication = Application::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existingApplication) {
            session()->flash('error', 'You already have a pending application.');
            return redirect()->route('dashboard');
        }

        // Check if user already has active student record
        $activeStudent = Auth::user()->student()->where('status', 'active')->first();
        if ($activeStudent) {
            session()->flash('error', 'You already have an active dormitory assignment.');
            return redirect()->route('dashboard');
        }
    }

    public function submit()
    {
        $this->validate();

        Application::create([
            'user_id' => Auth::id(),
            'room_id' => $this->room_id ?: null,
            'reason' => $this->reason,
            'preferred_start_date' => $this->preferred_start_date,
            'preferred_end_date' => $this->preferred_end_date,
            'status' => 'pending',
        ]);

        session()->flash('success', 'Your application has been submitted successfully!');
        return redirect()->route('dashboard');
    }

    public function render()
    {
        $rooms = Room::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.application-create-form', [
            'rooms' => $rooms,
        ]);
    }
}