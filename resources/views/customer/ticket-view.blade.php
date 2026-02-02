<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tiket {{ $ticket->kode_tiket ?? 'BK0W03RIIX' }} - TiketEvent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    
    <!-- Mobile Ticket View -->
    <div class="mobile-ticket-view">
        <!-- Header with Gradient -->
        <div class="ticket-header">
            <button onclick="history.back()" class="back-button">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <h1 class="header-title">Tiket {{ $ticket->kode_tiket ?? 'BK0W03RIIX' }}</h1>
            <button class="view-all-button">Lihat Semua</button>
        </div>

        <!-- Ticket Status Banner -->
        <div class="status-banner">
            <div class="status-info">
                <span class="status-icon">🎫</span>
                <div>
                    <div class="status-title">Tiket dari pesanan #{{ $ticket->pemesanan->kode_booking ?? 'BK0W03RIIX' }}</div>
                    <div class="status-subtitle">0 tiket tersedia untuk digunakan</div>
                </div>
            </div>
        </div>

        <!-- Main Ticket Card -->
        <div class="main-ticket-card">
            <!-- Success Icon -->
            <div class="success-icon">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <!-- Ticket Code -->
            <div class="ticket-code">#{{ $ticket->kode_tiket ?? 'BK0W03RIIX' }}</div>

            <!-- Event Name -->
            <div class="event-name">{{ $ticket->pemesanan->event->nama_event ?? 'Konser Music Av7' }}</div>

            <!-- Payment Status -->
            <div class="payment-status">Pembayaran Berhasil</div>
            <div class="payment-message">Tiket Anda sudah siap! Refresh halaman untuk melihat tiket.</div>

            <!-- View Ticket Button -->
            <button class="view-ticket-button" onclick="showTicketDetail()">
                Lihat Tiket
            </button>
        </div>

        <!-- Information Section -->
        <div class="info-section">
            <div class="info-header">
                <span class="info-icon">💡</span>
                <span class="info-title">Informasi Tiket</span>
            </div>
            <div class="info-content">
                <div class="info-item">• Tiket akan otomatis tersedia setelah pembayaran dikonfirmasi oleh admin</div>
                <div class="info-item">• Proses konfirmasi biasanya memakan waktu 1-24 jam</div>
                <div class="info-item">• Anda akan mendapat notifikasi ketika tiket sudah siap</div>
            </div>
        </div>
    </div>

    <!-- Ticket Detail Modal -->
    <div id="ticketModal" class="ticket-modal hidden">
        <div class="modal-overlay" onclick="closeTicketModal()"></div>
        <div class="modal-content">
            <!-- Physical Ticket Design -->
            <div class="physical-ticket">
                <!-- Left Side - Event Info -->
                <div class="ticket-left">
                    <div class="ticket-price">#{{ $ticket->pemesanan->kategori_tiket->harga ?? '525' }}</div>
                    
                    <div class="event-details">
                        <div class="event-date">
                            {{ $ticket->pemesanan->event->tanggal_event ? \Carbon\Carbon::parse($ticket->pemesanan->event->tanggal_event)->format('d M Y') : '26 Friday' }}
                        </div>
                        <div class="event-time">
                            Door Open: {{ $ticket->pemesanan->event->waktu_mulai ?? '7:30pm' }}
                        </div>
                    </div>

                    <div class="ticket-brand">
                        <div class="brand-logo">EVENT<br>TICKET</div>
                        <div class="brand-gradient"></div>
                    </div>

                    <div class="event-lineup">
                        <div class="special-night">Special Night</div>
                        <div class="lineup-title">EVENT<br>TICKET</div>
                        <div class="dj-list">
                            <div>1st {{ $ticket->pemesanan->event->nama_event ?? 'Konser Music Av7' }}</div>
                            <div>2nd DJ Sonny</div>
                            <div>3rd DJ NAKIR</div>
                        </div>
                    </div>

                    <div class="venue-info">
                        <div class="venue-address">{{ $ticket->pemesanan->event->lokasi ?? 'Your Location Address Here' }}</div>
                        <div class="venue-contact">Contact: 0812-3456-7890</div>
                        <div class="venue-website">www.tiketevent.com</div>
                    </div>

                    <div class="barcode-left">
                        <svg class="barcode" viewBox="0 0 100 20">
                            <rect x="2" y="0" width="1" height="20" fill="black"/>
                            <rect x="5" y="0" width="2" height="20" fill="black"/>
                            <rect x="9" y="0" width="1" height="20" fill="black"/>
                            <rect x="12" y="0" width="3" height="20" fill="black"/>
                            <rect x="17" y="0" width="1" height="20" fill="black"/>
                            <rect x="20" y="0" width="2" height="20" fill="black"/>
                            <rect x="24" y="0" width="1" height="20" fill="black"/>
                            <rect x="27" y="0" width="2" height="20" fill="black"/>
                            <rect x="31" y="0" width="1" height="20" fill="black"/>
                            <rect x="34" y="0" width="3" height="20" fill="black"/>
                        </svg>
                    </div>

                    <div class="sponsor">Sponsor</div>
                </div>

                <!-- Right Side - Ticket Stub -->
                <div class="ticket-right">
                    <div class="ticket-header-right">
                        <div class="special-night-right">SPECIAL NIGHT</div>
                        <div class="event-ticket-title">EVENT TICKET</div>
                    </div>

                    <div class="seat-info">
                        <div class="seat-label">Seat Information</div>
                        <div class="seat-details">
                            <div class="seat-row">
                                <span class="seat-key">VIP</span>
                                <span class="seat-value">: {{ $ticket->pemesanan->kategori_tiket->nama_kategori ?? '25% Balcony Pass' }}</span>
                            </div>
                            <div class="seat-row">
                                <span class="seat-key">GATE</span>
                                <span class="seat-value">: {{ $ticket->gate ?? '30' }}</span>
                            </div>
                            <div class="seat-row">
                                <span class="seat-key">ROW</span>
                                <span class="seat-value">: {{ $ticket->row ?? '15' }}</span>
                            </div>
                            <div class="seat-row">
                                <span class="seat-key">SEAT</span>
                                <span class="seat-value">: {{ $ticket->seat ?? 'A-4' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="barcode-right">
                        <svg class="barcode" viewBox="0 0 80 40">
                            <rect x="2" y="0" width="1" height="40" fill="black"/>
                            <rect x="5" y="0" width="2" height="40" fill="black"/>
                            <rect x="9" y="0" width="1" height="40" fill="black"/>
                            <rect x="12" y="0" width="3" height="40" fill="black"/>
                            <rect x="17" y="0" width="1" height="40" fill="black"/>
                            <rect x="20" y="0" width="2" height="40" fill="black"/>
                            <rect x="24" y="0" width="1" height="40" fill="black"/>
                            <rect x="27" y="0" width="2" height="40" fill="black"/>
                            <rect x="31" y="0" width="1" height="40" fill="black"/>
                            <rect x="34" y="0" width="3" height="40" fill="black"/>
                            <rect x="39" y="0" width="1" height="40" fill="black"/>
                            <rect x="42" y="0" width="2" height="40" fill="black"/>
                            <rect x="46" y="0" width="1" height="40" fill="black"/>
                            <rect x="49" y="0" width="3" height="40" fill="black"/>
                            <rect x="54" y="0" width="1" height="40" fill="black"/>
                            <rect x="57" y="0" width="2" height="40" fill="black"/>
                            <rect x="61" y="0" width="1" height="40" fill="black"/>
                            <rect x="64" y="0" width="3" height="40" fill="black"/>
                            <rect x="69" y="0" width="1" height="40" fill="black"/>
                            <rect x="72" y="0" width="2" height="40" fill="black"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="ticket-actions">
                <button class="action-button download-btn" onclick="downloadTicket()">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-4-4m4 4l4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Download
                </button>
                <button class="action-button share-btn" onclick="shareTicket()">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                    </svg>
                    Share
                </button>
                <button class="action-button close-btn" onclick="closeTicketModal()">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Close
                </button>
            </div>
        </div>
    </div>

    <style>
        /* Mobile Ticket View Styles */
        .mobile-ticket-view {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .ticket-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            padding-top: 2rem;
            color: white;
        }

        .back-button {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
        }

        .header-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: white;
        }

        .view-all-button {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            color: white;
            font-size: 0.875rem;
            cursor: pointer;
        }

        .status-banner {
            margin: 1rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 1rem;
            backdrop-filter: blur(10px);
        }

        .status-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .status-icon {
            font-size: 1.5rem;
        }

        .status-title {
            color: white;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .status-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.875rem;
        }

        .main-ticket-card {
            margin: 1rem;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .main-ticket-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .success-icon {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 1;
        }

        .ticket-code {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            font-family: monospace;
            position: relative;
            z-index: 1;
        }

        .event-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .payment-status {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .payment-message {
            font-size: 0.875rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            line-height: 1.4;
            position: relative;
            z-index: 1;
        }

        .view-ticket-button {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 0.875rem 2rem;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
        }

        .view-ticket-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .info-section {
            margin: 1rem;
            background: white;
            border-radius: 12px;
            padding: 1rem;
        }

        .info-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .info-icon {
            font-size: 1.25rem;
        }

        .info-title {
            font-weight: 600;
            color: #333;
        }

        .info-content {
            color: #666;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .info-item {
            margin-bottom: 0.5rem;
        }

        /* Ticket Modal Styles */
        .ticket-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            position: relative;
            z-index: 1001;
            max-width: 900px;
            width: 100%;
        }

        /* Physical Ticket Design */
        .physical-ticket {
            display: flex;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            margin-bottom: 1rem;
            min-height: 300px;
        }

        .ticket-left {
            flex: 2;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
            color: white;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .ticket-left::before {
            content: '';
            position: absolute;
            top: 20%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, #e91e63, #9c27b0);
            border-radius: 50%;
            opacity: 0.8;
        }

        .ticket-price {
            background: #e91e63;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .event-details {
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .event-date {
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .event-time {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .ticket-brand {
            position: absolute;
            top: 1rem;
            right: 1rem;
            text-align: right;
            z-index: 2;
        }

        .brand-logo {
            font-size: 0.75rem;
            font-weight: bold;
            line-height: 1.2;
        }

        .event-lineup {
            margin: 2rem 0;
            position: relative;
            z-index: 2;
        }

        .special-night {
            font-size: 0.75rem;
            opacity: 0.8;
            margin-bottom: 0.5rem;
        }

        .lineup-title {
            font-size: 2rem;
            font-weight: bold;
            line-height: 0.9;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #e91e63, #9c27b0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .dj-list {
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .venue-info {
            position: absolute;
            bottom: 3rem;
            left: 1.5rem;
            font-size: 0.75rem;
            line-height: 1.3;
            opacity: 0.8;
            z-index: 2;
        }

        .barcode-left {
            position: absolute;
            bottom: 1rem;
            left: 1.5rem;
            z-index: 2;
        }

        .barcode {
            width: 80px;
            height: 20px;
        }

        .sponsor {
            position: absolute;
            bottom: 1rem;
            right: 1.5rem;
            font-size: 0.75rem;
            opacity: 0.6;
            z-index: 2;
        }

        .ticket-right {
            flex: 1;
            background: white;
            padding: 1.5rem;
            border-left: 2px dashed #ddd;
            display: flex;
            flex-direction: column;
        }

        .ticket-header-right {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .special-night-right {
            color: #e91e63;
            font-size: 0.75rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .event-ticket-title {
            color: #333;
            font-size: 1rem;
            font-weight: bold;
        }

        .seat-info {
            flex: 1;
        }

        .seat-label {
            color: #666;
            font-size: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .seat-details {
            font-size: 0.875rem;
        }

        .seat-row {
            display: flex;
            margin-bottom: 0.5rem;
            align-items: center;
        }

        .seat-key {
            font-weight: bold;
            color: #333;
            min-width: 40px;
        }

        .seat-value {
            color: #666;
        }

        .barcode-right {
            margin-top: auto;
            text-align: center;
        }

        /* Action Buttons */
        .ticket-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        .action-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .download-btn {
            background: #4CAF50;
            color: white;
        }

        .download-btn:hover {
            background: #45a049;
        }

        .share-btn {
            background: #2196F3;
            color: white;
        }

        .share-btn:hover {
            background: #1976D2;
        }

        .close-btn {
            background: #f44336;
            color: white;
        }

        .close-btn:hover {
            background: #d32f2f;
        }

        .hidden {
            display: none !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .physical-ticket {
                flex-direction: column;
                min-height: auto;
            }

            .ticket-left {
                min-height: 300px;
            }

            .ticket-right {
                border-left: none;
                border-top: 2px dashed #ddd;
            }

            .ticket-actions {
                flex-direction: column;
            }

            .action-button {
                justify-content: center;
            }
        }
    </style>

    <script>
        function showTicketDetail() {
            document.getElementById('ticketModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeTicketModal() {
            document.getElementById('ticketModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function downloadTicket() {
            // Implement download functionality
            alert('Download tiket akan segera tersedia');
        }

        function shareTicket() {
            const ticketCode = '{{ $ticket->kode_tiket ?? "BK0W03RIIX" }}';
            
            if (navigator.share) {
                navigator.share({
                    title: 'Tiket Event',
                    text: `Tiket saya: ${ticketCode}`,
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(`Tiket: ${ticketCode}`);
                alert('Kode tiket disalin ke clipboard');
            }
        }

        // Close modal when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeTicketModal();
            }
        });
    </script>
</body>
</html>