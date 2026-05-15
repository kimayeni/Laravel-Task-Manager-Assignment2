<h1>Create Task</h1>

<form action="/tasks" method="POST">

    @csrf

    <div>
        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title') }}">

        @error('title')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>

        @error('description')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>


        <div>
    <label>Scheduled Date:</label>
    <input type="date" name="scheduled_date">
</div>

<br>

<div>
    <label>Start Time:</label>
    <input type="time" name="start_time">
</div>

<br>

<div>
    <label>Reminder Time:</label>
    <input type="time" name="reminder_time">
</div>

<br>


    
    <button type="submit">
        Add Task
    </button>

</form>