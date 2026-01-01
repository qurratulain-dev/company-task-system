<x-adminLayout>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">Create Task</div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.tasks.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" 
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="">-- Select Status --</option>
                        <option value="pending" {{ old('status')=='pending'?'selected':'' }}>Pending</option>
                        <option value="in_progress" {{ old('status')=='in_progress'?'selected':'' }}>In Progress</option>
                        <option value="completed" {{ old('status')=='completed'?'selected':'' }}>Completed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-success">Create Task</button>
            </form>

            @if(session('created_task_id'))
            <div class="mt-3">
                <a href="{{ route('admin.tasks.assign', session('created_task_id')) }}" class="btn btn-warning">Assign Task</a>
                <a href="{{ route('admin.tasks.list') }}" class="btn btn-secondary">Back to List</a>
            </div>
            @endif

        </div>
    </div>
</div>
</x-adminLayout>
