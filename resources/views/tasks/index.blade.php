<h1>All Tasks</h1>

<a href="/tasks/create">
    Create New Task
</a>

<br><br>

@foreach($tasks as $task)

    <div style="margin-bottom:20px;
        {{ $task->is_completed ? 'text-decoration: line-through;' : '' }}">

        <h3>{{ $task->title }}</h3>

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

        <a href="/tasks/{{ $task->id }}">
            View Task
        </a>

        <br><br>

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

    </div>

@endforeach