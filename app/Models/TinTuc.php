<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TinTuc extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tin_tucs';

    protected $fillable = [
        'danh_muc_id',
        'tieude',
        'slug',
        'tomtat',
        'noidung',
        'hinhanh',
        'hinhanh_path',
        'ngaydang',
        'trang_thai',
    ];

    protected $casts = [
        'ngaydang' => 'date',
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danh_muc_id');
    }

    public function getThumbUrlAttribute(): string
    {
        if ($this->hinhanh_path) {
            return asset('storage/' . $this->hinhanh_path);
        }
        if ($this->hinhanh) {
            return asset('images/news/' . $this->hinhanh);
        }
        return 'https://via.placeholder.com/90x60?text=No+Image';
    }
}
