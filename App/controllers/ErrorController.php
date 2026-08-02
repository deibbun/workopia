<?php

namespace App\Controllers;

class ErrorController
{
    /**
     * Handle 404 Not Found error
     * 
     * @param string $message
     * @return void
     */
    public static function notFound($message = "404 Not Found")
    {
        http_response_code(404);
        load_view('error', [
            'message' => $message,
            'status' => 404,
        ]);
        exit;
    }

    /**
     * 403 Forbidden error handler
     * 
     * @param string $message
     * @return void
     */
    public static function forbidden($message = "403 Forbidden")
    {
        http_response_code(403);
        load_view('error', [
            'message' => $message,
            'status' => 403,
        ]);
        exit;
    }

}
