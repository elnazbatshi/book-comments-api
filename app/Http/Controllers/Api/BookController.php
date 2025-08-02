<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookDetailResource;
use App\Http\Resources\BookTitleResource;
use App\Services\BookService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookController extends ApiController
{

    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    /**
     * Display lists Of Books.
    */
    public function index(Request $request)
    {
        $filters = $request->only(['title', 'category_id','author_id']);
        $books = $this->bookService->listBooks($filters);
        return $this->responseSuccess(
            BookTitleResource::collection($books),
            'تمام کتاب های موجود.',
            200);
    }

    /**
     * Display a ِِDetail of Book.
     */
    public function show($id)
    {
        $book = $this->bookService->getBook($id);
        return $this->responseSuccess(
            new BookDetailResource($book),
            'مشاهده ی جزِئیات کتاب',
            200
        );
    }
    /**
     * Store a newly created Book in storage.
     */
    public function store(StoreBookRequest $request)
    {
        $book = $this->bookService->createBook($request->validated());
        return $this->responseSuccess(
            $book,
            'کتاب شما ثبت شد .',
            201
        );
    }
}
