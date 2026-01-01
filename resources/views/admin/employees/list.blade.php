<x-adminLayout>
<h2 class="mt-5">Employees List</h2>

<a href="{{ route('admin.employees.create') }}" class="btn btn-success mb-3">Create Employee</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $emp)
        <tr>
            <td>{{ $emp->id }}</td>
            <td>{{ $emp->name }}</td>
            <td>{{ $emp->email }}</td>
            <td>
                <a href="{{ route('admin.employees.edit', $emp->id) }}" class="btn btn-primary btn-sm">Edit</a>
                <form action="{{ route('admin.employees.delete', $emp->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</x-adminLayout>
