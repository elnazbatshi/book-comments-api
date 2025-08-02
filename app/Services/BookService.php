<?php

namespace App\Services;

use App\Repositories\BookRepository;
use App\Models\Book;


class BookService
{
    protected $bookRepository;

    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function listBooks(array $filters = [])
    {
        return $this->bookRepository->all($filters);
    }

    public function getBook(int $id): Book
    {
        return $this->bookRepository->find($id);
    }

    public function createBook(array $data):Book
    {
        $book = $this->bookRepository->create($data);

        if (isset($data['author_id'])) {
            $this->bookRepository->attachAuthors($book, $data['author_id']);
        }

        if (isset($data['category_id'])) {
            $this->bookRepository->attachCategories($book, $data['category_id']);
        }

        return $book;
    }
}
