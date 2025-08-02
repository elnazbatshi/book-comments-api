<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $authorIds = Author::pluck('id')->toArray();
        $categoryIds = Categories::pluck('id')->toArray();

        Book::factory()->count(10)->create()->each(function ($book) use ($authorIds, $categoryIds) {
            $book->authors()->attach(fake()->randomElements($authorIds, 2));
            $book->categories()->attach(fake()->randomElements($categoryIds, 2));
        });
    }
}
