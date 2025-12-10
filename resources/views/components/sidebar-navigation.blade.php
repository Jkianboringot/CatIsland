@php
$user = auth()->user();
$isManager = $user && $user->isManager();
$isStudent = $user && $user->isStudent();
@endphp

<div class="sidebar-wrapper">
    <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
            
            <li class="nav-header">Navigation</li>

            <x-new-nav-link title="Dashboard" bi_icon="bi-speedometer" route="dashboard" />

            {{-- Manager Menu --}}  
            @if($isManager)
                <x-new-nav-link-dropdown title="Room Management" bi_icon="bi-house" route="rooms*">
                    <x-new-nav-link title="Rooms" bi_icon="" route="rooms.index" />
                </x-new-nav-link-dropdown>

                <x-new-nav-link-dropdown title="Student Management" bi_icon="bi-people" route="students*">
                    <x-new-nav-link title="Students" bi_icon="" route="students.index" />
                </x-new-nav-link-dropdown>

                <x-new-nav-link-dropdown title="Applications" bi_icon="bi-file-earmark-text" route="applications*">
                    <x-new-nav-link title="Applications" bi_icon="" route="applications.index" />
                </x-new-nav-link-dropdown>
            @endif

            {{-- Student Menu --}}
            @if($isStudent)
                <x-new-nav-link-dropdown title="Rooms" bi_icon="bi-house" route="rooms*">
                    <x-new-nav-link title="View Rooms" bi_icon="" route="rooms.index" />
                </x-new-nav-link-dropdown>

                @if(! $user->student || $user->student->status !== 'active')
                    <x-new-nav-link-dropdown title="Accommodation" bi_icon="bi-file-earmark-text" route="applications.create">
                        <x-new-nav-link title="Apply for Accommodation" bi_icon="" route="applications.create" />
                    </x-new-nav-link-dropdown>
                @endif
            @endif

        </ul>
    </nav>
</div>
