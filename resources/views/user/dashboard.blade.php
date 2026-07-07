@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Dashboard User</h2>

    <h5>Halo, {{ auth()->user()->name }}</h5>

</div>

@endsection