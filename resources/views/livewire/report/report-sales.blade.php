<div class="py-4">
    <div class="w-full h-full  px-4">
        {{-- <div class="w-full text-center py-4 "> --}}
            {{-- <h2 class="font-bold flex flex-col-1">Sales Report</h3> --}}
       {{-- </div> --}}
           <div class="flex w-[900px] mx-auto">
                <div class="w-full flex flex-row justify-between items-center gap-4 mb-2">

                    <!-- Left -->
                    <div class="flex items-left md:items-center">
                        <h2 class="font-bold text-xl text-gray-600">Sales Report</h2>
                    </div>

                    <!-- Right -->
                    {{-- <div class="flex max-sm:flex-col max-sm:justify-start max-sm:items-start md:items-between md:justify-end gap-2"> --}}
                    <div class=" w-full flex flex-col ml-16 md:flex-row justify-star items-start md:justify-end md:items-start gap-2 text-xs mb-2 mr-8">

                        {{-- <input
                            type="text"
                            wire:model.live="filterSearch"
                            class="rounded-lg"
                            placeholder="Search..."
                        > --}}

                        <input
                            type="date"
                            wire:model.live="filterDate"
                            class="rounded-lg"
                        >
                         <select wire:model.live="filterMonth" class="rounded-lg">
                            <option value="">All Months</option>
                            @foreach(range(1, 12) as $month)
                                <option value="{{ sprintf('%02d', $month) }}">
                                    {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                                </option>
                            @endforeach
                        </select>

                        <select wire:model.live="filterYear" class="rounded-lg">
                            @foreach(range(date('Y'), date('Y') - 5) as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>


        </div>

            <div class=" flex max-sm:flex-col h-[600px] bg-gray-500 mx-auto md:w-[900px] p-4 rounded-lg ">
                <div class=" h-full overflow-y-auto bg-white w-full">
                        <table class=" w-full mx-auto py-4 mb-6">
                            <thead class="w-full top-0 py-4 z-55 sticky bg-gray-300">
                                <tr>
                                    <th class="sticky top-0 px-4 py-4 text-center">Id.</th>
                                    <th class="sticky top-0 px-4 py-4 text-center">Date</th>
                                    <th class="sticky top-0 px-4 py-4 text-center"
                                    >
                                    Count Transaksi<br>
                                    {{ number_format($totaltransaksiCount,0,','.',') }}

                                </th>
                                    {{-- <th class="sticky top-0 px-4 py-2 text-right">Sales</th> --}}
                                    {{-- <th class="sticky top-0 px-4 py-2 text-right">Discount</th> --}}
                                    <th class="sticky top-0 px-4 py-4 text-right"
                                    >
                                    Net Sales<br>
                                    {{ number_format($totalNetSales,0,','.',')}}
                                </th>

                                </tr>
                            </thead>
                                <tbody>
                                    @foreach($netSales as $index => $sales)
                                    <tr class=" border-b border-gray-300">
                                        <td class="text-center px-2 py-2">{{ $index+1 }}</td>
                                        {{-- <td class="text-center px-2 py-2">{{ date($sales->tanggal,'dd/mm/yyyy') }}</td> --}}
                                        <td class="text-center px-2 py-2"> {{ \Carbon\Carbon::parse($sales->tanggal)->format('d/m/Y') }}</td>
                                        <td class="text-center px-2 py-2">{{ $sales->transaksiCount }}</td>
                                        {{-- <td class="text-right px-2 py-2">{{ $sales->total }}</td> --}}
                                        {{-- <td class="text-right px-2 py-2">{{ $sales->discount }}</td> --}}
                                        <td class="text-right pr-4 py-2">{{ number_format($sales->NetSales,0,','.',')}}</td>
                                    </tr>
                                    @endforeach

                                </tbody>
                        </table>
                </div>
            </div>

    </div>
</div>
