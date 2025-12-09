<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class RoomList extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'name';
    public $sortDirection = 'asc';
    public $deleteId = null;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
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

    public function deleteRoom()
    {
        if ($this->deleteId) {
            $room = Room::find($this->deleteId);
            
            // Check if room has students
            if ($room && $room->students()->where('status', 'active')->count() > 0) {
                session()->flash('error', 'Cannot delete room with active students!');
            } else {
                $room->delete();
                session()->flash('success', 'Room deleted successfully!');
            }
            
            $this->deleteId = null;
        }
    }

    public function render()
    {
        $rooms = Room::query()
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.room-list', [
            'rooms' => $rooms
        ]);
    }
}