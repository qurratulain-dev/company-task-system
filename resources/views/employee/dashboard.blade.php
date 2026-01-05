
<x-employeeLayout title="Employee Dashboard">

    <h3 class="mb-4">Dashboard</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h5>Assigned Tasks</h5>
                    <h3>{{ $assigned }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h5>Pending Tasks</h5>
                    <h3>{{ $pending }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5>Completed Tasks</h5>
                    <h3>{{ $completed }}</h3>
                </div>
            </div>
        </div>
    </div>

</x-employeeLayout>
