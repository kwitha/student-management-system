@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="bg-dark bg-opacity-50 p-5 rounded">
    <h1 class="mb-4">Welcome, Admin {{ auth()->user()->name }}!</h1>
    <p class="lead">Manage your courses, students, grades, and fees efficiently.</p>

    <div class="row g-4 mt-3">
        <!-- Courses -->
        <div class="col-md-3">
            <a href="{{ route('admin.courses.index') }}" class="card text-center text-white bg-primary p-3">
                <div class="card-body">
                    <i class="fas fa-book fa-3x mb-2"></i>
                    <h5 class="card-title">Courses</h5>
                    <p class="card-text">Add or manage courses</p>
                </div>
            </a>
        </div>

        <!-- Students -->
        <div class="col-md-3">
            <a href="{{ route('admin.students.index') }}" class="card text-center text-white bg-success p-3">
                <div class="card-body">
                    <i class="fas fa-user-graduate fa-3x mb-2"></i>
                    <h5 class="card-title">Students</h5>
                    <p class="card-text">Add or manage students</p>
                </div>
            </a>
        </div>

        <!-- Grades -->
        <div class="col-md-3">
            <a href="{{ route('admin.grades.index') }}" class="card text-center text-white bg-warning p-3">
                <div class="card-body">
                    <i class="fas fa-clipboard-list fa-3x mb-2"></i>
                    <h5 class="card-title">Grades</h5>
                    <p class="card-text">Assign or view grades</p>
                </div>
            </a>
        </div>

        <!-- Fees -->
        <div class="col-md-3">
            <a href="{{ route('admin.fees.index') }}" class="card text-center text-white bg-info p-3">
                <div class="card-body">
                    <i class="fas fa-money-bill-wave fa-3x mb-2"></i>
                    <h5 class="card-title">Fees</h5>
                    <p class="card-text">Manage payments and balances</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
