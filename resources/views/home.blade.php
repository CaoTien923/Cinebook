@extends('layouts.app')

@section('title', 'Home - CineBook')

@section('content')
<div class="row">
    <div class="col-12">
        <h1>Welcome to CineBook</h1>
        <p>Online movie ticket booking system</p>
        
        @auth
            <p>Hello, {{ Auth::user()->name }}!</p>
        @else
            <p>Please <a href="{{ route('login') }}">log in</a> or <a href="{{ route('register') }}">register</a> to continue.</p>
        @endauth
    </div>
</div>
@endsection
