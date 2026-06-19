<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            ✏️ Edit Tugas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-8">

                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Judul Tugas
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ $task->title }}"
                            class="w-full rounded-lg border p-3 text-black">
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="w-full rounded-lg border p-3 text-black">{{ $task->description }}</textarea>
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Prioritas
                        </label>

                        <select
                            name="priority"
                            class="w-full rounded-lg border p-3 text-black">

                            <option value="rendah"
                                {{ $task->priority == 'rendah' ? 'selected' : '' }}>
                                🟢 Rendah
                            </option>

                            <option value="sedang"
                                {{ $task->priority == 'sedang' ? 'selected' : '' }}>
                                🟡 Sedang
                            </option>

                            <option value="tinggi"
                                {{ $task->priority == 'tinggi' ? 'selected' : '' }}>
                                🔴 Tinggi
                            </option>

                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 font-semibold">
                            Deadline
                        </label>

                        <input
                            type="date"
                            name="deadline"
                            value="{{ $task->deadline }}"
                            class="w-full rounded-lg border p-3 text-black">
                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-lg">

                            Update Tugas

                        </button>

                        <a href="/tasks"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>