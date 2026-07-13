<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Kalender
        </h2>
    </x-slot>

    <div class="py-8" x-data="calendarApp()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700 p-6">

                {{-- Month Navigation --}}
                <div class="flex items-center justify-between mb-6">
                    <a href="?month={{ $prevMonth->month }}&year={{ $prevMonth->year }}"
                        class="flex items-center gap-1 px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        {{ $prevMonth->translatedFormat('M') }}
                    </a>

                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200">
                        {{ $monthName }}
                    </h3>

                    <a href="?month={{ $nextMonth->month }}&year={{ $nextMonth->year }}"
                        class="flex items-center gap-1 px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition font-medium text-sm">
                        {{ $nextMonth->translatedFormat('M') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                {{-- Go to Today --}}
                <div class="text-center mb-4">
                    <a href="?month={{ now()->month }}&year={{ now()->year }}"
                        class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                        Hari Ini
                    </a>
                </div>

                {{-- Day Headers --}}
                <div class="grid grid-cols-7 mb-2">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $dayName)
                    <div class="text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider py-2">
                        {{ $dayName }}
                    </div>
                    @endforeach
                </div>

                {{-- Calendar Grid --}}
                <div class="grid grid-cols-7 border-t border-l border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                    @foreach($calendarDays as $day)
                    <div @click="openDay('{{ $day->date->format('Y-m-d') }}')"
                        class="min-h-[100px] sm:min-h-[120px] p-1.5 sm:p-2 border-r border-b border-gray-200 dark:border-gray-700 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-750 transition
                        {{ !$day->isCurrentMonth ? 'bg-gray-50 dark:bg-gray-800/30' : 'bg-white dark:bg-gray-800' }}
                        {{ $day->isToday ? 'ring-2 ring-indigo-500 ring-inset' : '' }}">

                        {{-- Date Number --}}
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-semibold
                                {{ $day->isToday ? 'bg-indigo-600 text-white w-7 h-7 rounded-full flex items-center justify-center' : 'text-gray-700 dark:text-gray-300' }}">
                                {{ $day->date->day }}
                            </span>
                            @php
                                $hasOverdue = $day->tasks->contains(function ($task) {
                                    return $task->status === 'belum' && Carbon\Carbon::parse($task->deadline)->isPast();
                                });
                            @endphp
                            @if($hasOverdue)
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            @endif
                        </div>

                        {{-- Task Badges --}}
                        <div class="space-y-1">
                            @foreach($day->tasks->take(2) as $task)
                            <div class="text-xs px-1.5 py-0.5 rounded truncate font-medium
                                {{ $task->priority == 'tinggi' ? 'bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300' : '' }}
                                {{ $task->priority == 'sedang' ? 'bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-300' : '' }}
                                {{ $task->priority == 'rendah' ? 'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300' : '' }}
                                {{ $task->status == 'selesai' ? 'line-through opacity-60' : '' }}">
                                {{ $task->title }}
                            </div>
                            @endforeach

                            @if($day->tasks->count() > 2)
                            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium px-1">
                                +{{ $day->tasks->count() - 2 }} lainnya
                            </div>
                            @endif
                        </div>

                    </div>
                    @endforeach
                </div>

            </div>

        </div>

        {{-- Modal --}}
        <template x-teleport="body">
            <div x-show="selectedDate" class="fixed inset-0 z-50 flex items-center justify-center"
                 x-cloak
                 @click.self="closeDay()">
                <div class="fixed inset-0 bg-black/50"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 w-full max-w-lg mx-4 max-h-[80vh] overflow-y-auto">
                    <div class="sticky top-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200" x-text="selectedDateLabel"></h3>
                        <button @click="closeDay()" class="p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <template x-if="selectedTasks.length === 0">
                            <p class="text-center text-gray-500 dark:text-gray-400 py-8">
                                Tidak ada tugas pada tanggal ini.
                            </p>
                        </template>

                        <template x-for="task in selectedTasks" :key="task.id">
                            <div class="p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                                <div class="flex items-start justify-between gap-3 mb-2">
                                    <h4 class="font-bold text-gray-800 dark:text-gray-200" x-text="task.title"></h4>
                                    <span class="shrink-0 text-xs font-semibold px-2 py-0.5 rounded-full"
                                          :class="task.status === 'selesai'
                                              ? 'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300'
                                              : 'bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-300'"
                                          x-text="task.status === 'selesai' ? 'Selesai' : 'Belum'">
                                    </span>
                                </div>

                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3" x-text="task.description || 'Tidak ada deskripsi'"></p>

                                <div class="flex flex-wrap items-center gap-3 text-sm mb-4">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full"
                                          :class="{
                                              'bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300': task.priority === 'tinggi',
                                              'bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-300': task.priority === 'sedang',
                                              'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300': task.priority === 'rendah'
                                          }"
                                          x-text="'Prioritas: ' + (task.priority.charAt(0).toUpperCase() + task.priority.slice(1))">
                                    </span>
                                    <span class="text-gray-500 dark:text-gray-400">
                                        Deadline: <span class="font-medium text-gray-700 dark:text-gray-300" x-text="formatDate(task.deadline)"></span>
                                    </span>
                                </div>

                                <div class="flex gap-2">
                                    <a :href="'/tasks/' + task.id + '/edit'"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-sm font-medium bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-200 dark:hover:bg-indigo-800/50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form :action="'/tasks/' + task.id" method="POST"
                                          @submit.prevent="if(confirm('Yakin ingin menghapus tugas ini?')) { $el.submit() }">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-sm font-medium bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300 hover:bg-red-200 dark:hover:bg-red-800/50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                    </div>
                </div>
            </div>

        </template>

    <script>
        function calendarApp() {
            return {
                selectedDate: null,
                selectedTasks: [],
                tasksData: @json($tasksJson),

                openDay(dateKey) {
                    this.selectedDate = dateKey;
                    this.selectedTasks = this.tasksData[dateKey] || [];
                },

                closeDay() {
                    this.selectedDate = null;
                    this.selectedTasks = [];
                },

                get selectedDateLabel() {
                    if (!this.selectedDate) return '';
                    const d = new Date(this.selectedDate + 'T00:00:00');
                    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                    return d.toLocaleDateString('id-ID', options);
                },

                formatDate(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr + 'T00:00:00');
                    const options = { year: 'numeric', month: 'long', day: 'numeric' };
                    return d.toLocaleDateString('id-ID', options);
                },
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>