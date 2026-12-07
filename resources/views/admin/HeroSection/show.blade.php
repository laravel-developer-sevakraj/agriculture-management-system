@extends('admin.adminlayout')

@section('content')


<h1>{{ $hero->heading }}</h1>

<span>{{ $hero->badge }}</span>

<p>{{ $hero->description }}</p>
@endsection