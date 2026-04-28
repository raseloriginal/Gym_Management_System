<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITENAME; ?> — Premium Fitness Club</title>
    <meta name="description" content="Transform your body and mind at PowerGym. State-of-the-art equipment, certified trainers, and a community built for results.">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gym: {
                            orange: '#f97316',
                            'orange-dark': '#ea580c',
                            red: '#dc2626',
                            dark: '#0a0a0a',
                            'dark-2': '#111111',
                            'dark-3': '#1a1a1a',
                            'dark-4': '#222222',
                        }
                    },
                    fontFamily: {
                        heading: ['Barlow Condensed', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Only apply to body — not * so Font Awesome ::before icons work */
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.02em; }
        html { scroll-behavior: smooth; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: #f97316; border-radius: 3px; }

        /* Navbar glass */
        .nav-glass {
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(249, 115, 22, 0.15);
        }

        /* Animated underline */
        .nav-link {
            position: relative;
            padding-bottom: 4px;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 2px;
            background: #f97316;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }

        /* Orange glow btn */
        .btn-glow {
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.4);
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 0 35px rgba(249, 115, 22, 0.7);
            transform: translateY(-1px);
        }

        /* Gradient text */
        .text-gradient {
            background: linear-gradient(135deg, #f97316, #dc2626);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Section fade-in */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeInUp 0.8s ease forwards; }

        /* Pulse dot */
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.8); opacity: 0; }
        }
        .pulse-dot::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: #f97316;
            animation: pulse-ring 1.5s ease-out infinite;
        }

        /* Mobile menu */
        #mobile-menu { transition: all 0.3s ease; }
        #mobile-menu.hidden { display: none; }
    </style>
</head>
<body class="bg-gym-dark text-white overflow-x-hidden">

