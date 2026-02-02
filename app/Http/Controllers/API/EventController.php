<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EventController extends Controller
{
    // Get All Events
    public function index(Request $request)
    {
        $query = Event::with('kategoriTikets');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $query->where('nama_event', 'like', '%' . $request->search . '%');
        }

        // Filter by date
        if ($request->has('tanggal_event')) {
            $query->whereDate('tanggal_event', $request->tanggal_event);
        }

        $events = $query->latest()->paginate(10);

        // Transform data to include proper image URLs
        $events->getCollection()->transform(function ($event) {
            $event->banner_url = $event->banner_url;
            return $event;
        });

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    // Get Event by ID
    public function show($id)
    {
        // Add validation for ID
        if (!is_numeric($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid event ID'
            ], 400);
        }

        // Cache the result for 5 minutes
        $cacheKey = "event_detail_{$id}";
        $event = Cache::remember($cacheKey, 300, function () use ($id) {
            return Event::select('id', 'nama_event', 'deskripsi', 'tanggal_event', 'waktu_mulai', 'waktu_selesai', 'lokasi', 'foto_banner', 'kapasitas', 'harga_tiket', 'status')
                ->with(['kategoriTikets:id,event_id,nama_kategori,harga,kuota,benefit'])
                ->find($id);
        });

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }

        // Add banner URL to response
        $event->banner_url = $event->banner_url;

        return response()->json([
            'success' => true,
            'data' => $event
        ]);
    }

    // Create Event (Organizer/Admin only)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_event' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi' => 'required|string',
            'kapasitas' => 'required|integer',
            'harga_tiket' => 'required|numeric',
            'foto_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        if ($request->hasFile('foto_banner')) {
            try {
                $file = $request->file('foto_banner');
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                
                // Store file using Laravel Storage
                $path = Storage::disk('public')->putFileAs('uploads/events', $file, $filename);
                $data['foto_banner'] = $path;
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload image: ' . $e->getMessage()
                ], 500);
            }
        }

        $event = Event::create($data);

        // Clear related caches
        Cache::forget("event_detail_{$event->id}");

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
            'data' => $event
        ], 201);
    }

    // Update Event
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_event' => 'string|max:255',
            'deskripsi' => 'string',
            'tanggal_event' => 'date',
            'kapasitas' => 'integer',
            'harga_tiket' => 'numeric',
            'status' => 'in:open,closed,cancelled',
            'foto_banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->hasFile('foto_banner')) {
            try {
                // Delete old file if exists
                if ($event->foto_banner && Storage::disk('public')->exists($event->foto_banner)) {
                    Storage::disk('public')->delete($event->foto_banner);
                }
                
                $file = $request->file('foto_banner');
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                
                // Store new file using Laravel Storage
                $path = Storage::disk('public')->putFileAs('uploads/events', $file, $filename);
                $event->foto_banner = $path;
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload image: ' . $e->getMessage()
                ], 500);
            }
        }

        $event->update($request->except('foto_banner'));

        // Clear related caches
        Cache::forget("event_detail_{$event->id}");
        Cache::forget("kategori_tiket_event_{$event->id}");

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully',
            'data' => $event
        ]);
    }

    // Delete Event
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }

        // Delete image if exists
        if ($event->foto_banner && Storage::disk('public')->exists($event->foto_banner)) {
            Storage::disk('public')->delete($event->foto_banner);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully'
        ]);
    }

    // Get Upcoming Events
    public function upcoming()
    {
        $events = Event::where('status', 'open')
            ->where('tanggal_event', '>=', now())
            ->with('kategoriTikets')
            ->orderBy('tanggal_event', 'asc')
            ->get();

        // Transform data to include proper image URLs
        $events->transform(function ($event) {
            $event->banner_url = $event->banner_url;
            return $event;
        });

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }
}