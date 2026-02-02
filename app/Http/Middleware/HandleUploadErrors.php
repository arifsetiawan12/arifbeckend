<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HandleUploadErrors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if this is an upload request
        if ($request->hasFile('bukti_transfer') || $request->hasFile('foto_banner')) {
            // Check for common upload errors
            $uploadError = $this->checkUploadErrors($request);
            
            if ($uploadError) {
                return response()->json([
                    'success' => false,
                    'message' => $uploadError,
                    'error_code' => 'UPLOAD_ERROR'
                ], 400);
            }
        }

        return $next($request);
    }

    /**
     * Check for common upload errors
     */
    private function checkUploadErrors(Request $request)
    {
        // Check if POST data is empty (could indicate file too large)
        if (empty($_POST) && empty($_FILES) && $_SERVER['CONTENT_LENGTH'] > 0) {
            $maxUpload = ini_get('upload_max_filesize');
            $maxPost = ini_get('post_max_size');
            $memoryLimit = ini_get('memory_limit');
            
            return "File terlalu besar. Maksimal upload: {$maxUpload}, POST: {$maxPost}. Kompres gambar dan coba lagi.";
        }

        // Check for specific upload errors
        foreach (['bukti_transfer', 'foto_banner'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                
                if (!$file->isValid()) {
                    $error = $file->getError();
                    
                    switch ($error) {
                        case UPLOAD_ERR_INI_SIZE:
                        case UPLOAD_ERR_FORM_SIZE:
                            return 'File terlalu besar. Maksimal 10MB. Kompres gambar dan coba lagi.';
                        
                        case UPLOAD_ERR_PARTIAL:
                            return 'Upload tidak lengkap. Periksa koneksi internet dan coba lagi.';
                        
                        case UPLOAD_ERR_NO_FILE:
                            return 'File tidak ditemukan. Pilih file dan coba lagi.';
                        
                        case UPLOAD_ERR_NO_TMP_DIR:
                        case UPLOAD_ERR_CANT_WRITE:
                            return 'Masalah server sementara. Coba beberapa saat lagi.';
                        
                        case UPLOAD_ERR_EXTENSION:
                            return 'Format file tidak didukung. Gunakan JPEG, PNG, atau WEBP.';
                        
                        default:
                            return 'Gagal upload file. Periksa koneksi internet dan coba lagi.';
                    }
                }
            }
        }

        return null;
    }
}