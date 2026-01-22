<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard KMS Catering
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- STATISTIK --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6
                            hover:shadow-xl transition">
                    <p class="text-sm text-gray-500">Total Knowledge</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $knowledgeCount }}</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6
                            hover:shadow-xl transition">
                    <p class="text-sm text-gray-500">Total Kategori</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $categoryCount }}</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6
                            hover:shadow-xl transition">
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $userCount }}</p>
                </div>
            </div>

            {{-- KNOWLEDGE TERBARU --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-5">
                    Knowledge Terbaru
                </h3>

                <ul class="space-y-4">
                    @forelse($latestKnowledge as $k)
                        <li>
                            <a href="{{ route('knowledge.show', $k->id) }}"
                               class="font-semibold text-indigo-600 hover:underline">
                                {{ $k->judul }}
                            </a>
                            <p class="text-sm text-gray-500">
                                {{ $k->category->nama ?? '-' }} • {{ $k->created_at->diffForHumans() }}
                            </p>
                        </li>
                    @empty
                        <li class="text-sm text-gray-500">
                            Belum ada knowledge.
                        </li>
                    @endforelse
                </ul>
            </div>

            {{-- SEARCH KNOWLEDGE --}}
            <div
                x-data="{
                    query: '',
                    results: [],
                    loading: false,
                    async search() {
                        if (this.query.length < 2) {
                            this.results = [];
                            return;
                        }

                        this.loading = true;
                        try {
                            const res = await fetch(`/search/knowledge?q=${encodeURIComponent(this.query)}`);
                            this.results = await res.json();
                        } catch {
                            this.results = [];
                        }
                        this.loading = false;
                    }
                }"
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6">

                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">
                    Cari Knowledge
                </h3>

                <input type="text"
                       x-model="query"
                       @input.debounce.400ms="search"
                       placeholder="Cari resep, SOP, tips, pengalaman..."
                       class="w-full rounded-xl border-0
                              bg-gray-100 dark:bg-gray-700
                              text-gray-900 dark:text-gray-100
                              focus:ring-2 focus:ring-indigo-500">

                {{-- Loading --}}
                <div x-show="loading" class="mt-4 text-sm text-gray-500">
                    Mencari knowledge...
                </div>

                {{-- RESULT CARDS --}}
                <div x-show="results.length > 0"
                     class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <template x-for="item in results" :key="item.id">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md
                                    hover:shadow-xl transition duration-300 flex flex-col">

                            {{-- Header --}}
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-2"
                                    x-text="item.judul"></h3>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                                bg-indigo-100 text-indigo-700
                                                dark:bg-indigo-900/40 dark:text-indigo-300"
                                        x-text="item.category"></span>

                                    <span class="px-3 py-1 text-xs font-semibold rounded-full capitalize
                                                bg-emerald-100 text-emerald-700
                                                dark:bg-emerald-900/40 dark:text-emerald-300"
                                        x-text="item.type"></span>
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="px-5 pb-5 flex-1 text-sm text-gray-600 dark:text-gray-300">
                                <p class="line-clamp-3" x-text="item.excerpt"></p>
                            </div>

                            {{-- Footer --}}
                            <div class="px-5 pb-5 text-sm">
                                <a :href="`/knowledge/${item.id}`"
                                   class="text-indigo-600 dark:text-indigo-400 font-semibold hover:underline">
                                    Lihat Detail →
                                </a>
                            </div>

                        </div>
                    </template>
                </div>

                {{-- Empty --}}
                <div x-show="query.length >= 2 && results.length === 0 && !loading"
                     class="mt-6 text-sm text-gray-500">
                    Knowledge tidak ditemukan.
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
