<x-layouts::app.sidebar :title="'Katalog Inventaris'">

    <flux:main class="flex min-h-screen flex-col">

        <div class="w-full space-y-10">

            {{-- HEADER HALAMAN --}}
            <section>
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                            Katalog Publik
                        </p>

                        <h1 class="mt-2 text-3xl font-bold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                            Inventaris
                        </h1>

                        <p class="mt-3 max-w-2xl leading-7 text-zinc-600 dark:text-zinc-400">
                            Jelajahi alat, bahan, dan laboratorium yang terdaftar dalam sistem inventaris UNM.
                        </p>
                    </div>

                    <a href="{{ route('home') }}"
                       class="text-sm font-medium text-zinc-500 transition hover:text-blue-600 dark:text-zinc-400 dark:hover:text-blue-400">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </section>

            <livewire:inventaris.index />

        </div>

    </flux:main>

</x-layouts::app.sidebar>
