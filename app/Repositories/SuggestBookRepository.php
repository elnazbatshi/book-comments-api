<?php

namespace App\Repositories;

use App\Models\BookSuggestion;

class SuggestBookRepository
{
    /**
     * Create a new class instance.
     */
    public function create(array $data)
    {
      return BookSuggestion::create($data);
    }
}
