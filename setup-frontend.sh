#!/bin/bash

# ============================================
# Script Otomatis Setup Frontend React
# Untuk Sistem Tiket Event
# ============================================

echo "🚀 Memulai setup frontend React..."
echo ""

# 1. Buat project React dengan Vite
echo "📦 Membuat project React dengan Vite + TypeScript..."
npm create vite@latest tiket-event-frontend -- --template react-ts

# Masuk ke folder project
cd tiket-event-frontend

# 2. Install dependencies
echo ""
echo "📥 Menginstall dependencies..."
npm install

echo ""
echo "📥 Menginstall dependencies tambahan..."
npm install axios react-router-dom zustand react-hook-form zod @hookform/resolvers date-fns qrcode.react react-hot-toast

# 3. Install Tailwind CSS (optional)
echo ""
echo "🎨 Menginstall Tailwind CSS..."
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p

# 4. Buat file .env
echo ""
echo "⚙️  Membuat file .env..."
cat > .env << 'EOF'
VITE_API_BASE_URL=http://127.0.0.1:8000/api
VITE_APP_NAME=Tiket Event
EOF

# 5. Buat struktur folder
echo ""
echo "📁 Membuat struktur folder..."
mkdir -p src/api
mkdir -p src/components/common
mkdir -p src/components/layout
mkdir -p src/components/events
mkdir -p src/components/pemesanan
mkdir -p src/components/tiket
mkdir -p src/hooks
mkdir -p src/pages/auth
mkdir -p src/pages/customer
mkdir -p src/pages/organizer
mkdir -p src/store
mkdir -p src/types
mkdir -p src/utils

# 6. Copy files dari backend
echo ""
echo "📋 Menyalin file dari backend..."
cp ../tiket-event-backend/frontend-examples/types.ts src/types/
cp ../tiket-event-backend/frontend-examples/api-services.ts src/api/

# 7. Setup Tailwind CSS
echo ""
echo "🎨 Konfigurasi Tailwind CSS..."
cat > tailwind.config.js << 'EOF'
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
EOF

# Update index.css
cat > src/index.css << 'EOF'
@tailwind base;
@tailwind components;
@tailwind utilities;
EOF

# 8. Buat authStore
echo ""
echo "🔐 Membuat auth store..."
cat > src/store/authStore.ts << 'EOF'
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
EOF

# 9. Buat ProtectedRoute
echo ""
echo "🛡️  Membuat Protected Route..."
cat > src/components/ProtectedRoute.tsx << 'EOF'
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
EOF

# 10. Buat halaman Login
echo ""
echo "📄 Membuat halaman Login..."
cat > src/pages/auth/Login.tsx << 'EOF'
import { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import toast from 'react-hot-toast';
import { authApi } from '../../api/api-services';
import { useAuthStore } from '../../store/authStore';

const loginSchema = z.object({
  email: z.string().email('Email tidak valid'),
  password: z.string().min(6, 'Password minimal 6 karakter'),
});

type LoginFormData = z.infer<typeof loginSchema>;

export default function Login() {
  const navigate = useNavigate();
  const { login } = useAuthStore();
  const [isLoading, setIsLoading] = useState(false);

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<LoginFormData>({
    resolver: zodResolver(loginSchema),
  });

  const onSubmit = async (data: LoginFormData) => {
    setIsLoading(true);
    try {
      const response = await authApi.login(data);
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
        
        <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Email
            </label>
            <input
              type="email"
              {...register('email')}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
              placeholder="john@example.com"
            />
            {errors.email && (
              <p className="mt-1 text-sm text-red-600">{errors.email.message}</p>
            )}
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Password
            </label>
            <input
              type="password"
              {...register('password')}
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
              placeholder="••••••••"
            />
            {errors.password && (
              <p className="mt-1 text-sm text-red-600">{errors.password.message}</p>
            )}
          </div>

          <button
            type="submit"
            disabled={isLoading}
            className="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-purple-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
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
EOF

# 11. Buat halaman Register
echo ""
echo "📄 Membuat halaman Register..."
cat > src/pages/auth/Register.tsx << 'EOF'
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
EOF

# 12. Buat halaman Home
echo ""
echo "📄 Membuat halaman Home..."
cat > src/pages/customer/Home.tsx << 'EOF'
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
EOF

# 13. Update main.tsx
echo ""
echo "⚙️  Update main.tsx..."
cat > src/main.tsx << 'EOF'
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
EOF

echo ""
echo "✅ Setup selesai!"
echo ""
echo "📝 Langkah selanjutnya:"
echo "1. cd tiket-event-frontend"
echo "2. npm run dev"
echo ""
echo "🚀 Frontend akan berjalan di: http://localhost:5173"
echo "🔧 Pastikan backend berjalan di: http://127.0.0.1:8000"
echo ""
echo "Happy Coding! 🎉"
