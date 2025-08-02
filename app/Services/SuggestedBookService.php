<?php

namespace App\Services;

use App\Repositories\SuggestBookRepository;

class SuggestedBookService
{
    /**
     * Create a new class instance.
     */
    protected $SuggestBookRepository;
    public function __construct(SuggestBookRepository $SuggestBookRepository)
    {
        $this->SuggestBookRepository= $SuggestBookRepository;
    }

    public function createSuggestBook(array $data)
    {
        return $this->SuggestBookRepository->create($data);
    }
}
