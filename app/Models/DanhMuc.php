<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanhMuc extends Model
{
    use HasFactory;

    protected $table = 'danh_mucs';
    protected $fillable = ['ten_danh_muc', 'slug'];

    public function tinTucs(): HasMany
    {
        return $this->hasMany(TinTuc::class, 'danh_muc_id');
    }
}
