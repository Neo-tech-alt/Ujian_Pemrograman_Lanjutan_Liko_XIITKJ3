@extends('components.layout')

@section('title', 'Detail Siswa')

@section('content')
<div class="bg-white shadow rounded-xl p-6">
    <img src="{{ $student['foto'] }}" class="rounded mb-4 mx-auto w-64" alt="{{ $student['nama'] }}">
    <h1 class="text-3xl font-bold">{{ $student['nama'] }}</h1>
    <p class="text-gray-600">{{ $student['kelas'] }}</p>
    <p class="mt-2"><strong>Hobi:</strong> {{ $student['hobi'] }}</p>
    <p class="mt-2"><strong>Deskripsi:</strong> {{ $student['deskripsi'] }}</p>
    <a href="/students" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
</div>
@endsection
