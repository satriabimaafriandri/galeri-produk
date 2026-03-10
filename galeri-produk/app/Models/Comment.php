<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['user_id', 'product_id', 'content'];

    // Relasi: Komentar dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Komentar merujuk pada satu Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}