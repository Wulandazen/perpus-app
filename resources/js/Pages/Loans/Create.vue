<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({
    members: Array,
    books: Array,
});

// Data form peminjaman
const form = useForm({
    member_id: '',
    book_id: '',
});

// Mengirim data peminjaman
function submit() {
    form.post(route('loans.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">

            <h1 class="text-xl font-bold">
                Pinjam Buku
            </h1>

            <form
                @submit.prevent="submit"
                class="mt-4 max-w-lg space-y-4"
            >

                <!-- Pilihan Anggota -->
                <div>
                    <label class="mb-1 block font-medium">
                        Anggota
                    </label>

                    <select
                        v-model="form.member_id"
                        class="w-full rounded border px-3 py-2"
                    >
                        <option value="" disabled>
                            -- Pilih anggota --
                        </option>

                        <option
                            v-for="member in members"
                            :key="member.id"
                            :value="member.id"
                        >
                            {{ member.nama }} ({{ member.nis_nim }})
                        </option>
                    </select>

                    <div
                        v-if="form.errors.member_id"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.member_id }}
                    </div>
                </div>

                <!-- Pilihan Buku -->
                <div>
                    <label class="mb-1 block font-medium">
                        Buku
                    </label>

                    <select
                        v-model="form.book_id"
                        class="w-full rounded border px-3 py-2"
                    >
                        <option value="" disabled>
                            -- Pilih buku --
                        </option>

                        <option
                            v-for="book in books"
                            :key="book.id"
                            :value="book.id"
                        >
                            {{ book.judul }} (stok: {{ book.stok }})
                        </option>
                    </select>

                    <div
                        v-if="form.errors.book_id"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.book_id }}
                    </div>

                    <!-- Pemberitahuan stok kosong -->
                    <div
                        v-if="books.length === 0"
                        class="mt-2 text-yellow-700"
                    >
                        Belum ada buku dengan stok tersedia.
                    </div>
                </div>

                <!-- Informasi Tanggal -->
                <p class="text-sm text-gray-500">
                Tanggal pinjam adalah hari ini.
                Jatuh tempo otomatis 14 hari setelah tanggal pinjam.
                </p>

                <!-- Tombol Simpan -->
                <div class="flex gap-3">

                    <button
                        type="submit"
                        :disabled="form.processing || books.length === 0"
                        class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{
                            form.processing
                                ? 'Menyimpan...'
                                : 'Simpan Peminjaman'
                        }}
                    </button>

                </div>

            </form>

        </div>
    </AuthenticatedLayout>
</template>
