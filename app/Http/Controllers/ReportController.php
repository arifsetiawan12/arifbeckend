<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Pemesanan;
use App\Models\Tiket;
use App\Models\User;
use App\Models\KategoriTiket;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index-simple');
    }

    public function salesReport(Request $request)
    {
        try {
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            // Data penjualan per event
            $salesData = Event::with(['pemesanans' => function($query) use ($startDate, $endDate) {
                    $query->whereBetween('tanggal_pesan', [$startDate, $endDate])
                          ->whereIn('status_pembayaran', ['paid', 'verified']);
                }])
                ->get()
                ->map(function($event) {
                    $totalRevenue = $event->pemesanans->sum('total_harga');
                    $totalTickets = $event->pemesanans->sum('jumlah_tiket');
                    $totalOrders = $event->pemesanans->count();
                    
                    return [
                        'event' => $event,
                        'total_revenue' => $totalRevenue,
                        'total_tickets' => $totalTickets,
                        'total_orders' => $totalOrders
                    ];
                })
                ->filter(function($item) {
                    return $item['total_orders'] > 0;
                });

            // Summary data
            $summary = [
                'total_revenue' => $salesData->sum('total_revenue'),
                'total_tickets' => $salesData->sum('total_tickets'),
                'total_orders' => $salesData->sum('total_orders'),
                'total_events' => $salesData->count()
            ];

            return view('admin.reports.sales', compact('salesData', 'summary', 'startDate', 'endDate'));
        } catch (\Exception $e) {
            // Fallback with empty data if there's an error
            $salesData = collect();
            $summary = [
                'total_revenue' => 0,
                'total_tickets' => 0,
                'total_orders' => 0,
                'total_events' => 0
            ];
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            return view('admin.reports.sales', compact('salesData', 'summary', 'startDate', 'endDate'))
                ->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }

    public function ticketReport(Request $request)
    {
        try {
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            // Data tiket berdasarkan status
            $ticketsByStatus = Tiket::whereHas('pemesanan', function($query) use ($startDate, $endDate) {
                    $query->whereBetween('tanggal_pesan', [$startDate, $endDate]);
                })
                ->with(['pemesanan.event', 'pemesanan.kategoriTiket', 'pemesanan.user'])
                ->get()
                ->groupBy('status_verifikasi');

            // Summary berdasarkan status
            $statusSummary = [
                'pending' => $ticketsByStatus->get('pending', collect())->count(),
                'verified' => $ticketsByStatus->get('verified', collect())->count(),
                'rejected' => $ticketsByStatus->get('rejected', collect())->count(),
                'used' => $ticketsByStatus->get('used', collect())->count(),
            ];

            $totalTickets = array_sum($statusSummary);

            return view('admin.reports.tickets', compact('ticketsByStatus', 'statusSummary', 'totalTickets', 'startDate', 'endDate'));
        } catch (\Exception $e) {
            // Fallback with empty data
            $ticketsByStatus = collect();
            $statusSummary = [
                'pending' => 0,
                'verified' => 0,
                'rejected' => 0,
                'used' => 0,
            ];
            $totalTickets = 0;
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            return view('admin.reports.tickets', compact('ticketsByStatus', 'statusSummary', 'totalTickets', 'startDate', 'endDate'))
                ->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }

    public function eventReport(Request $request)
    {
        try {
            $events = Event::with(['kategoriTikets', 'pemesanans'])
                ->withCount(['pemesanans as total_orders'])
                ->get()
                ->map(function($event) {
                    $totalTicketsSold = $event->pemesanans->sum('jumlah_tiket');
                    $totalCapacity = $event->kategoriTikets->sum('kuota');
                    $occupancyRate = $totalCapacity > 0 ? ($totalTicketsSold / $totalCapacity) * 100 : 0;
                    $totalRevenue = $event->pemesanans->sum('total_harga');
                    
                    return [
                        'event' => $event,
                        'total_tickets_sold' => $totalTicketsSold,
                        'total_capacity' => $totalCapacity,
                        'occupancy_rate' => round($occupancyRate, 2),
                        'total_revenue' => $totalRevenue,
                        'total_orders' => $event->total_orders
                    ];
                });

            return view('admin.reports.events', compact('events'));
        } catch (\Exception $e) {
            // Fallback with empty data
            $events = collect();
            return view('admin.reports.events', compact('events'))
                ->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }

    public function customerReport(Request $request)
    {
        try {
            $customers = User::where('role', 'customer')
                ->withCount(['pemesanans as total_orders'])
                ->with(['pemesanans'])
                ->get()
                ->map(function($customer) {
                    $totalSpent = $customer->pemesanans->sum('total_harga');
                    $totalTickets = $customer->pemesanans->sum('jumlah_tiket');
                    
                    return [
                        'customer' => $customer,
                        'total_spent' => $totalSpent,
                        'total_tickets' => $totalTickets,
                        'total_orders' => $customer->total_orders
                    ];
                })
                ->sortByDesc('total_spent');

            return view('admin.reports.customers', compact('customers'));
        } catch (\Exception $e) {
            // Fallback with empty data
            $customers = collect();
            return view('admin.reports.customers', compact('customers'))
                ->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }

    public function printReport($type, Request $request)
    {
        $data = [];
        
        switch($type) {
            case 'sales':
                $data = $this->getSalesReportData($request);
                break;
            case 'tickets':
                $data = $this->getTicketReportData($request);
                break;
            case 'events':
                $data = $this->getEventReportData($request);
                break;
            case 'customers':
                $data = $this->getCustomerReportData($request);
                break;
        }

        return view('admin.reports.print', compact('type', 'data'));
    }

    private function getSalesReportData($request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        
        $salesData = Event::with(['pemesanans' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_pesan', [$startDate, $endDate])
                      ->whereIn('status_pembayaran', ['paid', 'verified']);
            }])
            ->get()
            ->map(function($event) {
                $totalRevenue = $event->pemesanans->sum('total_harga');
                $totalTickets = $event->pemesanans->sum('jumlah_tiket');
                $totalOrders = $event->pemesanans->count();
                
                return [
                    'event' => $event,
                    'total_revenue' => $totalRevenue,
                    'total_tickets' => $totalTickets,
                    'total_orders' => $totalOrders
                ];
            })
            ->filter(function($item) {
                return $item['total_orders'] > 0;
            });

        return [
            'title' => 'Laporan Penjualan',
            'period' => $startDate . ' - ' . $endDate,
            'data' => $salesData,
            'summary' => [
                'total_revenue' => $salesData->sum('total_revenue'),
                'total_tickets' => $salesData->sum('total_tickets'),
                'total_orders' => $salesData->sum('total_orders'),
                'total_events' => $salesData->count()
            ]
        ];
    }

    private function getTicketReportData($request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        
        $ticketsByStatus = Tiket::whereHas('pemesanan', function($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_pesan', [$startDate, $endDate]);
            })
            ->with(['pemesanan.event', 'pemesanan.kategoriTiket', 'pemesanan.user'])
            ->get()
            ->groupBy('status_verifikasi');

        return [
            'title' => 'Laporan Tiket',
            'period' => $startDate . ' - ' . $endDate,
            'data' => $ticketsByStatus,
            'summary' => [
                'pending' => $ticketsByStatus->get('pending', collect())->count(),
                'verified' => $ticketsByStatus->get('verified', collect())->count(),
                'rejected' => $ticketsByStatus->get('rejected', collect())->count(),
                'used' => $ticketsByStatus->get('used', collect())->count(),
            ]
        ];
    }

    private function getEventReportData($request)
    {
        $events = Event::with(['kategoriTikets', 'pemesanans'])
            ->withCount(['pemesanans as total_orders'])
            ->get()
            ->map(function($event) {
                $totalTicketsSold = $event->pemesanans->sum('jumlah_tiket');
                $totalCapacity = $event->kategoriTikets->sum('kuota');
                $occupancyRate = $totalCapacity > 0 ? ($totalTicketsSold / $totalCapacity) * 100 : 0;
                $totalRevenue = $event->pemesanans->sum('total_harga');
                
                return [
                    'event' => $event,
                    'total_tickets_sold' => $totalTicketsSold,
                    'total_capacity' => $totalCapacity,
                    'occupancy_rate' => round($occupancyRate, 2),
                    'total_revenue' => $totalRevenue,
                    'total_orders' => $event->total_orders
                ];
            });

        return [
            'title' => 'Laporan Event',
            'period' => 'Semua Event',
            'data' => $events
        ];
    }

    private function getCustomerReportData($request)
    {
        $customers = User::where('role', 'customer')
            ->withCount(['pemesanans as total_orders'])
            ->with(['pemesanans'])
            ->get()
            ->map(function($customer) {
                $totalSpent = $customer->pemesanans->sum('total_harga');
                $totalTickets = $customer->pemesanans->sum('jumlah_tiket');
                
                return [
                    'customer' => $customer,
                    'total_spent' => $totalSpent,
                    'total_tickets' => $totalTickets,
                    'total_orders' => $customer->total_orders
                ];
            })
            ->sortByDesc('total_spent');

        return [
            'title' => 'Laporan Customer',
            'period' => 'Semua Customer',
            'data' => $customers
        ];
    }
}