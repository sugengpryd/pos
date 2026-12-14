<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Menu as Menu;
use App\Models\Dbcreated as Dbcreated;
use App\Models\Menu_item as Menu_item;
use App\Models\Produk as Produk;
use App\Models\Payment as Payment;
use App\Models\Discount as dbDiscount;
use App\Models\kategori as Kategori ;
use App\Models\PPn as Ppn;
use App\Models\Customer as DBCustomer;
use App\Models\Transaksi as dbTransaksi;
use App\Models\batchSequences as dbbatch;
use App\Models\pengiriman as dbpengiriman;
use App\Models\voidtransaksi as dbvoidtransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

use Livewire\Attributes\Layout;
#[Layout('layouts.app')]


class Pos extends Component

{
    public $btnMenu =[];
    public $menuId =[] ;
    public $btnItem = [];
    public $btnKategori =[];
    public $menus=[];
    public $menusitems=[];
    public $menuitemstransaksi=[];
    public $menustransaksi=[];
    public $items = [];
    public $total = 0;
    public $totals =0;
    public $totalSementara = 0;
    public $ppn = 0;
    public $diskon = 0;
    public $totalTagihan= 0;

    public $showModal ='';
    public $customerMode = '';
    // public $pilihCustomer = '';
    public $customers = '';
    public $customerid='';
    public $selectedcustomer='';
    public $selectCustomer='';
    public $alamat='';
    public $kota='';
    public $telepon1='';
    public $telepon2='';
    public $transaksiBatchId='';
    public $batchId='';
    public $formBayar='';
    public $nominalPembayaran='';
    public $nominalKembalian='';
    public $tipePembayaran='';
    public $flaqTransaksi='';
    public $createBatch=false;
    public $openDelivery='';
    public $penerima='';
    public $namapenerima='';
    public $pengirim='';
    public $biayaKirim='0';
    public $biayakirim='0';
    public $namaPenerima='';
    public $alamatPenerima='';
    public $kotaPenerima='';
    public $teleponPenerima='';
    public $namaPengirim='';
    public $alamatPengirim='';
    public $itemQty=0;
    public $showmodalDiscount=false;
    public $discountMode =true;
    // public $discountAmount='0';
    public $discounttype='';
    public $batchidDiscount='0';
    public $customerDiscount='0';
    public $totaltagihanDiscount='0';
    public $discountPersen='0';
    public $discountNominal='0';
    public $divNominal=false;
    public $divPersen=false;
    public $discountAmount='0';
    public $totalDiscount='0';
    public $showmodalVoid=false;
    public $voidMode = false;
    public $voidBatchId = [];
    // public $createdAt = [];
    public $selectedBatchId = '';
    public $openTransaksi=false;
    public $UsersId='';
    public $bayarMode =false;
    public $tglTransaksi='';
    public $tgl=[];

    public function setTanggal(){
    // $this->createnewConnection();
        // dd($this->tglTransaksi);
        // $tanggal =$this->tglTransaksi;


        // $batchId = dbTransaksi::on('customer_sqlite')
        // ->whereDate('created_at', $this->tglTransaksi)
        // ->select('batch_id')
        // ->distinct()
        // ->get();

        // $this->voidBatchId = $batchId;



    }
    public function updatedTglTransaksi($value)
    {
        $this->createnewConnection();

        // dd($value);
        // $this->tglTransaksi = $value;

        $batchId = dbTransaksi::on('customer_sqlite')
        ->whereDate('created_at', $this->tglTransaksi)
        ->select('batch_id')
        ->distinct()
        ->get();

        $this->voidBatchId = $batchId;

    }


    // public $Resultcustomers= [];
    public function minqty($menu_id){
        // dd($this->menustransaksi);

        foreach ($this->menustransaksi as $index => $menu) {
        if ($menu['menu_id'] == $menu_id) {
            if ($this->menustransaksi[$index]['item_qty'] > 1) {
                $this->menustransaksi[$index]['item_qty']--;
                $this->totals = $this->menustransaksi[$index]['item_qty'] * $this->menustransaksi[$index]['sellingPrice'];
                $this->menustransaksi[$index]['total']=$this->totals;
                $this->itemQty -= 1;
                $biayaKirim = (integer) preg_replace('/\D/','',$this->biayaKirim);

            $this->dispatch('notify', message: 'Remove Item',type:'success');



            }else{


            // if ($this->menustransaksi[$index]['item_qty'] = 1) {
                // session()->flash('warning', 'quantity 0 ');
                $this->dispatch('notify',message: 'Minimun quantity 1',type:'warning');


            }
            $this->calculateTotal();

            break;
           }
        }

    }

    public function addqty($menu_id){
    // dd($this->menustransaksi);
    foreach ($this->menustransaksi as $index => $menu) {
        if ($menu['menu_id'] == $menu_id) {
            $this->menustransaksi[$index]['item_qty']++;

            $this->totals = $this->menustransaksi[$index]['item_qty'] * $this->menustransaksi[$index]['sellingPrice'];
            $this->menustransaksi[$index]['total']=$this->totals;
            // $this->totalSementara += $this->menustransaksi[$index]['total'];

            // $this->total = $this->totalSementara;
            // $this->total = number_format($this->totalSementara,0,'.'.'.');
            $this->itemQty += 1;
            $biayaKirim = (integer) preg_replace('/\D/','',$this->biayaKirim);
            // dd($biayaKirim);
            // $this->totalTagihan = number_format(($this->totalSementara +  $this->ppn + $biayaKirim) - $this->diskon,0,'.'.'.');
            // calculateTotal;
            $this->calculateTotal();
            break;

            }
        }
        $this->dispatch('notify', message: 'Item added',type:'success');
    }
    public function mount()
    {
    $this->UsersId = Auth::id();
    $this->company_id = Auth::user()->company_id;
    $this->createnewConnection();
    $this->namapenerima ='default';
    // $this->nominalPembayaran = $this->totalTagihan;
    }

    public function createnewConnection(){
    // dd($this->UsersId);
        $this->dbconnection = 'customer_sqlite';
        $result = Dbcreated::where('users_id', $this->UsersId)
        // ->where('company_id',$this->company_id)
        ->first();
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

    public function openformVoid(){
        $this->createnewConnection();
        $this->selectedBatchId='';
        $this->totalSementara=0;
        $this->diskon= 0;
        $this->biayakirim = 0;
        $today = now();
        // dd($today)->format('Y-m-d');

        // $created = dbTransaksi::on('customer_sqlite')
        // ->selectRaw('DATE(created_at) as tanggal')
        // ->where('flaq', 'paid')
        // ->distinct()
        // ->orderBy('tanggal', 'desc')
        // ->get();


        $batchId = dbTransaksi::on('customer_sqlite')->select('batch_id')->where('flaq', 'paid')
        ->whereDate('created_at',$today)->distinct()->orderBy('batch_id','desc')->get();
        // dd($batchId);

        // $this->created = $created;
        $this->voidBatchId = $batchId;
        $this->voidMode=true;
        $this->openTransaksi=false;
        $this->showmodalVoid = true;

    }
    public function closeformVoid(){
        $this->voidMode=false;
        $this->showmodalVoid = false;
    }
    public function select_voidBatchId(){
        $this->createnewConnection();
        // dd($this->selectedBatchId);
        // $data = dbTransaksi::where('batch_id',$this->selectedBatchId)->get();
        // dd($data);
            $batchId = trim($this->selectedBatchId);
            // dd($batchId);

            $cekTransaksi = dbTransaksi::on('customer_sqlite')->rightJoin(
                'menu',
                'transaksi.menu_Id',
                '=',
                'menu.menu_id'
            )
            ->where('transaksi.flaq', 'paid')
            // ->where('transaksi.batch_id','like', '%' . $this->selectedBatchId . '%')
             ->where('transaksi.batch_id', $batchId)
             ->where('menu.flaq','1')
            ->select(
                'transaksi.*',
                'menu.menu_id',
                'menu.description',
                'menu.kategori',
                'menu.item_qty',
                'menu.uom',
                'menu.sellingPrice',
                'menu.image',

            )
            ->distinct()->get();
            // dd($this->menustransaksi);
            // dd($cekTransaksi);
            // dd($this->selectedBatchId);

            // $this->menustransaksi[]=$cekTransaksi;
            $sumQty= $cekTransaksi->sum('qty') ?? '0';
            // dd($sumQty);


            if($cekTransaksi->isEmpty()){
                // dd("create BatchId");
                // $this->createbatchId();


            }else{
                $this->createBatch =false;
                        $this->menustransaksi = $cekTransaksi->map(function ($item) {
                            return [
                                'menu_id'      => $item->menu_id,
                                'description'  => $item->description,
                                'kategori'     => $item->kategori,
                                'item_qty'     => $item->qty,
                                'uom'          => $item->uom,
                                'sellingPrice' => $item->sellingPrice,
                                'total'        => $item->total,
                            ];
                        })->toArray();

                        foreach ($this->menustransaksi as $index =>$menustransaksis){
                // $existingIndex = collect($this->menustransaksi);

                // dd($this->menustransaksi[$index]['item_qty']);

                //  Recalculate total price
                    $this->transaksiBatchId = $cekTransaksi[0]['batch_id'];
                    $this->flaqTransaksi = $cekTransaksi[0]['flaq'];
                    // dd($this->flaqTransaksi);
                    $this->totalSementara += $this->menustransaksi[$index]['item_qty'] * $this->menustransaksi[$index]['sellingPrice'];

                }
                $this->findCustomer($cekTransaksi[0]['customer_Id']);
                $this->findpenerima();
                $this->cekDiskon();
                $this->cekbiayaKirim();
                $this->total = number_format($this->totalSementara,0,'.','.');
                $total = (float)  preg_replace('/\D/','', $this->totalSementara);
                $ppn=(float)  preg_replace('/\D/','', $this->ppn);
                $diskon = (float) preg_replace('/\D/','', $this->diskon);
                $delivery = (float) preg_replace('/\D/','', $this->biayaKirim);

                // dd([
                    // $total,$diskon,$ppn,$delivery
                // ]);
                $this->totalTagihan =  number_format(($total - $diskon)+$ppn+$delivery,0,".",".");
                // $this->totalTagihan = number_format(($this->totalSementara + (float) $this->biayaKirim + $this->ppn) - $this->diskon,0,'.','.');
                $this->itemQty= $sumQty;
                $this->dispatch('notify', message: 'Opening Paid Trasaction',type:'success');
            }


        $this->showmodalVoid = false;



    }
    public function voidItem($index,$menuId,$batchId){
        $this->createnewConnection();
        // dd($this->menustransaksi[$index]['total']);
        $batchId= trim($batchId);

        // $void = dbTransaksi::where('batch_id', $batchId)->where('menu_id',$menuId)->update([
        $void = dbTransaksi::on('customer_sqlite')->where('batch_id',$batchId)->update([
            'flaq' => "basket",
        ]);
        $this->flaqTransaksi ="basket";
        $this->itemQty = $this->itemQty - $this->menustransaksi[$index]['item_qty'];

        unset($this->menustransaksi[$index]);

        $addvoidtransaksi= dbvoidtransaksi::on('customer_sqlite')->create([
            'batch_Id'=> $batchId,
            // 'menu_id'=>
            // 'qty'=>
            'total'=>preg_replace('/\D/','',$this->totalTagihan),
            'flaq'=>"1"


        ]);

            // $deleteVoid =dbTransaksi::where('batch_id', $batchId)->where('menu_id',$menuId)->delete();
            $deletePayment = Payment::on('customer_sqlite')->where('batch_id', $batchId)->delete();

            // $itemQty = dbTransaksi::where('batch_id', $batchId)->sum('qty');
            // $this->itemQty = $itemQty;

            // $totalVoid = $this->menustransaksi[$index]['total'];
            // $total = (float)preg_replace('/\D/','',$this->total) - $totalVoid;
            // $this->total = $total;

            // $totaldiskon =
            // $totalTagihan = (float)preg_replace('/\D/','',$this->totalTagihan);

            // $this->totalTagihan = $total +
            // dd($itemQty);





                $this->dispatch('notify', message: 'Item Void',type:'success');

    }

    public function KotaPenerima(){

    }
    public function simpanbiayakirim(){
        $this->createnewConnection();
    //   $findPenerima = dbpengiriman::where('batch_id', $this->transaksiBatchId)->first();

            $update= dbpengiriman::on('customer_sqlite')->where('batch_id', $this->transaksiBatchId)->update([
                 'BiayaKirim' => (float) preg_replace('/\D/','',$this->biayaKirim),
            ]);

    }
    public function cekbiayaKirim(){
        $this->createnewConnection();

      $findbiayaKirim = dbpengiriman::on('customer_sqlite')->select('BiayaKirim')->where('batch_id', $this->transaksiBatchId)->first();
    //   dd($findbiayaKirim);

      $this->biayaKirim = $findbiayaKirim?->BiayaKirim ?? 0;
    //   $this->biayakirim= $findbiayaKirim?->BiayaKirim ?? 0;

    }
    public function findCustomer($customerId){
        // dd($customerId);
        $this->createnewConnection();
        $getCustomer= DBCustomer::on('customer_sqlite')->where('id',$customerId)->first();
        // dd($getCustomer);
        $this->customerid = $customerId;
        $this->selectCustomer = $getCustomer->nama;
        $this->alamat= $getCustomer->Alamat;
        $this->kota=$getCustomer->kota;
        $this->telepon1=$getCustomer->telepon1;
        $this->telepon2=$getCustomer->telepon2;


    }


    public function findpenerima(){
        $this->createnewConnection();
      $findPenerima = dbpengiriman::on('customer_sqlite')->where('batch_id', $this->transaksiBatchId)->first();
    //   dd($this->transaksiBatchId);
      if($findPenerima){
        // dump($findPenerima);
      $this->namaPenerima =  $findPenerima->toName;
      $this->alamatPenerima = $findPenerima->toAlamat;
      $this->kotaPenerima = $findPenerima->toKota;
      $this->teleponPenerima = $findPenerima->toNumber;
      $this->biayaKirim = number_format((float) $findPenerima->BiayaKirim,0,'.','.');
      }else{
        // dd($this->transaksiBatchId);
      $this->namaPenerima =  '';
      $this->alamatPenerima = '';
      $this->kotaPenerima = '';
      $this->teleponPenerima = '';
      $this->biayaKirim = '0';
      };

    }
    public function simpanPenerima(){
        $this->createnewConnection();
        $findBatchid = dbpengiriman::on('customer_sqlite')->where('batch_id', $this->transaksiBatchId)->get();

    if ($findBatchid->isNotEmpty()) {
    $update = dbpengiriman::where(
        'batch_id',
        $this->transaksiBatchId
        )->update([
            'fromName'=>$this->selectCustomer,
            'fromAlamat'=>$this->alamat,
            'toName'=>$this->namaPenerima,
            'toAlamat'=>$this->alamatPenerima,
            'toKota'=>$this->kotaPenerima,
            'toNumber'=>$this->teleponPenerima,
            'BiayaKirim'=> preg_replace('/\D/','',$this->biayaKirim),





        // if($findBatchid->isNotEmpty()){
        //     //$delete= $findBatchid->delete();
        //     $update= $findBatchid->update([
        //     'toName'=>$this->namaPenerima,
        //     'toAlamat'=>$this->alamatPenerima,
        //     'toNumber'=>$this->teleponPenerima,

            ]);
            }else{
        $this->createnewConnection();

        $createPengiriman = dbpengiriman::on('customer_sqlite')->create([
            'batch_Id'=>$this->transaksiBatchId,
            'fromName'=>$this->selectCustomer,
            'fromAlamat'=>$this->alamat,
            'toName'=>$this->namaPenerima,
            'toAlamat'=>$this->alamatPenerima,
            'toKota'=>$this->kotaPenerima,
            'toNumber'=>$this->teleponPenerima,
            'BiayaKirim'=> preg_replace('/\D/','',$this->biayaKirim),
            'flaq'=>'1',


        ]);
            }
    //  $this->selectCustomer = $this->namaPenerima ;
    //  $this->alamat = $this->alamatPenerima ;
    //  $this->kota  = $this->namaPengirim
    //  $this->telepon1  = $this->namaPengirim
    //  $this->telepon2  = $this->namaPengirim
    }
    public function simpanPengirim(){
        dd("pengirim");
    }
    public function biayakirim(){
        // dd([
        //     $this->totalSementara,
        //      $this->ppn,
        //      $this->diskon,
        // ]);
        $totalTagihan= '0';
        // dd([$this->totalTagihan,$this->biayakirim,$this->biayaKirim]);
        $totalTagihan = number_format(($this->totalSementara + $this->ppn) - (integer) preg_replace('/\D/','',$this->diskon));

        $formattotalTagihan= (float) preg_replace('/\D/','',$this->biayaKirim) + (integer) preg_replace('/\D/','',$totalTagihan);
        $this->totalTagihan = number_format($formattotalTagihan,0,".",".");
    }
    public function Penerima(){
        $param =$this->penerima;
        // dd($param);
        if($param == "default"){

            $this->namaPenerima = $this->selectCustomer;
            $this->alamatPenerima = $this->alamat;
            $this->KotaPenerima = $this->kota;
            $this->teleponPenerima = $this->telepon1;


        }else{
            $this->namaPenerima = '';
            $this->alamatPenerima = '';
            $this->KotaPenerima = '';
            $this->teleponPenerima = '';

        }

    }

    public function Pengirim(){
        $this->pengirim=true;


    }
    public function closeopenDelivery(){
        $this->biayakirim();
        $this->openDelivery=false;
    }

    public function render()
    {
        $this->createnewConnection();
        $kategori = Kategori::on('customer_sqlite')->where('flaq','1')->orderBy('description')->get();
        $menu = Menu::on('customer_sqlite')->where('flaq', '1')->orderBy('kategori')->get();
        $Resultcustomers = DBCustomer::on('customer_sqlite')->where('flaq','1')->orderBy('nama')->get();
        // dd($Resultcustomers);
        // $cektransaksi = dbTransaksi::where('customer_Id',this)
        $cekTransaksi = dbTransaksi::on('customer_sqlite')->rightJoin(
                'customer',
                'transaksi.customer_Id',
                '=',
                'customer.id'
            )
            // ->where('flaq','!=', 'paid')
            ->select(
                'transaksi.*',
                'customer.id as customerID',
                'customer.nama as customer_nama',
                'customer.Alamat',
                'customer.telepon1',
                'customer.telepon2'
            )
            ->distinct()->get();

            //  $result = dbTransaksi::on('customer_sqlite')
            //     ->selectRaw('DATE(created_at) as tanggal')
            //     ->where('flaq', 'paid')
            //     ->distinct()
            //     ->orderBy('tanggal', 'desc')
            //     ->get();
            $resultDate = dbTransaksi::on('customer_sqlite')
                ->selectRaw('DATE(created_at) as tanggal')
                ->where('flaq', 'paid')
                ->distinct()
                ->orderBy('tanggal', 'desc')
                ->get();

            // dd($resultDate);

            return view('livewire.pos', [
                'menu' => $menu,
                'kategori' => $kategori,
                'Resultcustomers' => $Resultcustomers,
                'cekTransaksi' => $cekTransaksi,
                'createdAt' => $resultDate,
            ]);

            // dd($created[0]['tanggal']);
            // dd($createdAt->toArray());



        // dd($menu);
        // return view('livewire.pos', compact('menu','kategori', 'Resultcustomers','cekTransaksi','createdAt'));
        // return view('livewire.pos', ['menu'=>$menu,'kategori'=>$kategori, 'Resultcustomers' =>$Resultcustomers,'cekTransaksi' =>$cekTransaksi,'createdAt'=>$result]);

    }

    public function getMenu($value){
        $this->createnewConnection();
        // dd($value);
         $this->menus=[];
        // $menu = Menu::where('kategori', trim($value))->get();
        $menu = Menu::on('customer_sqlite')->where('kategori', 'like', '%' . trim($value) . '%')
                    // ->orderBy('id')
                    ->orderBy('description')
                    ->where('flaq','1',)->get();
//     dd(
//     Menu::where('kategori', 'like', '%Air%')
//         ->select('id', 'kategori')
//         ->get()
// );
        // dd($menu);
    //     dd([
    //    'menu' =>$menu,
    // 'value' => $value,
    // 'length' => strlen($value),
    // 'hex' => bin2hex($value),
// ]);
        foreach ($menu as $index => $menus) {
            # code...
            $this->menus[]=[
                'menu_id'=>$menus->menu_id,
                'description'=>$menus->description,
                'kategori'=>$menus->kategori,
                'item_qty'=>$menus->item_qty,
                'uom'=>$menus->uom,
                'sellingPrice'=> $menus->sellingPrice,
                'image'=> $menus->image,
            ];
        }
    }
    public function getItem($value){
        $this->createnewConnection();
        $menuItem = Menu_item::on('customer_sqlite')->where('menu_id',$value)->get();
        // dd($menuItem);
        foreach ($menuItem as $index => $menuItems) {
            # code...
            $this->items[]=[
                'produk_id'=> $menuItems->produk_id,
                'description'=> $menuItems->description,
                'qty'=> $menuItems->qty,
                'uom'=> $menuItems->uom,

            ];
        }
    }
    public function btnadd($id,$desc){
        $this->createnewConnection();
        // dd([$id,$desc]);
        //  $this->menus=[];
        // $this->menustransaksi = $this->menustransaksi;
        $batchId = $this->transaksiBatchId;
        $cekTransaksi = payment::on('customer_sqlite')->where('batch_id',$batchId)->where('flaq','1')->first();
            if($cekTransaksi){
                $this->dispatch('notify', message: 'Cannot Add Item to Paid Transaction',type:'error');

            return;

            }
        $menustransaksi = Menu::on('customer_sqlite')->where('menu_id', $id)
                                                     ->where('flaq','1')->get();

        // dd([$menustransaksi,$this->menustransaksi]);


        // $menus = Menu::leftJoin('menu_items', 'menu.menu_id', '=', 'menu_items.menu_id')
        //     ->select(
        //         'menu.id',
        //         'menu.description',
        //         'menu.item_qty',
        //         'menu.uom',
        //         'menu.sellingPrice',
        //         'menu.flaq',
        //         'menu_items.id as item_id',
        //         'menu_items.produk_id',
        //         'menu_items.description as item_description',
        //         'menu_items.qty as item_qty',
        //         'menu_items.flaq as item_flaq',
        //     )->where('menu.menu_id', $id)
        //     ->get();
        foreach ($menustransaksi as $index =>$menustransaksis){
        // $this->menustransaksi = array_values($this->menustransaksi);


        $existingIndex = collect($this->menustransaksi)
         ->search(fn ($item) => $item['menu_id'] == $menustransaksis->menu_id);
        //  dd($existingIndex);

        if ($existingIndex !== false) {
            $this->menustransaksi[$existingIndex]['item_qty']++;

        //  Recalculate total price
            $this->menustransaksi[$existingIndex]['total'] =
            $this->menustransaksi[$existingIndex]['sellingPrice'] * $this->menustransaksi[$existingIndex]['item_qty'];

        } else {

        $this->menustransaksi[]=[
        // $this->menustransaksi=[
             'menu_id'=>$menustransaksis->menu_id,
             'image'=> $menustransaksis->image,
             'description'=>$menustransaksis->description,
             'kategori'=>$menustransaksis->kategori,
             'item_qty'=>$menustransaksis->item_qty,
             'uom'=>$menustransaksis->uom,
             'sellingPrice'=> $menustransaksis->sellingPrice,
             'total'=> $menustransaksis->item_qty * $menustransaksis->sellingPrice,

            ];
            }
        $this->totalSementara = (int) preg_replace('/\D/','',$this->totalSementara);
        $this->totalSementara += $menustransaksis->item_qty * $menustransaksis->sellingPrice;
        // $this->totalSementara += $menustransaksis->item_qty * $menustransaksis->sellingPrice;
        // $this->totalSementara = $totalSementara;
        $this->total = number_format($this->totalSementara,0,'.','.');
        $this->itemQty += 1;
        $biayaKirim = (float) preg_replace('/\D/','',$this->biayaKirim);
        // dd($biayaKirim);

        $this->totalTagihan = number_format(($this->totalSementara +  $this->ppn + $biayaKirim) - preg_replace('/\D/','',$this->diskon),0,'.','.');
        // dd($this->totalTagihan);
        // $this->totalTagihan = ($this->totalTagihan + $biayaKirim);
        }

        $menuItems = Menu_item::on('customer_sqlite')->where('menu_id', $id)->get();

        foreach ($menuItems as $index =>$itemtransaksis){


        $this->menuitemstransaksi[]=[
             'produk_id'=> $itemtransaksis->produk_id,
             'description'=> $itemtransaksis->description,
             'qty'=> $itemtransaksis->qty,
             'uom'=> $itemtransaksis->uom,

        ];
        }
        $this->dispatch('notify', message: 'Item added',type:'success');

    }
    public function openmodaldelivery(){
        $this->createnewConnection();
        $findBatchId = dbpengiriman::on('customer_sqlite')->where('batch_id',$this->transaksiBatchId)->first();
        // dd($findBatchId);
        $this->namaPenerima = $findBatchId->toName ?? '';
        $this->alamatPenerima=$findBatchId->toAlamat ?? '';
        $this->kotaPenerima=$findBatchId->toKota ??'';
        $this->teleponPenerima=$findBatchId->toNumber ?? '';
        $biayaKirim= $findBatchId->BiayaKirim ??'';
        $this->biayaKirim = preg_replace('/\D/','', $biayaKirim) ??'' ;
        // dd($this->biayakirim);

        $this->openDelivery= true;
    }
    public function openModal($value){
        // dd($value);
        $this->showModal = true;

    }
    public function closeopenModal(){
        $this->pilihCustomer();
        $this->showModal = false;

    }
    public function pilihCustomer(){
        // dd($this->batch_id);
        $this->createnewConnection();
        $this->openTransaksi=true;

        $this->totalSementara='0';
        $this->total='0';
        $this->totalTagihan ='0';
        $this->biayaKirim ='0';
        $this->itemQty = 0;
        $this->diskon = 0;
        $this->selectedBatchId="";
        $this->voidMode=false;
            // dd($this->voidMode);

        // dd($this->selectedcustomer);

        //  $cekTransaksi = dbTransaksi::leftJoin(
        //         'customer',
        //         'transaksi.customer_Id',
        //         '=',
        //         'customer.id'
        //     )->where('flaq','!=', 'paid')
        //     ->select(
        //         'transaksi.*',
        //         'customer.nama as customer_nama',
        //         'customer.Alamat',
        //         'customer.telepon1',
        //         'customer.telepon2'
        //     )
        //     ->count();

        $selected = DBCustomer::on('customer_sqlite')->where('id',$this->selectedcustomer)->first();

        // dd($selected);
        if(!$selected){
                $this->dispatch('notify', message: 'Please Select Customer', type:'warning');


            return;
        };
        $this->customerid =$selected->id;
        $this->selectCustomer = $selected->nama;
        $this->alamat = $selected->Alamat;
        $this->kota = $selected->kota;
        $this->telepon1 =$selected->telepon1;
        $this->telepon2 = $selected->telepon2;


        // $this->createbatchId();

        $cekTransaksi = dbTransaksi::on('customer_sqlite')->rightJoin(
                'menu',
                'transaksi.menu_Id',
                '=',
                'menu.menu_id'
            )->where('transaksi.flaq','=', 'basket')
            ->where('transaksi.customer_Id',$this->customerid)
            ->where('menu.flaq','1')
            ->select(
                'transaksi.*',
                'menu.menu_id',
                'image',
                'menu.description',
                'menu.kategori',
                'menu.item_qty',
                'menu.uom',
                'menu.sellingPrice',

            )
            ->distinct()->get();

        //  $cekTransaksi = dbTransaksi::on('customer_sqlite')
        //  ->join('menu', function ($join) {
        //     $join->on('transaksi.menu_Id', '=', 'menu.menu_id');
        //         //  ->on('transaksi.batch_id', '=', 'menu.batch_id');
        //     })->distinct()->get();




            // dd($this->menustransaksi);
            // dd($cekTransaksi);

            // $this->menustransaksi[]=$cekTransaksi;
            $sumQty= $cekTransaksi->sum('qty') ?? '0';
            // dd($sumQty);


            if($cekTransaksi->isEmpty()){
                // dd("create BatchId");
                $this->createbatchId();

            }else{
                $this->createBatch =false;
                        $this->menustransaksi = $cekTransaksi->map(function ($item) {
                            return [
                                'menu_id'      => $item->menu_id,
                                'image'        => $item->image ?? '',
                                'description'  => $item->description,
                                'kategori'     => $item->kategori,
                                'item_qty'     => $item->qty,
                                'uom'          => $item->uom,
                                'sellingPrice' => $item->sellingPrice,
                                'total'        => $item->total,
                            ];
                        })->toArray();
                    // dd($menustransaksi);

                foreach ($this->menustransaksi as $index =>$menustransaksis){
                // $existingIndex = collect($this->menustransaksi);

                // dd($this->menustransaksi[$index]['item_qty']);

                //  Recalculate total price
                    // $this->menustransaksi[$existingIndex]['total'] =
                    // $this->menustransaksi[$existingIndex]['sellingPrice'] * $this->menustransaksi[$existingIndex]['item_qty'];
                    $this->transaksiBatchId = $cekTransaksi[0]['batch_id'];
                    $this->flaqTransaksi = $cekTransaksi[0]['flaq'];
                    // dd($this->flaqTransaksi);
                    $this->totalSementara += $this->menustransaksi[$index]['item_qty'] * $this->menustransaksi[$index]['sellingPrice'];
                    // $this->total = number_format($this->totalSementara,0,'.'.'.');

                    // $this->totalTagihan = number_format(($this->totalSementara + $this->ppn) - $this->diskon,0,'.'.'.');


                }

                $this->findpenerima();
                $this->cekDiskon();
                $this->cekbiayaKirim();
                $this->total = number_format($this->totalSementara,0,'.','.');
                $total = (float)  preg_replace('/\D/','', $this->totalSementara);
                $ppn=(float)  preg_replace('/\D/','', $this->ppn);
                $diskon = (float) preg_replace('/\D/','', $this->diskon);
                $delivery = (float) preg_replace('/\D/','', $this->biayaKirim);

                // dd([
                    // $total,$diskon,$ppn,$delivery
                // ]);
                $this->totalTagihan =  number_format(($total - $diskon)+$ppn+$delivery,0,".",".");
                // $this->totalTagihan = number_format(($this->totalSementara + (float) $this->biayaKirim + $this->ppn) - $this->diskon,0,'.','.');
                $this->itemQty= $sumQty;
                $this->dispatch('notify', message: 'Opening Basket', type:'success');
            }

            // dd($this->menustransaksi);

    }
public function removeItem($index,$item_id,$transaksiBatchId)
    {
        $this->createnewConnection();

        // dd([$this->menuId,$index,$item_id,$transaksiBatchId]);
        // dd([$index,$item_id,$menu_id]);
        //  unset($this->menustransaksi[$index]);
        //  dd([$item_id,$this->menuId]);
        //  $delete = menu_item::where('produk_id',$item_id)
                            //   ->where('menu_id',$this->menuId)->delete();
        // dd($delete);
    // rapikan kembali index array
        // $this->menustransaksi = array_values($this->menustransaksi);
        // Recalculate total
        $this->itemQty = $this->itemQty - $this->menustransaksi[$index]['item_qty'];
        // dd($this->itemQty);

         unset($this->menustransaksi[$index]);
        $this->menustransaksi = array_values($this->menustransaksi);

        $removeTransaksi= dbTransaksi::on('customer_sqlite')
        ->where('batch_id', $transaksiBatchId)
        ->where('menu_id',$item_id)
        ->first();
        if(!is_null($removeTransaksi)){
            $removeTransaksi->delete();
        };


        $this->calculateTotal();

        $this->dispatch('notify', message: 'Item Removed',type:'success');

    }
    public function calculateTotal()
    {
            // dd($this->ppn);
            $total = collect($this->menustransaksi)->sum(function ($item) {
                return (int) $item['item_qty'] * (int) $item['sellingPrice'];
            });
            // dd($total);
            $this->total =number_format($total,0,'.','.');

            $diskon = preg_replace('/\D/','',$this->diskon);
            $totDiskon = (int) $diskon;
            $ppn = (int)preg_replace('/\D/','', $this->ppn);
            $biayaKirim = (int)($this->biayaKirim);
            // dd($ppn);
            // dd((int) $this->biayakirim);
            // $this->totalTagihan = ($this->total - $diskon) + $ppn + (integer) preg_replace('/\D/','',$this->biayaKirim);
            $this->totalSementara =$this->total;
            // dd([
            //     $total,
            //     $this->totalSementara,
            //     $ppn,
            //     $this->biayaKirim,
            //     $biayaKirim,
            //     $diskon,
            //     $totDiskon,

            // ]);
            $this->totalTagihan = number_format(($total + $ppn + $biayaKirim) - $totDiskon ,0,'.','.');
            // dd($this->totalTagihan);
    }

    public function createbatchId(){
        $this->createnewConnection();

        $this->createBatch = true;
        $this->namaPenerima ='';
        // $count = dbTransaksi::whereDate('created_at', today())->count();
        $count = dbbatch::on('customer_sqlite')->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            // dd($count);

        $batchId = now()->format('Ymd') . '-' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        // $idRandom = strtoupper(Str::random(3)) . random_int(100000, 999999);
        // $count= dbTransaksi::count();
        // $BatchId = now()->format('Ymd').$count
        // $batchId = now()->format('Ymd') . '-' . random_int(1000, 9999);
        // dd($idRandom);
        // $this->menuId = $idRandom;
        // dd($batchId);
        $this->transaksiBatchId=$batchId;
        $this->menustransaksi=[];
         $this->dispatch('notify', message: 'New Transaction', type:'success');
    }

    public function save(){
        // dd("save");
        $this->createnewConnection();
        if($this->voidMode){
         $this->dispatch('notify', message: 'Save not Available in Void Mode, Nothing to save ! ', type:'error');

        return;

        }
        if(!$this->menustransaksi){
        $this->dispatch('notify', message: 'No transaction Listed !, Nothing to save !', type: 'error');
        return;
            };

        if (!$this->transaksiBatchId) {
            $this->dispatch('notify', message: 'No Customer Selected!',type: 'error');
        return;
            };
        // dd($this->customerid);
        // dd(DB::select('PRAGMA foreign_key_list(transaksi)'));
        $findCustomer = dbTransaksi::on('customer_sqlite')->where('customer_id',$this->customerid)
            ->where('flaq', '!=', 'paid')->get();
        //  dd($findCustomer);
        if(!$findCustomer){
            // dd("find");
            // dd($this->menustransaksi[1]['menu_id']);
            // dd($this->transaksiBatchId);
            foreach($this->menustransaksi as $index =>$itemTransaksi){
            $createtransaksi = dbTransaksi::on('customer_sqlite')->create([
            // id
            'batch_id'=>$this->transaksiBatchId,
            'menu_id'=> $itemTransaksi['menu_id'],
            'qty'=>$itemTransaksi['item_qty'],
            'sellingPrice'=>$itemTransaksi['sellingPrice'],
            'total'=>$itemTransaksi['total'],
            'customer_Id'=>$this->customerid,
            // 'image'=>$itemTransaksi['image'],
            'flaq'=> "basket",

            // \Carbon\Carbon::parse(dbTransaksi->created_at)
            //  ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
            //  ->format('d-m-Y H:i:s'),

            // \Carbon\Carbon::parse(dbTransaksi->updated_at)
            // ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
            // ->format('d-m-Y H:i:s'),

            // 'created_at'->timezone(auth()->user()->timezone),
            // 'updated_at'->timezone(auth()->user()->timezone),



                ]);
            }
        }else   {
            // dd("find");
                // $findCustomer->delete();
                foreach ($findCustomer as $item) {
                    $item->delete();
                }
                foreach($this->menustransaksi as $index =>$itemTransaksi){
                    $createtransaksi = dbTransaksi::on('customer_sqlite')->create([
                     // id
                    'batch_id'=>$this->transaksiBatchId,
                    'menu_id'=> $itemTransaksi['menu_id'],
                    'qty'=>$itemTransaksi['item_qty'],
                    'sellingPrice'=>$itemTransaksi['sellingPrice'],
                    'total'=>$itemTransaksi['total'],
                    'customer_Id'=>$this->customerid,
                    'flaq'=> "basket",
                    // 'created_at'->timezone(auth()->user()->timezone),
                    // 'updated_at'->timezone(auth()->user()->timezone),
                    // \Carbon\Carbon::parse(dbTransaksi->created_at)
                    // ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                    // ->format('d-m-Y H:i:s'),

                    // \Carbon\Carbon::parse(dbTransaksi->updated_at)
                    // ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                    // ->format('d-m-Y H:i:s'),



                    ]);
                    // $update = dbTransaksi::where('customer_Id', $this->customerid)
                    // ->where('flaq','!=','paid')->update([
                    //     'batch_id'=>$this->transaksiBatchId,
                    //     'menu_id'=> $itemTransaksi['menu_id'],
                    //     'qty'=>$itemTransaksi['item_qty'],
                    //     'sellingPrice'=>$itemTransaksi['sellingPrice'],
                    //     'total'=>$itemTransaksi['total'],
                    //     // 'customer_Id'=>$this->customerid,
                    //     'flaq'=> "basket",


                    // ]);
                }
                // add to Batch Sequences Table
                $findBatch= dbbatch::on('customer_sqlite')-> where('batch_id', $this->transaksiBatchId)->first();
                if($findBatch){
                    $findBatch->delete();
                }
                $addtoBatch_sequences=dbbatch::on('customer_sqlite')->create([
                    'batch_id'=>$this->transaksiBatchId
                ]);

        }
        if($this->diskon){
        $this->simpanDiscount($this->transaksiBatchId);
        }
        $this->simpanbiayakirim();
        $this->dispatch('notify', message: 'Transaction Saved');
    }

    public function openformBayar(){
        $this->formBayar =true;
        // $this->nominalPembayaran = $this->totalTagihan;
    }

    public function closeformBayar(){
        // $this->bayarMode = false;
        $this->formBayar =false;

    }
    public function bayar(){
    $this->bayarMode=true;
    // dd($this->diskon ?? '0');
    // dd($this->bayarMode);
    $this->createnewConnection();
        // dd("bayar");
            // $this->$transaksiBatchId;
            // $this->total;
            // $this->$totalTagihan;
            // $this->nominalPembayaran;
            // $this->tipePembayaran;
            // dd($this->transaksiBatchId);
        $exists = Payment::on('customer_sqlite')->where('batch_id', $this->transaksiBatchId)
        ->where('flaq','1')->exists();
        $cekTransaksi = dbTransaksi::on('customer_sqlite')->where('batch_id',$this->transaksiBatchId)->exists();

        if(!$cekTransaksi){
            $this->dispatch('notify',
            message:'No Transaction Listed In Basket, Please Save The Transaction..!',
            type:'error'
        );
            return;
        }

        if ($exists) {
        $this->dispatch('notify',
            message: 'Transaction has been paid, Please make new transaction',
            type:'error'
        );

            return;
        }
        //save to basket
        $this->save();

        $createBayar = Payment::on('customer_sqlite')->updateOrCreate(
            ['batch_id' => $this->transaksiBatchId],
            [
            'batch_id' => $this->transaksiBatchId,
            'total'=> preg_replace('/\D/','',$this->total),
            'discount' => preg_replace('/\D/','',$this->diskon) ?? '0',
            'grandtotal' => preg_replace('/\D/','',$this->totalTagihan),
            'nominal' => preg_replace('/\D/','',$this->nominalPembayaran),
            'tipe_payment' => $this->tipePembayaran,
            'flaq'=>'1',
            // 'created_at'->timezone(auth()->user()->timezone),
            // 'updated_at'->timezone(auth()->user()->timezone),

        ]);
        // dd($createBayar);
        if($createBayar){
            $ubahflaq= dbTransaksi::on('customer_sqlite')->where('batch_id','=', $this->transaksiBatchId)
            ->update([
                'flaq'=>'paid',
                'updated_at' => now(),
            ]);
        }
        $this->flaqTransaksi = 'paid';
        $this->menustransaksi =[];
        // $this->formBayar=false;
        $this->openTransaksi=false;
        $this->closeformBayar();
        $this->dispatch('notify', message: 'Pembayaran Berhasil', type:'success');




        // return redirect('Struk',['batch_Id'=>$this->transaksiBatchId,'customer_id'=>$this->customerid,'biayaKirim'=>$this->biayaKirim,'totalTagihan'=>$this->totalTagihan])}}','_blank'));
        $url = route('Struk');
        $data = [
        'batch_Id'     => $this->transaksiBatchId,
        'customer_id'  => $this->customerid,
        'biayaKirim'   => $this->biayaKirim,
        'totalTagihan' => $this->totalTagihan,
        'statusBayar' => $this->bayarMode,
        'nominalBayar' => $this->nominalPembayaran,
        ];

            // $this->js("window.open(" . json_encode($url) . ", '_blank')");
            $this->js("
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = " . json_encode($url) . ";
                    form.target = '_blank';

                    let csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = " . json_encode(csrf_token()) . ";
                    form.appendChild(csrf);

                    let data = " . json_encode($data) . ";

                    Object.keys(data).forEach(key => {
                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = data[key];
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                    form.remove();
                ");

        $this->bayarMode= false;

    }

    public function Strukprint(){
    $this->createnewConnection();


        // dd($this->menustransaksi);
        // dd($this->transaksiBatchId);

        $checktransaksi = dbTransaksi::on('customer_sqlite')->where('batch_id', $this->transaksiBatchId)->exists();
        // dd($checktransaksi);

        // dd("CEK->" . $checktransaksi, "BATCH_ID->" .$this->transaksiBatchId);
        // console.log("LIST MENU->". $this->menustransaksi . "cek->". $checktransaksi);
        if(empty($this->transaksiBatchId) || empty($checktransaksi)){
            $this->dispatch('notify', message: 'No transaction exist, Please Add item from menu and Save transaction',type:'error');

        return;
    }

    $url = route('Struk');
        $data = [
        'batch_Id'     => $this->transaksiBatchId,
        'customer_id'  => $this->customerid,
        'biayaKirim'   => $this->biayaKirim,
        'totalTagihan' => $this->totalTagihan,
        'statusBayar' => $this->bayarMode,
        'nominalBayar' => $this->nominalPembayaran,

        ];

            // $this->js("window.open(" . json_encode($url) . ", '_blank')");
            $this->js("
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = " . json_encode($url) . ";
                    form.target = '_blank';

                    let csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = " . json_encode(csrf_token()) . ";
                    form.appendChild(csrf);

                    let data = " . json_encode($data) . ";

                    Object.keys(data).forEach(key => {
                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = data[key];
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                    form.remove();
                ");


    }

    public function updatedflaqTransaksi($value){


    }
    public function openmodaldiscount(){

    $this->batchidDiscount='0';
    $this->customerDiscount='0';
    $this->totaltagihanDiscount='0';
    $this->discountPersenDiscount='0';
    $this->discountnominalDiscount='0';
    $this->discountAmount='0';
// dd(DBCustomer::getCustomer($this->customerid));
    $this->batchidDiscount=$this->transaksiBatchId ?? '';
    $this->customerDiscount= DBCustomer::getCustomer($this->customerid,Auth::id());
    // {{ App\Models\Customer::getCustomer($transaksis->customer_Id, Auth::id()) }}
    $this->totaltagihanDiscount=$this->total ??'';
    $this->discountPersenDiscount='0' ?? '';
    $this->discountnominalDiscount='0' ?? '';
    $this->discountAmount='0' ?? '';
    $this->showmodalDiscount= true;
    $this->bayarMode= false;

    }
    public function closemodalDiscount(){
        $this->showmodalDiscount= false;

    }

    public function save_discount(){
        dd('discount');
    }

    public function UpdatedDiscountType($value){
        if($value=="persen"){
            $this->discountPersen ='0';
            $this->divPersen =true;
            $this->divNominal =false;


        }else{
            $this->discountNominal ='0';
            $this->divNominal =true;
            $this->divPersen =false;



        }
    }
    public function updatedDiscountNominal($value){

    $totalDiscount = (float) preg_replace('/\D/','',$value);
    $totaltagihanDiscount=(float) preg_replace('/\D/','',$this->totaltagihanDiscount);
    $totalAmount = (float) preg_replace('/\D/','',$this->totaltagihanDiscount);
    $biayaKirim = (float) preg_replace('/\D/','',$this->biayaKirim);
    $this->totalDiscount= number_format($totalDiscount,0,".",".");
    $this->discountAmount = number_format( $totaltagihanDiscount -  $totalDiscount);
    $ppn = (float) preg_replace('/\D/','',$this->ppn) ?? '0';
    $totalTagihan = (($totalAmount+ $ppn)-$totalDiscount) + $biayaKirim;
    $this->totalTagihan = number_format($totalTagihan,0,".",".");




    }
    public function updatedDiscountPersen($value){
        $value = (float) preg_replace('/\D/','',$value);
        $totalAmount = (float) preg_replace('/\D/','',$this->totaltagihanDiscount);
        $totalDiscount = ($totalAmount * $value)/100;
        $totalAfter = $totalAmount - $totalDiscount;
        $this->discountAmount = number_format($totalAfter,0,".",".");
        $this->totalDiscount= number_format($totalDiscount,0,".",".");
        $ppn = (float) preg_replace('/\D/','',$this->ppn) ?? '0';
        $biayaKirim = (float) preg_replace('/\D/','',$this->biayaKirim);
        $totalTagihan = (($totalAmount+ $ppn)-$totalDiscount) + $biayaKirim;
        $this->totalTagihan = number_format($totalTagihan,0,".",".");
    }
    public function applyDiscount(){
        // dd("apply");
        $this->diskon = $this->totalDiscount;
        $this->closemodalDiscount();
    }

    public function cekDiskon(){
        $this->createnewConnection();
        $value = $this->transaksiBatchId ?? '';
        $findData = dbDiscount::on('customer_sqlite')->where('batch_id',$value)->first();
        if($findData){
            $this->diskon = number_format($findData->discount,0,".",".");
        }

    }

    public function simpanDiscount($value){
        $this->createnewConnection();
        $findData = dbDiscount::on('customer_sqlite')->where('batch_id',$value)->first();
        // dd($this->total);
        if(!$findData){
                $simpan =dbDiscount::on('customer_sqlite')->create([

                'batch_id'=> $this->transaksiBatchId,
                'sellingPrice'=> (float) preg_replace('/\D/','',$this->total),
                'discount'=> (float) preg_replace('/\D/','',$this->diskon),
                'flaq'=> '1',


                ]);
        }else{

                $update= dbDiscount::on('customer_sqlite')->where('batch_id',$value)->update([
                'batch_id'=> $this->transaksiBatchId,
                'sellingPrice'=> (float) preg_replace('/\D/','',$this->total),
                'discount'=> (float) preg_replace('/\D/','',$this->diskon),
                'flaq'=> '1',

                ]);
        }

    }

    public function resetform(){
            // $this->transaksiBatchId ='';
            // $this->total='';
            // $this->totalTagihan='';
            // $this->nominalPembayaran='';
            // $this->tipePembayaran ='';
                // $this->menustransaksi =[];

            // $this->items = [];

    }
                // public function getItemColor($produkId)
                // {
                // $colors = [
                //     'bg-red-500',
                //     'bg-blue-500',
                //     'bg-green-500',
                //     'bg-yellow-500',
                //     'bg-purple-500',
                //     'bg-pink-500',
                //     'bg-indigo-500',
                //     'bg-orange-500',
                // ];

                // Convert ID into a consistent number
                // $index = abs(crc32($produkId)) % count($colors);

                // return $colors[$index];
                // return $colors[abs(crc32((string) $produkId)) % count($colors)];
                // }
}
