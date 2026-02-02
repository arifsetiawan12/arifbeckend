-- =============================================
-- TiketEvent Database SQL Export
-- Generated: 2026-01-27
-- =============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- =============================================
-- Database: tiket_event
-- =============================================

-- =============================================
-- Table structure for table `users`
-- =============================================

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `role` enum('admin','customer','organizer') NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table structure for table `events`
-- =============================================

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_event` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `foto_banner` varchar(255) DEFAULT NULL,
  `foto_banner_original_name` varchar(255) DEFAULT NULL,
  `status` enum('open','closed','cancelled') NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table structure for table `kategori_tikets`
-- =============================================

CREATE TABLE `kategori_tikets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `kuota` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table structure for table `pemesanans`
-- =============================================

CREATE TABLE `pemesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_tiket_id` bigint(20) UNSIGNED NOT NULL,
  `kode_booking` varchar(255) NOT NULL,
  `jumlah_tiket` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status_pembayaran` enum('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  `metode_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_pemesanan` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table structure for table `tikets`
-- =============================================

CREATE TABLE `tikets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pemesanan_id` bigint(20) UNSIGNED NOT NULL,
  `kode_tiket` varchar(255) NOT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `status_tiket` enum('pending_payment','paid','verified','rejected','used','cancelled') NOT NULL DEFAULT 'pending_payment',
  `catatan_admin` text DEFAULT NULL,
  `tanggal_upload_bukti` timestamp NULL DEFAULT NULL,
  `tanggal_verifikasi` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table structure for table `sessions`
-- =============================================

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table structure for table `personal_access_tokens`
-- =============================================

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Indexes and Constraints
-- =============================================

-- Indexes for table `users`
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

-- Indexes for table `events`
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_tanggal_event_index` (`tanggal_event`),
  ADD KEY `events_status_index` (`status`);

-- Indexes for table `kategori_tikets`
ALTER TABLE `kategori_tikets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_tikets_event_id_foreign` (`event_id`);

-- Indexes for table `pemesanans`
ALTER TABLE `pemesanans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pemesanans_kode_booking_unique` (`kode_booking`),
  ADD KEY `pemesanans_user_id_foreign` (`user_id`),
  ADD KEY `pemesanans_event_id_foreign` (`event_id`),
  ADD KEY `pemesanans_kategori_tiket_id_foreign` (`kategori_tiket_id`);

-- Indexes for table `tikets`
ALTER TABLE `tikets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tikets_kode_tiket_unique` (`kode_tiket`),
  ADD KEY `tikets_pemesanan_id_foreign` (`pemesanan_id`),
  ADD KEY `tikets_verified_by_foreign` (`verified_by`);

-- Indexes for table `sessions`
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

-- Indexes for table `personal_access_tokens`
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

-- =============================================
-- AUTO_INCREMENT
-- =============================================

ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `kategori_tikets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `pemesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `tikets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

-- =============================================
-- Foreign Key Constraints
-- =============================================

ALTER TABLE `kategori_tikets`
  ADD CONSTRAINT `kategori_tikets_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

ALTER TABLE `pemesanans`
  ADD CONSTRAINT `pemesanans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemesanans_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemesanans_kategori_tiket_id_foreign` FOREIGN KEY (`kategori_tiket_id`) REFERENCES `kategori_tikets` (`id`) ON DELETE CASCADE;

ALTER TABLE `tikets`
  ADD CONSTRAINT `tikets_pemesanan_id_foreign` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tikets_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`);

-- =============================================
-- Sample Data
-- =============================================

-- Insert sample admin user
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@tiketevent.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', NOW(), NOW());

-- Insert sample customer user
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Customer Demo', 'customer@tiketevent.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW(), NOW());

-- Insert sample events
INSERT INTO `events` (`id`, `nama_event`, `deskripsi`, `tanggal_event`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Konser Music Festival 2026', 'Festival musik terbesar tahun ini dengan berbagai artis ternama', '2026-03-15', '19:00:00', '23:00:00', 'Jakarta Convention Center', 'open', NOW(), NOW()),
(2, 'Tech Summit Indonesia 2026', 'Konferensi teknologi terdepan dengan pembicara internasional', '2026-04-20', '08:00:00', '17:00:00', 'Bali International Convention Center', 'open', NOW(), NOW());

-- Insert sample kategori tikets
INSERT INTO `kategori_tikets` (`id`, `event_id`, `nama_kategori`, `harga`, `kuota`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tiket Reguler', 150000.00, 1000, 'Tiket masuk reguler untuk konser', NOW(), NOW()),
(2, 1, 'Tiket VIP', 350000.00, 200, 'Tiket VIP dengan akses khusus', NOW(), NOW()),
(3, 2, 'Early Bird', 250000.00, 500, 'Tiket early bird dengan harga spesial', NOW(), NOW()),
(4, 2, 'Regular', 300000.00, 800, 'Tiket reguler tech summit', NOW(), NOW());

COMMIT;

-- =============================================
-- Notes:
-- =============================================
-- Default password for sample users: 'password'
-- Make sure to change passwords in production
-- Run Laravel migrations after importing this SQL
-- Don't forget to run: php artisan storage:link
-- =============================================