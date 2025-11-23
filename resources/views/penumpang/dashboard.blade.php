@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Selamat datang, {{ Auth::user()->name }}!</h1>
    <p>Ini adalah dashboard penumpang.</p>
</div>
@endsection
