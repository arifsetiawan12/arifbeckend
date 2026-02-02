<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for file uploads in the application
    |
    */

    'max_file_size' => env('UPLOAD_MAX_FILE_SIZE', 10240), // 10MB in KB
    
    'allowed_image_types' => [
        'jpeg', 'jpg', 'png', 'webp', 'gif'
    ],
    
    'allowed_document_types' => [
        'pdf', 'doc', 'docx', 'txt'
    ],
    
    'storage_disk' => env('UPLOAD_STORAGE_DISK', 'public'),
    
    'paths' => [
        'bukti_transfer' => 'uploads/bukti-transfer',
        'event_banners' => 'uploads/events',
        'profile_photos' => 'uploads/profiles',
    ],
    
    'image_quality' => env('UPLOAD_IMAGE_QUALITY', 85),
    
    'auto_resize' => env('UPLOAD_AUTO_RESIZE', true),
    
    'max_dimensions' => [
        'width' => env('UPLOAD_MAX_WIDTH', 2048),
        'height' => env('UPLOAD_MAX_HEIGHT', 2048),
    ],
    
    'error_messages' => [
        'size_exceeded' => 'File terlalu besar. Maksimal :max_size MB.',
        'invalid_type' => 'Format file tidak didukung. Gunakan: :allowed_types',
        'upload_failed' => 'Gagal upload file. Periksa koneksi internet dan coba lagi.',
        'network_error' => 'Masalah koneksi internet. Pastikan koneksi stabil dan coba lagi.',
        'server_error' => 'Masalah server sementara. Coba beberapa saat lagi.',
    ]
];