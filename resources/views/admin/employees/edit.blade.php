<x-adminLayout>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="mb-0 text-center">Edit Employee</h4>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.employees.update', $employee->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" value="{{ $employee->name }}" class="form-control"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" value="{{ $employee->email }}" class="form-control"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Password (leave blank if no change)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                            <div class="flex justify-between items-center">
                                <a href="{{ route('admin.employees.list') }}" class="btn btn-secondary">
                                    cancel
                                </a>
                                <button class="btn btn-primary">Update Employee</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-adminLayout>
