<div>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Students</h2>
            @if(auth()->user()->isManager())
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Add New Student
            </a>
            @endif
        </div>

        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                {{-- Filters --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" 
                               wire:model.live="search" 
                               class="form-control" 
                               placeholder="Search students...">
                    </div>
                    <div class="col-md-3">
                        <select wire:model.live="roomFilter" class="form-select">
                            <option value="">All Rooms</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select wire:model.live="statusFilter" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th wire:click="sortByField('full_name')" style="cursor: pointer;">
                                    Student Name
                                    @if($sortBy === 'full_name')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th wire:click="sortByField('room_id')" style="cursor: pointer;">
                                    Room
                                    @if($sortBy === 'room_id')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortByField('stay_start')" style="cursor: pointer;">
                                    Stay Period
                                    @if($sortBy === 'stay_start')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortByField('status')" style="cursor: pointer;">
                                    Status
                                    @if($sortBy === 'status')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                @if(auth()->user()->isManager())
                                <th>Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>
                                        <strong>{{ $student->full_name }}</strong>
                                    </td>
                                    <td>{{ $student->user->email }}</td>
                                    <td>{{ $student->contact_number }}</td>
                                    <td>
                                        @if($student->room)
                                            <span class="badge bg-info">{{ $student->room->name }}</span>
                                        @else
                                            <span class="text-muted">Not Assigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($student->stay_start && $student->stay_end)
                                            <small>
                                                {{ $student->stay_start->format('M d, Y') }}<br>
                                                to {{ $student->stay_end->format('M d, Y') }}
                                            </small>
                                            @if($student->days_remaining !== null && $student->days_remaining <= 30)
                                            <br>
                                            <span class="badge {{ $student->days_remaining <= 7 ? 'bg-danger' : 'bg-warning' }}">
                                                {{ $student->days_remaining }} days left
                                            </span>
                                            @endif
                                        @else
                                            <span class="text-muted">Not Set</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($student->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($student->status === 'inactive')
                                            <span class="badge bg-secondary">Inactive</span>
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    </td>
                                    @if(auth()->user()->isManager())
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('students.edit', $student->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal"
                                                    wire:click="confirmDelete({{ $student->id }})"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isManager() ? '7' : '6' }}" class="text-center py-4">
                                        <i class="bi bi-inbox display-4 text-muted"></i>
                                        <p class="text-muted mt-2">No students found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this student record? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" 
                            class="btn btn-danger" 
                            wire:click="deleteStudent" 
                            data-bs-dismiss="modal">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>