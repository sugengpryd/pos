<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto">
            <div class=" flex flex-row justify-between items-center bg-transparent overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex flex-col justify-start items-start p-2 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
                <div class="flex flex-col justify-end items-end p-2 text-gray-900">
                    {{-- {{ $notif == '1' ? 'New Updates Available' : ''  }} --}}
                </div>

            </div>
        </div>
    </div>
    <div class=" grid w-full h-screen  py-4 px-4 justify-center items-center pb-2 mx-auto ">
            {{-- <div class="flex flex-row justify-between items-center gap-2 mb-4 "> --}}
            <div class=" w-full grid  grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 md:gap-6 justify-center items-center">
                <a href="{{ route('Produk') }}">

                <div class=" w-full text-center flex flex-col flex-wrap py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class=" bg-teal-400 rounded-xl flex flex-row flex-shrink-0 min-w-20 min-h-20 md:w-52 md:h-52  sm:w-32 sm:h-32">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/9.png">


                    </div>
                    <span class="font_card text-center text-xs p-2">Produk</span>
                </div>
                </a>
                <a href="{{ route('Kategori') }}">

                <div class="flex flex-col flex-wrap py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400 rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/2.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Menu Kategori</span>

                </div>
                </a>

                <a href="{{ route('Menu') }}">

                <div class="flex flex-col flex-wrap py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32  ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/10.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Menu</span>

                </div>
                </a>
                <a href="{{ route('Pos') }}">

                <div class="flex flex-col flex-wrap py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/pos.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">POS</span>

                </div>
                </a>
                <a href="{{ route('Transaksi') }}">

                <div class="flex flex-col flex-wrap py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/4.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Transaksi</span>

                </div>
                </a>

            {{-- </div> --}}
            {{-- </div> --}}
                {{-- <div class="flex flex-row justify-between items-center gap-2"> --}}
            {{-- <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-2 md:gap-2 justify-center w-full h-screen py-4 px-4 items-center pb-2 mx-auto "> --}}

                <a href="{{ route('Delivery') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/delivery.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Delivery</span>

                </div>
                </a>

                <a href="{{ route('Discount') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/5.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Discount</span>

                </div>
                </a>

                <a href="{{ route('Ppn') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/6.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Ppn</span>

                </div>
                </a>
                <a href="{{ route('Payment') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32 ">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/7.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Payment</span>

                </div>
                </a>
                <a href="{{ route('Customer') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/8.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Customer</span>

                </div>
                </a>
                <a href="{{ route('reportingDashboard') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/salesreport.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Reporting</span>

                </div>
                </a>
                <a href="{{ route('settings') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/settings.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Settings</span>

                </div>
                </a>
                @if(Auth::id()== '1')
                <a href="{{ route('adminPage') }}">

                <div class="flex flex-col md:flex-col py-4 px-2 justify-center items-center hover:shadow-teal-700 bg-slate-400 shadow-xl shadow-teal-400  rounded-xl">
                    <div class="bg-teal-400  rounded-xl flex flex-row min-w-20 min-h-20 md:w-52 md:h-52 sm:w-32 sm:h-32">
                        <img class="px-2 py-2 object-contain w-full h-full" src="storage/logo/settings.png">

                    </div>
                    <span class="font_card text-center text-xs p-2">Admin Page</span>

                </div>
                </a>
                @endif
            </div>

        </div>
</x-app-layout>
