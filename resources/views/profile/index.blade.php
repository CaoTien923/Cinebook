@extends('layouts.app')

@section('title', 'Profile Information')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Profile Information</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Full Name:</strong></div>
                    <div class="col-md-8">{{ $user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Email:</strong></div>
                    <div class="col-md-8">{{ $user->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Phone Number:</strong></div>
                    <div class="col-md-8">{{ $user->phone ?? 'Not updated yet' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Age:</strong></div>
                    <div class="col-md-8">{{ $user->age ?? 'Not updated yet' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Preferred Language:</strong></div>
                    <div class="col-md-8">{{ $user->preferred_language ?? 'Not updated yet' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Preferred City:</strong></div>
                    <div class="col-md-8">{{ $user->preferred_city ?? 'Not updated yet' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Role:</strong></div>
                    <div class="col-md-8">
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                            {{ $user->role === 'admin' ? 'Administrator' : 'User' }}
                        </span>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
