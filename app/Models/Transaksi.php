<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Transaksi as DbTransaksi;
use App\Models\Menu_item as DbMenuitem;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'batch_id',
        'menu_id',
        'qty',
        'sellingPrice',
        'total',
        'customer_Id',
        'flaq',
    ];

    protected $casts = [
        'qty' => 'integer',
        'sellingPrice' => 'integer',
        'total' => 'integer',
        'flaq' => 'string',
    ];

    public function menu(): BelongsTo
    {
        // return $this->belongsTo(Menu::class, 'menu_id');
     return $this->belongsTo(
        Menu::class,
        'menu_id',   // FK in transaksi
        'menu_id'    // key in menu
         );
    }
    static function basket($value){
        // dd($value);
        $result = Transaksi::on('customer_sqlite')->where('flaq','basket')->where('customer_Id',$value)->count();
        // dd($result);
        return $result;

    }
    static function get_batchId($value){
        // dd($value);
        $result = Transaksi::on('customer_sqlite')->select('batch_id')->where('flaq','basket')->where('customer_Id',$value)->value('batch_id');
        // dd($result);
        return $result;
    }
    static function sumQtyOrder($produk_id){
        // dd($produk_id);
        $getmenuId = DbMenuitem::on('customer_sqlite')->where('produk_id',$produk_id)->value('menu_id');
        $sumQty = DbMenuitem::on('customer_sqlite')->where('produk_id',$produk_id)->value('qty');
        // dd($sumQty);
        // $countMenuId = DbTransaksi::where('menu_id',$getmenuId)->count();
        $countMenuId = DbTransaksi::on('customer_sqlite')->where('menu_id', $getmenuId)
        ->sum('qty') ?? '0';

        $totalitemqty = ($countMenuId * (integer)$sumQty);

        // logger()->info("ini" . "produk-". $produk_id . "menu_id-" . $getmenuId . "countqty-" . $countMenuId);
        return $totalitemqty;



    }

    static function sumAllQtyOrder(){
        // dd($produk_id);
        $getmenuId = DbMenuitem::on('customer_sqlite')->where('produk_id',$produk_id)->value('menu_id');
        $sumQty = DbMenuitem::on('customer_sqlite')->where('produk_id',$produk_id)->sum('qty');
        // dd($getmenuId);
        // $countMenuId = DbTransaksi::where('menu_id',$getmenuId)->count();
        $countMenuId = DbTransaksi::on('customer_sqlite')->where('menu_id', $getmenuId)
        ->sum('qty') ?? '0';

        $totalitemqty = ($countMenuId * $sumQty);

        // logger()->info("ini" . "produk-". $produk_id . "menu_id-" . $getmenuId . "countqty-" . $countMenuId);
        return $totalitemqty;



    }
}
