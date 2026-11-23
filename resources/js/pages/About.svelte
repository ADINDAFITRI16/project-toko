
<script lang="ts">
    let { appName, laravelVersion, features } = $props();
</script>

<svelte:head>
    <title>Tentang Aplikasi</title>
</svelte:head>

<div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100 p-8">
    <div class="mx-auto max-w-2xl rounded-xl bg-white p-8 shadow-xl">

        <h1 class="mb-4 text-3xl font-bold text-blue-700">
            Tentang Aplikasi
        </h1>

        <p class="mb-3 text-gray-700">
            Nama Aplikasi:
            <strong class="text-purple-600">{appName}</strong>
        </p>

        <p class="mb-5 text-gray-700">
            Versi Laravel:
            <strong class="text-red-500">{laravelVersion}</strong>
        </p>

        <h2 class="mb-3 text-xl font-semibold text-green-600">
            Fitur Aplikasi Toko
        </h2>

        <ul class="list-inside list-disc space-y-2 text-gray-700 marker:text-green-500">
            {#each features as feature}
                <li class="hover:text-blue-600">
                    {feature}
                </li>
            {/each}
        </ul>

        <div class="mt-6 rounded-lg bg-blue-50 p-4">
            <p class="text-center font-semibold text-blue-700">
                Selamat Datang di Aplikasi Toko!
            </p>
        </div>

    </div>
</div>
