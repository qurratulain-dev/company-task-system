@props(['title' => 'Employee Panel'])

<x-app-layout>
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-2 bg-light vh-100 p-3">

                <h5 class="mb-4">{{ $title }}</h5>

                <ul class="nav flex-column mb-4">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('employee.dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('employee.tasks.list') }}">
                            My Tasks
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
