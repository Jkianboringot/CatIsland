<?php

namespace App\Livewire;

use App\Models\Bus;
use Livewire\Component;

class BusCreate extends Component
{
    public Bus $bus;

    public function rules(){
        return [
            'bus.max_occupants'=>'required|int',
            'bus.current_occupants'=>'required|int',
            'bus.description'=>'nullable',
            'bus.location'=>'required|string',
        ];
    }

    public function save(){
        $this->validate();
        try {



            $this->bus->save();
               session()->flash('success', 'Created successfully!');
            return redirect()->route('bus.index');
        } catch (\Throwable $th) {
                $this->addError('general', 'Something went wrong.'.$th->getMessage());

        }
    }
    public function render()
    {
        return view('livewire.bus-create');
    }
}
