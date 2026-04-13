@extends('layouts.main')

@section('title', 'Welcome')

@section('content')
    <h1>Welcome</h1>
    <p>welcome..{{ date('Y-m-d') }}</p>
@endsection
