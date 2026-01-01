<x-adminLayout>
    <div class="container mt-4">
        <h2>Tasks List</h2>
        <a href="{{ route('admin.tasks.create') }}" class="btn btn-success mb-3">Create Task</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Employees</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>
                            @forelse($task->users as $user)
                                <span class="badge bg-info">{{ $user->name }}</span>
                            @empty
                                -
                            @endforelse
                        </td>
                        <td>{{ ucfirst($task->status) }}</td>
                        <td>
                            <a href="{{ route('admin.tasks.edit', $task->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <a href="{{ route('admin.tasks.assign', $task->id) }}"
                                class="btn btn-warning btn-sm">Assign</a>
                            <form action="{{ route('admin.tasks.delete', $task->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure?')"
                                    class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-adminLayout>
