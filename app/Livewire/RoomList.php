<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class RoomList extends Component
{
    use WithPagination;

    public $sortBy = 'name';

    protected $paginationTheme = 'bootstrap';

   
 


    public function deleteRoom($id)
    {

        $room = Room::find($id);

        if ($room && $room->students()->where('status', 'active')->count() > 0) {
            session()->flash('error', 'Cannot delete room with active students!');
        } else {
            $room->delete();
            session()->flash('success', 'Room deleted successfully!');
        }
    }

    public function render()
    {
        $rooms = Room::
            latest()
            ->paginate(10);

        return view('livewire.room-list', [
            'rooms' => $rooms
        ]);
    }
}
