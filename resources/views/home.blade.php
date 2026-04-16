@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>Welcome Home</h1>
    <p>This page uses master layout</p>
@endsection

@include('partials.header')

@yield('content')

@include('partials.footer')

<p>Hello {{ $username }}</p>

@if($username == 'Shafiq')
    <p>Welcome Admin</p>
@else
    <p>Welcome User</p>
@endif
