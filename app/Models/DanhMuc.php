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

    // Accessor for 'ten' attribute to support $danhmuc->ten
    public function getTenAttribute()
    {
        return $this->attributes['ten_danh_muc'] ?? null;
    }

    // Mutator for 'ten' attribute to support setting $danhmuc->ten
    public function setTenAttribute($value)
    {
        $this->attributes['ten_danh_muc'] = $value;
    }

    public function tins(): HasMany
    {
        return $this->hasMany(TinTuc::class, 'danh_muc_id');
    }

    public function tinTucs(): HasMany
    {
        return $this->hasMany(TinTuc::class, 'danh_muc_id');
    }
}
