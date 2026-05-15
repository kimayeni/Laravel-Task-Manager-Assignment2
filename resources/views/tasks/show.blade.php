<h1>Single Task</h1>

<h2>{{ $task->title }}</h2>

<p>{{ $task->description }}</p>

<p>
    Status:
    {{ $task->is_completed ? 'Complete' : 'Incomplete' }}
</p>

<p>
    Scheduled Date:
    {{ $task->scheduled_date }}
</p>

<p>
    Start Time:
    {{ $task->start_time }}
</p>

<p>
    Reminder Time:
    {{ $task->reminder_time }}
</p>

@if(!$task->is_completed)

<form action="/tasks/{{ $task->id }}/complete"
      method="POST">

    @csrf
    @method('PUT')

    <button type="submit">
        Mark Complete
    </button>

</form>

@endif

<br>

<a href="/tasks">
    Back to Tasks
</a>