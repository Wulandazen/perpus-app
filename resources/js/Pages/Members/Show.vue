<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    member: Object,
})
</script>

<template>
    <Head title="Detail Anggota" />

    <div class="p-6 max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Detail Anggota</h1>

            <Link
                :href="route('members.index')"
                class="bg-gray-200 px-4 py-2 rounded"
            >
                Kembali
            </Link>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex flex-col items-center mb-6">
                <img
                    v-if="member.foto"
                    :src="'/storage/' + member.foto"
                    alt="Foto anggota"
                    class="w-36 h-36 rounded-full object-cover mb-4"
                />

                <div
                    v-else
                    class="w-36 h-36 rounded-full bg-gray-200 flex items-center justify-center mb-4"
                >
                    Tidak ada foto
                </div>

                <h2 class="text-xl font-bold">{{ member.nama }}</h2>
                <p class="text-gray-500">{{ member.nis_nim }}</p>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-gray-500">Nomor HP</p>
                    <p>{{ member.no_hp || '-' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Alamat</p>
                    <p>{{ member.alamat || '-' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Tanggal Terdaftar</p>
                    <p>{{ member.created_at }}</p>
                </div>
            </div>

            <div class="mt-6">
                <Link
                    :href="route('members.edit', member.id)"
                    class="bg-blue-600 text-white px-5 py-2 rounded"
                >
                    Edit Anggota
                </Link>
            </div>
        </div>
    </div>
</template>
