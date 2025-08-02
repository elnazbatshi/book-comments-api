<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class CommentController extends ApiController
{
    /**
     * Store a newly created Comment in storage.
 */
    public function store(StoreCommentRequest $request)
    {
       $data=$request->validated();
       $comment=Comment::create($data);
       return $this->responseSuccess(
           $comment,'کامنت شما با موفقیت ثبت شد.',
           201
       );
    }
}
