<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // Tarif denda Rp1.000 per hari keterlambatan
    public const DENDA_PER_HARI = 2000;

    // Kolom yang boleh diisi melalui create() dan update()
    protected $fillable = [
        'book_id',
        'member_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali',
        'status',
        'denda',
    ];

    // Atribut virtual yang ikut dikirim ke JSON
    protected $appends = [
        'hari_terlambat',
        'perkiraan_denda',
    ];

    /**
     * Relasi ke buku.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Relasi ke anggota.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Menghitung jumlah hari keterlambatan.
     */
    protected function hariTerlambat(): Attribute
    {
        return Attribute::make(get: function () {

            // Tanggal jatuh tempo
            $jatuhTempo = Carbon::parse(
                $this->tanggal_kembali_rencana
            )->startOfDay();

            // Tanggal pengembalian sebenarnya atau hari ini
            $acuan = $this->tanggal_kembali
                ? Carbon::parse($this->tanggal_kembali)->startOfDay()
                : today();

            // Belum terlambat
            if ($acuan->lessThanOrEqualTo($jatuhTempo)) {
                return 0;
            }

            // Hitung selisih hari keterlambatan
            return (int) $jatuhTempo->diffInDays($acuan);
        });
    }

    /**
     * Menghitung perkiraan denda.
     */
    protected function perkiraanDenda(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->hari_terlambat * self::DENDA_PER_HARI
        );
    }
}
