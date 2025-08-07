<?php

use App\Http\Controllers\StudentController; 
use Illuminate\Support\Facades\Route;
 
Route::get('/', function () {
    return redirect('/students');
});
 
Route::get('/students', function () {
    $students = [
        [
            'id' => 1,
            'username' => 'andi_tkj',
            'nama' => 'Andi Pratama',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.',
        ],
        [
            'id' => 2,
            'username' => 'siti_rpl',
            'nama' => 'Siti Rahma',
            'kelas' => '12 RPL 2',
            'hobi' => 'Membaca',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya suka membaca novel dan ingin menjadi penulis.',
        ],
        [
            'id' => 3,
            'username' => 'budi_tkj',
            'nama' => 'Budi Santoso',
            'kelas' => '12 TKJ 3',
            'hobi' => 'Game',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya hobi bermain game dan ingin bekerja di industri game.',
        ],
        [
 
            'id' => 4,
 
            'username' => 'dani_design',
 
            'nama' => 'Dani Saputra',
 
            'kelas' => '12 TKJ 1',        
            'hobi' => 'Desain Grafis',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
 
]
    ];
 
    return view('students.index', compact('students'));
});
 
Route::get('/students/{id}', function ($id) {
    $students = [
        [
            'id' => 1,
            'username' => 'andi_tkj',
            'nama' => 'Andi Pratama',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.',
        ],
        [
            'id' => 2,
            'username' => 'siti_tkj',
            'nama' => 'Siti Rahma',
            'kelas' => '12 TKJ 3',
            'hobi' => 'Membaca',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya suka membaca novel dan ingin menjadi penulis.',
        ],
        [
            'id' => 3,
            'username' => 'budi_tkj',
            'nama' => 'Budi Santoso',
            'kelas' => '12 TKJ 3',
            'hobi' => 'Game',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya hobi bermain game dan ingin bekerja di industri game.',
        ],
        [
 
            'id' => 4,
            'username' => 'dani_design',
            'nama' => 'Dani Saputra',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Desain Grafis',
            'foto' => 'https://placehold.co/400/png',
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
 
]
       
    ];
 
    $student = collect($students)->firstWhere('id', $id);
 
    return view('students.show', compact('student'));
});
 