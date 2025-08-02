<?php

namespace App\Repositories;

use App\Models\Book;

class BookRepository
{
    public function all(array $filters = [])
    {
        $query = Book::with(['authors', 'categories']);

 //  search by title
        if (!empty($filters['title'])) {
            $query->where('title', 'like', '%' . $filters['title'] . '%');
        }

//search by cat
        if (!empty($filters['category_id'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('categories.id', $filters['category_id']);
            });
        }
        if (!empty($filters['author_id'])) {
            $query->whereHas('authors', function ($q) use ($filters) {
                $q->where('authors.id', $filters['author_id']);
            });
        }
        return $query->get();
    }


    public function create(array $data)
    {
        return Book::create($data);
    }
    public function attachAuthors(Book $book, array $authorIds)
    {
        $book->authors()->sync($authorIds);
    }

    public function attachCategories(Book $book, array $categoryIds)
    {
        $book->categories()->sync($categoryIds);
    }
}
