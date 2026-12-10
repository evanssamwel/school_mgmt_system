@extends('layouts.app')

@section('content')

<div class="home page-view">
    <section class="dashboard-welcome">
        <div>
            <p class="welcome-kicker">Your school at a glance</p>
            <h2>Welcome back, {{ auth()->user()->name }}</h2>
            <p class="welcome-copy">Here’s what’s happening across your school today.</p>
        </div>
        <div class="welcome-actions">
            <span class="welcome-date">{{ date('l, F j, Y') }}</span>
            <a href="{{ route('profile') }}" class="welcome-profile">View profile <span aria-hidden="true">→</span></a>
        </div>
        <div class="welcome-decoration" aria-hidden="true"></div>
    </section>

    @role('Admin')
        @include('dashboard.admin')
    @endrole

    @role('Parent')
        @include('dashboard.parents')
    @endrole

    @role('Teacher')
        @include('dashboard.teacher')
    @endrole

    @role('Student')
        @include('dashboard.student')
    @endrole

</div>

@endsection
