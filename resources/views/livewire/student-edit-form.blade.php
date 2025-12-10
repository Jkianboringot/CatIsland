<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Student</h4>
                    </div>

                    <div class="card-body">
                        <form wire:submit.prevent="save">

                            {{-- Full Name --}}
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text"
                                       class="form-control @error('student.full_name') is-invalid @enderror"
                                       wire:model="student.full_name">
                                @error('student.full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Contact --}}
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text"
                                       class="form-control @error('student.contact_number') is-invalid @enderror"
                                       wire:model="student.contact_number">
                                @error('student.contact_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Room --}}
                            <div class="mb-3">
                                <label class="form-label">Assign Room</label>
                                <select class="form-select"
                                        wire:model="student.room_id">
                                    <option value="">Not Assigned</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">
                                            {{ $room->name }} ({{ $room->current_occupancy }}/{{ $room->max_capacity }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Stay Dates --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stay Start</label>
                                    <input type="date" class="form-control"
                                           wire:model="student.stay_start">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stay End</label>
                                    <input type="date" class="form-control"
                                           wire:model="student.stay_end">
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="mb-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" wire:model="student.status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>

                            {{-- Buttons --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    Update Student
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
