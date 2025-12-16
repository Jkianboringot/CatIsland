<?php

namespace App\Livewire;

use App\Models\Bus;
use App\Models\Schedule;
use Livewire\Component;

class ScheduleCreate extends Component
{

     public Schedule $schedule;

    protected function rules()
    {

        return [
            'schedule.seat_number' => 'required|string',
            'schedule.bus_id' => 'required|string',
        ];
    }


    public function mount()
    {
        $this->schedule = new Schedule();
    }

    public function save()
    {

        $this->validate();
        try {
            $this->schedule->user_id=auth()->id();
            $this->schedule->save();

            session()->flash('success', 'Created successfully!');
            return redirect()->route('schedules.index');
        } catch (\Throwable $th) {
            $this->addError('general', 'Something went wrong.');
        }
    }

    
    public function render()
    {
        return view('livewire.schedule-create',[
            
        'bus'=>Bus::all()
        ]);
    }
}
