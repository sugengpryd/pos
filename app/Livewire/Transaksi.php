<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaksi as Transaksis;
use App\Models\Dbcreated as Dbcreated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
#[Layout('layouts.app')]

class Transaksi extends Component

{
    public $FilterBatchId = '';
    public $FilterMenu = '';
    public $FilterCustomer = '';
    public $FilterStatus = '';
    public $FilterDate = '';
    public $UsersId='';
    public $FilterMonth='';
    // public $Fmonth = '';



    public function mount()
    {
    $this->UsersId = Auth::id();
    $this->createnewConnection();
    }

    public function createnewConnection(){
    // dd($this->UsersId);
        $this->dbconnection = 'customer_sqlite';
        $result = Dbcreated::where('users_id', $this->UsersId)->first();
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
    public function render()
    {
        $this->createnewConnection();
        // $batchId = Transaksis::select('batch_id')->distinct()->get();
        $batchId = Transaksis::on('customer_sqlite')->distinct()->pluck('batch_id');
        // $countBatch_Id =Transaksis::on('customer_sqlite')->distinct()->count('batch_id');

        $menuId = Transaksis::on('customer_sqlite')->distinct()->pluck('menu_id');
        $customerId = Transaksis::on('customer_sqlite')->distinct()->pluck('customer_Id');
        $status = Transaksis::on('customer_sqlite')->distinct()->pluck('flaq');
        // $created_at = Transaksis::distinct()->pluck('created_at');
        $created_at = Transaksis::on('customer_sqlite')
            ->selectRaw('DATE(created_at) as created_date')
            ->distinct()
            ->pluck('created_date');
        // dd($created_at);

        // dd($batchId);

        $transaksi= Transaksis::on('customer_sqlite')
        ->when($this->FilterBatchId, function ($query) {
            $query->where('batch_id','like', "%" . $this->FilterBatchId. "%");

        })
        ->when($this->FilterMenu, function ($query) {
            $query->where('menu_id','like', "%" . $this->FilterMenu. "%");

        })
        ->when($this->FilterCustomer, function ($query) {
            $query->where('customer_Id', "=" , $this->FilterCustomer);

        })
        ->when($this->FilterStatus, function ($query) {
            $query->where('flaq', "=" , $this->FilterStatus);

        })
        ->when($this->FilterMonth, function ($query) {
            [$year, $month] = explode('-', $this->FilterMonth);

            $query->distinct()->whereYear('created_at', $year)
                ->whereMonth('created_at', $month);
        })
        ->when($this->FilterDate, function ($query) {
            // $query->where('created_at', "like" , "%" . $this->FilterDate . "%");
            $query->distinct('created_at')->whereDate('created_at', $this->FilterDate );

        })
        ->get();

        // $countBatch_Id = $transaksi->distinct()->count('batch_id');

        $countBatch_Id = Transaksis::on('customer_sqlite')
            ->when($this->FilterBatchId, function ($q) {
                $q->where('batch_id', 'like', '%' . $this->FilterBatchId . '%');
            })
            ->when($this->FilterMenu, function ($q) {
                $q->where('menu_id', 'like', '%' . $this->FilterMenu . '%');
            })
            ->when($this->FilterCustomer, function ($q) {
                $q->where('customer_Id', $this->FilterCustomer);
            })
            ->when($this->FilterStatus !== null && $this->FilterStatus !== '', function ($q) {
                $q->where('flaq', $this->FilterStatus);
            })
            ->when($this->FilterMonth, function ($q) {
                // $q->whereRaw("strftime('%Y-%m', created_at)");
                 $q->whereRaw(
                    "strftime('%Y-%m', created_at) = ?",
                    [$this->FilterMonth]
                );
            })
            ->when($this->FilterDate, function ($q) {
                $q->whereDate('created_at', $this->FilterDate);
            })
            ->distinct()
            ->count('batch_id');

            // dd($countBatch_Id);
        $total = $transaksi->where('batch_id', '!=','')->sum('total');
        $qty = $transaksi->sum('qty');

        // dd($countBatch_Id);

        $Fmonth = Transaksis::on('customer_sqlite')
            ->selectRaw("strftime('%Y-%m', created_at) as month_year")
            ->distinct()
            ->orderByDesc('month_year')
            ->get();
        // $Fmonth= Transaksis::on('customer_sqlite')
        //     ->select('created_at')->distinct()->get();
            // dd($Fmonth);

        // return view('livewire.transaksi',compact('transaksi','batchId','countBatch_Id','menuId','customerId','total','qty','status','Fmonth','created_at'));
        return view('livewire.transaksi',[
            'transaksi' => $transaksi,
            'batchId' => $batchId,
            'countBatch_Id' => $countBatch_Id,
            'menuId' => $menuId,
            'customerId' => $customerId,
            'total' => $total,
            'qty' => $qty,
            'status' => $status,
            'Fmonth' => $Fmonth,
            'created_at' => $created_at]);
    }

    public function updatedFilterMonth(){
        // dd($this->FilterMonth);

        // $result= Transaksis::whereDate('created_at', "like", "%" . $this->FilterDate)->get();
        // dd($result);

    }
}
