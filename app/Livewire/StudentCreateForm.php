<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\User;
use App\Models\Room;
use Illuminate\Support\Facades\Hash;

class StudentCreateForm extends Component
{
    public Student $student;

    public $email;
    public $password;
    public $room;
    public function rules()
    {
        return [
            'student.full_name'      => 'required|string|max:255',
            'email'                  => 'required|email|unique:users,email',
            'password'               => 'required|string',
            'student.contact_number'=> 'required|string|max:20',
            'student.room_id'        => 'nullable|exists:rooms,id',
            'student.stay_start'    => 'nullable|date',
            'student.stay_end'      => 'nullable|date|after:student.stay_start',
            'student.status'        => 'required|in:active,inactive,pending',
        ];
    }

    public function mount()
    {
        $this->student = new Student();
        $this->student->status = 'active';
        $this->room=Room::get();

    }


    public function save()
    {
            $this->validate();

        try {
            
            // missing 
                // --record should not be create if room is at full capacity
            $user = User::create([
                'name'     => $this->student->full_name,
                'email'    => $this->email,
                'password' => Hash::make($this->password),
                'role'     => 'student',
            ]);

            $this->student->user_id = $user->id;
            $this->student->save();

            return redirect()->route('students.index')
                ->with('success', 'Student created successfully!');
        } catch (\Throwable $th) {
            $this->addError('general', 'Something went wrong.');
        }
    }

    public function render()
    {
        return view('livewire.student-create-form', [
            'rooms' =>Room::where('is_active', true)->orderBy('name')->get()

        ]);
    }
}
