@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-bold mb-6">All Ninjas</h2>

@if($ninjas->count() === 0)
    <p class="text-gray-500">No ninjas found.</p>
@endif

<div class="grid md:grid-cols-2 gap-6">
@foreach ($ninjas as $ninja)
    <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition">

        <h3 class="text-xl font-semibold text-gray-800">
            {{ $ninja->name }}
        </h3>

        <p class="text-gray-600 mt-2">
            Skill: <span class="font-medium">{{ $ninja->skill }}</span>
        </p>

        <p class="text-gray-600">
            Age: <span class="font-medium">{{ $ninja->age }}</span>
        </p>

        <div class="mt-4 flex gap-3">
            <a href="/ninjas/{{ $ninja->id }}/edit"
               class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500">
                Edit
            </a>

            <form action="/ninjas/{{ $ninja->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Delete
                </button>
            </form>
        </div>

    </div>
@endforeach
</div>

@endsection
