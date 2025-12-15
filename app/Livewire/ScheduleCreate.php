<?php

namespace App\Livewire;

use App\Models\Schedule;
use Livewire\Component;

class ScheduleCreate extends Component
{

     public ?Schedule $schedule = null;

    protected function rules()
    {

        return [
            'schedule.seat_number' => ['required', 'string', 'max:255', 'unique:schedules,name,' . $scheduleId],
        ];
    }


    public function mount()
    {
        $this->schedule = new Schedule();
    }

    public function save()
    {
        try {
        $this->validate();

            $this->room->save();

            session()->flash('success', 'Created successfully!');
            return redirect()->route('schedules.index');
        } catch (\Throwable $th) {
            $this->addError('general', 'Something went wrong.');
        }
    }

    
    public function render()
    {
        return view('livewire.schedule-create');
    }
}
