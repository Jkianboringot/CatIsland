<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;

class RoomShow extends Component
{

    public Room $room;

    public function mount(Room $room){
        $this->room=$room;
    }
   
    public function render()
    {
        $this->room->load('students');
        
        return view('livewire.room-show');
    }
}
