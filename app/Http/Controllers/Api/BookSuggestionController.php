<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookSuggestion;
use App\Services\SuggestedBookService;
use Illuminate\Http\Request;

class BookSuggestionController extends ApiController
{
    protected $SuggestBookService;

    public function __construct(SuggestedBookService $SuggestBookService)
    {
        $this->SuggestBookService = $SuggestBookService;
    }
    /**
     * Store a newly created Suggest Book in storage.
     */
    public function store(StoreBookSuggestion $request)
    {

        $suggest = $this->SuggestBookService->createSuggestBook($request->validated());
        return $this->responseSuccess(
            $suggest,
            "پیشنهاد کتاب شما ثبت شد .",
            201);
    }

}
