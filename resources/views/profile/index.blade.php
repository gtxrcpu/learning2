@extends('layouts.main')

@section('title', 'Profile')

@section('content')
    <div class="content-wrapper">
        <div class="widget">
            <h2 class="widget-title">My Profile</h2>
            <div class="p-4 bg-light rounded-3 text-center w-100">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff&size=120"
                    class="rounded-circle mb-3 shadow-sm border border-3 border-white">
                <h4>{{ auth()->user()->name }}</h4>
                <p class="text-muted">{{ auth()->user()->email }}</p>
                <span class="badge bg-primary px-3 py-2 text-capitalize">{{ auth()->user()->role ?? 'Student' }}</span>
            </div>

            <div class="mt-4">
                <h5>Account Information</h5>
                <ul class="list-group mt-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Full Name
                        <span class="fw-bold">{{ auth()->user()->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Email Address
                        <span class="fw-bold">{{ auth()->user()->email }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection