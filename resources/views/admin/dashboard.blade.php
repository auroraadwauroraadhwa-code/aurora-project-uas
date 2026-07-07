@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Dashboard Admin</h2>

    <h5>Selamat Datang, {{ auth()->user()->name }}</h5>

</div>

@endsection