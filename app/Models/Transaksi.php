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
        // $produk_id ='29';
        // $getmenuId = DbMenuitem::on('customer_sqlite')->where('produk_id',$produk_id)->value('menu_id');
        // $sumQty = DbMenuitem::on('customer_sqlite')->where('produk_id',$produk_id)->value('qty');

        // $countMenuId = DbTransaksi::on('customer_sqlite')->where('menu_id', $getmenuId)
        // ->sum('qty') ?? '0';

        // $totalitemqty = ($countMenuId * (integer)$sumQty);

        // logger()->info("ini" . "produk-". $produk_id . "menu_id-" . $getmenuId . "countqty-" . $countMenuId);
        // dd([$getmenuId,$sumQty,$countMenuId,$totalitemqty]);

        $totalqty = 0;
        $totalitemqty = DbTransaksi::on('customer_sqlite')
            ->join('menu_items', 'transaksi.menu_id', '=', 'menu_items.menu_id')
            ->where('menu_items.produk_id', $produk_id)
            ->select('menu_items.description')
            ->select('menu_items.qty AS produkQty')
            ->selectRaw('SUM(transaksi.qty) AS tqty')
            // ->selectRaw('SUM(menu_items.qty) AS produkQty')
            // ->groupBy('transaksi.menu_id')
            ->groupBy('menu_items.menu_id')
            ->get();

            // dd($totalitemqty);


            foreach($totalitemqty as $index => $qty){
            $totals=0;
            $totalqty += $qty->tqty;
            $totals= $totalqty * $totalitemqty[0]['produkQty'];
            // logger("ini__" .  $totalitemqty[$index]->description . $totalqty . "__" . $totalitemqty[$index]->produkQty);



            }

            // $totals= $totalqty * $totalitemqty[0]['produkQty'];

            // logger("ini__" . $totalqty . "__" .$totalitemqty[0]->produkQty);
            // dd($totals);


        return $totals ?? '';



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

        dd(totalitemqty);

        // logger()->info("ini" . "produk-". $produk_id . "menu_id-" . $getmenuId . "countqty-" . $countMenuId);
        return $totalitemqty;



    }
}
