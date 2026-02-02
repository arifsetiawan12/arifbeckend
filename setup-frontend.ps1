# ============================================
# Script Otomatis Setup Frontend React (PowerShell)
# Untuk Sistem Tiket Event
# ============================================

Write-Host "🚀 Memulai setup frontend React..." -ForegroundColor Green
Write-Host ""

# 1. Buat project React dengan Vite
Write-Host "📦 Membuat project React dengan Vite + TypeScript..." -ForegroundColor Cyan
npm create vite@latest tiket-event-frontend -- --template react-ts

# Masuk ke folder project
Set-Location tiket-event-frontend

# 2. Install dependencies
Write-Host ""
Write-Host "📥 Menginstall dependencies..." -ForegroundColor Cyan
npm install

Write-Host ""
Write-Host "📥 Menginstall dependencies tambahan..." -ForegroundColor Cyan
npm install axios react-router-dom zustand react-hook-form zod @hookform/resolvers date-fns qrcode.react react-hot-toast

# 3. Install Tailwind CSS (optional)
Write-Host ""
Write-Host "🎨 Menginstall Tailwind CSS..." -ForegroundColor Cyan
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p

# 4. Buat file .env
Write-Host ""
Write-Host "⚙️  Membuat file .env..." -ForegroundColor Cyan
@"
VITE_API_BASE_URL=http://127.0.0.1:8000/api
VITE_APP_NAME=Tiket Event
"@ | Out-File -FilePath .env -Encoding UTF8

# 5. Buat struktur folder
Write-Host ""
Write-Host "📁 Membuat struktur folder..." -ForegroundColor Cyan
$folders = @(
    "src/api",
    "src/components/common",
    "src/components/layout",
    "src/components/events",
    "src/components/pemesanan",
    "src/components/tiket",
    "src/hooks",
    "src/pages/auth",
    "src/pages/customer",
    "src/pages/organizer",
    "src/store",
    "src/types",
    "src/utils"
)

foreach ($folder in $folders) {
    New-Item -ItemType Directory -Force -Path $folder | Out-Null
}

# 6. Copy files dari backend
Write-Host ""
Write-Host "📋 Menyalin file dari backend..." -ForegroundColor Cyan
Copy-Item ..\tiket-event-backend\frontend-examples\types.ts -Destination src\types\
Copy-Item ..\tiket-event-backend\frontend-examples\api-services.ts -Destination src\api\

# 7. Setup Tailwind CSS
Write-Host ""
Write-Host "🎨 Konfigurasi Tailwind CSS..." -ForegroundColor Cyan
@"
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
"@ | Out-File -FilePath tailwind.config.js -Encoding UTF8

@"
@tailwind base;
@tailwind components;
@tailwind utilities;
"@ | Out-File -FilePath src\index.css -Encoding UTF8

# 8. Buat authStore
Write-Host ""
Write-Host "🔐 Membuat auth store..." -ForegroundColor Cyan
@"
import { create } from 'zustand';
import { persist } from 'zustand/middleware';

interface User {
  id: number;
  name: string;
  email: string;
  role: 'customer' | 'organizer' | 'admin';
}

interface AuthState {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  login: (user: User, token: string) => void;
  logout: () => void;
  updateUser: (user: User) => void;
}

export const useAuthStore = create<AuthState>()(
  persist(
    (set) => ({
      user: null,
      token: null,
      isAuthenticated: false,
      login: (user, token) => {
        localStorage.setItem('token', token);
        set({ user, token, isAuthenticated: true });
      },
      logout: () => {
        localStorage.removeItem('token');
        set({ user: null, token: null, isAuthenticated: false });
      },
      updateUser: (user) => set({ user }),
    }),
    {
      name: 'auth-storage',
    }
  )
);
"@ | Out-File -FilePath src\store\authStore.ts -Encoding UTF8

# 9. Buat ProtectedRoute
Write-Host ""
Write-Host "🛡️  Membuat Protected Route..." -ForegroundColor Cyan
@"
import { Navigate, Outlet } from 'react-router-dom';
import { useAuthStore } from '../store/authStore';

interface ProtectedRouteProps {
  allowedRoles?: ('customer' | 'organizer' | 'admin')[];
}

export const ProtectedRoute = ({ allowedRoles }: ProtectedRouteProps) => {
  const { isAuthenticated, user } = useAuthStore();

  if (!isAuthenticated) {
    return <Navigate to="/login" replace />;
  }

  if (allowedRoles && user && !allowedRoles.includes(user.role)) {
    return <Navigate to="/" replace />;
  }

  return <Outlet />;
};
"@ | Out-File -FilePath src\components\ProtectedRoute.tsx -Encoding UTF8

# 10. Buat halaman Login (simplified version)
Write-Host ""
Write-Host "📄 Membuat halaman Login..." -ForegroundColor Cyan
@"
import { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import toast from 'react-hot-toast';
import { authApi } from '../../api/api-services';
import { useAuthStore } from '../../store/authStore';

export default function Login() {
  const navigate = useNavigate();
  const { login } = useAuthStore();
  const [isLoading, setIsLoading] = useState(false);
  const [formData, setFormData] = useState({ email: '', password: '' });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    
    try {
      const response = await authApi.login(formData);
      login(response.data.user, response.data.token);
      toast.success('Login berhasil!');
      
      if (response.data.user.role === 'organizer' || response.data.user.role === 'admin') {
        navigate('/organizer/dashboard');
      } else {
        navigate('/');
      }
    } catch (error: any) {
      toast.error(error.response?.data?.message || 'Login gagal');
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600">
      <div className="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8 m-4">
        <h2 className="text-3xl font-bold text-center mb-8 text-gray-800">Login</h2>
        
        <form onSubmit={handleSubmit} className="space-y-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              type="email"
              required
              value={formData.email}
              onChange={(e) => setFormData({ ...formData, email: e.target.value })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
              placeholder="john@example.com"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input
              type="password"
              required
              value={formData.password}
              onChange={(e) => setFormData({ ...formData, password: e.target.value })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
              placeholder="••••••••"
            />
          </div>

          <button
            type="submit"
            disabled={isLoading}
            className="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-purple-700 transition disabled:opacity-50"
          >
            {isLoading ? 'Loading...' : 'Login'}
          </button>
        </form>

        <p className="mt-6 text-center text-sm text-gray-600">
          Belum punya akun?{' '}
          <Link to="/register" className="text-blue-600 hover:text-blue-500 font-semibold">
            Daftar di sini
          </Link>
        </p>
      </div>
    </div>
  );
}
"@ | Out-File -FilePath src\pages\auth\Login.tsx -Encoding UTF8

# 11. Buat halaman Register
Write-Host ""
Write-Host "📄 Membuat halaman Register..." -ForegroundColor Cyan
@"
import { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import toast from 'react-hot-toast';
import { authApi } from '../../api/api-services';

export default function Register() {
  const navigate = useNavigate();
  const [isLoading, setIsLoading] = useState(false);
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
    no_telepon: '',
    role: 'customer' as 'customer' | 'organizer',
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    
    try {
      await authApi.register(formData);
      toast.success('Registrasi berhasil! Silakan login.');
      navigate('/login');
    } catch (error: any) {
      toast.error(error.response?.data?.message || 'Registrasi gagal');
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600">
      <div className="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8 m-4">
        <h2 className="text-3xl font-bold text-center mb-8 text-gray-800">Register</h2>
        
        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Nama</label>
            <input
              type="text"
              required
              value={formData.name}
              onChange={(e) => setFormData({ ...formData, name: e.target.value })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              type="email"
              required
              value={formData.email}
              onChange={(e) => setFormData({ ...formData, email: e.target.value })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input
              type="password"
              required
              minLength={6}
              value={formData.password}
              onChange={(e) => setFormData({ ...formData, password: e.target.value })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
            <input
              type="tel"
              value={formData.no_telepon}
              onChange={(e) => setFormData({ ...formData, no_telepon: e.target.value })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Role</label>
            <select
              value={formData.role}
              onChange={(e) => setFormData({ ...formData, role: e.target.value as 'customer' | 'organizer' })}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
            >
              <option value="customer">Customer</option>
              <option value="organizer">Organizer</option>
            </select>
          </div>

          <button
            type="submit"
            disabled={isLoading}
            className="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-purple-700 transition disabled:opacity-50"
          >
            {isLoading ? 'Loading...' : 'Register'}
          </button>
        </form>

        <p className="mt-6 text-center text-sm text-gray-600">
          Sudah punya akun?{' '}
          <Link to="/login" className="text-blue-600 hover:text-blue-500 font-semibold">
            Login di sini
          </Link>
        </p>
      </div>
    </div>
  );
}
"@ | Out-File -FilePath src\pages\auth\Register.tsx -Encoding UTF8

# 12. Buat halaman Home
Write-Host ""
Write-Host "📄 Membuat halaman Home..." -ForegroundColor Cyan
@"
export default function Home() {
  return (
    <div className="min-h-screen bg-gray-50">
      <div className="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div className="container mx-auto px-4 text-center">
          <h1 className="text-5xl font-bold mb-4">Selamat Datang di Tiket Event</h1>
          <p className="text-xl">Temukan event terbaik di sekitar Anda</p>
        </div>
      </div>
      
      <div className="container mx-auto px-4 py-12">
        <h2 className="text-3xl font-bold mb-8">Event Tersedia</h2>
        <p className="text-gray-600">Halaman home sedang dalam pengembangan...</p>
      </div>
    </div>
  );
}
"@ | Out-File -FilePath src\pages\customer\Home.tsx -Encoding UTF8

# 13. Update main.tsx
Write-Host ""
Write-Host "⚙️  Update main.tsx..." -ForegroundColor Cyan
@"
import React from 'react'
import ReactDOM from 'react-dom/client'
import { RouterProvider, createBrowserRouter } from 'react-router-dom'
import { Toaster } from 'react-hot-toast'
import './index.css'

import Login from './pages/auth/Login'
import Register from './pages/auth/Register'
import Home from './pages/customer/Home'

const router = createBrowserRouter([
  {
    path: '/login',
    element: <Login />,
  },
  {
    path: '/register',
    element: <Register />,
  },
  {
    path: '/',
    element: <Home />,
  },
])

ReactDOM.createRoot(document.getElementById('root')!).render(
  <React.StrictMode>
    <RouterProvider router={router} />
    <Toaster position="top-right" />
  </React.StrictMode>,
)
"@ | Out-File -FilePath src\main.tsx -Encoding UTF8

Write-Host ""
Write-Host "✅ Setup selesai!" -ForegroundColor Green
Write-Host ""
Write-Host "📝 Langkah selanjutnya:" -ForegroundColor Yellow
Write-Host "1. cd tiket-event-frontend" -ForegroundColor White
Write-Host "2. npm run dev" -ForegroundColor White
Write-Host ""
Write-Host "🚀 Frontend akan berjalan di: http://localhost:5173" -ForegroundColor Cyan
Write-Host "🔧 Pastikan backend berjalan di: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "Happy Coding! 🎉" -ForegroundColor Green
