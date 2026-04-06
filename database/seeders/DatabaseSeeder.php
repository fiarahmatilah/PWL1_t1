<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // USERS (50)
        for ($i = 1; $i <= 50; $i++) {

            $urutan = str_pad($i, 3, '0', STR_PAD_LEFT);
            $npm = "5520124" . $urutan;

            DB::table('users')->insert([
                'npm' => $npm,
                'username' => fake()->userName(),
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => fake()->unique()->safeEmail(),
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // CATEGORIES
        for ($i = 1; $i <= 10; $i++) {
            DB::table('categories')->insert([
                'category' => fake()->word()
            ]);
        }

        // BOOKSHELVES
        for ($i = 1; $i <= 10; $i++) {
            DB::table('bookshelves')->insert([
                'code' => strtoupper(Str::random(5)),
                'name' => 'Rak ' . $i
            ]);
        }

        // BOOKS (50)
        for ($i = 1; $i <= 50; $i++) {
            DB::table('books')->insert([
                'title' => fake()->sentence(3),
                'author' => fake()->name(),
                'year' => fake()->year(),
                'publisher' => fake()->company(),
                'city' => fake()->city(),
                'cover' => 'default.jpg',
                'bookshelf_id' => rand(1,10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // LOANS (50)
        for ($i = 1; $i <= 50; $i++) {
            DB::table('loans')->insert([
                'user_npm' => "5520124" . str_pad(rand(1,50),3,'0',STR_PAD_LEFT),
                'loan_at' => now(),
                'return_at' => now()->addDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // LOAN DETAIL (50)
        for ($i = 1; $i <= 50; $i++) {
            DB::table('loan_detail')->insert([
                'loan_id' => rand(1,50),
                'book_id' => rand(1,50),
                'is_return' => fake()->boolean(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // RETURNS (50)
        for ($i = 1; $i <= 50; $i++) {
            DB::table('returns')->insert([
                'loan_detail_id' => rand(1,50),
                'charge' => fake()->boolean(),
                'amount' => rand(0,50000)
            ]);
        }
    
        
    }
}
