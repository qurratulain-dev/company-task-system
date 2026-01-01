<x-app-layout>
    <div class="container-fluid pb-5">
        <div class="row">

            <!-- Left Nav -->
            <div class="col-md-3 mb-4">
                <div class="list-group">
                    <a href="{{ route('super_admin.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('super_admin.create') }}" class="list-group-item list-group-item-action {{ request()->routeIs('super_admin.create') ? 'active' : '' }}">
                        + Create Admin
                    </a>
                    <a href="{{ route('super_admin.totalAdmins') }}" class="list-group-item list-group-item-action {{ request()->routeIs('super_admin.totalAdmins') ? 'active' : '' }}">
                        Total Admins
                    </a>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-md-9">
                {{ $slot }}
            </div>

        </div>
    </div>
</x-app-layout>
