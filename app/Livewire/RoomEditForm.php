<?php

namespace App\Livewire;

use App\Models\Room;
use Livewire\Component;

class RoomEditForm extends Component
{
    public ?Room $room = null;
    public $is_active = true;

    protected function rules()
    {

        return [
            'room.name' => ['required', 'string', 'max:255', 'unique:rooms,name,' . $roomId],
            'room.max_capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'room.description' => ['nullable', 'string', 'max:1000'],
            'room.is_active' => ['boolean'],
        ];
    }

    protected $messages = [
        'name.required' => 'Room name is required.',
        'name.unique' => 'This room name already exists.',
        'max_capacity.required' => 'Maximum capacity is required.',
        'max_capacity.min' => 'Capacity must be at least 1.',
        'max_capacity.max' => 'Capacity cannot exceed 20.',
    ];

    public function mount($id)
    {
        $this->room =Room::findOrFail($id);
    }

    public function save()
    {
        $this->validate();
        try {
            $this->room->update();

            session()->flash('success', 'Room created successfully!');
            return redirect()->route('rooms.index');
        } catch (\Throwable $th) {
            $this->addError('general', 'Something went wrong.');
        }
    }

    public function render()
    {
        return view('livewire.room-edit-form');
    }
}
