<div class="py-8 px-4">
    <div class="w-full px-4 bg-white">
        <div class="w-full text-lg text-lime-700 pl-4 text-bold py-4 " >
            <header>
                <h3 class="text-xl font-bold text-gray-800">Payment</h3>
            </header>

        </div>
    </div>
    <div class="flex flex-col justify-start items-start px-4 bg-white  ">
        <div class="flex flex-col md:flex-row justify-start items-start mb-2 gap-4">
            <input type="text"
             wire:model.live="searchFilter"
             class="rounded-lg text-xs"
            >
            <select class="rounded-lg text-xs"
            wire:model.live="selectPayment"
            >
                <option value="">Payment tipe</option>
                @foreach ($tipePayment as $index => $tipePayments )
                <option value="{{ $tipePayments->tipe_payment }}">{{$tipePayments->tipe_payment}}</option>

                @endforeach
            </select>

            <select class="rounded-lg text-xs"
            wire:model.live="dateFilter"
            >
                <option value="">Created At</option>
                @foreach ($createdAt as $index => $createdat )
                <option value="{{ $createdat }}">{{$createdat}}</option>

                @endforeach
            </select>
        </div>
        <div class="w-full h-[600px] top-0 overflow-auto px-2 bg-white">
            <div class="w-full flex-row justify-start">
                <div class="flex w-full flex-col h-screen justify-start">
                    <table class="w-full border-collapse" >
                        <thead class="sticky top-0 z-55 bg-gray-800 text-white" >
                            <th class="sticky py-2">Id</th>
                            <th class="sticky py-2">BatchId</th>
                            <th class="sticky py-2 text-right">
                                Total<br>
                                <span class="text-xs ">{{ number_format($total, 0, ',', '.') }}</span>

                            </th>
                            <th class="sticky py-2 text-right">
                                Discount<br>
                                 <span class="text-xs ">{{number_format( $discount,0,',','.') }}</span>
                            </th>
                            <th class="sticky py-2 text-right">
                                SalesTax<br>
                                <span class="text-xs ">0</span>
                            </th>
                            <th class="sticky py-2 text-right">
                                Delivery<br>
                                <span class="text-xs ">{{number_format( $totalDelivery,0,',','.') }}</span>
                            </th>

                            <th class="sticky py-2 text-right">
                                GrandTotal<br>
                                <span class="text-xs ">{{ number_format($grandtotal, 0, ',', '.') }}</span>
                            </th>
                            <th class="sticky py-2 text-right">
                                Nominal Payment<br>
                                {{-- <span class="text-xs ">{{ number_format($nominal, 0, ',', '.') }}</span> --}}
                            </th>


                            <th class="sticky ">
                                Payment
                            <span></span>
                            </th>
                            <th class="sticky">
                                Invoice
                            <span></span>
                            </th>
                            <th class="sticky">flaq</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                        </thead>
                        <tbody>
                            @foreach ($payment as $index => $payments )

                            <tr class="border border-b-gray-400 text-xs">
                                <td class="px-2 py-2 text-center">{{ $index+1 }}</td>
                                <td class="px-2 py-2 text-center">{{ $payments->batch_id }}</td>
                                <td class="px-2 py-2 text-right">{{ $payments->total}}</td>
                                <td class="px-2 py-2 text-right">{{ $payments->discount }}</td>
                                <td class="px-2 py-2 text-right">{{ $payments->pph }}</td>
                                <td class="px-2 py-2 text-right">{{ App\Models\pengiriman::get_pengiriman($payments->batch_id) ?? '0' }}</td>
                                <td class="px-2 py-2 text-right">{{ $payments->grandtotal }}</td>
                                <td class="px-2 py-2 text-right">{{ $payments->nominal }}</td>
                                <td class="px-2 py-2 text-center">{{ $payments->tipe_payment }}</td>
                                <td class="px-2 py-2 text-center">
                                @if(!empty($payments->invoice_path))
                                <a href="{{ asset("storage/" .$payments->invoice_path) }}" target="_blank" class="text-blue-600 hover:underline">View</a>
                                @else
                                    <span class="text-gray-400 italic">No Invoice</span>
                                @endif
                                </td>
                                <td class="px-2 py-2 text-center">{{ $payments->flaq }}</td>
                                <td class="px-2 py-2 text-center">
                                    {{-- {{ $payments->created_at }} --}}
                                     {{ \Carbon\Carbon::parse($payments->created_at)
                                    ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                    ->format('d-m-Y H:i:s') }}
                                </td>
                                <td class="px-2 py-2 text-center">
                                    {{-- {{ $payments->created_at }} --}}
                                     {{ \Carbon\Carbon::parse($payments->updated_at)
                                    ->timezone(auth()->user()->timezone ?? 'Asia/Jakarta')
                                    ->format('d-m-Y H:i:s') }}
                                </td>

                            </tr>

                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
     </div>


</div>
