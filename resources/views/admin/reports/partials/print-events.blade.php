<!-- Events Table -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Event</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th class="text-center">Kapasitas</th>
            <th class="text-center">Terjual</th>
            <th class="text-center">Okupansi</th>
            <th class="text-right">Revenue</th>
            <th class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data['data'] as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td class="font-bold">{{ $item['event']->nama_event }}</td>
            <td>{{ \Carbon\Carbon::parse($item['event']->tanggal_event)->format('d/m/Y') }}</td>
            <td>{{ $item['event']->lokasi }}</td>
            <td class="text-center">{{ number_format($item['total_capacity']) }}</td>
            <td class="text-center">
                <span class="badge badge-blue">{{ number_format($item['total_tickets_sold']) }}</span>
            </td>
            <td class="text-center">{{ $item['occupancy_rate'] }}%</td>
            <td class="text-right font-bold text-green">Rp {{ number_format($item['total_revenue']) }}</td>
            <td class="text-center">
                @if($item['event']->status === 'open')
                    <span class="badge badge-green">Buka</span>
                @elseif($item['event']->status === 'closed')
                    <span class="badge">Tutup</span>
                @else
                    <span class="badge badge-red">Batal</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center" style="padding: 40px;">
                <strong>Tidak ada data event</strong>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@if($data['data']->count() > 0)
<!-- Analysis -->
<div style="margin-top: 30px; padding: 20px; background: #f9fafb; border-radius: 8px;">
    <h3 style="margin-bottom: 15px; font-size: 16px; font-weight: bold;">📊 Analisis Event</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <strong>Event Terlaris:</strong><br>
            @php
                $topEvent = $data['data']->sortByDesc('total_revenue')->first();
            @endphp
            {{ $topEvent['event']->nama_event }}<br>
            <span class="text-green">{{ $topEvent['total_tickets_sold'] }} tiket terjual</span>
        </div>
        <div>
            <strong>Rata-rata Okupansi:</strong><br>
            <span class="text-blue">{{ round($data['data']->avg('occupancy_rate'), 1) }}%</span>
        </div>
    </div>
</div>
@endif