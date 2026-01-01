<x-adminLayout>
<!-- Summary Cards -->
<div class="row mb-4 mt-5">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5>Total Employees</h5>
                <p class="fs-4">{{ $totalEmployees }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Total Tasks</h5>
                <p class="fs-4">{{ $totalTasks }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5>Pending Tasks</h5>
                <p class="fs-4">{{ $pendingTasks }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Completed Tasks</h5>
                <p class="fs-4">{{ $completedTasks }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row">
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.employees.list') }}" class="btn btn-outline-primary w-100">List Employees</a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.employees.create') }}" class="btn btn-outline-success w-100">Create Employee</a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.tasks.list') }}" class="btn btn-outline-primary w-100">List Tasks</a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.tasks.create') }}" class="btn btn-outline-success w-100">Create Task</a>
    </div>
</div>
</x-adminLayout>
