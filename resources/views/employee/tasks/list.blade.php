
<x-employeeLayout title="My Tasks">

<h3>My Tasks</h3>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ ucfirst($task->status) }}</td>
            <td>
                <a href="{{ route('employee.tasks.edit',$task->id) }}"
                   class="btn btn-sm btn-warning">
                   Update
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</x-employeeLayout>
