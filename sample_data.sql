-- =============================================
-- TiketEvent Sample Data
-- Insert this after creating the database structure
-- =============================================

-- Clear existing data (optional)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `tikets`;
TRUNCATE TABLE `pemesanans`;
TRUNCATE TABLE `kategori_tikets`;
TRUNCATE TABLE `events`;
TRUNCATE TABLE `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- =============================================
-- Sample Users
-- =============================================

INSERT INTO `users` (`id`, `name`, `email`, `password`, `no_telepon`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin TiketEvent', 'admin@tiketevent.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'admin', 'active', NOW(), NOW()),
(2, 'Kepin Customer', 'kepin@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567891', 'customer', 'active', NOW(), NOW()),
(3, 'Fadil Organizer', 'fadil@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567892', 'organizer', 'active', NOW(), NOW()),
(4, 'Arif Customer', 'arif@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567893', 'customer', 'active', NOW(), NOW());

-- =============================================
-- Sample Events
-- =============================================

INSERT INTO `events` (`id`, `nama_event`, `deskripsi`, `tanggal_event`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `foto_banner`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Konser Music Av7', 'Konser musik spektakuler dari band Avenged Sevenfold dengan hits terbaru dan klasik mereka', '2026-01-03', '19:00:00', '22:00:00', 'Jakarta Convention Center', 'uploads/events/av7.png', 'open', NOW(), NOW()),
(2, 'Tech Summit Indonesia 2025', 'Konferensi teknologi terdepan dengan pembicara dari Google, Microsoft, dan startup unicorn Indonesia', '2026-01-18', '08:00:00', '17:00:00', 'Bali International Convention Center', 'uploads/events/tech.webp', 'open', NOW(), NOW()),
(3, 'Stand Up Comedy Night - Raditya Dika', 'Malam komedi bersama Raditya Dika dengan materi terbaru yang dijamin bikin ngakak', '2026-02-14', '20:00:00', '22:30:00', 'Balai Sarbini Jakarta', 'uploads/events/dika.webp', 'open', NOW(), NOW()),
(4, 'Festival Musik Nusantara', 'Festival musik tradisional dan modern Indonesia dengan 20+ artis ternama', '2026-03-01', '16:00:00', '23:00:00', 'Lapangan Monas Jakarta', 'uploads/events/festival_musik_4mb.png', 'open', NOW(), NOW()),
(5, 'Jakarta Marathon 2026', 'Maraton internasional Jakarta dengan rute scenic melewati landmark kota', '2026-04-15', '05:00:00', '12:00:00', 'Bundaran HI Jakarta', 'uploads/events/maraton.webp', 'open', NOW(), NOW());

-- =============================================
-- Sample Kategori Tikets
-- =============================================

INSERT INTO `kategori_tikets` (`id`, `event_id`, `nama_kategori`, `harga`, `kuota`, `deskripsi`, `created_at`, `updated_at`) VALUES
-- Konser Music Av7
(1, 1, 'Tiket Reguler', 300000.00, 1000, 'Tiket masuk reguler dengan standing area', NOW(), NOW()),
(2, 1, 'Tiket VIP', 750000.00, 200, 'Tiket VIP dengan kursi reserved dan meet & greet', NOW(), NOW()),
(3, 1, 'Tiket VVIP', 1200000.00, 50, 'Tiket VVIP dengan akses backstage dan merchandise', NOW(), NOW()),

-- Tech Summit Indonesia 2025
(4, 2, 'Early Bird', 250000.00, 300, 'Tiket early bird dengan harga spesial', NOW(), NOW()),
(5, 2, 'Tiket Reguler', 350000.00, 500, 'Tiket reguler tech summit dengan lunch', NOW(), NOW()),
(6, 2, 'Tiket Premium', 500000.00, 100, 'Tiket premium dengan workshop eksklusif', NOW(), NOW()),

-- Stand Up Comedy Night
(7, 3, 'Tiket Reguler', 150000.00, 800, 'Tiket masuk reguler comedy night', NOW(), NOW()),
(8, 3, 'Tiket VIP', 250000.00, 150, 'Tiket VIP dengan kursi depan dan photo session', NOW(), NOW()),

-- Festival Musik Nusantara
(9, 4, 'Tiket Harian', 200000.00, 2000, 'Tiket masuk satu hari festival', NOW(), NOW()),
(10, 4, 'Tiket Weekend', 350000.00, 1000, 'Tiket masuk weekend (2 hari)', NOW(), NOW()),

-- Jakarta Marathon 2026
(11, 5, 'Fun Run 5K', 100000.00, 1000, 'Fun run 5 kilometer dengan medal dan kaos', NOW(), NOW()),
(12, 5, 'Half Marathon', 200000.00, 500, 'Half marathon 21K dengan medal dan sertifikat', NOW(), NOW()),
(13, 5, 'Full Marathon', 300000.00, 200, 'Full marathon 42K dengan medal premium', NOW(), NOW());

-- =============================================
-- Sample Pemesanans
-- =============================================

INSERT INTO `pemesanans` (`id`, `user_id`, `event_id`, `kategori_tiket_id`, `kode_booking`, `jumlah_tiket`, `total_harga`, `status_pembayaran`, `metode_pembayaran`, `tanggal_pemesanan`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 'BKT0VW9HLD', 1, 302500.00, 'paid', 'bca', '2026-01-27 21:32:02', '2026-01-27 21:32:02', '2026-01-27 22:29:15'),
(2, 4, 2, 4, 'BKTABC123X', 2, 502500.00, 'pending', 'mandiri', '2026-01-27 20:15:30', '2026-01-27 20:15:30', '2026-01-27 20:15:30'),
(3, 2, 3, 7, 'BKTDEF456Y', 1, 152500.00, 'paid', 'gopay', '2026-01-27 19:45:12', '2026-01-27 19:45:12', '2026-01-27 21:30:45');

-- =============================================
-- Sample Tikets
-- =============================================

INSERT INTO `tikets` (`id`, `pemesanan_id`, `kode_tiket`, `bukti_transfer`, `status_pembayaran`, `status_tiket`, `catatan_admin`, `tanggal_upload_bukti`, `tanggal_verifikasi`, `verified_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'TIKXDTNZ4CPLN', NULL, 'verified', 'verified', 'Manually verified by admin', '2026-01-27 21:35:00', '2026-01-27 22:29:15', 1, '2026-01-27 21:32:02', '2026-01-27 22:29:15'),
(2, 2, 'TIKPQR789ST', 'uploads/bukti-transfer/bukti_1706389530_abc123.jpg', 'pending', 'paid', NULL, '2026-01-27 20:20:00', NULL, NULL, '2026-01-27 20:15:30', '2026-01-27 20:20:00'),
(3, 3, 'TIKUVW012XY', NULL, 'verified', 'verified', 'Payment verified via GoPay', '2026-01-27 19:50:00', '2026-01-27 21:30:45', 1, '2026-01-27 19:45:12', '2026-01-27 21:30:45');

-- =============================================
-- Reset AUTO_INCREMENT
-- =============================================

ALTER TABLE `users` AUTO_INCREMENT = 5;
ALTER TABLE `events` AUTO_INCREMENT = 6;
ALTER TABLE `kategori_tikets` AUTO_INCREMENT = 14;
ALTER TABLE `pemesanans` AUTO_INCREMENT = 4;
ALTER TABLE `tikets` AUTO_INCREMENT = 4;

-- =============================================
-- Notes:
-- =============================================
-- Password for all sample users: 'password'
-- User roles:
-- - ID 1: Admin (admin@tiketevent.com)
-- - ID 2: Customer Kepin (kepin@gmail.com) - has verified ticket
-- - ID 3: Organizer Fadil (fadil@gmail.com)
-- - ID 4: Customer Arif (arif@gmail.com) - has pending ticket
-- 
-- Ticket statuses:
-- - TIKXDTNZ4CPLN: VERIFIED (should show as AKTIF)
-- - TIKPQR789ST: PENDING (should show as MENUNGGU VERIFIKASI)
-- - TIKUVW012XY: VERIFIED (should show as AKTIF)
-- =============================================