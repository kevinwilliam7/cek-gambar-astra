<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RekapKpb extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function ahass()
    {
        return $this->hasOne(Ahass::class, 'kode_ahass', 'ahass_code');
    }

    public function fakturPajakKpbs()
    {
        return $this->hasMany(FakturPajakKpb::class, 'no_mesin', 'engine');
    }

    public function fakturPajakKpbsByService()
    {
        $suffixMap = [
            '1' => 'A',
            '2' => 'B',
            '3' => 'C',
            '4' => 'D',
        ];

        $suffix = $suffixMap[trim((string) $this->service_id)] ?? null;

        return $this->fakturPajakKpbs()
            ->when(
                $suffix !== null,
                fn ($q) => $q->whereRaw('UPPER(RIGHT(TRIM(no_skpb), 1)) = ?', [$suffix]),
                fn ($q) => $q->whereRaw('1 = 0')
            );
    }
}
