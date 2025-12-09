<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;

class RoomForm extends Component
{
    public ?Room $room = null;
    public $name = '';
    public $max_capacity = '';
    public $description = '';
    public $is_active = true;
    public $isEdit = false;

    protected function rules()
    {
        $roomId = $this->room ? $this->room->id : null;
        
        return [
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name,' . $roomId],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ];
    }

    protected $messages = [
        'name.required' => 'Room name is required.',
        'name.unique' => 'This room name already exists.',
        'max_capacity.required' => 'Maximum capacity is required.',
        'max_capacity.min' => 'Capacity must be at least 1.',
        'max_capacity.max' => 'Capacity cannot exceed 20.',
    ];

    public function mount(?Room $room = null)
    {
        if ($room && $room->exists) {
            $this->room = $room;
            $this->isEdit = true;
            $this->name = $room->name;
            $this->max_capacity = $room->max_capacity;
            $this->description = $room->description;
            $this->is_active = $room->is_active;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            // Update existing room
            $this->room->update([
                'name' => $this->name,
                'max_capacity' => $this->max_capacity,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);

            session()->flash('success', 'Room updated successfully!');
        } else {
            // Create new room
            Room::create([
                'name' => $this->name,
                'max_capacity' => $this->max_capacity,
                'current_occupancy' => 0,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);

            session()->flash('success', 'Room created successfully!');
        }

        return redirect()->route('rooms.index');
    }

    public function render()
    {
        return view('livewire.room-form');
    }
}