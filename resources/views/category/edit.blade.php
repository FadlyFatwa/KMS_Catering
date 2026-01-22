<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl">

                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Perbarui Kategori
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Ubah nama atau deskripsi kategori.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('category.update', $category->id) }}"
                      class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nama Kategori
                        </label>
                        <input type="text" name="nama"
                               value="{{ $category->nama }}"
                               class="w-full rounded-xl border-0
                                      bg-gray-100 dark:bg-gray-700
                                      text-gray-900 dark:text-gray-100
                                      focus:ring-2 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Deskripsi
                        </label>
                        <textarea name="deskripsi"
                                  rows="4"
                                  class="w-full rounded-xl border-0
                                         bg-gray-100 dark:bg-gray-700
                                         text-gray-900 dark:text-gray-100
                                         focus:ring-2 focus:ring-indigo-500">{{ $category->deskripsi }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-6">
                        <a href="{{ route('category.index') }}"
                           class="px-5 py-2 rounded-xl
                                  bg-gray-200 dark:bg-gray-700
                                  text-gray-700 dark:text-gray-200
                                  font-semibold hover:bg-gray-300 dark:hover:bg-gray-600">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-6 py-2 rounded-xl
                                       bg-indigo-600 text-white font-semibold
                                       hover:bg-indigo-700 shadow-md">
                            Update
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>
