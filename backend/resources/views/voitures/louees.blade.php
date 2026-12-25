@extends('layouts.app')

@section('title', 'Voitures louées')

@section('content')
<h1 class="text-3xl font-bold mb-6">🚘 Voitures louées</h1>
@include('voitures.index', ['voitures' => $voitures])
@endsection
