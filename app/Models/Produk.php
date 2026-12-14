<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'description',
        'uom',
        'harga',
        'flaq',
    ];

    protected $casts = [
        'harga' => 'integer',
        'flaq' => 'boolean',
    ];

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'produk_id');
    }
    // public function stok()
    // {
    // return $this->hasMany(
        // Stok::class,
        // 'produk_id', // Foreign key di tabel stok
        // 'id'         // Primary key di tabel produk
        // );
    // }

    static function getprodukName($value){
        $produkname= produk::on('customer_sqlite')->where('id',$value)->first() ;
        // dd($produkname);
        return $produkname->description ?? '';


    }
}
