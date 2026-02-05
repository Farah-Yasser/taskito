<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taskito – Tasks</title>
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
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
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

        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dark .glass-effect {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .task-checkbox:checked + .task-label {
            text-decoration: line-through;
            color: #9ca3af;
        }

        .task-checkbox:checked + .task-label + .task-meta {
            color: #9ca3af;
        }

        .priority-high {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
            color: #dc2626;
        }

        .dark .priority-high {
            background: linear-gradient(135deg, rgba(254, 202, 202, 0.2) 0%, rgba(252, 165, 165, 0.2) 100%);
            color: #fca5a5;
        }

        .priority-medium {
            background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
            color: #ea580c;
        }

        .dark .priority-medium {
            background: linear-gradient(135deg, rgba(254, 215, 170, 0.2) 0%, rgba(253, 186, 116, 0.2) 100%);
            color: #fdba74;
        }

        .priority-low {
            background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
            color: #16a34a;
        }

        .dark .priority-low {
            background: linear-gradient(135deg, rgba(187, 247, 208, 0.2) 0%, rgba(134, 239, 172, 0.2) 100%);
            color: #86efac;
        }

        .status-todo {
            background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
            color: #4b5563;
        }

        .dark .status-todo {
            background: linear-gradient(135deg, rgba(229, 231, 235, 0.2) 0%, rgba(209, 213, 219, 0.2) 100%);
            color: #d1d5db;
        }

        .status-in-progress {
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            color: #1e40af;
        }

        .dark .status-in-progress {
            background: linear-gradient(135deg, rgba(147, 197, 253, 0.2) 0%, rgba(96, 165, 250, 0.2) 100%);
            color: #93c5fd;
        }

        .status-done {
            background: linear-gradient(135deg, #86efac 0%, #4ade80 100%);
            color: #166534;
        }

        .dark .status-done {
            background: linear-gradient(135deg, rgba(134, 239, 172, 0.2) 0%, rgba(74, 222, 128, 0.2) 100%);
            color: #86efac;
        }

        .category-work {
            background: linear-gradient(135deg, #c7d2fe 0%, #a5b4fc 100%);
            color: #3730a3;
        }

        .dark .category-work {
            background: linear-gradient(135deg, rgba(199, 210, 254, 0.2) 0%, rgba(165, 180, 252, 0.2) 100%);
            color: #a5b4fc;
        }

        .category-personal {
            background: linear-gradient(135deg, #fbcfe8 0%, #f9a8d4 100%);
            color: #9d174d;
        }

        .dark .category-personal {
            background: linear-gradient(135deg, rgba(251, 207, 232, 0.2) 0%, rgba(249, 168, 212, 0.2) 100%);
            color: #f9a8d4;
        }

        .category-urgent {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
            color: #991b1b;
        }

        .dark .category-urgent {
            background: linear-gradient(135deg, rgba(254, 202, 202, 0.2) 0%, rgba(252, 165, 165, 0.2) 100%);
            color: #fca5a5;
        }

        .filter-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .dark .task-card:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-track {
            background: #2d3748;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #4a5568;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #718096;
        }

        /* Subtle shine animation for new tasks */
        @keyframes subtleShine {
            0% { background-position: -100px; }
            100% { background-position: 200px; }
        }

        .new-task-highlight {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            background-size: 200px 100%;
            animation: subtleShine 2s infinite;
        }

        .dark .new-task-highlight {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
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
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-all duration-300">
                <i class="fas fa-chart-pie w-5"></i>
                Dashboard
            </a>
            <a href="/tasks"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary-50 to-primary-100 dark:from-primary-900/30 dark:to-primary-800/30 text-primary-700 dark:text-primary-300 font-semibold transition-all duration-300">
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
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div class="animate-fade-in">
                <h2 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 dark:from-gray-100 dark:to-gray-300 bg-clip-text text-transparent">Task Management</h2>
                <p class="text-gray-500 dark:text-gray-400 mt-2">Organize, prioritize, and conquer your tasks</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search tasks..." class="pl-10 pr-4 py-2.5 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 w-full md:w-64">
                </div>
                <button id="newTaskBtn" class="px-5 py-2.5 rounded-xl gradient-bg text-white font-semibold hover:shadow-lg hover:shadow-purple-500/30 transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    New Task
                </button>
            </div>
        </div>

        <!-- TASK STATS BAR -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Tasks</p>
                        <h3 class="text-2xl font-bold mt-1">24</h3>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                        <i class="fas fa-tasks text-primary-600 dark:text-primary-400"></i>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Pending</p>
                        <h3 class="text-2xl font-bold mt-1">8</h3>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">In Progress</p>
                        <h3 class="text-2xl font-bold mt-1">12</h3>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <i class="fas fa-spinner text-blue-600 dark:text-blue-400"></i>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Completed</p>
                        <h3 class="text-2xl font-bold mt-1">4</h3>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- LEFT COLUMN - FILTERS & CONTROLS -->
            <div class="lg:col-span-1">
                <!-- FILTERS -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-filter text-primary-500"></i>
                        Filters
                    </h3>

                    <!-- Status Filters -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Status</h4>
                        <div class="space-y-2">
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg status-todo flex items-center justify-between" data-filter="status" data-value="todo">
                                <span class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                                    To Do
                                </span>
                                <span class="text-xs bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">8</span>
                            </button>
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg status-in-progress flex items-center justify-between" data-filter="status" data-value="in-progress">
                                <span class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                    In Progress
                                </span>
                                <span class="text-xs bg-blue-100 dark:bg-blue-900/40 px-2 py-1 rounded">12</span>
                            </button>
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg status-done flex items-center justify-between" data-filter="status" data-value="done">
                                <span class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                    Done
                                </span>
                                <span class="text-xs bg-green-100 dark:bg-green-900/40 px-2 py-1 rounded">4</span>
                            </button>
                        </div>
                    </div>

                    <!-- Priority Filters -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Priority</h4>
                        <div class="space-y-2">
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg priority-high flex items-center justify-between" data-filter="priority" data-value="high">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-exclamation-circle"></i>
                                    High
                                </span>
                                <span class="text-xs bg-red-100 dark:bg-red-900/40 px-2 py-1 rounded">5</span>
                            </button>
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg priority-medium flex items-center justify-between" data-filter="priority" data-value="medium">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-minus-circle"></i>
                                    Medium
                                </span>
                                <span class="text-xs bg-yellow-100 dark:bg-yellow-900/40 px-2 py-1 rounded">12</span>
                            </button>
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg priority-low flex items-center justify-between" data-filter="priority" data-value="low">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-arrow-down-circle"></i>
                                    Low
                                </span>
                                <span class="text-xs bg-green-100 dark:bg-green-900/40 px-2 py-1 rounded">7</span>
                            </button>
                        </div>
                    </div>

                    <!-- Category Filters -->
                    <div>
                        <h4 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Category</h4>
                        <div class="space-y-2">
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg category-work flex items-center justify-between" data-filter="category" data-value="work">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-briefcase"></i>
                                    Work
                                </span>
                                <span class="text-xs bg-indigo-100 dark:bg-indigo-900/40 px-2 py-1 rounded">14</span>
                            </button>
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg category-personal flex items-center justify-between" data-filter="category" data-value="personal">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-user"></i>
                                    Personal
                                </span>
                                <span class="text-xs bg-pink-100 dark:bg-pink-900/40 px-2 py-1 rounded">8</span>
                            </button>
                            <button class="filter-btn w-full text-left px-3 py-2 rounded-lg category-urgent flex items-center justify-between" data-filter="category" data-value="urgent">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-fire"></i>
                                    Urgent
                                </span>
                                <span class="text-xs bg-red-100 dark:bg-red-900/40 px-2 py-1 rounded">2</span>
                            </button>
                        </div>
                    </div>

                    <button id="clearFilters" class="w-full mt-6 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Clear All Filters
                    </button>
                </div>

                <!-- QUICK ACTIONS -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg p-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-bolt text-yellow-500"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <button class="w-full text-left px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                <i class="fas fa-calendar-plus text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div>
                                <p class="font-medium">Plan for tomorrow</p>
                                <p class="text-xs text-gray-500">Schedule tasks</p>
                            </div>
                        </button>

                        <button class="w-full text-left px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                <i class="fas fa-chart-line text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <div>
                                <p class="font-medium">View reports</p>
                                <p class="text-xs text-gray-500">Productivity insights</p>
                            </div>
                        </button>

                        <button class="w-full text-left px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                <i class="fas fa-file-export text-green-600 dark:text-green-400"></i>
                            </div>
                            <div>
                                <p class="font-medium">Export tasks</p>
                                <p class="text-xs text-gray-500">CSV or PDF</p>
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN - TASKS LIST -->
            <div class="lg:col-span-3">
                <!-- TASKS HEADER -->
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold">All Tasks</h3>
                        <p class="text-gray-500 dark:text-gray-400 mt-1">Showing <span id="taskCount">24</span> tasks</p>
                    </div>

                    <div class="flex items-center gap-3 mt-4 md:mt-0">
                        <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden">
                            <button class="px-3 py-2 border-r border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-list"></i>
                            </button>
                            <button class="px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-grip"></i>
                            </button>
                        </div>

                        <select class="px-4 py-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option>Sort by: Due Date</option>
                            <option>Sort by: Priority</option>
                            <option>Sort by: Name</option>
                            <option>Sort by: Created Date</option>
                        </select>
                    </div>
                </div>

                <!-- TASKS LIST -->
                <div class="space-y-4 custom-scrollbar" style="max-height: 70vh; overflow-y: auto;">

                    <!-- TASK CARD 1 -->
                    <div class="task-card bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:shadow-lg transition-all duration-300 animate-fade-in">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="relative mt-1">
                                    <input type="checkbox" id="task-1" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task-1" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center hover:border-primary-500 transition-colors cursor-pointer">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <label for="task-1" class="task-label font-bold text-lg cursor-pointer hover:text-primary-600 dark:hover:text-primary-400">Finish Laravel Authentication System</label>
                                            <p class="task-meta text-gray-600 dark:text-gray-400 mt-2">
                                                Implement JWT authentication, user roles, and permission middleware for the new API.
                                            </p>
                                        </div>
                                        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ml-4">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 mt-4">
                                        <span class="text-xs px-3 py-1.5 rounded-full priority-high font-medium">
                                            <i class="fas fa-exclamation-circle mr-1"></i> High Priority
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full status-in-progress font-medium">
                                            <i class="fas fa-spinner mr-1"></i> In Progress
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full category-work font-medium">
                                            <i class="fas fa-briefcase mr-1"></i> Work
                                        </span>
                                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                            <i class="far fa-clock mr-1"></i>
                                            Due: Today, 5:00 PM
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center">
                                            <div class="flex -space-x-2">
                                                <div class="w-8 h-8 rounded-full bg-blue-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">JD</div>
                                                <div class="w-8 h-8 rounded-full bg-green-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">SM</div>
                                                <div class="w-8 h-8 rounded-full bg-purple-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">+2</div>
                                            </div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-3">3 collaborators</span>
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="far fa-comment mr-1"></i> 5 comments
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TASK CARD 2 -->
                    <div class="task-card bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:shadow-lg transition-all duration-300 animate-fade-in" style="animation-delay: 0.1s">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="relative mt-1">
                                    <input type="checkbox" id="task-2" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer" checked>
                                    <label for="task-2" class="w-6 h-6 rounded-lg border-2 border-green-500 bg-green-500 flex items-center justify-center cursor-pointer">
                                        <i class="fas fa-check text-white text-xs"></i>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <label for="task-2" class="task-label font-bold text-lg line-through text-gray-400 cursor-pointer">Design Dashboard UI Mockups</label>
                                            <p class="task-meta text-gray-500 dark:text-gray-500 mt-2">
                                                Create high-fidelity mockups for the new dashboard with dark/light mode support.
                                            </p>
                                        </div>
                                        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ml-4">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 mt-4">
                                        <span class="text-xs px-3 py-1.5 rounded-full priority-medium font-medium">
                                            <i class="fas fa-minus-circle mr-1"></i> Medium Priority
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full status-done font-medium">
                                            <i class="fas fa-check-circle mr-1"></i> Completed
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full category-work font-medium">
                                            <i class="fas fa-palette mr-1"></i> Design
                                        </span>
                                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-check-circle text-green-500 mr-1"></i>
                                            Completed: Yesterday
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-pink-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">AR</div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-3">You worked on this</span>
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="far fa-comment mr-1"></i> 12 comments
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TASK CARD 3 - NEW TASK HIGHLIGHT -->
                    <div class="task-card bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:shadow-lg transition-all duration-300 animate-fade-in new-task-highlight" style="animation-delay: 0.2s">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="relative mt-1">
                                    <input type="checkbox" id="task-3" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task-3" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center hover:border-primary-500 transition-colors cursor-pointer">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-xs px-2 py-0.5 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-medium">NEW</span>
                                                <label for="task-3" class="task-label font-bold text-lg cursor-pointer hover:text-primary-600 dark:hover:text-primary-400">Prepare Q3 Business Report</label>
                                            </div>
                                            <p class="task-meta text-gray-600 dark:text-gray-400 mt-2">
                                                Compile financial data, team performance metrics, and prepare presentation for stakeholders.
                                            </p>
                                        </div>
                                        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ml-4">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 mt-4">
                                        <span class="text-xs px-3 py-1.5 rounded-full priority-high font-medium">
                                            <i class="fas fa-exclamation-circle mr-1"></i> High Priority
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full status-todo font-medium">
                                            <i class="fas fa-circle mr-1"></i> To Do
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full category-urgent font-medium">
                                            <i class="fas fa-fire mr-1"></i> Urgent
                                        </span>
                                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                            <i class="far fa-clock mr-1"></i>
                                            Due: Tomorrow, 9:00 AM
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-amber-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">You</div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-3">Assigned to you</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <i class="fas fa-paperclip mr-1"></i> 3 attachments
                                            </div>
                                            <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse-slow"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TASK CARD 4 -->
                    <div class="task-card bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:shadow-lg transition-all duration-300 animate-fade-in" style="animation-delay: 0.3s">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="relative mt-1">
                                    <input type="checkbox" id="task-4" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task-4" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center hover:border-primary-500 transition-colors cursor-pointer">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <label for="task-4" class="task-label font-bold text-lg cursor-pointer hover:text-primary-600 dark:hover:text-primary-400">Team Weekly Sync Meeting</label>
                                            <p class="task-meta text-gray-600 dark:text-gray-400 mt-2">
                                                Prepare agenda, review progress on sprint goals, and address blockers with the development team.
                                            </p>
                                        </div>
                                        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ml-4">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 mt-4">
                                        <span class="text-xs px-3 py-1.5 rounded-full priority-low font-medium">
                                            <i class="fas fa-arrow-down-circle mr-1"></i> Low Priority
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full status-in-progress font-medium">
                                            <i class="fas fa-spinner mr-1"></i> In Progress
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full category-work font-medium">
                                            <i class="fas fa-users mr-1"></i> Team
                                        </span>
                                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                            <i class="far fa-clock mr-1"></i>
                                            Due: Friday, 11:00 AM
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center">
                                            <div class="flex -space-x-2">
                                                <div class="w-8 h-8 rounded-full bg-blue-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">JD</div>
                                                <div class="w-8 h-8 rounded-full bg-green-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">SM</div>
                                                <div class="w-8 h-8 rounded-full bg-red-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">TL</div>
                                                <div class="w-8 h-8 rounded-full bg-purple-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">+3</div>
                                            </div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-3">6 participants</span>
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-video mr-1"></i> Zoom meeting
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TASK CARD 5 -->
                    <div class="task-card bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 hover:shadow-lg transition-all duration-300 animate-fade-in" style="animation-delay: 0.4s">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="relative mt-1">
                                    <input type="checkbox" id="task-5" class="task-checkbox absolute opacity-0 w-5 h-5 cursor-pointer">
                                    <label for="task-5" class="w-6 h-6 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center hover:border-primary-500 transition-colors cursor-pointer">
                                        <i class="fas fa-check text-white text-xs opacity-0 group-hover:opacity-30"></i>
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <label for="task-5" class="task-label font-bold text-lg cursor-pointer hover:text-primary-600 dark:hover:text-primary-400">Grocery Shopping</label>
                                            <p class="task-meta text-gray-600 dark:text-gray-400 mt-2">
                                                Buy vegetables, fruits, milk, eggs, and snacks for the week. Check pantry for missing items.
                                            </p>
                                        </div>
                                        <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ml-4">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 mt-4">
                                        <span class="text-xs px-3 py-1.5 rounded-full priority-low font-medium">
                                            <i class="fas fa-arrow-down-circle mr-1"></i> Low Priority
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full status-todo font-medium">
                                            <i class="fas fa-circle mr-1"></i> To Do
                                        </span>
                                        <span class="text-xs px-3 py-1.5 rounded-full category-personal font-medium">
                                            <i class="fas fa-home mr-1"></i> Personal
                                        </span>
                                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                            <i class="far fa-clock mr-1"></i>
                                            Due: This weekend
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-amber-500 border-2 border-white dark:border-gray-800 flex items-center justify-center text-white text-xs font-bold">You</div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-3">Personal task</span>
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-shopping-cart mr-1"></i> Supermarket
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LOAD MORE BUTTON -->
                    <div class="text-center pt-6">
                        <button class="px-6 py-3 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400 hover:border-primary-500 hover:text-primary-500 dark:hover:border-primary-500 dark:hover:text-primary-400 transition-colors">
                            <i class="fas fa-plus mr-2"></i> Load More Tasks
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="mt-10 pt-8 border-t border-gray-200 dark:border-gray-800 text-center text-sm text-gray-500 dark:text-gray-400">
            <p>Taskito Tasks v2.1 • Last updated: Today, 11:30 AM</p>
        </div>
    </main>
</div>

<!-- NEW TASK MODAL (HIDDEN BY DEFAULT) -->
<div id="newTaskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-2xl mx-4 p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold">Create New Task</h3>
            <button id="closeModal" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 text-2xl">&times;</button>
        </div>

        <form id="taskForm">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Task Title</label>
                    <input type="text" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="What needs to be done?" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                    <textarea class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500" rows="3" placeholder="Add details about this task..."></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Priority</label>
                        <select class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="low">Low Priority</option>
                            <option value="medium" selected>Medium Priority</option>
                            <option value="high">High Priority</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</label>
                        <select class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="work">Work</option>
                            <option value="personal" selected>Personal</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Due Date</label>
                        <input type="date" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="todo">To Do</option>
                            <option value="in-progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <button type="button" id="cancelTask" class="px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-3 rounded-xl gradient-bg text-white font-semibold hover:shadow-lg hover:shadow-purple-500/30">
                    Create Task
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modal functionality
        const newTaskBtn = document.getElementById('newTaskBtn');
        const newTaskModal = document.getElementById('newTaskModal');
        const closeModal = document.getElementById('closeModal');
        const cancelTask = document.getElementById('cancelTask');
        const taskForm = document.getElementById('taskForm');

        newTaskBtn.addEventListener('click', () => {
            newTaskModal.classList.remove('hidden');
        });

        closeModal.addEventListener('click', () => {
            newTaskModal.classList.add('hidden');
        });

        cancelTask.addEventListener('click', () => {
            newTaskModal.classList.add('hidden');
        });

        taskForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Task created successfully!');
            newTaskModal.classList.add('hidden');
            taskForm.reset();
        });

        // Close modal when clicking outside
        newTaskModal.addEventListener('click', (e) => {
            if (e.target === newTaskModal) {
                newTaskModal.classList.add('hidden');
            }
        });

        // Filter functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        const clearFiltersBtn = document.getElementById('clearFilters');
        const taskCount = document.getElementById('taskCount');

        let activeFilters = {
            status: null,
            priority: null,
            category: null
        };

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filterType = this.dataset.filter;
                const filterValue = this.dataset.value;

                // Remove active class from all buttons of this filter type
                document.querySelectorAll(`[data-filter="${filterType}"]`).forEach(btn => {
                    btn.classList.remove('filter-active');
                    btn.classList.add(
                        filterType === 'status' ? 'status-' + btn.dataset.value :
                        filterType === 'priority' ? 'priority-' + btn.dataset.value :
                        'category-' + btn.dataset.value
                    );
                });

                // Toggle filter
                if (activeFilters[filterType] === filterValue) {
                    // Remove filter
                    activeFilters[filterType] = null;
                    this.classList.remove('filter-active');
                    this.classList.add(
                        filterType === 'status' ? 'status-' + filterValue :
                        filterType === 'priority' ? 'priority-' + filterValue :
                        'category-' + filterValue
                    );
                } else {
                    // Apply filter
                    activeFilters[filterType] = filterValue;
                    this.classList.remove(
                        filterType === 'status' ? 'status-' + filterValue :
                        filterType === 'priority' ? 'priority-' + filterValue :
                        'category-' + filterValue
                    );
                    this.classList.add('filter-active');
                }

                updateTaskCount();
            });
        });

        clearFiltersBtn.addEventListener('click', () => {
            // Reset all filters
            activeFilters = { status: null, priority: null, category: null };

            // Remove active class from all filter buttons
            filterButtons.forEach(button => {
                button.classList.remove('filter-active');
                const filterType = button.dataset.filter;
                const filterValue = button.dataset.value;
                button.classList.add(
                    filterType === 'status' ? 'status-' + filterValue :
                    filterType === 'priority' ? 'priority-' + filterValue :
                    'category-' + filterValue
                );
            });

            updateTaskCount();
        });

        function updateTaskCount() {
            // In a real app, this would filter tasks and update count
            // For demo, we'll simulate with a random number
            const baseCount = 24;
            let filteredCount = baseCount;

            // Apply some randomness for demo purposes
            if (activeFilters.status) filteredCount -= Math.floor(Math.random() * 8);
            if (activeFilters.priority) filteredCount -= Math.floor(Math.random() * 6);
            if (activeFilters.category) filteredCount -= Math.floor(Math.random() * 10);

            // Ensure count doesn't go too low
            filteredCount = Math.max(5, filteredCount);

            taskCount.textContent = filteredCount;
        }

        // Task checkbox functionality
        const taskCheckboxes = document.querySelectorAll('.task-checkbox');
        taskCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const label = this.nextElementSibling;
                const taskCard = this.closest('.task-card');

                if (this.checked) {
                    label.classList.add('line-through', 'text-gray-400');
                    taskCard.classList.add('bg-green-50', 'dark:bg-green-900/10');

                    // Update checkbox styling
                    label.classList.remove('border-gray-300', 'dark:border-gray-600');
                    label.classList.add('border-green-500', 'bg-green-500');

                    // Update check icon
                    const icon = label.querySelector('i');
                    if (icon) {
                        icon.classList.remove('opacity-0', 'group-hover:opacity-30');
                        icon.classList.add('opacity-100');
                    }
                } else {
                    label.classList.remove('line-through', 'text-gray-400');
                    taskCard.classList.remove('bg-green-50', 'dark:bg-green-900/10');

                    // Update checkbox styling
                    label.classList.add('border-gray-300', 'dark:border-gray-600');
                    label.classList.remove('border-green-500', 'bg-green-500');

                    // Update check icon
                    const icon = label.querySelector('i');
                    if (icon) {
                        icon.classList.add('opacity-0', 'group-hover:opacity-30');
                        icon.classList.remove('opacity-100');
                    }
                }
            });
        });
    });
</script>
</body>
</html>
