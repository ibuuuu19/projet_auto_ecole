@extends('layouts.app')

@section('title', 'Voitures en maintenance')

@section('content')
<h1 class="text-3xl font-bold mb-6">� Voitures en maintenance</h1>
@include('voitures.index', ['voitures' => $voitures])
@endsection
