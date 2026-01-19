@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Courses Registered by {{ $student->user->name }}</h2>

    @if($courses->isEmpty())
        <p>This student has not registered for any courses yet.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Academic Year</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td>{{ $course->name }}</td>
                        <td>{{ optional($course->academicYear)->year ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('admin.students.index') }}" class="btn btn-primary mt-3">Back to Students</a>
</div>
@endsection
