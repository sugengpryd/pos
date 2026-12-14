<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;



class Stok extends Model
{
    // protected $connection = 'customer_sqlite';
    protected $table = 'stok';

    protected $fillable = [

        'produk_id',
        'description',
        'stok_in',
        'stok_out',
        'stok',
        'notes',

    ];

    protected $casts = [
        // 'sellingPrice' => 'integer',
        // 'discount' => 'integer',
        // 'flaq' => 'boolean',
    ];
    static function getStokIn($produk_id){
        // $this->dbconnection = 'customer_sqlite';

        $result = Dbcreated::where('users_id', Auth::id())->first();
        // dd($result);
        $path = $result->path;
        $dbname = $result->db_name;
            // Register connection dynamically
        Config::set('database.connections.customer_sqlite', [
        'driver' => 'sqlite',
        'database' => $path,
        'prefix' => '',
        'foreign_key_constraints' => true,
        ]);
        // Connect to the new database
        DB::purge('customer_sqlite');
        DB::connection('customer_sqlite')->getPdo();

        $sumStokin = stok::on('customer_sqlite')->where('produk_id', $produk_id)->sum('stok_in');
        // dd($sumStokin);
        return $sumStokin;

        //    return static::on('customer_sqlite')
            // ->where('produk_id', $produk_id)
            // ->sum('stok_in');
    // return;
    }
    static function get_lastStok($produk_id){
        //  $this->dbconnection = 'customer_sqlite';
        $result = Dbcreated::where('users_id', Auth::id())->first();

        // dd($result);
        $path = $result->path;
        $dbname = $result->db_name;
            // Register connection dynamically
        Config::set('database.connections.customer_sqlite', [
        'driver' => 'sqlite',
        'database' => $path,
        'prefix' => '',
        'foreign_key_constraints' => true,
        ]);
        // Connect to the new database
        DB::purge('customer_sqlite');
        DB::connection('customer_sqlite')->getPdo();

        $lastStok = stok::on('customer_sqlite')->where('produk_id', $produk_id)
          ->latest()
          ->value('stok');
        // dd($lastStok);
        // ->sum('qty');
        return $lastStok;

        // return static::on('customer_sqlite')
            // ->where('produk_id', $produk_id)
            // ->latest()
            // ->value('stok');
        // return;

    }
}

