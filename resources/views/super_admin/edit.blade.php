<x-app-layout>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header">
                        <h4 class="mb-0 text-center">edit Admin</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('super_admin.update', $admin->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <label class="form-label">Name:</label>
                            <input type="text" name="name" value="{{ $admin->name }}" class="form-control"
                                required>
                            <br>

                            <label class="form-label">Email:</label>
                            <input type="email" name="email" value="{{ $admin->email }}" class="form-control"
                                required>
                            <br>

                            <label class="form-label">Password (leave blank if no change):</label>
                            <input type="password" name="password" class="form-control">
                            <br>

                            <label class="form-label">Confirm Password:</label>
                            <input type="password" name="password_confirmation" class="form-control">
                            <br>
                            <div class="flex justify-between items-baseline">
                                <a href="{{ route('super_admin.totalAdmins') }}" class="btn btn-secondary">
                                    cancel
                                </a>
                                <button type="submit" class="btn btn-success">Update Admin</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
