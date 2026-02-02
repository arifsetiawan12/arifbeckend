<!-- Summary -->
@if(isset($data['summary']))
<div class="summary">
    <div class="summary-item">
        <div class="value text-green">Rp {{ number_format($data['summary']['total_revenue']) }}</div>
        <div class="label">Total Revenue</div>
    </div>
    <div class="summary-item">
        <div class="value text-blue">{{ number_format($data['summary']['total_tickets']) }}</div>
        <div class="label">Total Tiket Terjual</div>
    </div>
    <div class="summary-item">
        <div class="value">{{ number_format($data['summary']['total_orders']) }}</div>
        <div class="label">Total Pesanan</div>
    </div>
    <div class="summary-item">
        <div class="value">{{ number_format($data['summary']['total_events']) }}</div>
        <div class="label">Event Aktif</div>
    </div>
</div>
@endif

<!-- Sales Table -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Event</th>
            <th>Tanggal Event</th>
            <th>Lokasi</th>
            <th class="text-center">Tiket Terjual</th>
            <th class="text-center">Total Pesanan</th>
            <th class="text-right">Revenue</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data['data'] as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td class="font-bold">{{ $item['event']->nama_event }}</td>
            <td>{{ \Carbon\Carbon::parse($item['event']->tanggal_event)->format('d/m/Y') }}</td>
            <td>{{ $item['event']->lokasi }}</td>
            <td class="text-center">
                <span class="badge badge-blue">{{ number_format($item['total_tickets']) }}</span>
            </td>
            <td class="text-center">{{ number_format($item['total_orders']) }}</td>
            <td class="text-right font-bold text-green">Rp {{ number_format($item['total_revenue']) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center" style="padding: 40px;">
                <strong>Tidak ada data penjualan pada periode ini</strong>
            </td>
        </tr>
        @endforelse
    </tbody>
    @if($data['data']->count() > 0)
    <tfoot style="border-top: 2px solid #374151;">
        <tr>
            <td colspan="4" class="font-bold">TOTAL</td>
            <td class="text-center font-bold">{{ number_format($data['summary']['total_tickets']) }}</td>
            <td class="text-center font-bold">{{ number_format($data['summary']['total_orders']) }}</td>
            <td class="text-right font-bold text-green">Rp {{ number_format($data['summary']['total_revenue']) }}</td>
        </tr>
    </tfoot>
    @endif
</table>

@if($data['data']->count() > 0)
<!-- Analysis -->
<div style="margin-top: 30px; padding: 20px; background: #f9fafb; border-radius: 8px;">
    <h3 style="margin-bottom: 15px; font-size: 16px; font-weight: bold;">📊 Analisis Penjualan</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <strong>Event Terlaris:</strong><br>
            @php
                $topEvent = $data['data']->sortByDesc('total_revenue')->first();
            @endphp
            {{ $topEvent['event']->nama_event }}<br>
            <span class="text-green">Rp {{ number_format($topEvent['total_revenue']) }}</span>
        </div>
        <div>
            <strong>Rata-rata Revenue per Event:</strong><br>
            <span class="text-green">Rp {{ number_format($data['summary']['total_revenue'] / $data['summary']['total_events']) }}</span>
        </div>
    </div>
</div>
@endif