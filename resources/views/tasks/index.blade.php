<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Daftar Tugas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200 dark:border-gray-700">

                <div class="p-6">

                    {{-- Header & Tambah --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Kelola daftar tugas kuliahmu
                            </p>
                        </div>
                        <a href="{{ route('tasks.create') }}"
                            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Tugas
                        </a>
                    </div>

                    {{-- Search & Filter --}}
                    <form action="{{ route('tasks.index') }}" method="GET" class="mb-6">
                        <div class="flex flex-col md:flex-row gap-3">

                            <div class="relative flex-1">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari tugas..."
                                    class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <select name="status"
                                class="px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Status</option>
                                <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum</option>
                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>

                            <select name="priority"
                                class="px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Prioritas</option>
                                <option value="rendah" {{ request('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="sedang" {{ request('priority') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="tinggi" {{ request('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                            </select>

                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg transition font-medium">
                                Filter
                            </button>

                            @if(request('search') || request('status') || request('priority'))
                            <a href="{{ route('tasks.index') }}"
                                class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 px-5 py-2.5 rounded-lg transition font-medium text-center">
                                Reset
                            </a>
                            @endif

                        </div>
                    </form>

                    {{-- Statistik --}}
                    <div class="grid md:grid-cols-3 gap-4 mb-8">

                        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-5 rounded-xl shadow">
                            <p class="text-sm opacity-80">Total Tugas</p>
                            <p class="text-3xl font-bold mt-1">{{ $totalTasks }}</p>
                        </div>

                        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow">
                            <p class="text-sm opacity-80">Selesai</p>
                            <p class="text-3xl font-bold mt-1">{{ $completedTasks }}</p>
                        </div>

                        <div class="bg-gradient-to-br from-yellow-500 to-amber-600 text-white p-5 rounded-xl shadow">
                            <p class="text-sm opacity-80">Belum</p>
                            <p class="text-3xl font-bold mt-1">{{ $pendingTasks }}</p>
                        </div>

                    </div>

                    {{-- List Tugas --}}
                    <div class="space-y-4">

                        @forelse ($tasks as $task)

                        <div class="bg-white dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-xl p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">

                                <div class="flex-1 min-w-0">

                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-lg font-bold text-gray-800 dark:text-white truncate">
                                            {{ $task->title }}
                                        </h3>

                                        @if($task->status == 'selesai')
                                        <span class="shrink-0 bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                            Selesai
                                        </span>
                                        @else
                                        <span class="shrink-0 bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-300 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                            Belum
                                        </span>
                                        @endif
                                    </div>

                                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-3">
                                        {{ $task->description ?: 'Tidak ada deskripsi' }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-4 text-sm">

                                        <div class="flex items-center gap-1.5">
                                            @if($task->priority == 'tinggi')
                                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                            <span class="text-red-600 dark:text-red-400 font-medium">Tinggi</span>
                                            @elseif($task->priority == 'sedang')
                                            <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                                            <span class="text-yellow-600 dark:text-yellow-400 font-medium">Sedang</span>
                                            @else
                                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                            <span class="text-green-600 dark:text-green-400 font-medium">Rendah</span>
                                            @endif
                                        </div>

                                        @if($task->deadline)
                                        <div class="flex items-center gap-1.5 text-gray-500 dark:text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>{{ \Carbon\Carbon::parse($task->deadline)->format('d/m/Y') }}</span>
                                            @if($task->deadline_warning)
                                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                                                {{ $task->deadline_warning['type'] == 'overdue' ? 'bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300' : '' }}
                                                {{ $task->deadline_warning['type'] == 'today' || $task->deadline_warning['type'] == 'soon' ? 'bg-yellow-100 dark:bg-yellow-900/50 text-yellow-700 dark:text-yellow-300' : '' }}
                                                {{ $task->deadline_warning['type'] == 'safe' ? 'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300' : '' }}">
                                                {{ $task->deadline_warning['text'] }}
                                            </span>
                                            @endif
                                        </div>
                                        @endif

                                    </div>

                                </div>

                                <div class="flex items-center gap-2 lg:shrink-0">

                                    <form action="{{ route('tasks.toggle-status', $task) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium transition
                                            {{ $task->status == 'belum'
                                                ? 'bg-green-600 hover:bg-green-700 text-white'
                                                : 'bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200' }}">
                                            @if($task->status == 'belum')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Selesai
                                            @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Belum
                                            @endif
                                        </button>
                                    </form>

                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-200 dark:hover:bg-indigo-800/50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300 hover:bg-red-200 dark:hover:bg-red-800/50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>
            
                        </div>

                        @empty

                        <div class="text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400 mb-1">
                                Belum Ada Tugas
                            </h3>
                            <p class="text-gray-400 dark:text-gray-500 mb-6">
                                Klik tombol "Tambah Tugas" untuk membuat tugas pertama.
                            </p>
                        </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>