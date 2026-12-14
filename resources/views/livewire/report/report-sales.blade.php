<div class="py-4">
    <div class="w-full h-full  px-4">
       <div class="w-full text-center py-4 ">
            <h2 class="font-bold">Sales Report</h3>
       </div>
            <div class="max-h-[400] w-full">
                <div class=" h-screen overflow-y-auto px-8 mx-auto">
                    <table class="w-[1280px] mx-auto px-4">
                        <thead class="top-0 p-4 z-55 sticky bg-white">
                            <tr>
                                <th class="sticky top-0 px-4 py-2 text-center">Id.</th>
                                <th class="sticky top-0 px-4 py-2 text-center">Date</th>
                                <th class="sticky top-0 px-4 py-2 text-center">Batch Id</th>
                                <th class="sticky top-0 px-4 py-2 text-right">Sales</th>
                                <th class="sticky top-0 px-4 py-2 text-right">Discount</th>
                                <th class="sticky top-0 px-4 py-2 text-right">Net Sales</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($netSales as $index => $sales)
                            <tr class=" border-b border-white">
                                <td class="text-center px-2 py-2">{{ $index+1 }}</td>
                                <td class="text-center px-2 py-2">{{ $sales->created_at }}</td>
                                <td class="text-center px-2 py-2">{{ $sales->batch_id }}</td>
                                <td class="text-right px-2 py-2">{{ $sales->total }}</td>
                                <td class="text-right px-2 py-2">{{ $sales->discount }}</td>
                                <td class="text-right px-2 py-2">{{ $sales->NetSales }}</td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

    </div>
</div>
