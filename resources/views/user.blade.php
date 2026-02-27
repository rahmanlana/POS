@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Profil Pengguna</div>
        <div class="card-body">
            <h3>ID User: {{ $id }}</h3>
            <h3>Nama: {{ $name }}</h3>
        </div>
    </div>
@endsection