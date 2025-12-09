<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">{{ $isEdit ? 'Edit Student' : 'Add New Student' }}</h4>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">
                            {{-- User Selection (Only for new students) --}}
                            @if(!$isEdit && $existingUsers->count() > 0)
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="createNewUser" 
                                           wire:model.live="createNewUser">
                                    <label class="form-check-label" for="createNewUser">
                                        Create new user account
                                    </label>
                                </div>
                            </div>

                            @if(!$createNewUser)
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Select Existing User <span class="text-danger">*</span></label>
                                <select class="form-select @error('user_id') is-invalid @enderror" 
                                        id="user_id" 
                                        wire:model="user_id">
                                    <option value="">Choose a user...</option>
                                    @foreach($existingUsers as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                            @endif

                            @if($createNewUser || $isEdit)
                            {{-- Full Name --}}
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('full_name') is-invalid @enderror" 
                                       id="full_name" 
                                       wire:model="full_name" 
                                       placeholder="Enter student's full name">
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       wire:model="email" 
                                       placeholder="student@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password (Only for new students) --}}
                            @if(!$isEdit)
                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       wire:model="password" 
                                       placeholder="Enter password (min. 8 characters)">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                            @endif

                            {{-- Contact Number --}}
                            <div class="mb-3">
                                <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('contact_number') is-invalid @enderror" 
                                       id="contact_number" 
                                       wire:model="contact_number" 
                                       placeholder="+63 XXX XXX XXXX">
                                @error('contact_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Room Assignment --}}
                            <div class="mb-3">
                                <label for="room_id" class="form-label">Assign to Room</label>
                                <select class="form-select @error('room_id') is-invalid @enderror" 
                                        id="room_id" 
                                        wire:model="room_id">
                                    <option value="">Not Assigned</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" 
                                                {{ !$room->hasAvailableSpace() && $room->id != $room_id ? 'disabled' : '' }}>
                                            {{ $room->name }} 
                                            ({{ $room->current_occupancy }}/{{ $room->max_capacity }})
                                            @if(!$room->hasAvailableSpace() && $room->id != $room_id)
                                                - FULL
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Stay Period --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="stay_start" class="form-label">Stay Start Date</label>
                                    <input type="date" 
                                           class="form-control @error('stay_start') is-invalid @enderror" 
                                           id="stay_start" 
                                           wire:model="stay_start">
                                    @error('stay_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="stay_end" class="form-label">Stay End Date</label>
                                    <input type="date" 
                                           class="form-control @error('stay_end') is-invalid @enderror" 
                                           id="stay_end" 
                                           wire:model="stay_end">
                                    @error('stay_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="mb-4">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        wire:model="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>{{ $isEdit ? 'Update Student' : 'Add Student' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>