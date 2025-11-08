@extends('layouts.app')





@section('title', isset($task) ? 'Edit Task' : 'Add Task')





@section('styles')


  <style>


    .error-message {


      color: red;


      font-size: 0.8rem;


    }


  </style>


@endsection





@section('content')


  <form  class="max-w-lg mx-auto space-y-4 p-4 bg-white rounded shadow " method="POST"


    action="{{ isset($task) ? route('tasks.update', ['task' => $task->id]) : route('tasks.store') }}">


    @csrf


    @isset($task)


      @method('PUT')


    @endisset


    <div>


      <label class="block mb-1 text-sm font-medium text-gray-700 for="title">


        Title


      </label>


      <input class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 transition" text="text" name="title" id="title"


        value="{{ $task->title ?? old('title') }}" />


      @error('title')


        <p class="error-message">{{ $message }}</p>


      @enderror


    </div>





    <div>


      <label class="block mb-1 text-sm font-medium text-gray-700 " for="descriptiom">descriptiom</label>


      <textarea class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 transition" name="descriptiom" id="descriptiom"


        rows="5">{{ $task->descriptiom ?? old('descriptiom') }}</textarea>


      @error('descriptiom')


        <p class="error-message">{{ $message }}</p>


      @enderror


    </div>





    <div>


      <label class="block mb-1 text-sm font-medium text-gray-700 " for="long_descriptiom">Long descriptiom</label>


      <textarea class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 transition" name="long_descriptiom" id="long_descriptiom"


        rows="10">{{ $task->long_descriptiom ?? old('long_descriptiom') }}</textarea>


      @error('long_descriptiom')


        <p class="error-message">{{ $message }}</p>


      @enderror


    </div>





    <div>


      <button class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 transition" type="submit">


        @isset($task)


          Update Task


        @else


          Add Task


        @endisset


      </button>


    </div>


  </form>


@endsection
