<div class="py-4 w-full max-w-[full] mx-auto">
    <div class="flex flex-row px-4 ml-[5px] gap-3">
        <div clas="flex-row w-full justify-between items-center">
            <div
                x-data="{
                    show: false,
                    message: '',
                    type: 'success'
                }"
                x-on:notify.window="
                    message = $event.detail.message;
                    type = $event.detail.type ?? 'success';
                    show = true;
                    setTimeout(() => show = false, 3000);
                "
            >
                <div
                    x-show="show"
                    x-transition
                    x-cloak
                    class="fixed top-5 right-5 z-[9999] rounded-lg px-4 py-3 text-white shadow-lg"
                    :class="type === 'success' ? 'bg-green-600' : 'bg-red-600'"
                >
                    <span x-text="message"></span>
                </div>
            </div>
            {{-- <button
            wire:click="openModal"
            class=" text-sm bg-blue-300 p-2 hover:bg-blue-500 rounded-xl border border-spacing-2 border-blue-400">New Product</button> --}}
        </div>
        <div class="flex flex-col md:flex-row w-full justify-start items-start md:justify-end md:items-start gap-2 text-xs mb-2 mr-8">

            <div class="flex flex-1 gap-4">
             <button
            wire:click="openModal"
            class=" text-xs bg-blue-300 py-4 px-2 hover:bg-blue-500 rounded-lg border border-spacing-2 border-blue-400">
            New Product
            </button>
                <button
                wire:click="openModalImport"
                wire:model="btnImport"
                class=" text-xs bg-red-300 py-4 px-2 hover:bg-red-500 rounded-lg border border-spacing-2 border-blue-400">
                Import Produk From excel
                </button>

                <button
                wire:click="openModalStok"
                wire:model="btnStok"
                class=" text-xs bg-green-300 py-2 px-2 hover:bg-green-500 rounded-lg border border-spacing-2 border-blue-400">
                Stok Produk
                </button>
            </div>


            <input type="text" placeholder="Search Produk"
                wire:model.live="filterSearch"
                class="p-2 rounded-lg text-xs">

            <select
                wire:model.live="filterUom"
                class="rounded-lg text-xs"
            >

                <option value="">Filter UOM </option>
                @foreach ($uom as $uoms )
                <option value="{{ $uoms->uom }}">{{ $uoms->uom }}</option>
                @endforeach
            </select>
            <select class="rounded-lg text-xs"
                wire:model.live="filterPricing"
            >
                <option value="">Filter Pricing </option>
                @foreach ($pricing as $prices )
                <option value="{{$prices->harga}}">{{$prices->harga}} </option>
                @endforeach

            </select>

            <select
                wire:model.live="filterFlaq"
                class="rounded-lg text-xs"
            >
                <option value="">Filter Flaq</option>
                <option value="1">Show</option>
                <option value="0">Hidden</option>


            </select>
        </div>


    </div>
    <div class="px-6 mt-4" >
       Total: {{ $produk->count() }}
    </div>
    {{-- <div class="w-full max-w-[full] top-0 h-[600px] mx-auto mt-2 px-4 justify-start overflow-auto bg-white"> --}}

        <div id="printArea" class="w-full p-2 bg-white">

        <div class="flex flex-col h-[600px] px-2 min-w-[350px] top-0 overflow-auto">

        {{-- <div class="flex flex-row h-full justify-start items-center p-2"> --}}

        <table class=" py-2 w-full">
                <thead class="sticky py-0 top-0 bg-gray-400 z-55">
                    <tr>
                        <th
                        wire:click="sortByField('id')"
                        class="cursor-pointer text-xs sticky top-0 z-50 p-4 text-left">
                        Id
                            @if($sortBy === 'id')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th
                        wire:click="sortByField('id')"
                        class="cursor-pointer text-xs sticky top-0 z-50 p-4 text-left">
                        Produk Id
                            @if($sortBy === 'id')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>


                        <th
                        wire:click="sortByField('description')"
                        class="cursor-pointer text-xs sticky top-0 z-50 p-4 text-left">
                        Description
                             @if($sortBy === 'description')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif
                        </th>
                        <th
                        wire:click="sortByField('uom')"
                        class=" cursor-pointer text-xs sticky top-0 z-50 p-4 text-left"
                        >
                        Uom
                             @if($sortBy === 'uom')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                            @endif

                        </th>
                        <th class="text-xs sticky top-0 z-50 p-4 text-left">Base Price</th>
                        <th class="text-xs sticky top-0 z-50 p-4 text-center">Flaq</th>
                        <th class="text-xs sticky top-0 z-50 p-4 text-center">Action</th>
                    </tr>

                </thead>
            <tbody>
                <?php
                $flaq='';
                ?>
                @foreach ($produk as $index => $produks )

                <tr class="border border-b-black">
                    <td
                    wire:model.live="id"
                    class="p-2 text-xs ">{{ $index+1 }}</td>
                    <td
                    wire:model.live="produk_id"
                    class="p-2 text-xs ">{{ $produks->id }}</td>

                    <td
                    wire:model.live="description"
                    class="p-2 text-xs ">{{ $produks->description}}</td>
                    <td
                    wire:model.live="uom"
                    class="p-2 text-xs ">{{ $produks->uom}}</td>
                    <td
                    wire:model.live="harga"
                    class="p-2 text-xs ">{{ $produks->harga}}</td>

                    <td class="p-2 text-xs text-center ">
                        {{ $produks->flaq == '1' ? 'Show':'Hidden' }}
                    </td>
                    <td class="p-2 text-xs text-center ">
                        <button
                            wire:click="editProduk({{ $produks->id }})"
                            class=" rounded-lg py-2  px-4 bg-red-400 text-xs">Edit</button>
                        {{-- <button class=" rounded-lg py-2 px-4 bg-red-400 text-xs">Delete</button> --}}

                    </td>

                </tr>
                 @endforeach

            </tbody>

        </table>
        </div>


    </div>

    {{-- Create / Edit Modal --}}
    @if($showModal)
    <div class="fixed inset-0 z-50 w-full min-h-full md:h-full flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white flex flex-col justify-center items-center rounded-lg shadow-lg w-full max-w-[700px] p-6 h-full md:h-[600px] overflow-y-auto">
            <h3 class="text-lg font-semibold mb-4">
                {{ $produkId ? 'Edit Product' : 'Create New Produk' }}
            </h3>

            <form wire:submit.prevent="save" enctype="multipart/form-data">
                {{-- form fields --}}

                <div class="py-2 w-full gap-8">
                    <label  class="w-16">Product Description</label>
                    <input
                    wire:model="produk_description"
                    type="text"
                    class="w-full text-sm
                     rounded-xl p-2"
                    >
                </div>

                <div class="py-2 w-full gap-8">
                    <label class="w-16"> Uom</label>
                    <select
                    wire:model="produk_uom"
                    class="w-full text-sm
                     rounded-xl p-2"
                    >
                        <option value="">Select Uom</option>
                        @foreach ($master_uom as $index => $uom )
                        <option value="{{ $uom->uomkode}}" >{{ $uom->uomkode}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="py-2 w-full gap-8" >
                    <label class="w-16"> Base price</label>
                    <input
                    type="text"
                    wire:model="produk_harga"
                    class="w-full text-sm
                     rounded-xl p-2"
                    >
                </div>

                <div class="py-2 w-full gap-8">
                    <label class="w-16"> Visibility</label>
                    <select
                    wire:model.live="produk_visibility"
                    class="  text-sm rounded-xl py-2 px-4 "
                    >
                    <option value="1">Show</option>
                    <option value="0">Hidden</option>
                </select>
                </div>



                <div class="flex justify-end gap-2 mt-4">
                    <button
                        type="button"
                        wire:click="closeOpenModal"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded"
                    >
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
    @endif
    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 ">
                <h3 class="text-lg font-semibold mb-4 text-red-600">Delete Expense</h3>
                <p class="text-sm text-gray-700 mb-6">
                    Are you sure you want to delete this expense? This action cannot be undone.
                </p>
                <div class="flex justify-end gap-2">
                    <button wire:click="closeDeleteModal"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                        Cancel
                    </button>
                    <button wire:click="delete"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif

 @if($modalImport)
    {{-- <div class="fixed inset-0 z-50 w-full min-h-scrren flex items-center justify-center bg-black bg-opacity-50"> --}}
     <div class="fixed inset-0 z-50 flex items-center min-h-screen justify-center bg-black bg-opacity-50 p-4 overflow-y-auto">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-[700px] p-6 min-h-screen overflow-y-auto">

            <h3 class="text-lg font-semibold mb-4">
                 Import Data Produk
            </h3>
                <div class="mb-8"><a class="underline text-blue-700 " href="./storage/template/produk_contoh.xlsx"> Click here to download template upload File </a></div>


            <form wire:submit.prevent="importProduk" enctype="multipart/form-data">
                <input type="file"
                wire:model=file
                accept=".xlsx,.xls,.csv"
                class="block w-full border rounded p-2"
                >
                @error('file')
                <p class="text-red-600 text-sm">
                {{ $message }}
                </p>
                @enderror
                <div wire:loading wire:target="file">
                Uploading file...
                </div>
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="import"
                    class="bg-blue-600 text-white px-4 py-2 rounded
                   disabled:opacity-50"
                >
                   <span wire:loading.remove wire:target="import">
                    Import Excel
                   </span>

                    <span wire:loading wire:target="import">
                    Importing...
                    </span>
                </button>


                <div class="mt-2">
                    <button
                    type="button"
                    wire:click="closeModalImport"
                    class="rounded-lg p-2 bg-red-300"
                    >Exit</button>
                </div>

            </form>
        </div>
    </div>
 @endif

    @if ($showStokModal)
        <div class="fixed inset-0 z-50 flex mt-0 justify-center top-0 bg-black bg-opacity-100">
            <div class="bg-white rounded-lg shadow-lg min-w-full px-6 min-sm:mt-10">
                <h3 class="py-5 text-lg font-semibold text-gray-700">Restok/StokOpname</h3>
                <div class="w-full h-screen flex flex-col mb-4 justify-start mx-auto">
                    <form enctype="multipart/form-data" class="w-full px-4">
                        <div class="w-full max-h-[600px] mb-4 overflow-auto">
                            <div> Produk:{{ count($stokProduks) }}</div>
                            <table class="w-full px-4 py-2 border-collapse ">
                                <thead class=" sticky top-0 z-50  bg-gray-300 w-full px-4 py-2">
                                <tr>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">id</th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Produk Id</th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Description</th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Last Stok In/ Masuk
                                        <span class="text-center">

                                        </span>
                                    </th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Stok Out/ Keluar</th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Stok/Tersedia</th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-center">Notes/Catatan</th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Created At </th>
                                    <th class=" sticky z-50 py-4 px-2 text-sm text-left">Updated At </th>
                                    <th colspan="2" class=" sticky z-50 py-4 px-2 text-sm text-center">Action </th>
                                    <th></th>

                                </tr>
                            </thead>
                                <tbody>
                                  @foreach ($stokProduks as $index => $produkList )

                                    <tr class="py-4 border-gray-700 border-b">
                                      <td class=" px-2  py-2 text-left text-xs "> {{ $index+1 }} </td>
                                      <td class=" px-2  py-2 text-left text-xs "> {{ $produkList->produk_id ?? '' }} </td>
                                      <td class=" px-2  py-2 text-left text-xs ">
                                      <input
                                      type="hidden"
                                      wire:model.live="stokDescription.{{ $produkList->produk_id }}"
                                      />
                                      <span
                                      class="px-2 py-2 text-xs "
                                      >
                                      {{ $produkList->produk_description ?? '' }}
                                        {{-- <input type="hidden" --}}
                                        {{-- wire:model="stokDescription.{{ $produkList->id }}" --}}
                                        {{-- value="{{ $produkList->description }}"> --}}
                                      </span>
                                      </td>

                                      <td class=" px-2 py-2">

                                      <input type="text"
                                       id="inputStok_in-{{ $produkList->produk_id }}"
                                      @disabled(!($addStok[$produkList->produk_id] ?? false))
                                       wire:model.live.debounce.300ms="stok_in.{{ $produkList->produk_id }}"
                                        inputmode="numeric"
                                        autocomplete="off"
                                        onkeydown="
                                            if (
                                                !/[0-9-]/.test(event.key) &&
                                                !['Backspace','Delete','Tab','ArrowLeft','ArrowRight','Home','End'].includes(event.key) &&
                                                !(event.ctrlKey || event.metaKey)
                                            ) event.preventDefault();
                                        "
                                         oninput="
                                            this.value = this.value
                                                .replace(/[^0-9-]/g, '')
                                                .replace(/(?!^)-/g, '');
                                        "
                                        {{-- oninput="
                                            this.value = this.value.replace(/(?!^)-|[^0-9-]/g, '');
                                        " --}}

                                        {{-- onkeydown="if (!/[0-9]/.test(event.key) && !['Backspace','Delete','Tab','ArrowLeft','ArrowRight','Home','End'].includes(event.key) && !(event.ctrlKey || event.metaKey)) event.preventDefault();" --}}
                                        {{-- oninput="this.value = this.value.replace(/[^0-9]/g, '')" --}}
                                      {{-- oninput="this.value = this.value.replace(/[^0-9]/g, '')" --}}
                                      {{-- wire:change="hitungqty($produkList->produk_id,$value)" --}}
                                      class="rounded-lg w-20 px-2 py-2 text-xs"
                                      >
                                      </td>
                                      <td class=" px-2 py-2">

                                      <input type="text"
                                      disabled
                                      wire:model.live="stok_out.{{ $produkList->produk_id }}"
                                      class="rounded-lg w-20 px-2 py-2 text-xs"

                                      >
                                      </td>
                                      <td
                                      class="px-2 text-left"
                                      >
                                      <input type="text"
                                      disabled
                                      wire:model.live="stok.{{ $produkList->produk_id }}"
                                      class="rounded-lg text-xs"
                                      >
                                        </td>
                                      <td
                                      class="px-2  text-center text-xs"
                                      >
                                      <input
                                      wire:model.live="notes.{{ $produkList->produk_id }}"
                                      class="rounded-lg text-xs"
                                      {{-- value="{{ $produkList->notes ??'' }}" --}}
                                      >
                                      {{-- {{ $produkList->notes ??'' }} --}}


                                    </td>
                                      <td class="px-2  text-left text-xs" >

                                        <input
                                        type="hidden"
                                        wire:model.live="created_at.{{ $produkList->produk_id }}"
                                        >
                                            {{ \Carbon\Carbon::parse($created_at[$produkList->produk_id])
                                            ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                            ->format('d-M-Y H:i:s') }}

                                     </td>
                                      <td class="px-2  text-left text-xs">
                                        <input
                                        type="hidden"
                                        wire:model.live="updated_at.{{ $produkList->produk_id }}"
                                        >

                                        {{ \Carbon\Carbon::parse($updated_at[$produkList->produk_id])
                                        ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                        ->format('d-M-Y H:i:s') }}
                                        </div>
                                     </td>


                                      <td class="p-2  text-left w-10">
                                      <button
                                        type="button"
                                        wire:key="btnAddStok[{{ $produkList->produk_id }}]"
                                        {{-- wire:click.prevent="saveStok({{ $produkList->produk_id }})" --}}
                                         {{-- wire:click.prevent="{{ $addStok ? 'saveStok' : 'AddStok' }}({{ $produkList->produk_id }})" --}}
                                        wire:click="{{ ($addStok[$produkList->produk_id] ?? null) ? 'saveStok' :'addStoks' }}({{ $produkList->produk_id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="saveStok({{ $produkList->produk_id }})"
                                        class="rounded p-2 text-xs {{ ($addStok[$produkList->produk_id] ?? null) != null ? 'bg-red-300' : 'bg-blue-300' }}"
                                        >
                                        <span wire:loading.remove wire:target="saveStok({{ $produkList->produk_id }})" class="text-xs">
                                            {{-- {{ $addStok[$produkList->produk_id] ? 'Save' :'Add Stok'  }} --}}
                                            {{ ($addStok[$produkList->produk_id] ?? null) ? 'Save' :  'Add Stok'  }}
                                        </span>

                                        <span
                                        wire:loading
                                        wire:target="saveStok({{ $produkList->produk_id }})"
                                        class="text-xs">
                                            Processing ...
                                        </span>
                                        </button>
                                       </td>

                                       <td class="px-2  text-left w-10">
                                        <button
                                        type="button"
                                        wire:key="btnHistoryStok-{{ $produkList->produk_id }}"
                                        wire:click="HistoryStok({{ $produkList->produk_id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="HistoryStok({{ $produkList->produk_id }})"
                                        class="rounded bg-blue-300 p-2 text-xs"
                                        >
                                        <span wire:loading.remove wire:target="HistoryStok" class="text-xs">
                                            History Restok
                                        </span>

                                        <span wire:loading wire:target="HistoryStok">
                                            Loading ...
                                        </span>
                                        </button>
                                        </td>



                                    </tr>
                                  @endforeach


                                </tbody>

                            </table>


                        </div>


                        {{-- <div class="flex flex-col justify-end gap-2">

                            <button wire:click="closeStokModal"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </button>
                            <button wire:click="saveStok"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Save
                            </button>
                        </div> --}}
                    </form>

                    <div class=" mx-auto text-center">
                                <button
                                wire:click="closeStokModal"
                                class="bg-lime-300 py-2 px-6 text-xs rounded-lg font-bold"
                                >
                                Exit
                                </button>
                            </div>
                </div>
            </div>
        </div>
    @endif

        @if ($openFormHistory)
         <div class="fixed inset-0 z-50 flex mt-0 top-0 justify-center bg-black bg-opacity-100">
                <div class="bg-white rounded-lg shadow-lg min-w-full p-6 min-sm:mt-10">
                    <h3 class="py-10 text-lg font-semibold text-gray-700">Catatan Restok/History</h3>
                    {{-- <p class="text-sm text-gray-700 mb-6"> --}}
                        {{-- Are you sure you want to delete this expense? This action cannot be undone. --}}
                    {{-- </p> --}}


                    <div class="w-full h-screen flex flex-col mb-4 justify-start mx-auto">
                        {{-- <div> {{count($stokHistoris ?? []) }}</div> --}}

                        <form enctype="multipart/form-data" class="w-full px-4">
                            <div class="w-full max-h-[600px] mb-4 overflow-auto">
                                <table class="w-full px-4 py-2 border-collapse ">
                                    <thead class=" sticky top-0 z-50  bg-gray-300 w-full px-4 py-2">
                                    <tr>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">id</th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">Produk Id</th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">Description</th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">
                                            Last Stok In/ Masuk
                                            <input type="hidden"
                                            wire:model.live='selectedProdukId'
                                            />

                                        <span class="text-center">
                                        <br>total:{{ App\Models\Stok::getStokIn($selectedProdukId ?? '0') ?? '0'}}

                                            </span>
                                        </th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">
                                            Stok Out/ Keluar
                                        <span>
                                            <br>{{ $stokOuts }}
                                        </span>
                                        </th>

                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">
                                            Stok/Tersedia

                                        <span class="text-center">
                                        <br>Stok:{{ App\Models\Stok::get_lastStok($selectedProdukId ?? '0') ?? '0'}}

                                            </span>
                                        </th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-center">Notes/Catatan</th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">Created At </th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">Update At </th>
                                        <th class=" sticky z-50 py-4 px-2 text-sm text-left">Action </th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($stokHistoris as $index => $produkList )

                                        <tr class="py-4 border-gray-700 border-b">
                                        <td class=" px-2  py-2 text-left "> {{ $index+1 }} </td>
                                        <td class=" px-2  py-2 text-left "> {{ $produkList['produk_id'] ?? '' }} </td>
                                        <td class=" px-2  py-2 text-left ">
                                        <input
                                        type="hidden"
                                        wire:model.live="stokDescription.{{ $produkList['produk_id'] }}"
                                        />
                                        <span
                                        class="px-2 py-2 "
                                        >
                                        {{ $produkList['description'] ?? '' }}
                                            {{-- <input type="hidden" --}}
                                            {{-- wire:model="stokDescription.{{ $produkList->id }}" --}}
                                            {{-- value="{{ $produkList->description }}"> --}}
                                        </span>
                                        </td>

                                        <td class=" px-2 py-2">

                                        <input type="text"
                                            disabled
                                            wire:key="stok_in.{{ $produkList['produk_id'] }}"
                                            {{-- wire:model.live="stok_in.{{ $produkList['produk_id'] }}" --}}
                                            {{-- wire:change="hitungqty($produkList->produk_id,$value)" --}}
                                            class="rounded-lg w-20 px-2 py-2"
                                            value="{{ $produkList['stok_in'] }}"
                                        >
                                        </td>
                                        <td class=" px-2 py-2">

                                        <input type="text"
                                        disabled
                                        wire:model.live="stok_out.{{ $produkList['produk_id']}}"
                                        class="rounded-lg w-20 px-2 py-2"
                                        {{-- value="{{ $produkList['stok_out'] }}" --}}
                                        {{-- value="{{ App\Models\Transaksi::sumQtyOrder($produkList['produk_id'])}}" --}}

                                        >
                                        </td>

                                            <td
                                                class="px-2  text-left"
                                                >
                                                <input type="text"
                                                disabled
                                                wire:key="stok.{{ $produkList['produk_id'] }}"
                                                {{-- wire:model.live="stok.{{ $produkList['produk_id'] }}" --}}
                                                class="rounded"
                                                value="{{ $produkList['stok'] }}"
                                                >
                                            </td>
                                        <td class="px-2  text-center">
                                            {{ $produkList['notes'] ??'' }}
                                        </td>

                                        <td class="px-2  text-left" >
                                            {{ \Carbon\Carbon::parse($produkList['created_at'])
                                            ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                            ->format('d-M-Y H:i:s') }}
                                        </td>

                                        <td class="px-2  text-left">
                                            {{ \Carbon\Carbon::parse($produkList['created_at'])
                                            ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                            ->format('d-M-Y H:i:s') }}

                                        </td>

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>



                        </form>
                        <div class="text-center bg-gray-700 z-50">
                            <button
                                type="button"
                                wire:click="exitHistoris()"
                                wire:target="exitHistoris"
                                {{-- wire:click="openModalStok" --}}
                                wire:loading.attr="disabled"
                                class="rounded-lg bg-green-300 px-4 py-2 z-50"
                            >
                                    Exit History
                            </button>
                        </div>


                    </div>




                </div>


            </div>
        @endif


</div>


<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('focus-dp', () => {
        document.getElementById('dp').focus();
    });
});

function formatRupiah(el) {
    let angka = el.value.replace(/[^,\d]/g, '').toString();
    let split = angka.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    el.value = (split[1] != undefined ? rupiah + ',' + split[1] : rupiah);
}
</script>
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('stok-debug', (event) => {
            console.log('Stock History:', event.data);
        });
    });
</script>

<script>
    document.addEventListener('livewire:init', () => {

    Livewire.on('focus-stok', (event) => {

        setTimeout(() => {

            const input = document.getElementById(
                'inputStok_in-' + event.produkId
            );

            input?.focus();
            input?.select();

        }, 100);

    });

});
</script>


</div>
