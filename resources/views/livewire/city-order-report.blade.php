<div>
    <div class="mb-6 flex justify-between items-center pr-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Order per Kota</h2>
            <p class="text-gray-600 mt-1">Daftar kota dengan total nominal order lebih dari 10 Juta</p>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow mt-4">
        <table class="min-w-full text-sm text-left align-middle border-collapse divide-y divide-gray-200">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase">Nama Kota</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase text-center">Jumlah Order</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase text-right">Total Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($reports as $report)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $report->city }}</td>
                        <td class="px-6 py-4 text-center text-gray-500 whitespace-nowrap">{{ $report->total_orders }}</td>
                        <td class="px-6 py-4 text-right text-gray-500 whitespace-nowrap">Rp {{ number_format($report->total_nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data kota dengan total order melebihi 10 Juta.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
