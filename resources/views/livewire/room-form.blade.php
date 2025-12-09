<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">{{ $isEdit ? 'Edit Room' : 'Create New Room' }}</h4>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">
                            {{-- Room Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Room Name/Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       wire:model="name" 
                                       placeholder="e.g., Room 101, A-Block 205">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Max Capacity --}}
                            <div class="mb-3">
                                <label for="max_capacity" class="form-label">Maximum Capacity <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('max_capacity') is-invalid @enderror" 
                                       id="max_capacity" 
                                       wire:model="max_capacity" 
                                       placeholder="Enter maximum number of students"
                                       min="1"
                                       max="20">
                                @error('max_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Maximum capacity must be between 1 and 20 students.</div>
                            </div>

                            {{-- Description --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          wire:model="description" 
                                          rows="4"
                                          placeholder="Enter room description, amenities, or additional information..."></textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Active Status --}}
                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="is_active" 
                                           wire:model="is_active">
                                    <label class="form-check-label" for="is_active">
                                        Room is Active
                                    </label>
                                </div>
                                <div class="form-text">Inactive rooms cannot be assigned to new students.</div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>{{ $isEdit ? 'Update Room' : 'Create Room' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Current Occupancy Warning (Edit Mode Only) --}}
                @if($isEdit && $room->current_occupancy > 0)
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Note:</strong> This room currently has {{ $room->current_occupancy }} active student(s). 
                    Reducing the maximum capacity below the current occupancy will require manual intervention.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>