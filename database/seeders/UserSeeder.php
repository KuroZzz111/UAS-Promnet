<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Seeder;
 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun petugas Tasklist (admin)
        User::create([
            'name'     => 'Admin Tasklist',
            'email'    => 'admin@tasklist.test',
            'password' => 'password',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);
 
        // Akun anggota perpustakaan (user biasa)
        User::create([
            'name'     => 'Agus Anggota',
            'email'    => 'user@tasklist.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}
