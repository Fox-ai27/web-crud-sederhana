<x-app-layout class="dark:bg-gray-800">
    <div class="bg-white dark:bg-gray-900 min-h-screen transition-colors duration-300">
        <section class="container px-4 mx-auto">
            <div class="flex justify-center gap-x-3">
                <h2 class="text-lg font-medium text-gray-800 dark:text-white mt-5">Data Buku</h2>
            </div>

            <div class="flex justify-end mb-4 mt-5">
                <a class="flex items-center px-4 py-2 font-medium tracking-wide text-white capitalize transition-colors duration-300 transform bg-gray-700 rounded-lg hover:bg-black focus:outline-none focus:ring focus:ring-gray-800 dark:hover:bg-gray-400 dark:bg-gray-200 dark:text-black focus:ring-opacity-80" href="{{ url('/daftar-tugas') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75" />
                    </svg>

                    <span class="mx-1">Tambah Data</span>
                </a>
            </div>

            @if(session('sukses'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 4000)"
                x-show="show"
                x-transition:enter="transform ease-out duration-300 transition"
                x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed top-5 right-5 z-50 max-w-sm w-full bg-white dark:bg-gray-800 shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden">
                <div class="p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3 w-0 flex-1 pt-0.5">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                Berhasil tambah data sob!
                            </p>
                        </div>
                        <div class="ml-4 flex-shrink-0 flex">
                            <button @click="show = false" class="bg-white dark:bg-gray-800 rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none">
                                <span class="sr-only">Close</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="flex flex-col mt-6">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                        <div class="overflow-hidden border border-gray-200 dark:border-gray-700 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 table-auto">
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th scope="col" class="px-4 py-3.5 text-sm font-semibold text-center text-black dark:text-white">ID</th>
                                        <th scope="col" class="px-4 py-3.5 text-sm font-semibold text-center text-black dark:text-white">Judul</th>
                                        <th scope="col" class="px-4 py-3.5 text-sm font-semibold text-center text-black dark:text-white">Deskripsi</th>
                                        <th scope="col" class="px-4 py-3.5 text-sm font-semibold text-center text-black dark:text-white">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                    @forelse($tugas as $item)
                                    <tr class="text-center text-black dark:text-white">
                                        <td class="px-4 py-4 whitespace-nowrap">{{ $item->id }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap">{{ $item->judul }}</td>
                                        <td class="px-4 py-4 text-center">{{ $item->deskripsi }}</td>

                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-x-3">
                                                <a href="{{ url('/edit/' . $item->id . '/edit') }}"
                                                    class="px-4 py-2 text-sm font-medium text-white transition-colors duration-300 bg-gray-700 rounded-md hover:bg-orange-600 dark:bg-gray-200 dark:text-black dark:hover:bg-orange-500">
                                                    Edit
                                                </a>

                                                <a href="/tugas/hapus/{{ $item->id }}"
                                                    class="px-4 py-2 text-sm font-medium text-white transition-colors duration-300 bg-gray-700 rounded-md hover:bg-red-600 dark:bg-gray-200 dark:text-black dark:hover:bg-red-500"
                                                    onclick="return confirm('Yakin mau hapus datanya sob ?')">
                                                    Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-12 text-center bg-gray-50 dark:bg-gray-900">
                                            <div class="flex flex-col items-center justify-center text-gray-500 dark:text-gray-400">
                                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <p class="font-semibold text-lg">Data tidak ada</p>
                                                <p class="text-sm">Silakan tambahkan data tugas baru.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>