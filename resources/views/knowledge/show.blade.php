<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Knowledge
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- KNOWLEDGE CARD --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl
                        border border-gray-200 dark:border-gray-700 overflow-hidden">

                {{-- Header --}}
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
                        {{ $knowledge->judul }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-3 text-sm">

                        {{-- Category --}}
                        <span class="px-3 py-1 rounded-full font-semibold
                                     bg-indigo-100 text-indigo-700
                                     dark:bg-indigo-900/40 dark:text-indigo-300">
                            {{ $knowledge->category->nama }}
                        </span>

                        {{-- Type --}}
                        <span class="px-3 py-1 rounded-full font-semibold capitalize
                                     bg-emerald-100 text-emerald-700
                                     dark:bg-emerald-900/40 dark:text-emerald-300">
                            {{ $knowledge->type }}
                        </span>

                        {{-- Author --}}
                        <span class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5.121 17.804A9 9 0 1118.879 6.196M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $knowledge->user->name }}
                        </span>

                        {{-- Date --}}
                        <span class="text-gray-500">
                            • {{ $knowledge->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-8">
                    <div class="prose dark:prose-invert max-w-none
                                prose-p:leading-relaxed
                                prose-li:marker:text-indigo-500">
                        {!! nl2br(e($knowledge->konten)) !!}
                    </div>
                </div>
            </div>

            {{-- DISCUSSION / SOCIALIZATION --}}
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl
                        border border-gray-200 dark:border-gray-700 p-6">

                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6">
                    Diskusi & Komentar
                </h3>

                {{-- LIST KOMENTAR --}}
                <div class="space-y-6 mb-10">
                    @forelse($knowledge->comments as $comment)

                        {{-- KOMENTAR UTAMA --}}
                        <div class="flex gap-4">

                            {{-- Avatar --}}
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full
                                            bg-indigo-100 dark:bg-indigo-900/40
                                            flex items-center justify-center
                                            font-bold text-indigo-600 dark:text-indigo-300">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                            </div>

                            {{-- Body --}}
                            <div class="flex-1 bg-gray-50 dark:bg-gray-700/40
                                        rounded-xl p-4">

                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-semibold text-gray-800 dark:text-gray-100">
                                        {{ $comment->user->name }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <p class="text-gray-700 dark:text-gray-300
                                          leading-relaxed whitespace-pre-line">
                                    {{ $comment->komentar }}
                                </p>

                                {{-- REPLY BUTTON --}}
                                <button
                                    onclick="document.getElementById('reply-{{ $comment->id }}').classList.toggle('hidden')"
                                    class="mt-2 text-xs font-medium
                                          text-indigo-600 dark:text-indigo-400 hover:underline">
                                    Reply
                                </button>

                                {{-- FORM REPLY --}}
                                <div id="reply-{{ $comment->id }}" class="hidden mt-4">
                                    <form method="POST" action="{{ route('comment.store', $knowledge->id) }}">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                        <textarea
                                            name="komentar"
                                            rows="2"
                                            placeholder="Tulis balasan..."
                                            class="w-full rounded-lg border-gray-300
                                                  bg-white dark:bg-gray-700
                                                  text-gray-900 dark:text-gray-100
                                                  focus:ring-indigo-500 focus:border-indigo-500"
                                            required></textarea>

                                        <div class="flex justify-end mt-2">
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-semibold
                                                          rounded-lg bg-indigo-600
                                                          text-white hover:bg-indigo-700">
                                                Balas
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                {{-- BALASAN --}}
                                <div class="mt-4 ml-6 space-y-4">
                                    @foreach($comment->replies as $reply)
                                        <div class="flex gap-3">

                                            <div class="w-8 h-8 rounded-full
                                                        bg-gray-200 dark:bg-gray-600
                                                        flex items-center justify-center
                                                        text-xs font-bold">
                                                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                            </div>

                                            <div class="flex-1 bg-white dark:bg-gray-800
                                                        border border-gray-200 dark:border-gray-700
                                                        rounded-lg p-3">
                                                <div class="flex justify-between mb-1">
                                                    <span class="text-sm font-semibold">
                                                        {{ $reply->user->name }}
                                                    </span>
                                                    <span class="text-xs text-gray-500">
                                                        {{ $reply->created_at->diffForHumans() }}
                                                    </span>
                                                </div>
                                                <p class="text-sm text-gray-700 dark:text-gray-300">
                                                    {{ $reply->komentar }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>

                    @empty
                        <p class="text-sm text-gray-500">
                            Belum ada komentar. Jadilah yang pertama berbagi pengalaman!
                        </p>
                    @endforelse
                </div>

                {{-- FORM KOMENTAR UTAMA --}}
                <form method="POST" action="{{ route('comment.store', $knowledge->id) }}">
                    @csrf

                    <textarea name="komentar"
                              rows="4"
                              placeholder="Tulis komentar atau pengalaman kamu..."
                              class="w-full rounded-xl border-gray-300
                                    bg-white dark:bg-gray-700
                                    text-gray-900 dark:text-gray-100
                                    focus:ring-indigo-500 focus:border-indigo-500"
                              required></textarea>

                    <div class="flex justify-end mt-4">
                        <button type="submit"
                                class="inline-flex items-center gap-2
                                      px-5 py-2 rounded-xl
                                      bg-indigo-600 text-white
                                      text-sm font-semibold
                                      hover:bg-indigo-700 shadow-md transition">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            </div>


        </div>
    </div>
</x-app-layout>
