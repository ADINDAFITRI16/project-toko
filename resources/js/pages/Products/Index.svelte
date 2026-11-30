
<script lang="ts">
    import { router } from '@inertiajs/svelte';

    interface Product {
        uuid: string;
        nama: string;
        harga: string | number;
        created_at?: string;
    }

    let { products } = $props<{
        products: Product[];
    }>();

    let nama = $state('');
    let harga = $state('');
    let showForm = $state(false);
    let processing = $state(false);

    let errors = $state<{
        nama?: string;
        harga?: string;
    }>({});

    // Format harga menjadi Rupiah
    const formatRupiah = (value: string | number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(Number(value));
    };

    // Menambahkan produk
    function tambahProduk() {
        errors = {};
        processing = true;

        router.post(
            '/products',
            {
                nama: nama,
                harga: harga,
            },
            {
                onError: (validationErrors) => {
                    errors = validationErrors;
                },
                onSuccess: () => {
                    nama = '';
                    harga = '';
                    showForm = false;
                    errors = {};
                },
                onFinish: () => {
                    processing = false;
                },
            },
        );
    }

    // Membatalkan form
    function batalTambah() {
        nama = '';
        harga = '';
        errors = {};
        showForm = false;
    }
</script>

<svelte:head>
    <title>Manajemen Produk</title>
</svelte:head>

<div class="min-h-screen bg-gray-950 text-white p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold">
                Manajemen Produk
            </h1>

            <p class="text-gray-400 mt-1">
                Kelola data produk toko kamu.
            </p>
        </div>

        <!-- Tombol Tambah Produk -->
        <div class="mb-5 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-semibold">
                    Data Produk
                </h2>

                <p class="text-sm text-gray-400">
                    Total {products.length} produk
                </p>
            </div>

            <button
                type="button"
                onclick={() => showForm = !showForm}
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition"
            >
                + Tambah Produk
            </button>
        </div>

        <!-- Form Tambah Produk -->
        {#if showForm}
            <div class="bg-gray-900 border border-gray-800 rounded-lg p-5 mb-6">

                <h2 class="text-lg font-semibold mb-5">
                    Form Tambah Produk
                </h2>

                <form
                    onsubmit={(e) => {
                        e.preventDefault();
                        tambahProduk();
                    }}
                >
                    <!-- Nama Produk -->
                    <div class="mb-4">
                        <label
                            for="nama"
                            class="block text-sm font-medium mb-2"
                        >
                            Nama Produk
                        </label>

                        <input
                            id="nama"
                            type="text"
                            bind:value={nama}
                            placeholder="Masukkan nama produk"
                            required
                            class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        {#if errors.nama}
                            <p class="text-red-400 text-sm mt-2">
                                {errors.nama}
                            </p>
                        {/if}
                    </div>

                    <!-- Harga Produk -->
                    <div class="mb-5">
                        <label
                            for="harga"
                            class="block text-sm font-medium mb-2"
                        >
                            Harga Produk (Rp)
                        </label>

                        <input
                            id="harga"
                            type="number"
                            bind:value={harga}
                            placeholder="Masukkan harga produk"
                            min="0"
                            step="0.01"
                            required
                            class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        {#if errors.harga}
                            <p class="text-red-400 text-sm mt-2">
                                {errors.harga}
                            </p>
                        {/if}
                    </div>

                    <!-- Tombol Form -->
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            disabled={processing}
                            class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white px-5 py-2 rounded-lg transition"
                        >
                            {processing ? 'Menyimpan...' : 'Simpan Produk'}
                        </button>

                        <button
                            type="button"
                            onclick={batalTambah}
                            class="bg-gray-700 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition"
                        >
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        {/if}

        <!-- Tabel Produk -->
        <div class="bg-gray-900 rounded-lg border border-gray-800 overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-800 text-gray-300">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th class="px-5 py-4">Nama Produk</th>
                            <th class="px-5 py-4 text-right">Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        {#each products as product, i (product.uuid)}
                            <tr class="border-t border-gray-800 hover:bg-gray-800/60 transition">

                                <td class="px-5 py-4 text-gray-400">
                                    {i + 1}
                                </td>

                                <td class="px-5 py-4 font-medium">
                                    {product.nama}
                                </td>

                                <td class="px-5 py-4 text-right">
                                    {formatRupiah(product.harga)}
                                </td>

                            </tr>
                        {:else}
                            <tr>
                                <td
                                    colspan="3"
                                    class="px-5 py-10 text-center text-gray-400"
                                >
                                    Belum ada data produk.
                                </td>
                            </tr>
                        {/each}
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>
