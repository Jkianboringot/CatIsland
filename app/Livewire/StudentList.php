<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class StudentList extends Component
{
    use WithPagination;

    public $search = '';
    public $roomFilter = '';
    public $statusFilter = '';
    public $sortBy = 'full_name';
    public $sortDirection = 'asc';
    public $deleteId = null;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoomFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function sortByField($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function deleteStudent()
    {
        if ($this->deleteId) {
            $student = Student::find($this->deleteId);
            
            if ($student) {
                $student->delete();
                session()->flash('success', 'Student deleted successfully!');
            }
            
            $this->deleteId = null;
        }
    }

    public function render()
    {
        $students = Student::with(['user', 'room'])
            ->when($this->search, function($query) {
                $query->where('full_name', 'like', '%' . $this->search . '%')
                      ->orWhere('contact_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function($q) {
                          $q->where('email', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->roomFilter, function($query) {
                $query->where('room_id', $this->roomFilter);
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        $rooms = Room::orderBy('name')->get();

        return view('livewire.student-list', [
            'students' => $students,
            'rooms' => $rooms,
        ]);
    }
}