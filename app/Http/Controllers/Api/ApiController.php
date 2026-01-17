<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    /**
     * Success response
     */
    public function successResponse($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Error response
     */
    public function errorResponse($message = 'Error', $errors = null, $code = 400)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Validation error response
     */
    public function validationError($errors)
    {
        return $this->errorResponse('Validasi gagal', $errors, 422);
    }

    /**
     * Not found response
     */
    public function notFound($message = 'Data tidak ditemukan')
    {
        return $this->errorResponse($message, null, 404);
    }

    /**
     * Unauthorized response
     */
    public function unauthorized($message = 'Unauthorized')
    {
        return $this->errorResponse($message, null, 401);
    }
}

