<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class StudentList extends Component
{
    use WithPagination;

    public $deleteId = null;

    protected $paginationTheme = 'bootstrap';



    


    public function deleteStudent($id)
    {
        $student = Student::find($id);

        $student->delete();
        session()->flash('success', 'Student deleted successfully!');
    }

    public function render()
    {
        $students = Student::with(['user', 'room'])
        ->orderBy('created_at')
            ->paginate(15);

        $rooms = Room::orderBy('name')->get();

        return view('livewire.student-list', [
            'students' => $students,
            'rooms' => $rooms,
        ]);
    }
}
