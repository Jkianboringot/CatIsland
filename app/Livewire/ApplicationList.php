<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class ApplicationList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'pending';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    
    // For approval modal
    public $approvingId = null;
    public $approvalRoomId = '';
    public $approvalNotes = '';
    
    // For rejection modal
    public $rejectingId = null;
    public $rejectionNotes = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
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

    public function openApproveModal($id)
    {
        $this->approvingId = $id;
        $application = Application::find($id);
        $this->approvalRoomId = $application->room_id ?? '';
        $this->approvalNotes = '';
    }

    public function approveApplication()
    {
        $this->validate([
            'approvalRoomId' => 'required|exists:rooms,id',
        ]);

        $application = Application::find($this->approvingId);
        
        if ($application && $application->status === 'pending') {
            // Check if room has space
            $room = Room::find($this->approvalRoomId);
            if (!$room->hasAvailableSpace()) {
                session()->flash('error', 'Selected room is full!');
                return;
            }

            $application->approve($this->approvalRoomId, $this->approvalNotes);
            session()->flash('success', 'Application approved successfully!');
        }

        $this->reset(['approvingId', 'approvalRoomId', 'approvalNotes']);
    }

    public function openRejectModal($id)
    {
        $this->rejectingId = $id;
        $this->rejectionNotes = '';
    }

    public function rejectApplication()
    {
        $application = Application::find($this->rejectingId);
        
        if ($application && $application->status === 'pending') {
            $application->reject($this->rejectionNotes);
            session()->flash('success', 'Application rejected.');
        }

        $this->reset(['rejectingId', 'rejectionNotes']);
    }

    public function render()
    {
        $applications = Application::with(['user', 'room'])
            ->when($this->search, function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        $rooms = Room::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.application-list', [
            'applications' => $applications,
            'rooms' => $rooms,
        ]);
    }
}