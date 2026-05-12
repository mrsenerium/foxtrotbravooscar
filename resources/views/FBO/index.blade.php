@extends('layouts.no-sidebar')
@section('title', 'FBOs')
@section('content')
    <div class="container mx-auto mt-4">
        <h1 class="text-2xl font-bold mb-4">FBOs</h1>
        <div class="mb-4">
            <a href="{{ route('fbo.create') }}" class="btn btn-success">Create FBO</a>
        </div>
        <livewire:airport-search />
    </div>
@endsection