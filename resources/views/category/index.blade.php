<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Manajemen Kategori
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Top Action --}}
            <div class="flex justify-between items-center mb-8">
                <a href="{{ route('category.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600
                          rounded-xl font-semibold text-xs text-white uppercase
                          hover:bg-indigo-700 shadow-md transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Kategori
                </a>
            </div>

            {{-- Grid Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($categories as $c)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md
                            hover:shadow-xl transition flex flex-col">

                    {{-- Header --}}
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                            {{ $c->nama }}
                        </h3>

                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 line-clamp-3">
                            {{ $c->deskripsi ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>

                    {{-- Footer --}}
                    <div class="px-5 pb-5 mt-auto flex justify-between items-center text-sm">

                        <span class="text-xs text-gray-500">
                            Digunakan untuk Knowledge
                        </span>

                        <div class="flex gap-3">
                            <a href="{{ route('category.edit', $c->id) }}"
                               class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('category.destroy', $c->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Hapus kategori ini?')"
                                        class="text-red-600 dark:text-red-400 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
                @empty
                    <div class="col-span-full text-center py-16 text-gray-400">
                        Belum ada kategori.
                    </div>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
