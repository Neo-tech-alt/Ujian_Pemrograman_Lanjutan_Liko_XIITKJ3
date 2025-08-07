@extends('components.layout')

@section('title', 'Daftar Siswa')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Siswa</h1>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($students as $student)
        <div class="bg-white shadow rounded-xl p-4">
            <img src="{{ $student['foto'] }}" class="rounded mb-2" alt="{{ $student['nama'] }}">
            <h2 class="text-xl font-semibold">{{ $student['nama'] }}</h2>
            <p class="text-gray-500">{{ $student['kelas'] }}</p>
            <a href="/students/{{ $student['id'] }}" class="mt-2 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Lihat Profil</a>
        </div>
    @endforeach
</div>
@endsection
