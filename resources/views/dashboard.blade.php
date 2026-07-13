<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Browser Notification Deadline --}}
            <div x-data="{
                init() {
                    if (!('Notification' in window) || Notification.permission !== 'granted') return;

                    @if($todayDeadlineTasks->count() > 0)
                    new Notification('📋 Deadline Hari Ini', {
                        body: 'Ada {{ $todayDeadlineTasks->count() }} tugas yang deadline-nya hari ini!',
                    });
                    @endif

                    @if($overdueTasks->count() > 0)
                    new Notification('🚨 Deadline Terlewat', {
                        body: 'Ada {{ $overdueTasks->count() }} tugas yang sudah lewat deadline!',
                    });
                    @endif
                }
            }"></div>

            <div class="grid md:grid-cols-4 gap-4 mb-8">

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-lg bg-indigo-100 dark:bg-indigo-900/50">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Tugas</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $totalTasks }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-lg bg-green-100 dark:bg-green-900/50">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Selesai</p>
                            <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $completedTasks }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-lg bg-yellow-100 dark:bg-yellow-900/50">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Belum</p>
                            <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $pendingTasks }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-lg bg-red-100 dark:bg-red-900/50">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Prioritas Tinggi</p>
                            <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $highestPriority }}</p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Peringatan Deadline --}}
            @if($urgentDeadlines->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    Peringatan Deadline
                </h3>

                <div class="space-y-3">
                    @foreach($urgentDeadlines as $task)
                    @php $warning = $task->deadline_warning; @endphp
                    <div class="flex items-center justify-between p-3 rounded-lg
                {{ $warning['type'] == 'overdue' ? 'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800' : '' }}
                {{ $warning['type'] == 'today' || $warning['type'] == 'soon' ? 'bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800' : '' }}
                {{ $warning['type'] == 'safe' ? 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800' : '' }}">
                        <div class="flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0
                        {{ $warning['type'] == 'overdue' ? 'bg-red-500' : '' }}
                        {{ $warning['type'] == 'today' || $warning['type'] == 'soon' ? 'bg-yellow-500' : '' }}
                        {{ $warning['type'] == 'safe' ? 'bg-green-500' : '' }}">
                            </span>
                            <div>
                                <p class="font-medium text-gray-800 dark:text-gray-200">{{ $task->title }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold shrink-0
                    {{ $warning['type'] == 'overdue' ? 'text-red-600 dark:text-red-400' : '' }}
                    {{ $warning['type'] == 'today' || $warning['type'] == 'soon' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                    {{ $warning['type'] == 'safe' ? 'text-green-600 dark:text-green-400' : '' }}">
                            {{ $warning['text'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Reminder Belajar --}}
            @if($studyReminders->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                    </svg>
                    Reminder Belajar
                </h3>
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach($studyReminders as $reminder)
                    <div class="p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">⏰</span>
                            <div>
                                <p class="font-bold text-gray-800 dark:text-gray-200">{{ $reminder->time }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    @foreach($reminder->days as $day)
                                    <span class="capitalize">{{ $day }}</span>{{ !$loop->last ? ',' : '' }}
                                    @endforeach
                                </p>
                            </div>
                        </div>
                        <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ $reminder->is_active
                                ? 'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300'
                                : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400' }}">
                            {{ $reminder->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="p-8 text-center">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">
                        Selamat Datang di StudyFlow
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">
                        Kelola tugas kuliahmu dengan lebih terorganisir.
                    </p>
                    <a href="{{ route('tasks.index') }}"
                        class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
                        Lihat Tugas
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>