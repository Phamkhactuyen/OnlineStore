<?php

namespace App\Models;

// BẠN BỊ THIẾU 2 DÒNG NÀY:
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// (Dòng HasMany đã có)
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model // <-- Bây giờ sẽ hoạt động
{
    // BẠN NÊN THÊM DÒNG NÀY:
    use HasFactory;

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}