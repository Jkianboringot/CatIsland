<div>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Rooms</h2>
            @if(auth()->user()->isManager())
            <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Add New Room
            </a>
            @endif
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
                {{-- Search Bar --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" 
                               wire:model.live="search" 
                               class="form-control" 
                               placeholder="Search rooms...">
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th wire:click="sortByField('name')" style="cursor: pointer;">
                                    Room Name/Number
                                    @if($sortBy === 'name')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortByField('max_capacity')" style="cursor: pointer;">
                                    Max Capacity
                                    @if($sortBy === 'max_capacity')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortByField('current_occupancy')" style="cursor: pointer;">
                                    Current Occupancy
                                    @if($sortBy === 'current_occupancy')
                                        <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Occupancy Rate</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rooms as $room)
                                <tr>
                                    <td>
                                        <strong>{{ $room->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($room->description, 50)??"N/A" }}</small>
                                    </td>
                                    <td>{{ $room->max_capacity }}</td>
                                    <td>{{ $room->current_occupancy }}</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $room->occupancy_percentage >= 90 ? 'bg-danger' : ($room->occupancy_percentage >= 70 ? 'bg-warning' : 'bg-success') }}" 
                                                 role="progressbar" 
                                                 style="width: {{ $room->occupancy_percentage }}%">
                                                {{ $room->occupancy_percentage }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($room->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group gap-1" role="group">
                                            <a href="{{ route('rooms.show', $room->id) }}" 
                                               class="btn btn-sm btn-info" 
                                               title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if(auth()->user()->isManager())
                                            <a href="{{ route('rooms.edit', $room->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                     wire:confirm="Are you sure you want to delete this resident?"
                                                    wire:click="deleteRoom({{ $room->id }})"
                                                  >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-inbox display-4 text-muted"></i>
                                        <p class="text-muted mt-2">No rooms found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $rooms->links() }}
                </div>
            </div>
        </div>
    </div>

   
</div>