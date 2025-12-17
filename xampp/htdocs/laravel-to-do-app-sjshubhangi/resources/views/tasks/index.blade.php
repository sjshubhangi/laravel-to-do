@extends('layouts.app')

@section('content')

{{-- Add Task Form --}}
<form action="{{ route('tasks.store', ['status' => request('status')]) }}" method="POST" class="form grid gap-6">
    @csrf

    <div class="grid gap-2">
        <label>Description</label>
        <div class="grid grid-cols-[1fr_180px] gap-2">
            <input type="text" name="description" placeholder="describe the task..." value="{{ old('description') }}">
            <button class="btn">Add</button>
        </div>

		@error('description')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-2">
        <label>Due date</label>
        <input type="date" name="due_date" value="{{ old('due_date') }}" min="{{ now()->format('Y-m-d') }}">
        @error('due_date')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>
</form>

<hr>

{{-- Filter --}}
<form method="GET" class="form flex gap-2 mb-6">
    <label>Filter tasks</label>
    <select name="status">
        <option value="" {{ $status === null || $status === '' ? 'selected' : '' }}>All</option>
        <option value="open" {{ $status === 'open' ? 'selected' : '' }}>Open</option>
        <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>Overdue</option>
    </select>
    <button class="btn">Filter</button>
</form>

{{-- Task List --}}
<ul class="grid gap-4">
    @foreach($tasks as $task)

    @php
        $isEditing = request('edit') == $task->id;
    @endphp

    @php
    	$highlight = session('new_task_id') == $task->id ? 'bg-yellow-100 animate-fade-out' : '';
	@endphp

	<li class="flex items-center gap-4 justify-between {{ $highlight }}">
        <div class="flex flex-col gap-1 mr-auto">

            {{-- EDIT MODE --}}
            @if($isEditing)

                <form action="{{ route('tasks.update', ['task' => $task->id, 'status' => request('status')]) }}" method="POST" class="form grid gap-2">
                    @csrf
                    @method('PATCH')
                    <div class="grid gap-1">
        				<label>Description</label>
                    	<textarea name="edit_description" class="input resize-none min-h-[80px]">{{ old('edit_description', $task->description) }}</textarea>
                    	@error('edit_description')
				            <p class="text-red-500 text-sm">{{ $message }}</p>
				        @enderror   
                    </div>       

                    <div class="grid gap-1">
        				<label>Due date</label>
                    	<input type="date" name="edit_due_date"
                           value="{{ old('edit_due_date', optional($task->due_date)->format('Y-m-d')) }}"
                           class="input" min="{{ now()->format('Y-m-d') }}">
                        @error('edit_due_date')
				            <p class="text-red-500 text-sm">{{ $message }}</p>
				        @enderror   
                    </div>       

                    <div class="flex gap-2">
                        <button class="btn-sm">Save</button>
                        <a href="{{ route('tasks.index', ['status' => request('status')]) }}" class="btn-sm-outline">Cancel</a>
                    </div>
                </form>

            {{-- NORMAL MODE --}}
            @else

                <a href="{{ route('tasks.index', ['edit' => $task->id, 'status' => request('status')]) }}" class="hover:bg-gray-100 p-2 rounded block">
                    <p class="text-sm font-medium leading-none {{ $task->done ? 'line-through' : '' }}">
                        {{ $task->description }}
                    </p>

                    @if($task->due_date)
                        <p class="text-sm font-muted leading-none {{ $task->done ? 'line-through' : '' }}">
                            {{ $task->due_date->format('d-m-Y') }}
                        </p>
                    @endif
                </a>

            @endif

        </div>

        {{-- DONE BUTTON (only if not editing and not done) --}}
        @unless($task->done || $isEditing)
            <form action="{{ route('tasks.done', ['task' => $task->id, 'status' => request('status')]) }}" method="POST">
                @csrf
                @method('PATCH')
                <button class="btn-sm-outline">Done</button>
            </form>
        @endunless

    </li>

@endforeach

</ul>

@endsection
