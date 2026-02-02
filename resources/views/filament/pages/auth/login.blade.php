<x-filament-panels::page.simple>
    @php
        $brandName = filament()->getBrandName();
    @endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif !important;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            min-height: 100vh;
        }

        .fi-simple-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .fi-simple-page::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        .fi-simple-main {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(20px);
            border-radius: 24px !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
            padding: 3rem !important;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
            z-index: 1;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fi-simple-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #667eea);
            background-size: 200% 100%;
            animation: gradientShift 3s ease infinite;
            z-index: 2;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .fi-simple-header {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 3;
        }

        .fi-simple-heading {
            font-size: 2rem !important;
            font-weight: 800 !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.75rem !important;
            letter-spacing: -0.5px;
        }

        .fi-simple-subheading {
            color: #64748b !important;
            font-size: 0.95rem !important;
            font-weight: 500 !important;
            margin-top: 0.5rem !important;
        }

        .fi-input-wrp input,
        .fi-input {
            border: 2px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0.875rem 1rem !important;
            transition: all 0.3s ease !important;
            font-size: 0.95rem !important;
        }

        .fi-input-wrp input:focus,
        .fi-input:focus {
            border-color: #667eea !important;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1) !important;
            transform: translateY(-1px);
            outline: none !important;
        }

        .fi-btn-primary,
        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 0.875rem 1.5rem !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4) !important;
            transition: all 0.3s ease !important;
            position: relative;
            overflow: hidden;
            color: white !important;
        }

        .fi-btn-primary:hover,
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5) !important;
        }

        .fi-fo-field-wrp-label label {
            font-weight: 600 !important;
            color: #334155 !important;
            font-size: 0.875rem !important;
            margin-bottom: 0.5rem !important;
        }

        .fi-checkbox-wrp label {
            color: #475569 !important;
            font-weight: 500 !important;
        }

        @media (max-width: 640px) {
            .fi-simple-main {
                padding: 2rem 1.5rem !important;
                margin: 1rem !important;
            }
            .fi-simple-heading {
                font-size: 1.75rem !important;
            }
            .fi-simple-subheading {
                font-size: 0.875rem !important;
            }
        }

        /* Logo/Icon styling if present */
        .fi-simple-header img {
            max-width: 80px;
            margin: 0 auto 1rem;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }
    </style>

    <div class="fi-simple-header">
        <h1 class="fi-simple-heading">
            Web Event Backend
        </h1>
        <p class="fi-simple-subheading">
            Masuk ke panel admin untuk mengelola event Anda
        </p>
    </div>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    <x-filament-panels::form wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>
