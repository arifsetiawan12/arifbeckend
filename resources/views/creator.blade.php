<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Creator - Tiket Event</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #1a202c;
        }

        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-outline {
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-outline:hover {
            background: #667eea;
            color: white;
        }

        /* Main Content */
        .container {
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 4rem;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .profile-header h1 {
            font-size: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .profile-subtitle {
            color: #718096;
            font-size: 1.1rem;
        }

        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .info-item {
            background: #f7fafc;
            padding: 1.5rem;
            border-radius: 16px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            font-size: 0.875rem;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.25rem;
            color: #2d3748;
            font-weight: 600;
        }

        .about-section {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e2e8f0;
        }

        .about-section h2 {
            font-size: 1.5rem;
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .about-section p {
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .tech-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 2rem;
            color: white;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            .profile-card {
                padding: 2rem 1.5rem;
            }

            .profile-header h1 {
                font-size: 1.5rem;
            }

            .profile-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <div class="logo">🎫 Tiket Event</div>
            <div class="nav-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">👥 Development Team</h1>
                <p class="profile-subtitle">Sistem Manajemen Event & Tiket</p>
            </div>

            <!-- Team Members Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin: 3rem 0;">
                
                <!-- Member 1: Arif Setiawan -->
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 2rem; color: white; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="text-align: center;">
                        <div style="width: 100px; height: 100px; border-radius: 50%; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 3rem; border: 3px solid rgba(255, 255, 255, 0.3);">
                            👨‍💻
                        </div>
                        <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Arif Setiawan</h3>
                        <p style="opacity: 0.9; margin-bottom: 1.5rem; font-size: 0.95rem;">Full Stack Developer</p>
                        
                        <div style="background: rgba(255, 255, 255, 0.15); padding: 1rem; border-radius: 12px; text-align: left; backdrop-filter: blur(10px);">
                            <div style="margin-bottom: 0.75rem;">
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">NOBP</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">2210018</div>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Jurusan</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">Sistem Informasi</div>
                            </div>
                            <div>
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Role</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">Lead Developer</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member 2: Fadhil Alhabib -->
                <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; padding: 2rem; color: white; box-shadow: 0 10px 30px rgba(240, 147, 251, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="text-align: center;">
                        <div style="width: 100px; height: 100px; border-radius: 50%; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 3rem; border: 3px solid rgba(255, 255, 255, 0.3);">
                            👨‍💼
                        </div>
                        <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Fadhil Alhabib</h3>
                        <p style="opacity: 0.9; margin-bottom: 1.5rem; font-size: 0.95rem;">Backend Developer</p>
                        
                        <div style="background: rgba(255, 255, 255, 0.15); padding: 1rem; border-radius: 12px; text-align: left; backdrop-filter: blur(10px);">
                            <div style="margin-bottom: 0.75rem;">
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">NOBP</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">-</div>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Jurusan</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">Sistem Informasi</div>
                            </div>
                            <div>
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Role</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">Backend Developer</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member 3: Kelvin Andika -->
                <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px; padding: 2rem; color: white; box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="text-align: center;">
                        <div style="width: 100px; height: 100px; border-radius: 50%; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 3rem; border: 3px solid rgba(255, 255, 255, 0.3);">
                            👨‍🎨
                        </div>
                        <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Kelvin Andika</h3>
                        <p style="opacity: 0.9; margin-bottom: 1.5rem; font-size: 0.95rem;">UI/UX Designer</p>
                        
                        <div style="background: rgba(255, 255, 255, 0.15); padding: 1rem; border-radius: 12px; text-align: left; backdrop-filter: blur(10px);">
                            <div style="margin-bottom: 0.75rem;">
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">NOBP</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">-</div>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Jurusan</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">Sistem Informasi</div>
                            </div>
                            <div>
                                <div style="font-size: 0.75rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Role</div>
                                <div style="font-size: 1.1rem; font-weight: 600;">UI/UX Designer</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="about-section">
                <h2>📝 Tentang Program</h2>
                <p>
                    <strong>Sistem Manajemen Event & Tiket</strong> adalah aplikasi web yang dirancang untuk memudahkan 
                    pengelolaan event dan penjualan tiket secara online. Sistem ini dibangun dengan teknologi modern 
                    untuk memberikan pengalaman terbaik bagi admin dan customer.
                </p>
                <p>
                    Program ini dikembangkan sebagai bagian dari tugas akhir/project di Jurusan Sistem Informasi, 
                    dengan fokus pada implementasi sistem informasi yang user-friendly, secure, dan scalable.
                </p>

                <h2 style="margin-top: 2rem;">🚀 Fitur Utama</h2>
                <p>
                    ✅ <strong>Multi-Role System</strong> - Admin dan Customer dengan akses berbeda<br>
                    ✅ <strong>Event Management</strong> - CRUD event dengan kategori tiket<br>
                    ✅ <strong>Image Upload</strong> - Banner event dengan image editor<br>
                    ✅ <strong>Modern UI/UX</strong> - Desain gradient yang menarik dan responsive<br>
                    ✅ <strong>Real-time Data</strong> - Dashboard dengan statistik event<br>
                    ✅ <strong>Secure Authentication</strong> - Login system dengan role validation
                </p>

                <h2 style="margin-top: 2rem;">💻 Technology Stack</h2>
                <div class="tech-stack">
                    <span class="tech-badge">Laravel 10</span>
                    <span class="tech-badge">PHP 8+</span>
                    <span class="tech-badge">Filament Admin</span>
                    <span class="tech-badge">MySQL</span>
                    <span class="tech-badge">Blade Templates</span>
                    <span class="tech-badge">Tailwind CSS</span>
                    <span class="tech-badge">JavaScript</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Tiket Event - Developed by Development Team</p>
        <p style="margin-top: 0.5rem; opacity: 0.8;">Arif Setiawan • Fadhil Alhabib • Kelvin Andika</p>
        <p style="margin-top: 0.25rem; opacity: 0.7; font-size: 0.9rem;">Sistem Informasi</p>
    </footer>
</body>
</html>
