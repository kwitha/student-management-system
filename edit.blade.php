@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Edit Student</h1>

    <form action="{{ route('admin.students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block">Name</label>
            <input type="text" name="name" class="border px-2 py-1 w-full" value="{{ $student->name }}" required>
        </div>
        <div class="mb-4">
            <label class="block">Email</label>
            <input type="email" name="email" class="border px-2 py-1 w-full" value="{{ $student->email }}" required>
        </div>
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
