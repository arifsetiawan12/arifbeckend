<!-- Summary -->
@if(isset($data['summary']))
<div class="summary">
    <div class="summary-item">
        <div class="value" style="color: #eab308;">{{ number_format($data['summary']['pending']) }}</div>
        <div class="label">Pending</div>
    </div>
    <div class="summary-item">
        <div class="value text-green">{{ number_format($data['summary']['verified']) }}</div>
        <div class="label">Verified</div>
    </div>
    <div class="summary-item">
        <div class="value" style="color: #dc2626;">{{ number_format($data['summary']['rejected']) }}</div>
        <div class="label">Rejected</div>
    </div>
    <div class="summary-item">
        <div class="value text-blue">{{ number_format($data['summary']['used']) }}</div>
        <div class="label">Used</div>
    </div>
</div>
@endif

@foreach(['pending', 'verified', 'rejected', 'used'] as $status)
    @if(isset($data['data'][$status]) && $data['data'][$status]->count() > 0)
    <div class="page-break">
        <h2 style="font-size: 18px; margin-bottom: 20px; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
            📋 Tiket dengan Status: {{ ucfirst($status) }} ({{ $data['data'][$status]->count() }} tiket)
        </h2>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Customer</th>
                    <th>Event</th>
                    <th>Kategori</th>
                    <th>Tanggal Pesan</th>
                    <th class="text-right">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['data'][$status] as $index => $tiket)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $tiket->kode_tiket }}</td>
                    <td>{{ $tiket->pemesanan->user->name }}</td>
                    <td>{{ $tiket->pemesanan->event->nama_event }}</td>
                    <td>{{ $tiket->pemesanan->kategoriTiket->nama_kategori }}</td>
                    <td>{{ $tiket->pemesanan->tanggal_pesan->format('d/m/Y') }}</td>
                    <td class="text-right">Rp {{ number_format($tiket->pemesanan->total_harga) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
@endforeach

@if(array_sum($data['summary']) == 0)
<div style="text-align: center; padding: 60px 20px;">
    <div style="font-size: 48px; margin-bottom: 20px;">🎫</div>
    <h3 style="font-size: 18px; margin-bottom: 10px;">Tidak ada data tiket</h3>
    <p style="color: #6b7280;">Belum ada tiket pada periode yang dipilih</p>
</div>
@endif