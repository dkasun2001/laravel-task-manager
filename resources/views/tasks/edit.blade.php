@extends('layouts.app')

@section('content')

<h2>Edit Task</h2>

<form method="POST" action="{{ route('tasks.update', $task->id) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" value="{{ $task->title }}" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ $task->description }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-control">
        <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Due Date</label>
    <input type="date" name="due_date" value="{{ $task->due_date }}" class="form-control">
</div>

<button class="btn btn-primary">Update Task</button>

</form>

@endsection