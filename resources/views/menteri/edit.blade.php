
@extends('layouts.app')

@section('title', 'Edit Menteri')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Edit Menteri</h4>
        </div>
        <div class="card-body">
            @include('menteri._form')
        </div>
    </div>
@endsection
