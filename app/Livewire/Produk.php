<?php

namespace App\Livewire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use App\Models\Produk as produks;
use App\Models\Dbcreated as Dbcreated;
use App\Models\Uom as Uoms;
use App\Models\Stok as DbStok;
use App\Models\Transaksi as DbTransaksi;
use App\Models\Menu_item as DbMenuItem;
use App\Imports\ProductsImport;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\Attributes\Layout;
#[Layout('layouts.app')]



class Produk extends Component
{

    // public $produk = [];
    public $filterSearch = '';
    public $filterUom = '';
    public $filterPricing = '';
    public $filterFlaq = '1';
    public $showModal ='';
    public $closeShowModal= '';
    public $showDeleteModal ='';
    public $produkId = '';
    public $deleteProduk = '';
    public $produk_uom ='';
    public $harga ='';
    public $description='';
    public $produk_description='';
    public $produk_harga = '';
    public $produk_visibility = '';
    public $flaq='';
    public $UsersId='';
    public $modalImport=false;
    public $file;
    public $message ='';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $showStokModal = false;
    public $editMode =true;
    public $stok_in=[];
    public $stok_out=[];
    public $notes=[];
    public $stok = [];
    public $stokDescription = [];
    public $stokproduk = [];
    public $produkListing =[];
    public $openFormHistory =false;
    public $stokHistory= [];
    public $qtyMenuItem= '';
    public $selectedProdukId= '';
    public $stokOuts = '';
    public $addStok=[];
    public $btnAddStok=[];
    // public $stokProduks=[];
    public $stokHistoris=[];
    public $dbconnection='';
    public $created_at =[];
    public $updated_at= [];

    use WithFileUploads;

    function openModalStok(){
         $this->createnewConnection();
        //  $this->recalculate();
        // dd("open");
        $this->showStokModal=true;


    }

    function exitHistoris(){

    //       dd([
    //     'default_connection' => DB::getDefaultConnection(),
    //     'customer_database' => DB::connection('customer_sqlite')->getDatabaseName(),
    //     'stok_exists' => Schema::connection('customer_sqlite')
    //         ->hasTable('stok'),
    // ]);

    $this->openFormHistory=false;
        $this->showStokModal=true;


    }

    function updatedStokIn($value,$key){
        // dd($value,$key);
        $this->createnewConnection();

         //foreach ($this->stok_in as $produkId => $stok_in) {
         $sumStok_in = DbStok::on('customer_sqlite')->where('produk_id', $key)->sum('stok_in');
        //  dd($this->stok_out[$key]);
            $stokOut= (int) ($this->stok_out[$key] ?? 0);
            // dd($stokOut);

            $this->stok[$key] = ((integer)$sumStok_in +(integer)$value) - (integer)$stokOut;
        // dd($this->stok);
        // $this->render(); just remark
        //  }

    }
    function updatedStokOut($value){
    // dd($value);
    }
    function addStoks($produk_id){
        // dd(['Add Stok',$this->addStok[$produk_id] ?? null ] );

            $this->addStok[$produk_id] = true;
            $this->stok_in[$produk_id] = '';
            $this->dispatch('focus-stok', produkId: $produk_id);
            return;
    }

    function updatedStokIn14($value){
        // dd($value);
    }
    function saveStok($produkId){


        // dd(['Save Stok',$this->addStok]);

        if($this->addStok[$produkId] ?? true){

        // dd($this->addStok[$produkId]);


        $exist = $this->stok_in[$produkId] ?? '';



        if (trim((string) $exist) === '') {

        $this->dispatch(
                'notify',
                type: 'warning',
                message: 'Jumlah stok Masuk tidak boleh kosong!'
            );

            $this->dispatch('focus-stok', produkId: $produkId);

            return;
        }
        // dd("save");
        $this->createnewConnection();

        //  foreach ($this->stok_in as $produkId => $stokMasuk) {
        // dd([$produkId,$this->stok_in[$produkId] ]);

        $stokMasuk = $this->stok_in[$produkId] ?? 0;
        $stokKeluar = $this->stok_out[$produkId] ?? 0;
        $stokDescription = $this->stokDescription[$produkId] ?? '';
        $notes = $this->notes[$produkId] ?? '';
        $stok = $this->stok[$produkId] ?? '';

        // dd([$produkId,$stokMasuk]);

            //  dd([
            // 'produk_id' => $produkId,
            // 'description' => $stokDescription,
            // 'stok_in' => $stokMasuk,
            // 'stok_out' => $stokKeluar,
            // 'stok'=>$stok,
            // 'created_at'=> now(),
            // 'updated_at'=> now(),
            // ]);
        $Setdate =now();

        $SaveStok = DbStok::on('customer_sqlite')->create([
            'produk_id' => $produkId,
            'description' => $stokDescription,
            'stok_in' => $stokMasuk,
            'stok_out' => $stokKeluar,
            'stok'=>$stok,
            'notes'=>$notes,
            'created_at'=> $Setdate,
            'updated_at'=> $Setdate,

        ]);

        // }
            if($SaveStok){

                $this->showStokModal=true;
                $this->addStok[$produkId] = false;
                $this->created_at[$produkId] = $Setdate;
                $this->updated_at[$produkId] = $Setdate;

                $this->dispatch('notify',
                    message: "Saved Successfully",
                    type:'success',
                );

            }



        }
    }

    function HistoryStok($produkId){
        $this->selectedProdukId = $produkId;
        $this->dbconnection = 'customer_sqlite';
        $result = Dbcreated::where('users_id', $this->UsersId)->first();
        $path = $result->path;
        $dbname = $result->db_name;
        Config::set('database.connections.customer_sqlite', [
        'driver' => 'sqlite',
        'database' => $path,
        'prefix' => '',
        'foreign_key_constraints' => true,
        ]);
        // Connect to the new database
        DB::purge('customer_sqlite');
        DB::connection('customer_sqlite')->getPdo();

        // $pd= DbStok::on('customer_sqlite')->where('produk_id',$produkId)->get();
        // $this->stokHistoris = $pd;
        // $this->stokOuts = Dbstok::on('customer_sqlite')->where('produk_id',$produkId)->latest()->value('stok_out');
        // $this->showStokModal=false;
        // $this->openFormHistory =true;

        // Get history as plain arrays, not Eloquent models
    $this->stokHistoris = DB::connection('customer_sqlite')
        ->table('stok')
        ->where('produk_id', $produkId)
        ->orderByDesc('created_at')
        ->get()
        ->map(fn ($row) => (array) $row)
        ->all();

    // dd($this->stokHistoris);

    $this->stokOuts = DB::connection('customer_sqlite')
        ->table('stok')
        ->where('produk_id', $produkId)
        ->latest()
        ->value('stok_out');

    $this->showStokModal = false;
    $this->openFormHistory = true;



    }

    function closeStokModal(){
        $this->showStokModal=false;

    }


    public function sortByField($field)    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openModalImport(){
    // dd("ModalImport");
    $this->modalImport=true;


    }
    public function closeModalImport(){
    $this->modalImport=false;


    }
    public function importProduk(){

    // dd("import excel");

        $this->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            DB::transaction(function () {
                Excel::import(
                    new ProductsImport(),
                    $this->file->getRealPath()
                );
            });

            $this->message = 'Excel data imported successfully!';

            $this->reset('file');
            $this->dispatch('notify',
                message: $this->message,
                type:'success',
            );

        } catch (\Throwable $e) {
            report($e);

            $this->message = 'Import failed. Please check the Excel columns and database.';
            $this->dispatch('notify',
                message: $this->message,
                type:'error',
            );
        }
    }

public function boot()
    {
    $this->UsersId = Auth::id();

    $this->createnewConnection();

    // $this->recalculate();


    DB::listen(function ($query) {
    logger()->debug('SQL CONNECTION', [
        'sql' => $query->sql,
        'connection' => $query->connectionName,
            ]);
        });
    }


public function mount()
    {
    $this->UsersId = Auth::id();
    // dd($this->UsersId);
    $editMode = true;
    $this->createnewConnection();


        $this->recalculate();




    }
public function recalculate(){
    $this->createnewConnection();

    $this->produkListing = produks::on('customer_sqlite')->where('flaq',1)->get();
    // dd($this->produkListing);

    foreach ($this->produkListing as $produk) {
        // dd($produk->id);
    $this->stokDescription[$produk->id] = $produk->description;


    $this->qtyMenuItem = DbMenuItem::on('customer_sqlite')->where('produk_id',$produk->id)->sum('qty');


    // logger()->info($produk->id . "->" . $this->qtyMenuItem);

        $this->stok_out[$produk->id] =
            DbTransaksi::sumQtyOrder($produk->id);


            // DbTransaksi::sumQtyOrder($produk->id) * (integer)$this->qtyMenuItem;
        // console.log([$qtyMenuItem, $this->stok_out[$produk->id],$qtyMenuItem]);
        // $this->dispatch([$qtyMenuItem, $this->stok_out[$produk->id],$qtyMenuItem], data: $this->stokHistory);


       $sumStok_in=  DbStok::on('customer_sqlite')->where('produk_id', $produk->id)->sum('stok_in');


       $Totalstok = DbStok::on('customer_sqlite')->where('produk_id', $produk->id)
        ->latest('created_at')
        ->first();

       $getUpdated = DbStok::on('customer_sqlite')->where('produk_id', $produk->id)->latest('updated_at')->first();
       $getCreated = DbStok::on('customer_sqlite')->where('produk_id', $produk->id)->latest('created_at')->first();

    //    dd([$getUpdated,$getcreated]);

        // dd($Totalstok);
        $this->stok_in[$produk->id] = $Totalstok->stok_in ?? '0';

        $this->stok[$produk->id] = (integer)$sumStok_in - (integer)$this->stok_out[$produk->id];
        // $this->stok[$produk->id] = $sumStok_in - $this->stok_out[$produk->id];

        $this->created_at[$produk->id]=$getCreated->created_at ?? '' ;

        $this->updated_at[$produk->id]=$getUpdated->updated_at ?? '';

        // $getdate= DbStok::on('customer_sqlite')->where('produk_id','13')->latest('created_at')->value('created_at');


        }


    //  dd($getdate);

        // dd( $this->stokproduk);

    // foreach ($this->stokProduks as $produk) {
    //     dd($produk);
    // $this->stok_out[$produk->produk_id] =  DbTransaksi::sumQtyOrder($produk->produk_id);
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

        $produk = produks::on('customer_sqlite')
        ->when($this->filterSearch, function ($query) {
        $query->where('description', "like", "%" . $this->filterSearch. "%");
    })
        ->when($this->filterUom, function ($query){
        $query->where('uom', $this->filterUom);
    })
        ->when($this->filterPricing, function ($query){
        $query->where('harga', $this->filterPricing);
    })
        ->when($this->filterFlaq != '', function ($query){
        $query->where('flaq', $this->filterFlaq);
    })
        ->orderBy($this->sortBy, $this->sortDirection)
        ->get();

        $this->js("console.log(" .$produk .")");
        // $this->js("console.log(" . json_encode($data) . ")");
        $uom = produks::on('customer_sqlite')->select('uom')->distinct()->get();
        $pricing = produks::on('customer_sqlite')->select('harga')->distinct()->get();
        $master_uom = Uoms::on('customer_sqlite')->get();

        // $stokProduks = DB::connection('customer_sqlite')
        //     ->table('produk')
        //     ->leftjoin('stok', 'produk.id', '=', 'stok.produk_id')
        //     ->where('produk.flaq', '1')
        //     ->select(
        //         'produk.id as produk_id',
        //         'produk.description as produk_description',
        //         'produk.uom',
        //         'produk.harga',
        //         'produk.flaq',
        //         'stok.description as stok_description',
        //         'stok.stok_in',
        //         'stok.stok_out',
        //         'stok.stok',
        //         'stok.notes',
        //         'stok.created_at',
        //         'stok.updated_at'
        //     )
        //     ->distinct('produk.id')
        //     ->latest('stok.created_at')
        //     ->get();
        //     $this->stokproduk = $stokProduks;
    $latestStok = DB::connection('customer_sqlite')
    ->table('stok')
    ->select(
        'produk_id','created_at','updated_at',
        DB::raw('MAX(id) as latest_id')
    )
    ->groupBy('produk_id');

    // dd($latestStok);
        // $this->createnewConnection();

$stokProduks = DB::connection('customer_sqlite')
    ->table('produk')
    ->leftJoinSub($latestStok, 'latest_stok', function ($join) {
        $join->on('produk.id','latest_stok.produk_id');
    })
    ->leftJoin('stok', function ($join) {
        $join->on('produk.id', 'stok.produk_id')
             ->on('stok.created_at', 'latest_stok.latest_id');
    })
    ->where('produk.flaq', '1')
    ->select(
        'produk.id as produk_id',
        'produk.description as produk_description',
        'produk.uom',
        'produk.harga',
        'produk.flaq',
        'stok.description as stok_description',
        'stok.stok_in',
        'stok.stok_out',
        'stok.stok',
        'stok.notes',
        'stok.created_at',
        'stok.updated_at'
    )
    ->orderBy('produk.description')
    ->orderBy('stok.stok_out','Desc')
    ->get();


    // $stokHistoris = DbStok::on('customer_sqlite')
    //     ->select([
    //         'produk_id',
    //         'description',
    //         'stok_in',
    //         'stok_out',
    //         'stok',
    //         'notes',
    //         'created_at',
    //         'updated_at',
    //     ])

    //     ->orderByRaw('CAST(produk_id AS INTEGER) ASC')
    //     ->orderBy('created_at', 'asc')
    //     ->get();




    //  $this->stokHistory = $stokHistory;
    // dd($stokProduks);
    // dd($latestStok);

        // dd($produk,$pricing,$master_uom,$stokProduks,$this->stokHistory);
        // dd($stokHistoris);


        return view('livewire.produk' ,(
            ['produk'=> $produk,
             'uom'=>$uom,
             'pricing'=> $pricing,
             'master_uom'=> $master_uom,
             'stokProduks' => $stokProduks,
            //  'stokHistoris' => $stokHistoris,

             ]));
            //  'stokHistoris' => $stokHistoris,
    }

    public function updatedFilterUom($value){
        // dd($value);
        $this->filterUom = $value;
    }
     public function updatedFilterFlaq($value){
        // dd($value);
        $this->filterFlaq = $value;
    }

    public function openModal(){
        $this->produkId='';
        $this->resetform();
        $this->showModal = true;

    }
    public function resetform(){
        $this->produk_description = '';
        $this->produk_uom = '';
        $this->produk_harga= '';
        $this->produk_visibility= '';


    }
    public function closeOpenModal(){
        // dd("close Modal");
        $this->showModal = false;
    }
    public function editProduk($value){
        // dd($value);
        $this->createnewConnection();
        $this->produkId = $value;

        $results= produks::on('customer_sqlite')->findOrFail($value);
        $this->produk_description = $results->description;
        $this->produk_uom = $results->uom;
        $this->produk_harga = number_format($results->harga,
        0,
        ',',
        '.'
        );



        if ($results->flaq != 'true'){
            $flaq = '0';
        }else{
            $flaq = '1';
        }
        // dd($flaq);
        $this->produk_visibility = $flaq;
        $this->showModal= 'true';



    }
    public function save(){
        $this->createnewConnection();
        // dd($this->produkId);
        // $simpan = Product::create([
        //     'description' => $this->produk_description,
        //     'uom' => $this->produk_uom,
        //     'selling_price' => $this->produk_harga,
        //     'flaq' => $this->produk_visibility,
        // ]);
        $harga = (int) str_replace('.', '', $this->produk_harga);

        if ($this->produkId) {

            $produk = produks::on('customer_sqlite')->findOrFail($this->produkId);

        // UPDATE
           $update = $produk->update([
            'description'   => $this->produk_description,
            'uom'           => $this->produk_uom,
            'harga' => $harga,
            'flaq'           => $this->produk_visibility,
            ]);

        } else {
            // dd($harga);
        // CREATE
           $create = produks::on('customer_sqlite')->create([
            'description'   => $this->produk_description,
            'uom'           => $this->produk_uom,
            'harga' => $harga,
            'flaq'           => $this->produk_visibility,
        ]);
        }

    $this->showModal = false;
    }
}



