<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Apply for Dormitory Accommodation</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Please fill out this form to apply for dormitory accommodation. Your application will be reviewed by a manager.
                        </div>

                        <form wire:submit.prevent="submit">
                            {{-- Room Preference --}}
                            <div class="mb-3">
                                <label for="room_id" class="form-label">
                                    Room Preference (Optional)
                                </label>
                                <select class="form-select @error('room_id') is-invalid @enderror" 
                                        id="room_id" 
                                        wire:model="room_id">
                                    <option value="">No Preference</option>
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
                                @error('room_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    If you don't select a room, the manager will assign one based on availability.
                                </div>
                            </div>

                            {{-- Preferred Dates --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="preferred_start_date" class="form-label">
                                        Preferred Start Date <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control @error('preferred_start_date') is-invalid @enderror" 
                                           id="preferred_start_date" 
                                           wire:model="preferred_start_date"
                                           min="{{ now()->addDay()->format('Y-m-d') }}">
                                    @error('preferred_start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="preferred_end_date" class="form-label">
                                        Preferred End Date <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control @error('preferred_end_date') is-invalid @enderror" 
                                           id="preferred_end_date" 
                                           wire:model="preferred_end_date"
                                           min="{{ now()->addDays(2)->format('Y-m-d') }}">
                                    @error('preferred_end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Reason --}}
                            <div class="mb-4">
                                <label for="reason" class="form-label">
                                    Reason for Application <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('reason') is-invalid @enderror" 
                                          id="reason" 
                                          wire:model="reason" 
                                          rows="6"
                                          placeholder="Please explain why you need dormitory accommodation (minimum 50 characters)..."></textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Character count: <span class="fw-bold">{{ strlen($reason) }}</span>/1000
                                    (Minimum: 50 characters)
                                </div>
                            </div>

                            {{-- Terms Agreement --}}
                            <div class="alert alert-warning">
                                <h6 class="alert-heading">Important Notes:</h6>
                                <ul class="mb-0">
                                    <li>Your application will be reviewed by a manager</li>
                                    <li>You will be notified of the decision via email</li>
                                    <li>Room assignments are subject to availability</li>
                                    <li>False information may result in application rejection</li>
                                </ul>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-2"></i>Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>