<?php

namespace App\Http\Controllers;

class ApiController extends Controller
{
    public function responseSuccess($data = [], $message = 'Data fetched successfully', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function responseError($message = 'Something went wrong', $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
        ], $code);
    }
}
