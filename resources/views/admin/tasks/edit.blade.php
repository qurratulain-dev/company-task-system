<x-adminLayout>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">Edit Task</div>
        <div class="card-body">

            <form method="POST" action="{{ route('admin.tasks.update', $task->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}"
                        class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="pending" {{ $task->status=='pending'?'selected':'' }}>Pending</option>
                        <option value="in_progress" {{ $task->status=='in_progress'?'selected':'' }}>In Progress</option>
                        <option value="completed" {{ $task->status=='completed'?'selected':'' }}>Completed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Assign Employees</label>
                    <select name="user_id[]" class="form-control" multiple>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}"
                                {{ $task->users->contains($emp->id) ? 'selected' : '' }}>
                                {{ $emp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary">Update Task</button>
                <a href="{{ route('admin.tasks.list') }}" class="btn btn-secondary">Back to List</a>
            </form>
        </div>
    </div>
</div>
</x-adminLayout>
