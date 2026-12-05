<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Discount as discount;
use App\Models\Menu;
use App\Models\Menu_item;
use App\Models\Customer;
use App\Models\pengiriman;
use App\Models\CompanyProfile as Compro;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\Dbcreated;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;



class reportController extends Controller
{
    public $UsersId = '';
    public $dbconnection = '';

    public function createnewConnection(){
    $UsersId =Auth::user()->id;
        $this->dbconnection = 'customer_sqlite';
        $result = Dbcreated::where('users_id', $UsersId)->first();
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
    }
    public function show(Request $request){
        return view('livewire.report.dashboard');

    }

    public function printTransaksi(Request $request){
    $this->createnewConnection();
    // $transaksi=json_decode($request->query('data'), true);
    $transaksi = json_decode($request->input('data'), true);
    // dd($request);
    return view('report.reportTransaksi',compact('transaksi'));
    }
}
