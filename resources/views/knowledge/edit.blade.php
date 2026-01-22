<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Knowledge
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl">

                {{-- Header Card --}}
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Perbarui Knowledge
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Perbarui isi pengetahuan agar tetap relevan dan akurat.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('knowledge.update', $knowledge->id) }}"
                      class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Judul Knowledge
                        </label>
                        <input type="text" name="judul"
                               value="{{ $knowledge->judul }}"
                               class="w-full rounded-xl border-0
                                      bg-gray-100 dark:bg-gray-700
                                      text-gray-900 dark:text-gray-100
                                      focus:ring-2 focus:ring-indigo-500"
                               required>
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Kategori
                        </label>
                        <select name="category_id"
                                class="w-full rounded-xl border-0
                                       bg-gray-100 dark:bg-gray-700
                                       text-gray-900 dark:text-gray-100
                                       focus:ring-2 focus:ring-indigo-500"
                                required>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}"
                                    @selected($c->id == $knowledge->category_id)>
                                    {{ $c->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tipe --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tipe Knowledge
                        </label>
                        <select name="type"
                                class="w-full rounded-xl border-0
                                       bg-gray-100 dark:bg-gray-700
                                       text-gray-900 dark:text-gray-100
                                       focus:ring-2 focus:ring-indigo-500"
                                required>
                            <option value="explicit"
                                @selected($knowledge->type === 'explicit')>
                                Explicit (Dokumen / SOP)
                            </option>
                            <option value="tacit"
                                @selected($knowledge->type === 'tacit')>
                                Tacit (Pengalaman)
                            </option>
                        </select>
                    </div>

                    {{-- Konten --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Isi Knowledge
                        </label>
                        <textarea name="konten"
                                  rows="8"
                                  class="w-full rounded-xl border-0
                                         bg-gray-100 dark:bg-gray-700
                                         text-gray-900 dark:text-gray-100
                                         focus:ring-2 focus:ring-indigo-500"
                                  required>{{ $knowledge->konten }}</textarea>
                    </div>

                    {{-- Action --}}
                    <div class="flex justify-end gap-3 pt-6">
                        <a href="{{ route('knowledge.index') }}"
                           class="inline-flex items-center px-5 py-2 rounded-xl
                                  bg-gray-200 dark:bg-gray-700
                                  text-gray-700 dark:text-gray-200
                                  text-sm font-semibold
                                  hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center px-6 py-2 rounded-xl
                                       bg-indigo-600 text-white
                                       text-sm font-semibold
                                       hover:bg-indigo-700 shadow-md transition">
                            Update Knowledge
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
