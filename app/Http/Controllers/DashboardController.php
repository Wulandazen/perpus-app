<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class DashboardController extends Controller
{
    /**
     * Menyiapkan angka ringkasan dan data grafik untuk halaman Dashboard.
     */
    public function index()
    {
        // ---- Bagian 1: Angka untuk kartu ringkasan ----

        // Total buku
        $totalBuku = Book::count();

        // Total stok buku
        $totalStok = (int) Book::sum('stok');

        // Total anggota
        $totalAnggota = Member::count();

        // Peminjaman yang belum dikembalikan
        $sedangDipinjam = Loan::where('status', 'dipinjam')->count();

        // Peminjaman yang terlambat
        $terlambat = Loan::where('status', 'dipinjam')
            ->where(
                'tanggal_kembali_rencana',
                '<',
                today()->toDateString()
            )
            ->count();

        // Jumlah seluruh denda yang tercatat
        $totalDenda = (int) Loan::sum('denda');

        // Peminjaman yang dilakukan hari ini
        $peminjamanHariIni = Loan::where(
            'tanggal_pinjam',
            today()->toDateString()
        )->count();


        // ---- Bagian 2: Data grafik peminjaman 12 bulan terakhir ----

        // Nama bulan
        $namaBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        // Menyiapkan label grafik dan jumlah peminjaman
        $label = [];
        $jumlah = [];

        // Mengambil data 11 bulan sebelumnya sampai bulan ini
        for ($i = 11; $i >= 0; $i--) {

            // Tanggal awal bulan
            $awal = today()->startOfMonth()->subMonths($i);

            // Tanggal akhir bulan
            $akhir = $awal->copy()->endOfMonth();

            // Label bulan dan tahun
            $label[] = $namaBulan[$awal->month - 1]
                . ' '
                . $awal->year;

            // Menghitung jumlah peminjaman pada bulan tersebut
            $jumlah[] = Loan::whereBetween('tanggal_pinjam', [
                $awal->toDateString(),
                $akhir->toDateString(),
            ])->count();
        }


        // ---- Bagian 3: Mengirim data ke Dashboard.vue ----

        return inertia('Dashboard', [
            'statistik' => [
                'total_buku' => $totalBuku,
                'total_stok' => $totalStok,
                'total_anggota' => $totalAnggota,
                'sedang_dipinjam' => $sedangDipinjam,
                'terlambat' => $terlambat,
                'total_denda' => $totalDenda,
                'peminjaman_hari_ini' => $peminjamanHariIni,
            ],

            'grafik' => [
                'label' => $label,
                'jumlah' => $jumlah,
            ],
        ]);
    }
}
