@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h4>My Profile</h4>

    <hr>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <strong>Name</strong>
                <p>{{ Auth::user()->name }}</p>
            </div>

            <div class="mb-3">
                <strong>Email</strong>
                <p>{{ Auth::user()->email }}</p>
            </div>

        </div>
    </div>
</div>

@endsection
