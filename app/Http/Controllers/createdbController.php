<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Dbcreated;
use App\Models\User;
use App\Models\Customer;
use App\Models\Uom;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class createdbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd('createdatabase');
         //master database
         $dbid = Auth::user()->id;

        $finddata=Dbcreated::where('users_id',$dbid)->first();

        if($finddata){

            $status = '1';
            $dbname = $finddata->db_name;

            $company_id = CompanyProfile::where('userId',$dbid)->value('company_id');

                // dd($company_id);

                if(is_null($company_id)){
                    // Register connection dynamically
                $path = database_path($dbname .'.sqlite');
                Config::set('database.connections.customer_sqlite', [
                'driver' => 'sqlite',
                'database' => $path,
                'prefix' => '',
                'foreign_key_constraints' => true,
                ]);

                $company_id = CompanyProfile::on('customer_sqlite')->where('userId',$dbid)->value('company_id');
                // dd($path,$company_id);
                }
            // dd([$dbname,$company_id]);
            }else{
            $status = '0';


            $prefix="database_";
            // $dbid = (string) random_int(100000, 999999);
            // $dbid = Auth::user()->id;
            // $company_id = Auth::user()->company_id;
            // $dbname = $prefix . $company_id;
            $company_id =now()->format('dmY') . random_int(1000, 9999) . "." . trim($dbid);
            $dbname = $prefix . trim($company_id);

            }
        return view('userDb.createdDb',compact('dbname','company_id','status'));


    }

    public function createdDB(Request $request ){
        // dd([$request->query('dbname'),$request->query('company_id')]);
        // dd($request);

        $userId= Auth::user()->id;
        $location='database';
        $company_id = $request->query('company_id');
        $dbname =trim($request->query('dbname'));
        $path = database_path($dbname .'.sqlite');

        $finddata=Dbcreated::where('users_id',$userId)->first();
        // dd($finddata);

        //  if(!$status==='0'){
        //  $company_id =now()->format('dmY') . random_int(1000, 9999) . '.' . $userId;
        //  $Dbname = trim($company_id) . "." . trim($userId);

        $create = Dbcreated::UpdateOrCreate(
            ['users_id' => $userId],
            [
            'db_name' => $dbname,
            'path' => $path,
            'flaq' =>'1',
            'update_at' => now(),
            ]);
            /////////////////////////////////////////////Cek constrain null
            $addcompanyId = CompanyProfile::UpdateOrCreate(
                [
                'userId'=>$userId],
                [
                'company_id'=>$company_id,
                'created_at'=>now(),
                ]);

            // dd($addcompanyId);

        // };
        // dd($create);

        $updateUsers= User::where('id',$userId)->update([
            'dbconnection' =>"customer_sqlite",
            'dbcreated' => "1",
            'company_id' => $company_id,
        ]);
        //cek company_id in profile
        // $cekProfiles = CompanyProfile::on('customer_sqlite')->where('')
        //==========rename old table name =============================

        // $oldDbname = "database_" . $userId;
        // $oldPath = database_path($oldDbname.".sqlite");
        // if(File::exists($oldPath))
        // {
            // $newPath = dirname($oldPath) . '/' . $dbname . ".sqlite";
            // File::move($oldPath, $newPath);
        // }

        if (!File::exists($path)) {
                File::put($path, '');

            }

            // Register connection dynamically

        Config::set('database.connections.customer_sqlite', [
        'driver' => 'sqlite',
        'database' => $path,
        'prefix' => '',
        'foreign_key_constraints' => true,
        ]);

    // $setdefaultCompanyId = CompanyProfile::on('customer_sqlite')->UpdateOrCreate(
    //         [
    //         'userId'=>$userId],
    //         [
    //         'company_id'=>$company_id,
    //         'created_at'=>now(),
    //         ]);



    // Connect to the new database
        DB::purge('customer_sqlite');
        DB::connection('customer_sqlite')->getPdo();

        // Run migrations on the dynamic SQLite database
    $migrate = Artisan::call('migrate', [
        '--database' => 'customer_sqlite',
        '--path' => 'database/migrations/customers',
        '--force' => true,


    ]);

    // dd(
    //     $migrate,
    //     Artisan::output()
    // );

    //Copy Master Table
    //copy user default to user customer_sqlite
    $user = User::findOrFail(auth()->id());
    if($user){
    // Copy the user data into the new database
    $userData = $user->only([
        'name',
        'email',
        'password',
        'created_at',
        'updated_at',
        ]);
    };
    // copy user data
    $cekuser = DB::connection('customer_sqlite')->table('users')->where('email',$user->email)->first();
    if(!$cekuser){
    DB::connection('customer_sqlite')
        ->table('users')
        ->insert([
            // 'id' => $user->id,
            // id`	integer NOT NULL PRIMARY KEY AUTOINCREMENT,
            'name'=>$user->name,
            'email'=>$user->email,
            'email_verified_at'=>$user->email_verified_at ?? null,
            'password'=>$user->password,
            'remember_token'=>$user->remeber_token,
            'dbconnection' =>"customer_sqlite",
            'created_at'=>$user->created_at,
            'updated_at'=>$user->updated_at,
            'dbcreated'=>$user->dbcreated ?? '1',

        ]);
    };


    // copy masteruom
    $masterUom = Uom::all();
    // dd($masterUom);

    $uomdata = $masterUom->map(function ($uom) {
    return [
        'uomkode'    => $uom->uomkode,
        'description' => $uom->description,
        'flaq'        => $uom->flaq,
    ];
        })->toArray();

     $uomnew = DB::connection('customer_sqlite')->table('uoms')->get();

    // dd($uomnew);


    if ($uomnew->isEmpty()) {
    DB::connection('customer_sqlite')
        ->table('uoms')
        ->insert($uomdata);
    }

    // copy master customer
    $masterCustomer = Customer::where('nama','like','%'. 'Regular'. '%')->get();
    // dd($masterCustomer);

    $customerdata = $masterCustomer->map(function ($customer) {
    return [
        'nama'    => $customer->nama,
        'Alamat' => $customer->Alamat,
        'telepon1'        => $customer->telepon1,
        'telepon2'        => $customer->telepon2,
        'kota'            => $customer->kota,

    ];
        })->toArray();

     $customernew = DB::connection('customer_sqlite')
        ->table('customer')->get();


    if ($customernew->isEmpty()) {
    DB::connection('customer_sqlite')
        ->table('customer')
        ->insert($customerdata);
    }

    //---------------------
       //copy Dbcreated
    //    $Dbcreated= Dbcreated::first();
    $Dbcreated = Dbcreated::where('users_id', Auth::user()->id)->first();
    //    dd($Dbcreated);
        // $Dbdata = $Dbcreated->only([
            // 'users_id'=>$Dbcreated->users_id,
            // 'db_name'=>$Dbcreated->db_name,
            // 'size'=>$Dbcreated->size,
            // 'path'=>$Dbcreated->path,
            // 'flaq'=>$Dbcreated->flaq,

        // ]);
        if($Dbcreated){
        DB::connection('customer_sqlite')
        ->table('Dbcreateds')
        ->insert([

            // 'id' => $user->id,
            // id`	integer NOT NULL PRIMARY KEY AUTOINCREMENT,
            'users_id'=>$Dbcreated->id,
            'db_name'=>$Dbcreated->db_name,
            'size'=>$Dbcreated->size,
            'path'=>$Dbcreated->path,
            'flaq'=>$Dbcreated->flaq,

        ]);

        $setdefaultCompanyId = CompanyProfile::on('customer_sqlite')->UpdateOrCreate(
            [
            'userId'=>$userId],
            [
            'company_id'=>$company_id,
            'created_at'=>now(),
            ]);

        session()->flash('success', 'Database created successfully!');


        };


    // session()->flash('message', 'User copied successfully!');

    session()->flash(
    'success',
    "Pos System Updated successfully."
    // "Database {$dbname}.sqlite updated successfully."
    );

    $user = User::where('id',$userId)->update([
            'updateFlaq'=>'0',
            'updated_at'=>now(),
        ]);

    // $this->redirect(route('CreatedbPage'), navigate: true);

    // return redirect()->route('dashboard');


        // return view('livewire.company-profile',[

            // 'Dbcreated' => $Dbcreated,
        // ]);
        // if($Dbcreated){
        //     $status = '1';
        // };
         if(session()->has('success')){
             $status = '1';

         };


    // return "Database {$dbname}.sqlite created successfully.";
    return view('userDb.createdDb',compact('dbname','status'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function updateDB($value)
    {
        // dd($value);
        $userId= Auth::user()->id;
        $dbname =trim($value);
        $path = database_path($dbname .'.sqlite');

        $finddata=Dbcreated::where('users_id',$userId)->first();
        if($finddata){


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

            // Run migrations on the dynamic SQLite database
        $migrate = Artisan::call('migrate', [
            '--database' => 'customer_sqlite',
            '--path' => 'database/migrations/customers',
            '--force' => true,
            ]);



            }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
