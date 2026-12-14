<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

// Menyajikan file bukti bayar dari writable/uploads (di luar public/)
class UploadController extends BaseController
{
    public function show($filename)
    {
        // Tolak path traversal — hanya nama file polos
        if (basename($filename) !== $filename) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $path = WRITEPATH . 'uploads/' . $filename;
        if (! is_file($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        if (! str_starts_with($mime, 'image/')) {
            $mime = 'application/octet-stream';
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setBody(file_get_contents($path));
    }
}
