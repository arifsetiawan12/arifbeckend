<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class UploadService
{
    protected $disk;
    protected $config;

    public function __construct()
    {
        $this->config = config('upload');
        $this->disk = Storage::disk($this->config['storage_disk']);
    }

    /**
     * Upload a file with comprehensive error handling
     */
    public function uploadFile(UploadedFile $file, string $path, array $options = []): array
    {
        try {
            // Validate file
            $validation = $this->validateFile($file, $options);
            if (!$validation['success']) {
                return $validation;
            }

            // Generate unique filename
            $filename = $this->generateFilename($file, $options);
            $fullPath = $path . '/' . $filename;

            // Process image if needed
            if ($this->isImage($file) && ($options['resize'] ?? $this->config['auto_resize'])) {
                $processedFile = $this->processImage($file, $options);
                $storedPath = $this->disk->putFileAs($path, $processedFile, $filename);
            } else {
                $storedPath = $this->disk->putFileAs($path, $file, $filename);
            }

            if (!$storedPath) {
                throw new \Exception('Failed to store file');
            }

            // Verify file was saved
            if (!$this->disk->exists($storedPath)) {
                throw new \Exception('File not found after upload');
            }

            Log::info('File uploaded successfully', [
                'original_name' => $file->getClientOriginalName(),
                'stored_path' => $storedPath,
                'size' => $file->getSize()
            ]);

            return [
                'success' => true,
                'path' => $storedPath,
                'url' => $this->disk->url($storedPath),
                'filename' => $filename,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ];

        } catch (\Exception $e) {
            Log::error('File upload failed', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName(),
                'size' => $file->getSize()
            ]);

            return [
                'success' => false,
                'message' => $this->getErrorMessage($e),
                'error_code' => 'UPLOAD_FAILED'
            ];
        }
    }

    /**
     * Validate uploaded file
     */
    protected function validateFile(UploadedFile $file, array $options): array
    {
        // Check if file is valid
        if (!$file->isValid()) {
            return [
                'success' => false,
                'message' => $this->getUploadErrorMessage($file->getError())
            ];
        }

        // Check file size
        $maxSize = ($options['max_size'] ?? $this->config['max_file_size']) * 1024; // Convert KB to bytes
        if ($file->getSize() > $maxSize) {
            return [
                'success' => false,
                'message' => str_replace(':max_size', $maxSize / (1024 * 1024), $this->config['error_messages']['size_exceeded'])
            ];
        }

        // Check file type
        $allowedTypes = $options['allowed_types'] ?? $this->config['allowed_image_types'];
        $extension = strtolower($file->getClientOriginalExtension());
        
        if (!in_array($extension, $allowedTypes)) {
            return [
                'success' => false,
                'message' => str_replace(':allowed_types', implode(', ', $allowedTypes), $this->config['error_messages']['invalid_type'])
            ];
        }

        return ['success' => true];
    }

    /**
     * Generate unique filename
     */
    protected function generateFilename(UploadedFile $file, array $options): string
    {
        $prefix = $options['prefix'] ?? 'file';
        $extension = $file->getClientOriginalExtension();
        
        return $prefix . '_' . time() . '_' . Str::random(10) . '.' . $extension;
    }

    /**
     * Check if file is an image
     */
    protected function isImage(UploadedFile $file): bool
    {
        return str_starts_with($file->getMimeType(), 'image/');
    }

    /**
     * Process image (resize, compress)
     */
    protected function processImage(UploadedFile $file, array $options)
    {
        // This would require Intervention Image package
        // For now, return the original file
        return $file;
    }

    /**
     * Get user-friendly error message
     */
    protected function getErrorMessage(\Exception $e): string
    {
        $message = $e->getMessage();
        
        if (str_contains($message, 'connection') || str_contains($message, 'network')) {
            return $this->config['error_messages']['network_error'];
        }
        
        if (str_contains($message, 'storage') || str_contains($message, 'disk')) {
            return $this->config['error_messages']['server_error'];
        }
        
        return $this->config['error_messages']['upload_failed'];
    }

    /**
     * Get upload error message based on error code
     */
    protected function getUploadErrorMessage(int $error): string
    {
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'File terlalu besar. Kompres gambar dan coba lagi.';
            
            case UPLOAD_ERR_PARTIAL:
                return 'Upload tidak lengkap. Periksa koneksi internet dan coba lagi.';
            
            case UPLOAD_ERR_NO_FILE:
                return 'File tidak ditemukan. Pilih file dan coba lagi.';
            
            case UPLOAD_ERR_NO_TMP_DIR:
            case UPLOAD_ERR_CANT_WRITE:
                return 'Masalah server sementara. Coba beberapa saat lagi.';
            
            case UPLOAD_ERR_EXTENSION:
                return 'Format file tidak didukung.';
            
            default:
                return 'Gagal upload file. Periksa koneksi internet dan coba lagi.';
        }
    }

    /**
     * Delete file
     */
    public function deleteFile(string $path): bool
    {
        try {
            if ($this->disk->exists($path)) {
                return $this->disk->delete($path);
            }
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete file', ['path' => $path, 'error' => $e->getMessage()]);
            return false;
        }
    }
}