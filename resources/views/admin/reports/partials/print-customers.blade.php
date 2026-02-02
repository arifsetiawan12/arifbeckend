<!-- Customers Table -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Customer</th>
            <th>Email</th>
            <th>No. Telepon</th>
            <th class="text-center">Total Pesanan</th>
            <th class="text-center">Total Tiket</th>
            <th class="text-right">Total Pengeluaran</th>
            <th class="text-center">Bergabung</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data['data'] as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td class="font-bold">{{ $item['customer']->name }}</td>
            <td>{{ $item['customer']->email }}</td>
            <td>{{ $item['customer']->no_telepon ?: '-' }}</td>
            <td class="text-center">{{ number_format($item['total_orders']) }}</td>
            <td class="text-center">
                <span class="badge badge-blue">{{ number_format($item['total_tickets']) }}</span>
            </td>
            <td class="text-right font-bold text-green">Rp {{ number_format($item['total_spent']) }}</td>
            <td class="text-center">{{ $item['customer']->created_at->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center" style="padding: 40px;">
                <strong>Tidak ada data customer</strong>
            </td>
        </tr>
        @endforelse
    </tbody>
    @if($data['data']->count() > 0)
    <tfoot style="border-top: 2px solid #374151;">
        <tr>
            <td colspan="4" class="font-bold">TOTAL</td>
            <td class="text-center font-bold">{{ number_format($data['data']->sum('total_orders')) }}</td>
            <td class="text-center font-bold">{{ number_format($data['data']->sum('total_tickets')) }}</td>
            <td class="text-right font-bold text-green">Rp {{ number_format($data['data']->sum('total_spent')) }}</td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>

@if($data['data']->count() > 0)
<!-- Analysis -->
<div style="margin-top: 30px; padding: 20px; background: #f9fafb; border-radius: 8px;">
    <h3 style="margin-bottom: 15px; font-size: 16px; font-weight: bold;">👥 Analisis Customer</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <strong>Customer Terbaik:</strong><br>
            @php
                $topCustomer = $data['data']->first();
            @endphp
            {{ $topCustomer['customer']->name }}<br>
            <span class="text-green">Rp {{ number_format($topCustomer['total_spent']) }}</span>
        </div>
        <div>
            <strong>Rata-rata Pengeluaran:</strong><br>
            <span class="text-green">Rp {{ number_format($data['data']->avg('total_spent')) }}</span>
        </div>
    </div>
</div>
@endif