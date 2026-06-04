<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Magang') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary-color: #3b82f6;
            --text-color: #1f2937;
            --light-text: #6b7280;
            --border-color: #e5e7eb;
            --error-color: #dc2626;
            --white: #ffffff;
            --bg-gradient: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Figtree', sans-serif;
            color: var(--text-color);
            background-image: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            line-height: 1.6;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1IiBoZWlnaHQ9IjUiPgo8cmVjdCB3aWR0aD0iNSIgaGVpZ2h0PSI1IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDUiPjwvcmVjdD4KPHBhdGggZD0iTTAgNUw1IDBaTTYgNEw0IDZaTS0xIDFMMSAtMVoiIHN0cm9rZT0iI2ZmZiIgc3Ryb2tlLXdpZHRoPSIxIiBzdHJva2Utb3BhY2l0eT0iMC4wNSI+PC9wYXRoPgo8L3N2Zz4=');
            opacity: 0.3;
            pointer-events: none;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .logo-container {
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--white);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: var(--transition);
        }

        .logo:hover {
            opacity: 0.9;
        }

        .logo-icon {
            width: 3rem;
            height: 3rem;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
            overflow: hidden;
            flex-shrink: 0;
            padding: 0.25rem;
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* atau object-fit: cover untuk cropping */
            display: block;
        }


        .auth-card {
            width: 100%;
            max-width: 28rem;
            background-color: var(--white);
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.15), 0 5px 10px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            overflow: hidden;
            position: relative;
            animation: fadeIn 0.5s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0.375rem;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .auth-card::after {
            content: '';
            position: absolute;
            bottom: 1rem;
            right: 1rem;
            width: 70px;
            height: 70px;
            background-image: url('{{ asset("/asset/images/Logo_Provinsi_Jawa_Tengah.png") }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: bottom right;
            opacity: 0.05;
            pointer-events: none;
            z-index: 0;
        }

        .auth-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            font-size: 0.9375rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: var(--transition);
            background-color: #f9fafb;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .form-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
            background-color: var(--white);
        }

        .form-error {
            color: var(--error-color);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: block;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .form-checkbox input {
            width: 1rem;
            height: 1rem;
            margin-right: 0.5rem;
            accent-color: var(--primary-color);
        }

        .form-checkbox label {
            font-size: 0.9375rem;
            color: var(--light-text);
        }

        .btn {
            display: inline-block;
            padding: 0.875rem 1.5rem;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            font-size: 1rem;
            width: 100%;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn:active {
            transform: translateY(0);
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            font-size: 0.9375rem;
        }

        .form-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .form-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--light-text);
            font-size: 0.875rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border-color);
        }

        .divider::before {
            margin-right: 1rem;
        }

        .divider::after {
            margin-left: 1rem;
        }

        .auth-footer {
            margin-top: 2rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.875rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            font-weight: 500;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .auth-card {
                padding: 1.5rem;
            }

            .form-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .auth-title {
                font-size: 1.25rem;
            }
        }

        /* Additional animations */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .pulse:hover {
            animation: pulse 1.5s infinite;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="logo-container">
            <a href="/" class="logo pulse">
                <div class="logo-icon">
                    <img src="{{ asset('asset/images/Logo_Provinsi_Jawa_Tengah.png') }}" alt="Logo E-Magang" class="h-9 w-auto block">
                </div>
                E-Magang
            </a>
        </div>

        <div class="auth-card">
            {{ $slot }}
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} E-Magang. All rights reserved.
        </div>
    </div>
</body>

</html>