<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gelombang extends Model
{
    protected $table = 'gelombang';
    protected $fillable = [
        'nama',
        'kuota',
        'tanggal_tutup'
        ];

        protected function casts():array
        {
        return[
            'tanggal_tutup' =>'date',
        ];
        }

        public function pendaftaran(): HasMany
        {
            return $this->hasMany(PendaftaranBootcamp::class, 'gelombang_id');
        }
        public function jumlah(): int
        {
            return $this->pendaftaran()->count();
        }
}
