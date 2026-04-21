<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Task Manager</h2>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">+ Add Task</a>

    @foreach($tasks as $task)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <h5 class="card-title">{{ $task->title }}</h5>
                <p class="card-text">{{ $task->description }}</p>

                <!-- Priority Badge -->
                <span class="badge 
                    @if($task->priority == 'High') bg-danger 
                    @elseif($task->priority == 'Medium') bg-warning 
                    @else bg-success 
                    @endif">
                    {{ $task->priority }}
                </span>

                <!-- Status -->
                @if($task->is_completed)
                    <span class="badge bg-success">Completed</span>
                @else
                    <span class="badge bg-secondary">⏳Pending</span>
                @endif

                <div class="mt-3">

                    <!-- Complete Button -->
                    @if(!$task->is_completed)
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_completed" value="1">
                            <button class="btn btn-success btn-sm">Complete</button>
                        </form>
                    @endif

                    <!-- Edit -->
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <!-- Delete -->
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>

                </div>

            </div>
        </div>
    @endforeach
</div>

</body>
</html>