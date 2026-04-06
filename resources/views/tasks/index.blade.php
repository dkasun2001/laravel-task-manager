@extends('layouts.app')

@section('content')

<h2>Task List</h2>

<form method="GET" class="mb-3">
    <input type="text" name="search" placeholder="Search" class="form-control mb-2">

    <select name="status" class="form-control mb-2">
        <option value="">All</option>
        <option>Pending</option>
        <option>In Progress</option>
        <option>Completed</option>
    </select>

    <button class="btn btn-primary">Filter</button>
</form>

<a href="{{ route('tasks.create') }}" class="btn btn-success mb-2">Add Task</a>

<table class="table table-bordered">
<tr>
    <th>Title</th>
    <th>Description</th>
    <th>Status</th>
    <th>Due Date</th>
    <th>Actions</th>
</tr>

@foreach($tasks as $task)
<tr>
    <td>{{ $task->title }}</td>
    <td>{{ $task->description }}</td>
    <td>{{ $task->status }}</td>
    <td>{{ $task->due_date }}</td>
    <td>
        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">Edit</a>

        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

{{ $tasks->links('pagination::bootstrap-5') }}
@endsection