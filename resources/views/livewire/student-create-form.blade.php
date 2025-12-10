<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Add New Student</h4>
                    </div>

                    <div class="card-body">
                        <form wire:submit.prevent="save">

                            {{-- Full Name --}}
                            <div class="mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control @error('student.full_name') is-invalid @enderror"
                                       wire:model="student.full_name">
                                @error('student.full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       wire:model="email">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Password --}}
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       wire:model="password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Contact Number --}}
                            <div class="mb-3">
                                <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control @error('student.contact_number') is-invalid @enderror"
                                       wire:model="student.contact_number">
                                @error('student.contact_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Room --}}
                            <div class="mb-3">
                                <label class="form-label">Assign Room</label>
                                <select class="form-select @error('student.room_id') is-invalid @enderror"
                                        wire:model="student.room_id">
                                    <option value="">Not Assigned</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">
                                            {{ $room->name }} ({{ $room->current_occupancy }}/{{ $room->max_capacity }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student.room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Stay Dates --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stay Start</label>
                                    <input type="date"
                                           class="form-control @error('student.stay_start') is-invalid @enderror"
                                           wire:model="student.stay_start">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stay End</label>
                                    <input type="date"
                                           class="form-control @error('student.stay_end') is-invalid @enderror"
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
                                <button type="submit" class="btn btn-primary">
                                    Add Student
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
