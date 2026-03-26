@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6">Create New Ninja</h2>

<div class="bg-white p-6 rounded-xl shadow-md w-full md:w-1/2">

<form action="/ninjas" method="POST" class="space-y-4">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label>Skill</label>
        <input type="text" name="skill" class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label>Age</label>
        <input type="number" name="age" class="w-full border rounded px-3 py-2">
    </div>

    <button class="bg-indigo-500 text-white px-4 py-2 rounded">
        Create Ninja
    </button>
</form>

</div>

@endsection
