@extends('layouts.app')
@section('title','The list of tasks')
@section('content')
<nav class="mb-4">
   <a class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 transition" href="{{ route('tasks.create') }}">Add New Task</a>
</nav>
@forelse ($tasks as $task )
<div>
 <a href={{ route('tasks.show',['task'=>$task->id]) }}"
    @class(['font-bold','line-through'=>$task->completed])>{{ $task->title }}</a>
</div>
@empty
<div>there are no tasks!</div>
@endforelse
@if ($task->count())
<nav class="mt-4">
    {{ $tasks->links() }}
</nav>

@endif
@endsection

