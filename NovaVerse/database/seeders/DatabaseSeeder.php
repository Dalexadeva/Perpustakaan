<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@library.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create sample books
        Book::create([
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'description' => 'Novel tentang perjuangan anak-anak di Belitung untuk mendapatkan pendidikan.',
            'quantity' => 5,
            'available_quantity' => 5,
            'category' => 'Fiction',
        ]);

        Book::create([
            'title' => 'Bumi Manusia',
            'author' => 'Pramoedya Ananta Toer',
            'description' => 'Novel sejarah tentang kehidupan di era kolonial Belanda.',
            'quantity' => 3,
            'available_quantity' => 3,
            'category' => 'Historical Fiction',
        ]);

        Book::create([
            'title' => 'Ronggeng Dukuh Paruk',
            'author' => 'Ahmad Tohari',
            'description' => 'Novel tentang seorang gadis yang menjadi ronggeng di desa.',
            'quantity' => 4,
            'available_quantity' => 4,
            'category' => 'Fiction',
        ]);
    }
}