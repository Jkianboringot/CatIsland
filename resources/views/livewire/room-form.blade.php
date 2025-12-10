<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Create New Room</h4>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">
                            {{-- Room Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Room Name/Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       wire:model="room.name" 
                                       placeholder="e.g., Room 101, A-Block 205">
                                @error('room.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Max Capacity --}}
                            <div class="mb-3">
                                <label for="max_capacity" class="form-label">Maximum Capacity <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('max_capacity') is-invalid @enderror" 
                                       id="max_capacity" 
                                       wire:model="room.max_capacity" 
                                       placeholder="Enter maximum number of students"
                                       min="1"
                                       max="20">
                                @error('room.max_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          wire:model="room.description" 
                                          rows="4"
                                          placeholder="Enter room description..."></textarea>
                                @error('room.description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Active Status --}}
                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="is_active" 
                                           wire:model="room.is_active">
                                    <label class="form-check-label" for="is_active">
                                        Room is Active
                                    </label>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Create Room
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
