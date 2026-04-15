<?php

namespace App\Http\Controllers;

class FileController extends Controller
{
    public function show(string $path)
    {
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Bypass Laravel response — PHP built-in server drops streamed responses
        $content = file_get_contents($fullPath);
        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

        while (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . strlen($content));
        header('Connection: close');

        echo $content;
        exit;
    }
}
