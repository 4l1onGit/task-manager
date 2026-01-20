<h1 class="text-3xl text-red-500">Tasks</h1>

<a href="{{ route('tasks.create') }}">Create New Task</a>

<ul class="flex flex-col space-y-4">
    @foreach($tasks as $task)
    <li>
        <h2>{{ $task->title }}</h2>
        <p>{{ $task->description }}</p>
        <p>Status: {{ $task->is_completed ? 'Completed' : 'Pending' }}</p>
        <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>
        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
    @endforeach
</ul>