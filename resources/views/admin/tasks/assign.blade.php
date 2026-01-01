<x-adminLayout>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            Assign Task: <strong>{{ $task->title }}</strong>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.tasks.assign.store', $task->id) }}">
                @csrf
                <div class="mb-3">
                    <label>Select Employees</label>
                    <select name="user_id[]" class="form-control @error('user_id') is-invalid @enderror" multiple required>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" 
                                {{ $task->users->contains($employee->id) ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Assign Task</button>
                <a href="{{ route('admin.tasks.list') }}" class="btn btn-secondary">Back to List</a>
            </form>
        </div>
    </div>
</div>
</x-adminLayout>
