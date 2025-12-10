@extends('layouts.main')

@section('title', 'Home')

@section('content')

<div class="container">
    <div class="header-title">Praktikum Pemrograman Web</div>

    <div class="profile-card">
        <h1 class="name-text">{{ $nama }}</h1>
        <div class="nim-badge">
            NIM: {{ $nim }}
        </div>
    </div>
    
    </div>

@endsection