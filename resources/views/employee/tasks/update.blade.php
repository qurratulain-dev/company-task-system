<x-employeeLayout title="Update Task">

<h3>Update Task Status</h3>

<form method="POST" action="{{ route('employee.tasks.update',$task->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Task Title</label>
        <input type="text" class="form-control" value="{{ $task->title }}" readonly>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="pending" @selected($task->status=='pending')>Pending</option>
            <option value="completed" @selected($task->status=='completed')>Completed</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

</x-employeeLayout>

