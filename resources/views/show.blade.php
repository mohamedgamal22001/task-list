@extends('layouts.app')
@section('title','The list of tasks')
@section('content')
<p>{{$task->title}}</p>
<p>{{$task->descriptiom}}</p>
  @if($task->long_descriptiom)
  <p>{{$task->long_descriptiom}}</p>
   @endif
  <p>{{$task->created_at}}</p>
  <p>{{$task->updated_at}}</p>
  <div>
    @if ($task->completed)
    completed
    @else
    Not completed
    @endif

  </div>
   <div >
         <a class=" mt-4 mb-4 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 transition" href="{{route('tasks.edit',['task'=>$task->id])}}">Edit</a>
   </div>
   <div>
    <form method="POST" action="{{ route('tasks.toggle-complete',['task'=>$task]) }}">
        @csrf
        @method('PUT')
        <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 transition" type="submit">
            {{ $task->completed ? 'not complete' : 'Complete' }}
        </button>
    </form>
   </div>
    <div>
       <form action="{{route('tasks.destory',['task'=>$task->id])}}" method="POST">
        @csrf
        @method('DELETE')
        <button class="mt-4 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 transition" type="submit">Delete</button>
       </form>
    </div>
@endsection
