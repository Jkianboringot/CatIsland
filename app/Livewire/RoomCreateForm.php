<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;

class RoomCreateForm extends Component
{
    public ?Room $room = null;
    public $is_active = true;

    protected function rules()
    {
        $roomId = $this->room ? $this->room->id : null;

        return [
            'room.name' => ['required', 'string', 'max:255', 'unique:rooms,name,' . $roomId],
            'room.max_capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'room.description' => ['nullable', 'string', 'max:1000'],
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

    public function mount()
    {
        $this->room = new Room();
    }

    public function save()
    {
        try {
        $this->validate();

            $this->room->is_active=$this->is_active;
            $this->room->save();

            session()->flash('success', 'Room created successfully!');
            return redirect()->route('rooms.index');
        } catch (\Throwable $th) {
            $this->addError('general', 'Something went wrong.');
        }
    }

    public function render()
    {
        return view('livewire.room-create-form');
    }
}
