<div>
    @if($isManager)
        {{-- Manager Dashboard --}}
        <div class="container-fluid py-4">
            <h2 class="mb-4">Manager Dashboard</h2>
            
            {{-- Stats Cards --}}
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Total Rooms</h6>
                                    <h2 class="mb-0">{{ $totalRooms }}</h2>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-door-closed fs-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Active Students</h6>
                                    <h2 class="mb-0">{{ $totalStudents }}</h2>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-people fs-1 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Pending Applications</h6>
                                    <h2 class="mb-0">{{ $totalApplications }}</h2>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-file-earmark-text fs-1 text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Occupancy Rate</h6>
                                    <h2 class="mb-0">{{ $occupancyRate }}%</h2>
                                    <small class="text-muted">{{ $totalOccupancy }}/{{ $totalCapacity }}</small>
                                </div>
                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                    <i class="bi bi-graph-up fs-1 text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                {{-- Room Occupancy Chart --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Room Occupancy Overview</h5>
                        </div>
                        <div class="card-body">
                            @foreach($roomsData as $room)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-medium">{{ $room['name'] }}</span>
                                    <span class="text-muted">{{ $room['current'] }}/{{ $room['max'] }}</span>
                                </div>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar {{ $room['percentage'] >= 90 ? 'bg-danger' : ($room['percentage'] >= 70 ? 'bg-warning' : 'bg-success') }}" 
                                         role="progressbar" 
                                         style="width: {{ $room['percentage'] }}%"
                                         aria-valuenow="{{ $room['percentage'] }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        {{ $room['percentage'] }}%
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Recent Applications --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Pending Applications</h5>
                        </div>
                        <div class="card-body">
                            @forelse($recentApplications as $application)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $application->user->name }}</h6>
                                    <small class="text-muted">
                                        {{ $application->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted text-center mb-0">No pending applications</p>
                            @endforelse
                            
                            @if($totalApplications > 5)
                            <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                View All Applications
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Expiring Stays --}}
            @if($expiringStudents->count() > 0)
            <div class="row g-4 mt-2">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Students with Expiring Stays (Next 30 Days)</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Room</th>
                                            <th>End Date</th>
                                            <th>Days Remaining</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($expiringStudents as $student)
                                        <tr>
                                            <td>{{ $student->full_name }}</td>
                                            <td>{{ $student->room->name }}</td>
                                            <td>{{ $student->stay_end->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge {{ $student->days_remaining <= 7 ? 'bg-danger' : 'bg-warning' }}">
                                                    {{ $student->days_remaining }} days
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @else
        {{-- Student Dashboard --}}
        <div class="container py-4">
            <h2 class="mb-4">Student Dashboard</h2>
            
            @if($student && $student->status === 'active')
                {{-- Active Student View --}}
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Your Room Assignment</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <p class="text-muted mb-1">Room Number</p>
                                        <h3>{{ $student->room->name }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-muted mb-1">Current Occupancy</p>
                                        <h3>{{ $student->room->current_occupancy }}/{{ $student->room->max_capacity }}</h3>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <p class="text-muted mb-1">Stay Start</p>
                                        <p class="mb-0">{{ $student->stay_start->format('M d, Y') }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-muted mb-1">Stay End</p>
                                        <p class="mb-0">{{ $student->stay_end->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                
                                @if($student->days_remaining !== null)
                                <div class="alert alert-info mt-3 mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>{{ $student->days_remaining }}</strong> days remaining in your stay
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Room Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <p class="text-muted mb-1">Available Space</p>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar {{ $student->room->occupancy_percentage >= 90 ? 'bg-danger' : 'bg-success' }}" 
                                             role="progressbar" 
                                             style="width: {{ $student->room->occupancy_percentage }}%">
                                            {{ $student->room->occupancy_percentage }}% Full
                                        </div>
                                    </div>
                                </div>
                                
                                @if($student->room->description)
                                <div class="mt-3">
                                    <p class="text-muted mb-1">Description</p>
                                    <p>{{ $student->room->description }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($latestApplication && $latestApplication->status === 'pending')
                {{-- Pending Application --}}
                <div class="alert alert-warning">
                    <i class="bi bi-clock-history me-2"></i>
                    Your application is currently <strong>pending review</strong>. You will be notified once a manager processes your request.
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Application Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">Preferred Start Date</p>
                                <p class="mb-0">{{ $latestApplication->preferred_start_date->format('M d, Y') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">Preferred End Date</p>
                                <p class="mb-0">{{ $latestApplication->preferred_end_date->format('M d, Y') }}</p>
                            </div>
                            <div class="col-12">
                                <p class="text-muted mb-1">Reason</p>
                                <p class="mb-0">{{ $latestApplication->reason }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($latestApplication && $latestApplication->status === 'rejected')
                {{-- Rejected Application --}}
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle me-2"></i>
                    Your application was <strong>rejected</strong>.
                    @if($latestApplication->manager_notes)
                    <br>
                    <strong>Manager Notes:</strong> {{ $latestApplication->manager_notes }}
                    @endif
                </div>
                
                @if($canApply)
                <div class="text-center">
                    <a href="{{ route('applications.create') }}" class="btn btn-primary">
                        <i class="bi bi-file-earmark-plus me-2"></i>Submit New Application
                    </a>
                </div>
                @endif
            @else
                {{-- No Application --}}
                <div class="text-center py-5">
                    <i class="bi bi-house-door display-1 text-muted"></i>
                    <h3 class="mt-3">Welcome to the Dormitory Management System</h3>
                    <p class="text-muted">You haven't applied for dormitory accommodation yet.</p>
                    <a href="{{ route('applications.create') }}" class="btn btn-primary btn-lg mt-3">
                        <i class="bi bi-file-earmark-plus me-2"></i>Apply for Accommodation
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>