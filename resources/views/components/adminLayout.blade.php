<x-app-layout>
    <div class="container-fluid pb-5">
        <div class="row">

            <!-- Left Nav -->
            <div class="col-md-3 mb-4">
                <div class="list-group">
                    
                    <a href="{{ route('admin.dashboard') }}"
                        class="list-group-item list-group-item-action {{ request()->routeIs('admin.employee.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <h2 class=" rounded text-gray-500 text-lg  p-2">Employees</h2>
                            <a href="{{ route('admin.employees.list') }}"
                                class="list-group-item list-group-item-action {{ request()->routeIs('admin.employees.list') ? 'active' : '' }}">
                                List Employees
                            </a>
                    <h2 class="rounded text-gray-500 text-lg  p-2">Tasks</h2>
                    <ul>
                        <li>
                            <a href="{{ route('admin.tasks.list') }}"
                                class="list-group-item list-group-item-action {{ request()->routeIs('admin.tasks.list') ? 'active' : '' }}">
                                 List Tasks
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-md-9">
                {{ $slot }}
            </div>

        </div>
    </div>
</x-app-layout>
