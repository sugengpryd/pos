<div class="py-4 w-full mx-auto min-h-screen">
    <div class="flex flex-row justify-start items-start px-2 ml-[5px] gap-4">
        {{-- notifikasi --}}
        <div
            x-data="{ show: false, message: '',type:'success',timer:null }"

            x-on:notify.window="
                message = $event.detail.message;
                type = $event.detail.type || 'success';
                {{-- bgColor = $event.detail.color ?? 'bg-green-500'; --}}
                show = true;
                clearTimeout(timer);
                timer = setTimeout(() => show = false, 2000);
                {{-- setTimeout(() => show = false, 2000); --}}
            "
            >
            <div
                x-show="show"
                x-transition
                :class="{
                    'bg-green-500': type === 'success',
                    'bg-red-600': type === 'error',
                    'bg-yellow-500': type === 'warning',
                    'bg-blue-500': type === 'info'
                }"
                class="fixed top-5 right-5 z-[9999] bg-green-500 text-white px-5 py-3 rounded-lg shadow-lg"
            >
                <span x-text="message"></span>
            </div>
        </div>
        <div class="flex-col w-full justify-between items-center">
            <button
            wire:click="openModal"
            class="text-sm bg-blue-300 w-24 p-2 hover:bg-blue-500 rounded-xl border border-spacing-2 border-blue-400">New Menu</button>
        </div>
        <div class="flex w-full gap-4">
            <div class="flex flex-row w-full justify-end items-end gap-6 mr-8">

                <input type="text" placeholder="Search Produk or Category"
                    wire:model.live="filterSearch"
                    class="rounded-xl text-xs py-2 px-4 w-50"
                    >

                <select
                    wire:model.live="filterFlaq"
                    class="border hover:border-blue-400 py-2 px-6 w-50 rounded-xl text-xs"
                    >
                    <option value="">Filter Status</option>
                    <option value="0">Hidden</option>
                    <option value="1">Show</option>
                    </select>
            </div>
        </div>
    </div>
    <div class="w-full top-0 h-[600px] mx-auto mt-2 px-2 bg-gray-300 rounded-xl justify-start overflow-auto">
        <div class="w-full min-h-full">
            <table class=" px-4 py-2 w-full border-collapse">
                <p>Total: {{ $menu?->count() ?? '0' }}</p>
                    <thead class="sticky py-0 top-0 bg-gray-400 z-55">
                        <tr>
                            <th
                            wire:click="sortByField('id')"
                            class="cursor-pointer sticky top-0 z-50 p-4 text-left"
                            >Id
                            </th>
                            {{-- <th class=" sticky top-0 z-50 p-4 text-left">Menu Id</th> --}}
                            <th
                            class=" cursor-pointer sticky top-0 z-50 p-4 text-left"
                            wire:click="sortByField('description')"
                            >Description
                            </th>
                            {{-- <th class=" sticky top-0 z-50 p-4 text-left">Product name</th> --}}
                            <th class=" sticky top-0 z-50 p-4 text-left">Qty</th>
                            <th class=" sticky top-0 z-50  text-center">Uom</th>
                            <th
                            wire:click="sortByField('kategori')"
                            class=" cursor-pointer sticky top-0 z-50  text-center"
                            >Kategori
                            </th>
                            <th class=" sticky top-0 z-50 p-4 text-right">Selling Price</th>
                            <th class=" sticky top-0 z-50 p-4 text-center">Image</th>
                            <th class=" sticky top-0 z-50 p-4 text-center">flaq</th>
                            <th class=" sticky top-0 z-50 p-4 text-center">Action</th>
                        </tr>

                    </thead>
                <tbody class="bg-white">
                    <?php
                    $flaq='';
                    ?>
                    @foreach ($menu as $index => $menus )

                    <tr class="border-b-black border">
                        <td
                        {{-- wire:model.live="id" --}}
                        class=" p-2 text-sm "
                        {{-- >{{ $menus->id }} --}}
                        >
                        {{ $index+1 }}

                        </td>

                        <td
                        wire:model.live="description"
                        class="p-2 flex-col text-sm justify-center items-center">
                        {{ $menus->menu_id}}<br>
                        {{ $menus->description}}
                        </td>

                        {{-- <td
                        wire:model.live="uom"
                        class="p-2 text-sm ">{{ App\Models\Produk::getprodukName($menus->produk_id)}}</td> --}}

                        <td
                        wire:model.live="item_qty"
                        class="p-2 text-sm  text-center ">{{ $menus->item_qty}}</td>

                        <td
                        wire:model.live="uom"
                        class="p-2 text-sm  text-xl-center ">{{ $menus->uom}}</td>

                        <td
                        wire:model.live="kategori"
                        class="p-2 text-sm text-xl-center ">{{ $menus->kategori}}</td>

                        <td
                        wire:model.live="harga"
                        class="p-2 text-sm text-right">{{ $menus->sellingPrice}}
                        </td>

                        <td
                        wire:model.live="menuImages"
                        class="p-2 text-sm flex flex-col justify-center items-center text-blue-700"
                        >
                        @if(!empty($menus->image))
                        <img width="50px" height="50px" src="{{ 'storage/'.$menus->image }}">
                        <a href ="{{ 'storage/'.$menus->image }}" target="_blank" >View</a>
                        @endif
                        </td>

                        <td
                        wire:model="menu_visibility"
                        class="p-2 text-sm text-center "
                        >
                        {{ $menus->flaq == '1' ? 'Show' : 'Hidden' }}

                    </td>
                        <td class="p-2 text-sm text-center ">
                            <button
                                wire:click="editMenu('{{ $menus->id }}')"
                                class=" rounded-xl py-2  px-4 bg-blue-300">Edit</button>
                            <button
                            wire:click="deleteMenu('{{ $menus->menu_id }}')"
                            class=" rounded-xl py-2 px-4 bg-red-300">Delete</button>

                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>

    @if($showModal)
    {{-- <div class="fixed w-full flex justify-center items-center inset-0 z-50 mt-0 h-screen bg-black bg-opacity-50  "> --}}
        {{-- <div class=" flex flex-col min-w-[340px] h-screen md:max-w-full w-[600px] justify-start items-start mt-8 mb-8 p-2 bg-slate-300 rounded-lg shadow-lg  md:justify-center md:items-center md:overflow-auto "> --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-2 overflow-y-auto">
        <div class="relative flex flex-col w-full h-[90%] max-w-[600px] px-4 md:p-0 md:px-4 max-h-[90%] bg-slate-300 rounded-lg shadow-lg overflow-y-auto">

            <h3 class="text-lg font-semibold mb-2 pt-8 md:pt-8 bg-gray-300 top-0 z-50 sticky">
                {{ $editMode ? 'Edit Menu' : 'Create New Menu' }}
            </h3>

            <form wire:submit.prevent="save" enctype="multipart/form-data">
                {{-- form fields --}}

                <div class="flex flex-row py-2 w-full min-w-16 ">
                    <label  class="w-full text-xs">Menu ID</label>
                    <input
                    wire:model="menuId"
                    x-on:dblclick="$wire.getRandomId()"
                    type="text"
                    required
                    placeholder="Click here to get Menu Id"
                    class="w-full text-xs rounded-xl p-2 {{ $editMode ? 'bg-gray-200' : '' }}"
                     @disabled($menuId != '')
                    {{-- {{ $menuId ? 'disabled:disabled' : '' }}))" --}}
                    >
                </div>


                <div class=" flex flex-row py-2 w-full min-w-16">
                    <label  class="w-full text-xs">Menu Description</label>
                    <input
                    wire:model.live="menu_description"
                    type="text"
                    placeholder="Masukan deskripsi menu"
                    class="w-full text-xs
                     rounded-xl p-2"
                    >
                </div>

                <div class=" flex flex-row py-2 w-full min-w-16">
                    <label  class="w-full text-xs">Menu Kategori</label>
                    <select
                    wire:model.live="menu_kategori"
                    type="text"
                    class="w-full text-xs
                     rounded-xl p-2"
                     required
                    >
                    <option value="">Pilih Menu kategori</option>
                    @foreach ($kategori as $kategoris )

                    <option value="{{ $kategoris->description }}">{{ $kategoris->description }}</option>
                    {{-- <option value="pasta">Pasta</option> --}}
                    {{-- <option value="camilan">Camilan</option> --}}
                    @endforeach

                </select>

                </div>

                <div class=" flex flex-row py-2 w-full min-w-16">
                    <label class="w-full text-xs">Uom</label>
                    <select
                    wire:model="menu_uom"
                    class="w-full text-xs
                     rounded-xl p-2"
                    >
                        <option value="">Select Uom</option>
                    @foreach ($master_uom as $index => $uoms )
                        <option value="{{ $uoms->uomkode }}">{{ $uoms->uomkode }}</option>

                    @endforeach

                    </select>
                </div>

                <div class=" flex flex-row py-2 w-full min-w-16">
                    <label class="w-full text-xs">Qty</label>
                    <input
                    type="text"
                    wire:model.live="menu_qty"
                    class="w-full text-xs
                     rounded-xl p-2"
                    >
                </div>


                <div class=" flex flex-row py-2 w-full" >
                    <label class="w-full text-xs"> Selling Price</label>
                    <input
                    type="text"
                    wire:model="menu_harga"
                    class="w-full text-xs
                    rounded-xl p-2"
                    required

                     >
                     @error('menu_harga')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror

                </div>

                <div class="w-full ">
                    <div class="flex pb-1 flex-row min-w-[340px] justify-start items-start">
                        <select
                         x-data
                        wire:model.live="selectProduk"
                        wire:change="selectedProduk"
                        @change="$wire.set('selectedText', $event.target.options[$event.target.selectedIndex].text)"

                        class="p-2 text-xs border-blue-400 rounded-xl"
                        >
                            <option value=""> Pilih Produk</option>
                            @foreach ($produk as $produks )
                            <option value="{{ $produks->id }}">{{ $produks->description }}</option>

                            @endforeach
                        </select>

                            <span
                            wire:click="copyDescriptions"

                            class="text-blue-700 px-4 pt-4 underline link-info text-xs cursor-pointer"
                            >
                            Set as Menu Descriptions
                        </span>

                    </div>
                    <div class="flex flex-row w-full p-4 h-auto justify-center items-center">
                        <table class="w-full flex-col">
                            <thead class="bg-gray-400">
                                {{-- <th class="p-2 ">id</th> --}}
                                <th class="bg-gray-400 p-2 text-xs">Id</th>
                                <th class="bg-gray-400 p-2 text-xs">Item</th>
                                <th class="bg-gray-400 p-2 text-xs">Uom</th>
                                <th class="bg-gray-400 p-2 text-xs">Qty</th>
                                <th class="bg-gray-400 p-2 text-xs">Base Price</th>
                                <th class="bg-gray-400 p-2 text-xs">Action</th>
                            </thead>
                            <tbody>
                                @if (empty($items))
                                    <tr>
                                        <td colspan="6"
                                        class="w-full text-center p-4 text-xs"
                                        >Belum ada item</td>
                                    </tr>
                                @else
                                @foreach ($items as $index => $item )
                               <tr
                               wire:key="item-{{ $index }}"

                               >

                                    <td class="text-center text-xs"
                                        wire:model.live="produk_id"
                                    >
                                    {{ $item['produk_id'] }}
                                    </td>
                                    <td class="text-center text-xs">{{ $item['description'] }}</td>
                                    <td class="text-center text-xs">{{ $item['uom'] }}</td>
                                    <td
                                        class="text-center text-xs"
                                        >
                                        <select
                                        wire:model="itemQty.{{ $index }}"
                                        wire:change='changeitemQty({{ $index }})'
                                        required
                                        class="text-xs"
                                        >
                                            <option value="">qty</option>
                                            @for ($x=0;$x<=100;$x++)
                                            <option value="{{$x}}">{{ $x }}</option>
                                            @endfor
                                        </select>

                                    </td>
                                    <td class="border-2 text-center text-xs">{{ $item['harga'] }}</td>
                                    <td class="text-center text-xs">
                                        <button
                                        wire:click="removeItem({{ $index }},{{ $item['produk_id'] }})"
                                        type="button"
                                        class="text-red-700 hover:text-red-900 text-xs"
                                        >
                                        Remove
                                        </button>
                                    </td>
                                </tr>

                               @endforeach

                                @endif
                            </tbody>
                        </table>
                    </div>


                </div>

                <div class="py-2 w-full gap-8 mt-auto">
                    <label class="w-16 text-xs"> Menu Image</label>
                    <input
                    type="file"
                    wire:model.live="menu_image"
                    accept="image/*"
                    class=" text-sm rounded-xl py-4 px-4 "
                    >
                    @error('menu_image')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    {{-- Preview gambar --}}
                    @if ($menu_image && str_starts_with($menu_image->getMimeType(), 'image/'))
                        <div class="mt-4">
                            <p class="text-xs font-semibold mb-2">
                                Image Preview
                            </p>
                                {{-- $text= "{!! $menu_image->temporaryUrl() !!}; --}}

                            <img
                                {{-- src="{{ $menu_image->temporaryUrl() }}" --}}
                                src="{!! $menu_image->temporaryUrl() !!}"
                                alt="Preview file"
                                class="max-w-full max-h-28 object-contain
                                    rounded-lg border p-1"
                            >
                        </div>
                    @endif
                    {{-- Upload progress indicator --}}
                                    <div wire:loading wire:target="menu_image"
                                        class="flex items-center gap-3 mt-3 text-blue-600">

                                        <svg class="animate-spin h-6 w-6 text-blue-600"
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24">

                                            <circle class="opacity-25"
                                                    cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4"></circle>

                                            <path class="opacity-75"
                                                fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                            </path>
                                        </svg>

                                        <span>Uploading file, please wait...</span>
                                    </div>

                </div>


                <div class="py-2 w-full gap-8 mt-auto">
                    <label class="w-16 text-xs"> Visibility</label>
                    <select
                    wire:model.live="menu_visibility"
                    class="text-xs rounded-xl py-2 px-4 "
                    >
                    <option value="1" selected>Show</option>
                    <option value="0">Hidden</option>
                </select>
                </div>


                <div class="flex justify-start items-start gap-2 mt-2 mb-8 pb-4">
                    <button
                        type="button"
                        wire:click="closeOpenModal"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 text-xs rounded"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 text-xs rounded"
                    >
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
    @endif

</div>
