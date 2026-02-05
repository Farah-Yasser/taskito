<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taskito – Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideIn: {
                            '0%': { transform: 'translateX(-10px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .sidebar-gradient {
            background: linear-gradient(180deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0) 100%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dark .glass-effect {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .progress-ring {
            transform: rotate(-90deg);
        }

        .progress-ring-circle {
            transition: stroke-dashoffset 0.5s ease;
        }

        .task-checkbox:checked + .task-label {
            text-decoration: line-through;
            color: #9ca3af;
        }

        .task-checkbox:checked + .task-label + .task-meta {
            color: #9ca3af;
        }

        .habit-streak {
            position: relative;
            overflow: hidden;
        }

        .habit-streak::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .dark .habit-streak::before {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        .priority-high {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
        }

        .dark .priority-high {
            background: linear-gradient(135deg, rgba(254, 202, 202, 0.2) 0%, rgba(252, 165, 165, 0.2) 100%);
        }

        .priority-medium {
            background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
        }

        .dark .priority-medium {
            background: linear-gradient(135deg, rgba(254, 215, 170, 0.2) 0%, rgba(253, 186, 116, 0.2) 100%);
        }

        .priority-low {
            background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
        }

        .dark .priority-low {
            background: linear-gradient(135deg, rgba(187, 247, 208, 0.2) 0%, rgba(134, 239, 172, 0.2) 100%);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 text-gray-800 dark:text-gray-100 transition-colors duration-300">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 p-6 hidden md:flex flex-col shadow-xl z-10">
        <div class="flex items-center gap-3 mb-10">
            <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center">
                <i class="fas fa-tasks text-white text-lg"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">Taskito</h1>
        </div>

        <nav class="space-y-1 text-sm flex-1">
            <a href="/dashboard"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary-50 to-primary-100 dark:from-primary-900/30 dark:to-primary-800/30 text-primary-700 dark:text-primary-300 font-semibold transition-all duration-300">
                <i class="fas fa-chart-pie w-5"></i>
                Dashboard
            </a>
            <a href="{{ route('tasks.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-all duration-300">
                <i class="fas fa-list-check w-5"></i>
                Tasks
            </a>
            <a href="/habits"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-all duration-300">
                <i class="fas fa-repeat w-5"></i>
                Habits
            </a>
            <a href="/calendar"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-all duration-300">
                <i class="fas fa-calendar-days w-5"></i>
                Calendar
            </a>
            <a href="/settings"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-all duration-300 mt-6">
                <i class="fas fa-cog w-5"></i>
                Settings
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center text-white font-semibold">
                    {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                </div>
                <div>
                    <p class="font-medium">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Free Plan</p>
                </div>
                <button class="ml-auto text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                </button>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-8 max-w-7xl mx-auto w-full">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div class="animate-fade-in">
                <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 dark:from-gray-100 dark:to-gray-300 bg-clip-text text-transparent">Welcome back, {{ auth()->user()->name ?? 'User' }}!</h2>
                <p class="text-gray-500 dark:text-gray-400 mt-2">Track your habits and tasks for today</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search tasks..." class="pl-10 pr-4 py-2.5 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 w-full md:w-auto">
                </div>
                <button class="px-5 py-2.5 rounded-xl gradient-bg text-white font-semibold hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    New Task
                </button>
            </div>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="stat-card p-6 rounded-2xl glass-effect shadow-lg animate-slide-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tasks Today</p>
                        <h3 class="text-3xl font-bold mt-2">5/8</h3>
                    </div>
                    <div class="w-16 h-16 relative">
                        <svg class="w-16 h-16" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#e5e7eb" stroke-width="3" stroke-dasharray="100, 100"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#0ea5e9" stroke-width="3" stroke-dasharray="62.5, 100" class="progress-ring-circle"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-sm font-bold">62%</span>
                    </div>
                </div>
                <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i> 2 more than yesterday
                </div>
            </div>

            <div class="stat-card p-6 rounded-2xl glass-effect shadow-lg animate-slide-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Completed</p>
                        <h3 class="text-3xl font-bold mt-2">12</h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <i class="fas fa-check text-green-600 dark:text-green-400 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fas fa-trophy text-yellow-500 mr-1"></i> Keep up the good work!
                </div>
            </div>

            <div class="stat-card p-6 rounded-2xl glass-effect shadow-lg animate-slide-in habit-streak" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Habit Streak</p>
                        <h3 class="text-3xl font-bold mt-2">7 <span class="text-yellow-500">🔥</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                        <i class="fas fa-fire text-orange-500 dark:text-orange-400 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fas fa-calendar-check text-primary-500 mr-1"></i> 3 days until next milestone
                </div>
            </div>

            <div class="stat-card p-6 rounded-2xl glass-effect shadow-lg animate-slide-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Productivity</p>
                        <h3 class="text-3xl font-bold mt-2">84%</h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                        <i class="fas fa-chart-line text-primary-600 dark:text-primary-400 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fas fa-star text-yellow-500 mr-1"></i> All-time high!
                </div>
            </div>
        </div>

        <!-- TASK LIST -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold flex items-center gap-2">
                                <i class="fas fa-list-check text-primary-500"></i>
                                Your Tasks
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">5 tasks remaining today</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="px-3 py-1.5 text-sm rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <button class="px-3 py-1.5 text-sm rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600">
                                <i class="fas fa-sort mr-1"></i> Sort
                            </button>
                        </div>
                    </div>

                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">

                        <!-- TASK 1 -->
                        <li class="p-5 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-750 transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <input type="checkbox" id="task1" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task1" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center group-hover:border-primary-500 transition-colors">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div>
                                    <label for="task1" class="task-label font-medium cursor-pointer">Finish Laravel Authentication System</label>
                                    <p class="task-meta text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        <i class="far fa-clock mr-1"></i> Due today • <i class="fas fa-code mr-1 ml-2"></i> Development
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs px-3 py-1.5 rounded-full priority-high font-medium">
                                    <i class="fas fa-exclamation-circle mr-1"></i> High
                                </span>
                                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        </li>

                        <!-- TASK 2 -->
                        <li class="p-5 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-750 transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <input type="checkbox" id="task2" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task2" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center group-hover:border-primary-500 transition-colors">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div>
                                    <label for="task2" class="task-label font-medium cursor-pointer">Design Dashboard UI</label>
                                    <p class="task-meta text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        <i class="far fa-clock mr-1"></i> Tomorrow • <i class="fas fa-palette mr-1 ml-2"></i> Design
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs px-3 py-1.5 rounded-full priority-medium font-medium">
                                    <i class="fas fa-minus-circle mr-1"></i> Medium
                                </span>
                                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        </li>

                        <!-- TASK 3 -->
                        <li class="p-5 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-750 transition-all duration-300 group bg-green-50/50 dark:bg-green-900/10">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <input type="checkbox" id="task3" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer" checked>
                                    <label for="task3" class="w-6 h-6 rounded-lg border-2 border-green-500 bg-green-500 flex items-center justify-center">
                                        <i class="fas fa-check text-white text-xs"></i>
                                    </label>
                                </div>
                                <div>
                                    <label for="task3" class="task-label font-medium line-through text-gray-400 dark:text-gray-500">Push code to GitHub</label>
                                    <p class="task-meta text-sm text-green-500 dark:text-green-400 mt-1">
                                        <i class="fas fa-check-circle mr-1"></i> Completed • <i class="fas fa-code mr-1 ml-2"></i> Development
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs px-3 py-1.5 rounded-full bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300 font-medium">
                                    <i class="fas fa-check-circle mr-1"></i> Done
                                </span>
                                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        </li>

                        <!-- TASK 4 -->
                        <li class="p-5 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-750 transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <input type="checkbox" id="task4" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task4" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center group-hover:border-primary-500 transition-colors">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div>
                                    <label for="task4" class="task-label font-medium cursor-pointer">Prepare weekly team meeting</label>
                                    <p class="task-meta text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        <i class="far fa-clock mr-1"></i> Friday • <i class="fas fa-briefcase mr-1 ml-2"></i> Work
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs px-3 py-1.5 rounded-full priority-low font-medium">
                                    <i class="fas fa-arrow-down-circle mr-1"></i> Low
                                </span>
                                <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                            </div>
                        </li>

                    </ul>

                    <div class="p-5 border-t border-gray-200 dark:border-gray-700">
                        <button class="w-full py-3 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:border-primary-500 hover:text-primary-500 dark:hover:border-primary-500 dark:hover:text-primary-400 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-plus"></i>
                            Add new task
                        </button>
                    </div>
                </div>
            </div>

            <!-- QUICK STATS & HABITS -->
            <div class="space-y-8">
                <!-- PRODUCTIVITY CHART -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-primary-500"></i>
                        Weekly Progress
                    </h3>
                    <div class="flex items-end justify-between h-40">
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-primary-500 to-primary-300 rounded-t-lg mb-2" style="height: 60%"></div>
                            <span class="text-xs text-gray-500">Mon</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-primary-500 to-primary-300 rounded-t-lg mb-2" style="height: 80%"></div>
                            <span class="text-xs text-gray-500">Tue</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-primary-500 to-primary-300 rounded-t-lg mb-2" style="height: 90%"></div>
                            <span class="text-xs text-gray-500">Wed</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-green-500 to-green-300 rounded-t-lg mb-2" style="height: 100%"></div>
                            <span class="text-xs text-gray-500">Thu</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-primary-500 to-primary-300 rounded-t-lg mb-2" style="height: 70%"></div>
                            <span class="text-xs text-gray-500">Fri</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-primary-500 to-primary-300 rounded-t-lg mb-2" style="height: 50%"></div>
                            <span class="text-xs text-gray-500">Sat</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 bg-gradient-to-t from-primary-500 to-primary-300 rounded-t-lg mb-2" style="height: 30%"></div>
                            <span class="text-xs text-gray-500">Sun</span>
                        </div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                            You're most productive on Thursdays
                        </p>
                    </div>
                </div>

                <!-- ACTIVE HABITS -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <i class="fas fa-repeat text-purple-500"></i>
                        Active Habits
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                    <i class="fas fa-book text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Read 20 pages</p>
                                    <p class="text-xs text-gray-500">Daily</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">14 <span class="text-xs text-gray-500">days</span></p>
                                <p class="text-xs text-green-500">+2 days</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                    <i class="fas fa-dumbbell text-green-600 dark:text-green-400"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Exercise</p>
                                    <p class="text-xs text-gray-500">Every other day</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">7 <span class="text-xs text-gray-500">days</span></p>
                                <p class="text-xs text-green-500">Current streak</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                    <i class="fas fa-meditation text-purple-600 dark:text-purple-400"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Meditation</p>
                                    <p class="text-xs text-gray-500">Daily</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">21 <span class="text-xs text-gray-500">days</span></p>
                                <p class="text-xs text-green-500">Personal best!</p>
                            </div>
                        </div>
                    </div>

                    <button class="w-full mt-6 py-3 rounded-xl bg-gradient-to-r from-purple-50 to-blue-50 dark:from-purple-900/20 dark:to-blue-900/20 text-purple-600 dark:text-purple-400 font-medium hover:shadow-md transition-shadow">
                        <i class="fas fa-plus mr-2"></i> Track new habit
                    </button>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="mt-10 pt-8 border-t border-gray-200 dark:border-gray-800 text-center text-sm text-gray-500 dark:text-gray-400">
            <p>Taskito v2.1 • Last sync: Today, 10:42 AM</p>
        </div>
    </main>
</div>

<script>
    // Toggle dark mode (for demo purposes)
    document.addEventListener('DOMContentLoaded', function() {
        // Handle task checkbox interactions
        const checkboxes = document.querySelectorAll('.task-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const label = this.nextElementSibling;
                const meta = label.nextElementSibling;

                if(this.checked) {
                    label.classList.add('line-through', 'text-gray-400');
                    meta.classList.add('text-green-500', 'dark:text-green-400');
                    meta.classList.remove('text-gray-500', 'dark:text-gray-400');

                    // Update checkbox styling
                    label.classList.remove('border-gray-300', 'dark:border-gray-600');
                    label.classList.add('border-green-500', 'bg-green-500');

                    // Update check icon
                    const icon = label.querySelector('i');
                    if(icon) {
                        icon.classList.remove('opacity-0', 'group-hover:opacity-30');
                        icon.classList.add('opacity-100');
                    }
                } else {
                    label.classList.remove('line-through', 'text-gray-400');
                    meta.classList.remove('text-green-500', 'dark:text-green-400');
                    meta.classList.add('text-gray-500', 'dark:text-gray-400');

                    // Update checkbox styling
                    label.classList.add('border-gray-300', 'dark:border-gray-600');
                    label.classList.remove('border-green-500', 'bg-green-500');

                    // Update check icon
                    const icon = label.querySelector('i');
                    if(icon) {
                        icon.classList.add('opacity-0', 'group-hover:opacity-30');
                        icon.classList.remove('opacity-100');
                    }
                }
            });
        });

        // Simulate progress animation
        setTimeout(() => {
            document.querySelectorAll('.progress-ring-circle').forEach(circle => {
                circle.style.transition = 'stroke-dashoffset 1.5s ease-in-out';
            });
        }, 500);

        // Add hover effect to stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
</body>
</html>
