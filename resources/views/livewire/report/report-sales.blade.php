<div class="py-4">
    <div class="w-full h-full  px-4">
       <div class="w-full text-center py-4 ">
            <h2 class="font-bold">Sales Report</h3>
       </div>
            <div class=" flex max-sm:flex-col h-[600px] bg-gray-500 mx-auto md:w-[900px] p-4 rounded-lg ">
                <div class=" h-full overflow-y-auto bg-white w-full">
                        <table class=" w-full mx-auto py-4 mb-6">
                            <thead class="w-full top-0 py-4 z-55 sticky bg-gray-300">
                                <tr>
                                    <th class="sticky top-0 px-4 py-4 text-center">Id.</th>
                                    <th class="sticky top-0 px-4 py-4 text-center">Date</th>
                                    <th class="sticky top-0 px-4 py-4 text-center">Count Transaksi</th>
                                    {{-- <th class="sticky top-0 px-4 py-2 text-right">Sales</th> --}}
                                    {{-- <th class="sticky top-0 px-4 py-2 text-right">Discount</th> --}}
                                    <th class="sticky top-0 px-4 py-4 text-right">Net Sales</th>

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
