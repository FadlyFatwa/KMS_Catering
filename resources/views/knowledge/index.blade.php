<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Knowledge
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Top Action --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                {{-- Button Tambah --}}
                <a href="{{ route('knowledge.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600
                          rounded-xl font-semibold text-xs text-white uppercase
                          hover:bg-indigo-700 shadow-md transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Knowledge
                </a>

                {{-- Search --}}
                <div class="relative w-full sm:w-80">
                    <input type="text" id="searchKnowledge"
                           placeholder="Cari judul, kategori, atau tipe..."
                           class="w-full pl-10 pr-4 py-2 rounded-xl border-0
                                  bg-white dark:bg-gray-800
                                  text-gray-700 dark:text-gray-200
                                  shadow-sm
                                  focus:ring-2 focus:ring-indigo-500 focus:outline-none">

                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z"/>
                    </svg>
                </div>

            </div>

            {{-- Grid Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($data as $k)
                <div class="knowledge-card bg-white dark:bg-gray-800 rounded-2xl shadow-md
                            hover:shadow-xl transition duration-300 flex flex-col"
                     data-judul="{{ strtolower($k->judul) }}"
                     data-kategori="{{ strtolower($k->category->nama) }}"
                     data-tipe="{{ strtolower($k->type) }}">

                    {{-- Header --}}
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-2">
                            {{ $k->judul }}
                        </h3>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full
                                         bg-indigo-100 text-indigo-700
                                         dark:bg-indigo-900/40 dark:text-indigo-300">
                                {{ $k->category->nama }}
                            </span>

                            <span class="px-3 py-1 text-xs font-semibold rounded-full capitalize
                                         bg-emerald-100 text-emerald-700
                                         dark:bg-emerald-900/40 dark:text-emerald-300">
                                {{ $k->type }}
                            </span>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="px-5 pb-5 flex-1">
                        <div class="px-5 pb-5 flex-1 text-sm">
                            <p class="line-clamp-3 text-gray-600 dark:text-gray-300">
                                {{ Str::limit(strip_tags($k->konten ?? '-'), 120) }}
                            </p>
                        </div>
                    </div>


                    {{-- Footer --}}
                    <div class="px-5 pb-5 flex justify-between items-center text-sm">

                        <a href="{{ route('knowledge.show', $k->id) }}"
                           class="text-indigo-600 dark:text-indigo-400 font-semibold hover:underline">
                            Lihat Detail →
                        </a>

                        <div class="flex space-x-3">

                            @if(auth()->id() === $k->user_id || auth()->user()->role === 'admin')
                                <a href="{{ route('knowledge.edit', $k->id) }}"
                                   class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                    Edit
                                </a>
                            @endif

                            @if(auth()->user()->role === 'admin')
                                <form action="{{ route('knowledge.destroy', $k->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus knowledge ini?')"
                                            class="text-red-600 dark:text-red-400 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>

                </div>
                @empty
                    <div class="col-span-full text-center py-16 text-gray-400">
                        Belum ada data knowledge.
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    {{-- Realtime Search Script --}}
    <script>
        const searchInput = document.getElementById('searchKnowledge');
        const cards = document.querySelectorAll('.knowledge-card');

        searchInput.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();

            cards.forEach(card => {
                const judul = card.dataset.judul;
                const kategori = card.dataset.kategori;
                const tipe = card.dataset.tipe;

                if (
                    judul.includes(keyword) ||
                    kategori.includes(keyword) ||
                    tipe.includes(keyword)
                ) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>
