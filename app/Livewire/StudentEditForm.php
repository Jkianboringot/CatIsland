<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Room;

class StudentEditForm extends Component
{
    public Student $student;

    public function rules()
    {
        return [
            'student.full_name'      => 'required|string|max:255',
            'student.contact_number'=> 'required|string|max:20',
            'student.room_id'        => 'nullable|exists:rooms,id',
            'student.stay_start'    => 'nullable|date',
            'student.stay_end'      => 'nullable|date|after:student.stay_start',
            'student.status'        => 'required|in:active,inactive,pending',
        ];
    }

    public function mount(Student $student)
    {
        $this->student = $student;
    }

    public function save()
    {
        try {
            $this->validate();
            $this->student->save();

            // Sync user name with student name
            $this->student->user?->update([
                'name' => $this->student->full_name
            ]);

            return redirect()->route('students.index')
                ->with('success', 'Student updated successfully!');
        } catch (\Throwable $th) {
            $this->addError('general', 'Something went wrong.');
        }
    }

    public function render()
    {
        return view('livewire.student-edit-form', [
            'rooms' => Room::where('is_active', true)->orderBy('name')->get()
        ]);
    }
}
