@extends('layouts.app')

@section('content')

<h2>Add Task</h2>

<form method="POST" action="{{ route('tasks.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" placeholder="Enter task title">
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" placeholder="Enter description"></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-control">
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Due Date</label>
    <input type="date" name="due_date" class="form-control">
</div>

<button class="btn btn-success">Save Task</button>

</form>

@endsection