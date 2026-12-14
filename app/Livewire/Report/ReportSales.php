<?php

namespace App\Livewire\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use App\Models\Payment as DbPayment;
use App\Models\Dbcreated;
use Livewire\Component;
use Livewire\Attributes\Layout;
#[Layout('layouts.app')]


class ReportSales extends Component
{
    public $UsersId='';

    public function mount() {
        $this->UsersId = Auth::id();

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
        // $netSales= DbPayment::on('customer_sqlite')
        $this->createnewConnection();

        $netSales = DB::connection('customer_sqlite')
        ->table('payment')
        ->select
            ('batch_id',
            'total',s
            'discount',
            'created_at')
         ->selectraw
            ('(total-discount) as NetSales')
         ->get();

        // dd($netSales);



        return view('livewire.report.report-sales',compact('netSales'));
    }
}
