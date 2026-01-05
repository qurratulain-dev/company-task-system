@props(['title' => 'Admin Panel'])

<x-app-layout>
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-2 bg-light vh-100 p-3">

                <h5 class="mb-4">{{ $title }}</h5>

                <ul class="nav flex-column">

                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold' : '' }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item mt-3 text-muted small">
                        Employees
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('admin.employees.list') }}"
                           class="nav-link {{ request()->routeIs('admin.employees.list') ? 'active fw-bold' : '' }}">
                            List Employees
                        </a>
                    </li>

                    <li class="nav-item mt-3 text-muted small">
                        Tasks
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.tasks.list') }}"
                           class="nav-link {{ request()->routeIs('admin.tasks.list') ? 'active fw-bold' : '' }}">
                            List Tasks
                        </a>
                    </li>

                </ul>
            </div>

            <div class="col-md-10 p-4">
                {{ $slot }}
            </div>

        </div>
    </div>
</x-app-layout>
