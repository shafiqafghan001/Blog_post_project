@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h2>Contact Form</h2>

<form method="POST" action="/contact">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name') }}"><br><br>

    <label>Email:</label><br>
   <input type="email" name="email" value="{{ old('email') }}">
<br><br>

    <button type="submit">Send</button>
</form>
@endsection


@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li style="color:red">{{ $error }}</li>
        @endforeach
    </ul>
@endif
