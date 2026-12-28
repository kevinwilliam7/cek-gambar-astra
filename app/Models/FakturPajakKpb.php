<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FakturPajakKpb extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function rekapKpb()
    {
        return $this->belongsTo(RekapKpb::class, 'no_mesin', 'engine');
    }

    public function rekapKpbs()
    {
        return $this->hasMany(RekapKpb::class, 'engine', 'no_mesin');
    }

    public function ahass()
    {
        return $this->belongsTo(Ahass::class, 'kode_ahass', 'kode_ahass');
    }
}
