<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranBootcamp extends Model 
{
    /** @use HasFactory<\Database\Factories\PendaftaranBootcampFactory> */
    use HasFactory;

    
    protected $table = 'pendaftaran_bootcamp';
    protected $fillable = [
        'user_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'nik',
        'tanggal_lahir',
        'no_hp',
        'kota',
        'alamat',
        'jalur',
        'kampus',
        'nim',
        'perusahaan',
        'jabatan',
        'pendidikan_terakhir',
        'asal_institusi',
        'program_bootcamp',
        'gelombang_id',
        'pengalaman',
        'ukuran_kaos',
        'sumber_informasi',
        'catatan',
        'foto',
        'berkas',
        'setuju_syarat',
        'status',
        ];

        protected function casts():array
        {
        return[
            'tanggal_lahir' =>'date',
            'setuju_syarat' => 'boolean',
        ];
        }
        
        protected function fotoUrl():Attribute
        {
        return Attribute::get(
            fn() => $this->foto ? asset('storage/'.$this->foto):null
        );
        }

        protected function berkasUrl():Attribute
        {
        return Attribute::get(
            fn() => $this->berkas ? asset('storage/'.$this->berkas):null
        );
        }

        public const STATUS_MENUNGGU = 'menunggu';
        public const STATUS_DISETUJUI = 'disetujui';
        public const STATUS_DITOLAK = 'ditolak';
        
        public function statusLabel(): string
        {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DITOLAK => 'Ditolak',
            default => 'Menunggu',
        };
        }

        public function user(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function gelombang(): BelongsTo
        {
            return $this->belongsTo(Gelombang::class);
        }
}
