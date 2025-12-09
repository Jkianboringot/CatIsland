<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Room Details') }}
        </h2>
    </x-slot>

    <div class="container py-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">{{ $room->name }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted">Maximum Capacity</h6>
                                <p class="h4">{{ $room->max_capacity }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Current Occupancy</h6>
                                <p class="h4">{{ $room->current_occupancy }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-muted">Occupancy Rate</h6>
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar {{ $room->occupancy_percentage >= 90 ? 'bg-danger' : ($room->occupancy_percentage >= 70 ? 'bg-warning' : 'bg-success') }}" 
                                     role="progressbar" 
                                     style="width: {{ $room->occupancy_percentage }}%">
                                    {{ $room->occupancy_percentage }}%
                                </div>
                            </div>
                        </div>

                        @if($room->description)
                        <div class="mb-4">
                            <h6 class="text-muted">Description</h6>
                            <p>{{ $room->description }}</p>
                        </div>
                        @endif

                        <div class="mb-4">
                            <h6 class="text-muted">Status</h6>
                            @if($room->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>

                        @if($room->students->count() > 0)
                        <div>
                            <h5 class="mb-3">Current Residents</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Contact</th>
                                            <th>Stay Period</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($room->students->where('status', 'active') as $student)
                                        <tr>
                                            <td>{{ $student->full_name }}</td>
                                            <td>{{ $student->contact_number }}</td>
                                            <td>
                                                @if($student->stay_start && $student->stay_end)
                                                    {{ $student->stay_start->format('M d, Y') }} - 
                                                    {{ $student->stay_end->format('M d, Y') }}
                                                @else
                                                    Not Set
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Active</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            This room currently has no residents.
                        </div>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Back to Rooms
                            </a>
                            @if(auth()->user()->isManager())
                            <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Edit Room
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>