<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
    </style>
    </head>

    <div class="w-full flex flex-col justify-center items-center ">
        <div class= "w-full text-center font-bold text-lg py-10"  > Data Transaksi</div>

        <table>
            <thead class="py-4 px-4 bg-gray-300">
                <tr >
                    <th class="py-2  text-center w-32">No.</th>
                    <th class="py-2  text-center w-32">Batch Id</th>
                    <th class="py-2  text-center w-60">Menu Description</th>
                    <th class="py-2  text-center w-32">Qty</th>
                    <th class="py-2  text-right w-32">Selling Price</th>
                    <th class="py-2  text-right w-32">Total</th>
                    <th class="py-2  text-center w-32">Customer</th>
                    <th class="py-2  text-center w-32">Flaq</th>
                </tr>
            </thead>
            <tbody>
                    @foreach ($transaksi as $index =>$transaksis)

                    <tr class=" border-b  py-4">
                        <td class="text-center py-2">

                            {{ $index+1 }}
                        </td>
                        <td class="text-right py-2">
                            {{$transaksi[$index]['batch_id']}}
                        </td>
                        <td class="text-center py-2">
                            {{App\Models\Menu::get_name($transaksi[$index]['menu_id'])}}
                        </td>
                        <td class="text-center py-2">

                            {{$transaksi[$index]['qty']}}
                        </td>
                        <td class="text-right py-2">
                            {{$transaksi[$index]['sellingPrice']}}
                        </td>
                        <td class="text-right py-2">
                            {{$transaksi[$index]['total']}}
                        </td>
                        <td class="text-center py-2">
                            {{App\Models\Customer::getCustomer($transaksi[$index]['customer_Id'],Auth::id())}}
                        </td>
                        <td class="text-center py-2">
                            {{$transaksi[$index]['flaq']}}
                        </td>

                    </tr>

                @endforeach
            </tbody>
        </table>
    </div>


</html>
