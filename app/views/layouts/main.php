<!DOCTYPE html>
<html lang="en" class="h-full bg-gradient-to-br from-slate-50 to-blue-50 dark:from-slate-900 dark:to-slate-800 transition-colors duration-300" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradePro - <?= htmlspecialchars($title ?? 'Welcome') ?></title>
    <link href="/css/tailwind.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .fade-enter-active, .fade-leave-active {
            transition: opacity 0.2s;
        }
        .fade-enter-from, .fade-leave-to {
            opacity: 0;
        }
        
        /* Enhanced button styles */
        button {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        button[id*="saveBtn"], button[id*="cancelBtn"], #cancelPlanBtn, #executeBtn, #adjustBtn {
            padding: 10px 20px !important;
            border-radius: 8px !important;
            border: 1px solid transparent !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            color: white !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
            transition: all 0.2s ease !important;
        }
        
        button[id*="saveBtn"]:hover, button[id*="cancelBtn"]:hover, #cancelPlanBtn:hover, #executeBtn:hover, #adjustBtn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
        }
        
        #cancelPlanBtn {
            background: linear-gradient(135deg, #dc2626, #b91c1c) !important;
        }
        
        #executeBtn {
            background: linear-gradient(135deg, #059669, #047857) !important;
        }
        
        /* Dark mode styles */
        .dark #cancelPlanBtn {
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
        }
        
        .dark #executeBtn {
            background: linear-gradient(135deg, #10b981, #059669) !important;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        .dark ::-webkit-scrollbar-track {
            background: #334155;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #64748b;
        }
        .dark ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="h-full text-gray-900 dark:text-gray-100" x-data="{ mobileMenuOpen: false, darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }" @load="$watch('darkMode', value => localStorage.setItem('darkMode', value))">
    <!-- Navigation -->
    <nav class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-md shadow-lg border-b border-gray-200/50 dark:border-slate-700/50 sticky top-0 z-40 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3 shadow-lg">
                            <i class="fas fa-chart-line text-white text-sm"></i>
                        </div>
                        <a href="/" class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent hover:from-blue-700 hover:to-purple-700 transition-all duration-300">TradePro</a>
                    </div>
                    <div class="hidden sm:ml-8 sm:flex sm:space-x-1">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/dashboard" class="relative px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-primary-50 dark:hover:bg-slate-800 hover:text-primary-600 dark:hover:text-primary-400 group">
                                <i class="fas fa-tachometer-alt mr-2 text-primary-500 group-hover:scale-110 transition-transform"></i>
                                Dashboard
                                <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-200"></div>
                            </a>
                            <a href="/trade/plans" class="relative px-3 py-2 rounded-lg text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-50 dark:hover:bg-slate-800 transition-all duration-200 group">
                                <i class="fas fa-list mr-2 text-gray-400 group-hover:text-primary-500 group-hover:scale-110 transition-all"></i>
                                My Plans
                                <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-primary-500 group-hover:w-full transition-all duration-200"></div>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Dark Mode Toggle -->
                        <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-slate-800 transition-all duration-200" title="Toggle dark mode">
                            <i x-show="!darkMode" class="fas fa-moon text-lg"></i>
                            <i x-show="darkMode" class="fas fa-sun text-lg text-yellow-400"></i>
                        </button>
                        <div class="relative ml-3" x-data="{ open: false }">
                            <button @click="open = !open" type="button" class="flex items-center space-x-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-4 py-2 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                                <div class="h-6 w-6 rounded-full bg-white/20 flex items-center justify-center">
                                    <i class="fas fa-user text-xs"></i>
                                </div>
                                <span class="text-sm font-medium"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
                                <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" class="origin-top-right absolute right-0 mt-2 w-56 rounded-xl shadow-2xl bg-white dark:bg-slate-800 ring-1 ring-black ring-opacity-5 focus:outline-none z-50 border border-gray-100 dark:border-slate-700" role="menu" aria-orientation="vertical" tabindex="-1">
                                <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-700 rounded-t-xl bg-gradient-to-r from-primary-50 to-blue-50 dark:from-slate-700 dark:to-slate-600">
                                    <div class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></div>
                                    <div class="text-xs text-gray-500 dark:text-gray-300 truncate"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></div>
                                </div>
                                <div class="py-1">
                                    <a href="/profile" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700 hover:text-primary-600 dark:hover:text-primary-400 transition-colors" role="menuitem" tabindex="-1">
                                        <i class="fas fa-user-circle mr-3 w-4 text-center"></i> Your Profile
                                    </a>
                                    <a href="/settings" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700 hover:text-primary-600 dark:hover:text-primary-400 transition-colors" role="menuitem" tabindex="-1">
                                        <i class="fas fa-cog mr-3 w-4 text-center"></i> Settings
                                    </a>
                                    <a href="/logout" class="flex items-center px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" role="menuitem" tabindex="-1">
                                        <i class="fas fa-sign-out-alt mr-3 w-4 text-center"></i> Sign out
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Dark Mode Toggle for non-logged users -->
                        <button @click="darkMode = !darkMode" class="p-2 mr-2 rounded-lg text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-slate-800 transition-all duration-200" title="Toggle dark mode">
                            <i x-show="!darkMode" class="fas fa-moon text-lg"></i>
                            <i x-show="darkMode" class="fas fa-sun text-lg text-yellow-400"></i>
                        </button>
                        <div class="flex space-x-3">
                            <a href="/login" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 shadow-sm hover:shadow-md">
                                <i class="fas fa-sign-in-alt mr-2"></i> Sign in
                            </a>
                            <a href="/register" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                                <i class="fas fa-user-plus mr-2"></i> Sign up
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500">
                        <span class="sr-only">Open main menu</span>
                        <i x-show="!mobileMenuOpen" class="fas fa-bars h-6 w-6"></i>
                        <i x-show="mobileMenuOpen" class="fas fa-times h-6 w-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu, show/hide based on menu state. -->
        <div x-show="mobileMenuOpen" class="sm:hidden" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/dashboard" class="bg-primary-50 border-primary-500 text-primary-700 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">
                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                    </a>
                    <a href="/trade/plans" class="border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">
                        <i class="fas fa-list mr-2"></i> My Plans
                    </a>
                    <div class="pt-4 pb-3 border-t border-gray-200">
                        <div class="flex items-center px-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <div class="text-base font-medium text-gray-800"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></div>
                                <div class="text-sm font-medium text-gray-500"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></div>
                            </div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <a href="/profile" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-user-circle mr-2"></i> Your Profile
                            </a>
                            <a href="/settings" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i> Settings
                            </a>
                            <a href="/logout" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i> Sign out
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/login" class="bg-primary-50 border-primary-500 text-primary-700 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">
                        Sign in
                    </a>
                    <a href="/register" class="border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">
                        Create account
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8 min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Flash Messages -->
            <?php if (isset($_SESSION['message'])): ?>
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 transform translate-y-2 scale-95"
                     class="mb-6 rounded-xl p-4 shadow-lg border border-opacity-20 <?= 
                         $_SESSION['message_type'] === 'success' ? 'bg-green-50 dark:bg-green-900/20 text-green-800 dark:text-green-200 border-green-200 dark:border-green-800' : 
                         ($_SESSION['message_type'] === 'error' ? 'bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-200 border-red-200 dark:border-red-800' : 'bg-blue-50 dark:bg-blue-900/20 text-blue-800 dark:text-blue-200 border-blue-200 dark:border-blue-800')
                     ?>">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-0.5">
                            <?php if ($_SESSION['message_type'] === 'success'): ?>
                                <div class="w-6 h-6 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 dark:text-green-400 text-sm"></i>
                                </div>
                            <?php elseif ($_SESSION['message_type'] === 'error'): ?>
                                <div class="w-6 h-6 bg-red-100 dark:bg-red-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-exclamation text-red-600 dark:text-red-400 text-sm"></i>
                                </div>
                            <?php else: ?>
                                <div class="w-6 h-6 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                                    <i class="fas fa-info text-blue-600 dark:text-blue-400 text-sm"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm font-semibold">
                                <?= htmlspecialchars($_SESSION['message']) ?>
                            </p>
                        </div>
                        <div class="ml-4 flex-shrink-0">
                            <button @click="show = false" type="button" class="inline-flex rounded-lg p-1.5 hover:bg-gray-100 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 <?= 
                                $_SESSION['message_type'] === 'success' ? 'text-green-500 hover:bg-green-100 dark:hover:bg-green-900/30 focus:ring-green-600 focus:ring-offset-green-50' : 
                                ($_SESSION['message_type'] === 'error' ? 'text-red-500 hover:bg-red-100 dark:hover:bg-red-900/30 focus:ring-red-600 focus:ring-offset-red-50' : 
                                'text-blue-500 hover:bg-blue-100 dark:hover:bg-blue-900/30 focus:ring-blue-600 focus:ring-offset-blue-50')
                            ?>" title="Dismiss">
                                <i class="fas fa-times text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>

            <!-- Page Content -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-200 dark:border-slate-700 overflow-hidden transition-all duration-300">
                <div class="p-6 sm:p-8">
                    <?= $content ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-t border-gray-200/50 dark:border-slate-700/50 mt-16 transition-all duration-300">
        <div class="max-w-7xl mx-auto py-8 px-4 overflow-hidden sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-chart-line text-white text-sm"></i>
                        </div>
                        <span class="text-lg font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">TradePro</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        Advanced trading platform designed for modern traders. Make informed decisions with our comprehensive analytics and planning tools.
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wide mb-4">Platform</h3>
                    <ul class="space-y-2">
                        <li><a href="/dashboard" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors text-sm">Dashboard</a></li>
                        <li><a href="/trade/plans" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors text-sm">Trade Plans</a></li>
                        <li><a href="/analytics" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors text-sm">Analytics</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wide mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="/help" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors text-sm">Help Center</a></li>
                        <li><a href="/contact" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors text-sm">Contact Us</a></li>
                        <li><a href="/privacy" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors text-sm">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-slate-700">
                <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                    &copy; <?= date('Y') ?> TradePro. All rights reserved. Built with ❤️ for traders.
                </p>
            </div>
        </div>
    </footer>

    <!-- Alpine.js for interactive components -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.addEventListener('alpine:init', () => {
            // Any Alpine.js initializations can go here
        });
    </script>
</body>
</html>
