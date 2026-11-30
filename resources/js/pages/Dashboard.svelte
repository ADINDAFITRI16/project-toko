
<script module lang="ts">
    import { dashboard } from '@/routes';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
</script>

<AppHead title="Dashboard" />

<div class="flex min-h-full flex-1 flex-col gap-6 p-4 md:p-6">

    <!-- Header -->
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Selamat datang di Sistem Manajemen Toko.
            </p>
        </div>

        <div class="text-sm text-gray-500 dark:text-gray-400">
            Panel Administrasi
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Total Produk
                </p>
                <div class="rounded-lg bg-blue-100 p-2 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-3xl font-bold text-gray-900 dark:text-white">-</p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Data produk terdaftar
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Total Transaksi
                </p>
                <div class="rounded-lg bg-green-100 p-2 text-green-600 dark:bg-green-900/40 dark:text-green-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.5 12h10L20 7H6M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-3xl font-bold text-gray-900 dark:text-white">-</p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Data transaksi penjualan
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Status Sistem
                </p>
                <div class="rounded-lg bg-purple-100 p-2 text-purple-600 dark:bg-purple-900/40 dark:text-purple-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-2xl font-bold text-green-600 dark:text-green-400">
                Aktif
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Sistem manajemen toko
            </p>
        </div>

    </div>

    <!-- Menu Utama -->
    <div>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                Menu Utama
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Pilih menu untuk mengelola aplikasi toko.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">

            <Link
                href="/products"
                class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-900 dark:hover:border-blue-700"
            >
                <div class="rounded-xl bg-blue-100 p-3 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-900/40 dark:text-blue-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Manajemen Produk
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Tambah, lihat, dan kelola data produk.
                    </p>
                </div>
                <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-blue-600">
                    →
                </span>
            </Link>

            <Link
                href="/tentang"
                class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-900 dark:hover:border-blue-700"
            >
                <div class="rounded-xl bg-purple-100 p-3 text-purple-600 transition group-hover:bg-purple-600 group-hover:text-white dark:bg-purple-900/40 dark:text-purple-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 110-18 9 9 0 010 18z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Tentang Aplikasi
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Informasi mengenai aplikasi manajemen toko.
                    </p>
                </div>
                <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-purple-600">
                    →
                </span>
            </Link>

        </div>
    </div>

    <!-- Informasi -->
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 dark:border-blue-900 dark:bg-blue-950/30">
        <div class="flex items-start gap-3">
            <div class="rounded-lg bg-blue-100 p-2 text-blue-600 dark:bg-blue-900/60 dark:text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 110-18 9 9 0 010 18z" />
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-blue-900 dark:text-blue-300">
                    Informasi Sistem
                </h3>
                <p class="mt-1 text-sm text-blue-800 dark:text-blue-200">
                    Gunakan menu Manajemen Produk untuk menambahkan dan mengelola produk yang tersedia di toko.
                </p>
            </div>
        </div>
    </div>

</div>
