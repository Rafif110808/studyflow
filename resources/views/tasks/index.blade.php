<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            📋 StudyFlow - Daftar Tugas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Tombol Tambah --}}
                    <a href="/tasks/create"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-xl shadow-lg transition">
                        + Tambah Tugas
                    </a>

                    {{-- Statistik --}}
                    <div class="grid md:grid-cols-3 gap-4 mt-6 mb-8">

                        <div class="bg-blue-600 text-white p-5 rounded-xl shadow">
                            <p class="text-sm opacity-80">
                                Total Tugas
                            </p>

                            <h2 class="text-3xl font-bold mt-2">
                                {{ $totalTasks }}
                            </h2>
                        </div>

                        <div class="bg-green-600 text-white p-5 rounded-xl shadow">
                            <p class="text-sm opacity-80">
                                Selesai
                            </p>

                            <h2 class="text-3xl font-bold mt-2">
                                {{ $completedTasks }}
                            </h2>
                        </div>

                        <div class="bg-yellow-500 text-white p-5 rounded-xl shadow">
                            <p class="text-sm opacity-80">
                                Belum
                            </p>

                            <h2 class="text-3xl font-bold mt-2">
                                {{ $pendingTasks }}
                            </h2>
                        </div>

                    </div>

                    {{-- List Tugas --}}
                    <div>

                        @forelse ($tasks as $task)

                        <div class="bg-gray-700 rounded-xl shadow-lg p-5 mb-4 flex justify-between items-start">

                            <div class="flex-1">

                                <div class="flex items-center gap-3 mb-3">

                                    <h3 class="text-xl font-bold text-white">
                                        {{ $task->title }}
                                    </h3>

                                    @if($task->status == 'selesai')

                                    <span class="bg-green-500 text-white text-xs px-3 py-1 rounded-full">
                                        ✅ Selesai
                                    </span>

                                    @else

                                    <span class="bg-yellow-400 text-black text-xs px-3 py-1 rounded-full">
                                        ⏳ Belum
                                    </span>

                                    @endif

                                </div>

                                <p class="text-gray-300 mb-4">
                                    {{ $task->description ?? 'Tidak ada deskripsi' }}
                                </p>

                                <div class="flex flex-wrap gap-6 text-sm">

                                    <div>
                                        <span class="text-gray-400">
                                            Prioritas:
                                        </span>

                                        @if($task->priority == 'tinggi')

                                        <span class="text-red-400 font-bold">
                                            🔴 Tinggi
                                        </span>

                                        @elseif($task->priority == 'sedang')

                                        <span class="text-yellow-400 font-bold">
                                            🟡 Sedang
                                        </span>

                                        @else

                                        <span class="text-green-400 font-bold">
                                            🟢 Rendah
                                        </span>

                                        @endif
                                    </div>

                                    <div>
                                        <span class="text-gray-400">
                                            Deadline:
                                        </span>

                                        <span class="text-white">
                                            {{ $task->deadline ?? '-' }}
                                        </span>
                                    </div>

                                </div>

                            </div>

                            <div class="flex gap-2 ml-4">

                                <form action="/tasks/{{ $task->id }}/toggle-status" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg transition">
                                        {{ $task->status == 'belum' ? 'Selesai' : 'Belum' }}
                                    </button>
                                </form>

                                <a href="/tasks/{{ $task->id }}/edit"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg transition">
                                    Edit
                                </a>

                                <form action="/tasks/{{ $task->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>

                        @empty

                        <div class="bg-gray-700 rounded-xl p-10 text-center shadow">

                            <h3 class="text-xl font-semibold mb-2">
                                Belum Ada Tugas
                            </h3>

                            <p class="text-gray-400">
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