@props(['title' => 'Super Admin Panel'])

<x-app-layout>
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-2 bg-light vh-100 p-3">

                <h5 class="mb-4">{{ $title }}</h5>

                <ul class="nav flex-column">

                    <li class="nav-item mb-2">
                        <a href="{{ route('super_admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('super_admin.dashboard') ? 'active fw-bold' : '' }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('super_admin.create') }}"
                           class="nav-link {{ request()->routeIs('super_admin.create') ? 'active fw-bold' : '' }}">
                            + Create Admin
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('super_admin.totalAdmins') }}"
                           class="nav-link {{ request()->routeIs('super_admin.totalAdmins') ? 'active fw-bold' : '' }}">
                            Total Admins
                        </a>
                    </li>

                </ul>
            </div>

            {{-- Main Content --}}
            <div class="col-md-10 p-4">
                {{ $slot }}
            </div>

        </div>
    </div>
</x-app-layout>
