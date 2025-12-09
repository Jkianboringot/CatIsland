<div>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dormitory Applications</h2>
        </div>

        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                {{-- Filters --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" 
                               wire:model.live="search" 
                               class="form-control" 
                               placeholder="Search by applicant name or email...">
                    </div>
                    <div class="col-md-3">
                        <select wire:model.live="statusFilter" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th wire:click="sortByField('created_at')" style="cursor: pointer;">
                                    Applied Date
                                    @if($sortBy === 'created_at')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Applicant</th>
                                <th>Preferred Room</th>
                                <th>Preferred Dates</th>
                                <th>Reason</th>
                                <th wire:click="sortByField('status')" style="cursor: pointer;">
                                    Status
                                    @if($sortBy === 'status')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $application)
                                <tr>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <strong>{{ $application->user->name }}</strong><br>
                                        <small class="text-muted">{{ $application->user->email }}</small>
                                    </td>
                                    <td>
                                        @if($application->room)
                                            <span class="badge bg-info">{{ $application->room->name }}</span>
                                        @else
                                            <span class="text-muted">No Preference</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>
                                            {{ $application->preferred_start_date->format('M d, Y') }}<br>
                                            to {{ $application->preferred_end_date->format('M d, Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($application->reason, 50) }}</small>
                                        @if(strlen($application->reason) > 50)
                                        <button type="button" 
                                                class="btn btn-link btn-sm p-0" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#reasonModal{{ $application->id }}">
                                            Read more
                                        </button>
                                        @endif
                                    </td>
                                    <td>
                                        @if($application->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($application->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($application->status === 'pending')
                                        <div class="btn-group" role="group">
                                            <button type="button" 
                                                    class="btn btn-sm btn-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#approveModal"
                                                    wire:click="openApproveModal({{ $application->id }})"
                                                    title="Approve">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal"
                                                    wire:click="openRejectModal({{ $application->id }})"
                                                    title="Reject">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </div>
                                        @else
                                            @if($application->manager_notes)
                                            <button type="button" 
                                                    class="btn btn-sm btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#notesModal{{ $application->id }}"
                                                    title="View Notes">
                                                <i class="bi bi-file-text"></i>
                                            </button>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>

                                {{-- Reason Modal --}}
                                <div class="modal fade" id="reasonModal{{ $application->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Application Reason</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Applicant:</strong> {{ $application->user->name }}</p>
                                                <hr>
                                                <p>{{ $application->reason }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Notes Modal --}}
                                @if($application->manager_notes)
                                <div class="modal fade" id="notesModal{{ $application->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Manager Notes</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>{{ $application->manager_notes }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox display-4 text-muted"></i>
                                        <p class="text-muted mt-2">No applications found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Approve Modal --}}
    <div class="modal fade" id="approveModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="approvalRoomId" class="form-label">Assign to Room <span class="text-danger">*</span></label>
                            <select class="form-select @error('approvalRoomId') is-invalid @enderror" 
                                    id="approvalRoomId" 
                                    wire:model="approvalRoomId">
                                <option value="">Select a room...</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" 
                                            {{ !$room->hasAvailableSpace() ? 'disabled' : '' }}>
                                        {{ $room->name }} 
                                        ({{ $room->available_space }} spaces available)
                                        @if(!$room->hasAvailableSpace())
                                            - FULL
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('approvalRoomId')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="approvalNotes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" 
                                      id="approvalNotes" 
                                      wire:model="approvalNotes" 
                                      rows="3"
                                      placeholder="Add any notes for the student..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="approveApplication" 
                            data-bs-dismiss="modal">
                        Approve Application
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Are you sure you want to reject this application?
                    </div>

                    <div class="mb-3">
                        <label for="rejectionNotes" class="form-label">Reason for Rejection (Optional)</label>
                        <textarea class="form-control" 
                                  id="rejectionNotes" 
                                  wire:model="rejectionNotes" 
                                  rows="3"
                                  placeholder="Provide a reason for rejection..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" 
                            class="btn btn-danger" 
                            wire:click="rejectApplication" 
                            data-bs-dismiss="modal">
                        Reject Application
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>