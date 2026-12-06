<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';

// Chart.js untuk menggambar grafik
import Chart from 'chart.js/auto';

// Data yang diterima dari komponen Dashboard
const props = defineProps({
    // Label sumbu X
    label: Array,

    // Data jumlah peminjaman
    jumlah: Array,

    // Nama data grafik
    judul: {
        type: String,
        default: 'Jumlah',
    },
});

// Referensi elemen canvas
const kanvas = ref(null);

// Menyimpan objek grafik
let grafik = null;

// Membuat grafik setelah komponen ditampilkan
onMounted(() => {
    grafik = new Chart(kanvas.value, {
        // Jenis grafik akhir: batang
        type: 'bar',

        data: {
            labels: [...props.label],

            datasets: [
                {
                    label: props.judul,
                    data: [...props.jumlah],
                    backgroundColor: '#3b82f6',
                },
            ],
        },

        options: {
            // Grafik responsif mengikuti ukuran container
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                // Menyembunyikan legenda
                legend: {
                    display: false,
                },
            },

            scales: {
                y: {
                    // Sumbu Y dimulai dari 0
                    beginAtZero: true,

                    // Menampilkan angka bulat
                    ticks: {
                        precision: 0,
                    },
                },
            },
        },
    });
});

// Menghapus grafik sebelum komponen dilepas
onBeforeUnmount(() => {
    if (grafik) {
        grafik.destroy();
    }
});
</script>

<template>
    <div class="h-64">
        <canvas ref="kanvas"></canvas>
    </div>
</template>
