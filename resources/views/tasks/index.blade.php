<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Task Manager</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; }
        h1 { text-align: center; color: #333; }
        .alert { padding: 10px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
        .form-group { display: flex; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; font-size: 16px; border: 1px solid #ccc; border-radius: 4px 0 0 4px; }
        button { padding: 10px 20px; font-size: 16px; cursor: pointer; border: none; background-color: #007bff; color: white; border-radius: 0 4px 4px 0; }
        button:hover { background-color: #0056b3; }
        ul { list-style: none; padding: 0; }
        li { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee; }
        .completed { text-decoration: line-through; color: #888; }
        .actions { display: flex; gap: 10px; }
        .btn-update { background-color: #ffc107; color: #333; border-radius: 4px; padding: 6px 12px; font-size: 14px; }
        .btn-delete { background-color: #dc3545; border-radius: 4px; padding: 6px 12px; font-size: 14px; }
    </style>
</head>
<body>

    <h1>Task Manager</h1>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form to Create a Task -->
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <input type="text" name="title" placeholder="Enter a new task..." required>
            <button type="submit">Add Task</button>
        </div>
        @error('title')
            <span style="color: red; font-size: 14px;">{{ $message }}</span>
        @enderror
    </form>

    <!-- List of Tasks -->
    <ul>
        @forelse ($tasks as $task)
            <li>
                <span class="{{ $task->is_completed ? 'completed' : '' }}">
                    {{ $task->title }}
                </span>
                
                <div class="actions">
                    <!-- Update Status -->
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-update">
                            {{ $task->is_completed ? 'Undo' : 'Complete' }}
                        </button>
                    </form>

                    <!-- Delete Task -->
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>
            </li>
        @empty
            <li style="justify-content: center; color: #888;">No tasks found. Create one!</li>
        @endforelse
    </ul>

</body>
</html>
