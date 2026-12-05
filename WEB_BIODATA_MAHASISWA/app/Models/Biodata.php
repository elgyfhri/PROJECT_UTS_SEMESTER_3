<?php

namespace App\Models;

use Database\Factories\BiodataFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'nim',
    'nama_lengkap',
    'program_studi',
    'jenis_kelamin',
    'tanggal_lahir',
    'no_hp',
    'alamat',
    'foto',
])]
class Biodata extends Model
{
    /** @use HasFactory<BiodataFactory> */
    use HasFactory;

    public const PROGRAM_STUDI_OPTIONS = [
        'TI' => 'Teknik Informatika',
        'SI' => 'Sistem Informasi',
        'MI' => 'Manajemen Informatika',
    ];

    public const JENIS_KELAMIN_OPTIONS = [
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programStudiLabel(): string
    {
        return self::PROGRAM_STUDI_OPTIONS[$this->program_studi] ?? $this->program_studi;
    }

    public function jenisKelaminLabel(): string
    {
        return self::JENIS_KELAMIN_OPTIONS[$this->jenis_kelamin] ?? $this->jenis_kelamin;
    }

    public function inisial(): string
    {
        return Str::of($this->nama_lengkap)
            ->squish()
            ->explode(' ')
            ->take(2)
            ->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');
    }
}
