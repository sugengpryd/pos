<div class="py-8">
    <div class="w-full flex-col px-2">
        <div class=" w-full text-lg text-lime-700 pl-4 text-bold py-4">
            <h3>Transaction History</h3>
        </div>
        <div class="flex flex-col md:flex-row w-full justify-center items-start gap-4 mb-2 ">

            <div class="flex flex-col w-25 justify-center items-center">
                <select
                wire:model.live="FilterBatchId"
                class="w-full rounded-xl text-xs">
                    <option value="">Filter BatchId</option>
                    @foreach ($batchId as $batch )
                    <option value="{{ $batch }}">{{ $batch }}</option>
                    @endforeach

                </select>
            </div>

            <div class="flex flex-col w-25 justify-center items-center">
                <select
                wire:model.live="FilterMenu"
                class="w-full rounded-xl text-xs"
                >
                    <option value="">Filter By Menu</option>
                    @foreach ($menuId as $menu )
                    <option value="{{ $menu }}">{{App\Models\Menu::get_name($menu)}}</option>
                    {{-- <option value="{{ $menu }}">{{$menu}}</option> --}}
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col w-25 justify-center items-center">
                <select
                wire:model.live="FilterCustomer"
                class="w-full rounded-xl text-xs">
                    <option value="">Filter By Customer</option>
                    @foreach ($customerId as $customerids )

                    <option value="{{ $customerids }}">{{ App\Models\Customer::getCustomer($customerids,Auth::id()) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col w-25 justify-center items-center">
                <select
                wire:model.live="FilterStatus"
                class="w-full rounded-xl text-xs">
                    <option value="">Filter By Status</option>
                    @foreach ($status as $status )

                    <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col w-25 justify-center items-center">
                {{-- <div>@dump($Fmonth)</div> --}}
                <select
                wire:model.live="FilterMonth"
                class="w-full rounded-xl text-xs">
                    <option value="">Filter By Month</option>
                     @foreach ($Fmonth as $months)
                        <option value="{{$months->month_year}}">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $months->month_year)->format('F Y') }}
                            {{-- {{ $months->month_year }} --}}
                        </option>
                    @endforeach
                    {{--
                    @foreach ($Fmonth as $months )
                    <option value="{{ \Carbon\Carbon::parse($months)->format('Y-m') }}">
                            {{ \Carbon\Carbon::parse($months)->format('F Y') }}
                    </option>
                    @endforeach --}}
                </select>
            </div>
            <div class="flex flex-col w-25 justify-center items-center">
                <select
                wire:model.live="FilterDate"
                class="w-full rounded-xl text-xs">
                    <option value="">Filter By Date</option>
                    @foreach ($created_at as $created_at )

                    <option value="{{ $created_at }}">{{ $created_at}}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col w-20 justify-end items-wrap" >
                    {{-- <button --}}
                     {{-- onclick="window.open('{{ route('printTransaksi') }}?data={{ urlencode(json_encode($transaksi)) }}', '_blank')" --}}
                    {{-- onclick="window.open('{{route('printTransaksi',[$transaksi])}}','_blank')" --}}
                    {{-- onclick="window.open('{{route('printTransaksi,[$transaksi])}}','_blank')" --}}
                    {{-- class="bg-blue-400  p-2 text-sm px-4 rounded-lg shadow-lg shadow-blue-400" --}}
                    {{-- >Print --}}
                {{-- </button> --}}
                <form action="{{ route('printTransaksi') }}" method="POST" target="_blank">
                    @csrf

                    <input type="hidden" name="data"
                        value="{{ json_encode($transaksi) }}">

                    <button
                        type="submit"
                        class="bg-blue-400 p-2 text-sm px-4 rounded-lg shadow-lg shadow-blue-400">
                        Print
                    </button>
                </form>
            </div>

        </div>

    </div>

    <div class="w-full p-2 bg-white">
                {{-- <div class="flex flex-col min-w-[350px] top-0 md:flex-col h-screen justify-start items-start md:justify-center md:items-center px-2 mt-2 pb-10 overflow-auto"> --}}
                <div id="printArea" class=" printArea flex flex-col h-[600px] px-2 min-w-[350px] top-0 overflow-auto">
                    <div class="printHeader text-lg text-bold">Data Transaksi</div>
                    <table  class="w-full">
                        <thead class="sticky py-0 top-0 bg-gray-400 z-55">
                          <tr>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm">Id</th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm text-left"
                                >
                                Batch_id<br>
                                <span class="text-sm text-gray-500">count#{{ $countBatch_Id }}</span>

                            </th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm text-left">Menu Description</th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm text-center">Qty
                                <br>
                                <span class="text-gray-500"> {{ $qty}}</span>
                            </th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm text-right">Selling Price</th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-right text-sm">Total
                                <br>
                                <span class="text-gray-500"> {{ number_format($total),0,'.'.'.' }}</span>
                            </th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm text-left">Customer</th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm text-center">Status</th>
                            <th class="sticky top-0 bg-gray-400 py-1 px-4 text-sm">Created At</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $index => $transaksis)
                            <tr class="border border-b-black">
                                <td class="py-2 px-2 text-xs">{{ $index+1 }}</td>
                                <td class="py-2 px-2 text-xs text-left">{{ $transaksis->batch_id }}</td>
                                <td class="py-2 px-2 text-xs">{{ App\Models\Menu::get_name($transaksis->menu_id) }}</td>
                                <td class="py-2 px-2 text-xs text-center">{{ $transaksis->qty }}</td>
                                <td class="py-2 px-2 text-xs text-right">{{ $transaksis->sellingPrice }}</td>
                                <td class="py-2 px-2 text-xs text-right">{{ $transaksis->total }}</td>
                                <td class="py-2 px-2 text-xs text-left">
                                    {{ App\Models\Customer::getCustomer($transaksis->customer_Id,Auth::id()) }}

                                </td>
                                <td class="py-2 px-2 text-xs text-center">{{ $transaksis->flaq }}</td>
                                <td
                                class="py-2 px-2 text-xs text-center"
                                >
                                 {{ \Carbon\Carbon::parse($transaksis->created_at)
                                    ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                    ->format('d-m-Y H:i:s') }}
                                {{-- {{ $transaksis->created_at }} --}}

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
        </div>

    <script>
        function printDiv(divid) {
            let printContents = document.getElementById(divid).innerHTML;
            let originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;

            // Optional: reload page to restore original JS bindings/listeners
            location.reload();
        }
</script>

</div>

