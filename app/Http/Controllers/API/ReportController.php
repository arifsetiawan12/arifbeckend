<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pemesanan;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Dashboard Statistics
    public function dashboard(Request $request)
    {
        $userId = $request->user()->id;
        $role = $request->user()->role;

        if ($role === 'customer') {
            $stats = [
                'total_pemesanan' => Pemesanan::where('user_id', $userId)->count(),
                'total_tiket' => Tiket::whereHas('pemesanan', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->count(),
                'tiket_active' => Tiket::whereHas('pemesanan', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->where('status_tiket', 'active')->count(),
                'tiket_used' => Tiket::whereHas('pemesanan', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->where('status_tiket', 'used')->count()
            ];
        } else {
            $stats = [
                'total_events' => Event::count(),
                'total_pemesanan' => Pemesanan::count(),
                'total_revenue' => Pemesanan::where('status_pembayaran', 'paid')->sum('total_harga'),
                'total_tiket_terjual' => Pemesanan::where('status_pembayaran', 'paid')->sum('jumlah_tiket'),
                'tiket_terpakai' => Tiket::where('status_tiket', 'used')->count()
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    // Sales Report
    public function salesReport(Request $request)
    {
        $query = Pemesanan::with(['event', 'user', 'kategoriTiket'])
            ->where('status_pembayaran', 'paid');

        if ($request->has('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal_pesan', [$request->start_date, $request->end_date]);
        }

        $pemesanan = $query->get();

        $summary = [
            'total_transaksi' => $pemesanan->count(),
            'total_tiket' => $pemesanan->sum('jumlah_tiket'),
            'total_revenue' => $pemesanan->sum('total_harga')
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => $summary,
                'transactions' => $pemesanan
            ]
        ]);
    }

    // Attendance Report
    public function attendanceReport($eventId)
    {
        $event = Event::find($eventId);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }

        $totalTiket = Tiket::whereHas('pemesanan', function($q) use ($eventId) {
            $q->where('event_id', $eventId)
              ->where('status_pembayaran', 'paid');
        })->count();

        $tiketTerpakai = Tiket::whereHas('pemesanan', function($q) use ($eventId) {
            $q->where('event_id', $eventId);
        })->where('status_tiket', 'used')->count();

        $tiketBelumDigunakan = $totalTiket - $tiketTerpakai;

        $persentaseKehadiran = $totalTiket > 0 ? ($tiketTerpakai / $totalTiket) * 100 : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'event' => $event,
                'total_tiket_terjual' => $totalTiket,
                'total_hadir' => $tiketTerpakai,
                'belum_hadir' => $tiketBelumDigunakan,
                'persentase_kehadiran' => round($persentaseKehadiran, 2)
            ]
        ]);
    }

    // Event Performance
    public function eventPerformance()
    {
        $events = Event::withCount([
            'pemesanans as total_sold' => function($q) {
                $q->where('status_pembayaran', 'paid')
                  ->select(DB::raw('SUM(jumlah_tiket)'));
            }
        ])
        ->withSum([
            'pemesanans as total_revenue' => function($q) {
                $q->where('status_pembayaran', 'paid');
            }
        ], 'total_harga')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }
}