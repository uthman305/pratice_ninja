@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6">Edit Ninja</h2>

<div class="bg-white p-6 rounded-xl shadow-md w-full md:w-1/2">

<form action="/ninjas/{{ $ninja->id }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-gray-700 font-medium">Name</label>
        <input type="text" name="name" value="{{ $ninja->name }}"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>

    <div>
        <label class="block text-gray-700 font-medium">Skill</label>
        <input type="text" name="skill" value="{{ $ninja->skill }}"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>

    <div>
        <label class="block text-gray-700 font-medium">Age</label>
        <input type="number" name="age" value="{{ $ninja->age }}"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>

    <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
        Update Ninja
    </button>
</form>

</div>

@endsection
