<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\KategoriTiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class KategoriTiketController extends Controller
{
    // Get kategori by event
    public function getByEvent($eventId)
    {
        // Add validation for event_id
        if (!is_numeric($eventId)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid event ID'
            ], 400);
        }

        // Cache the result for 5 minutes
        $cacheKey = "kategori_tiket_event_{$eventId}";
        $kategori = Cache::remember($cacheKey, 300, function () use ($eventId) {
            return KategoriTiket::select('id', 'event_id', 'nama_kategori', 'harga', 'kuota', 'benefit')
                ->where('event_id', $eventId)
                ->orderBy('harga', 'asc')
                ->get();
        });

        return response()->json([
            'success' => true,
            'data' => $kategori
        ]);
    }

    // Create kategori tiket
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'nama_kategori' => 'required|string',
            'harga' => 'required|numeric',
            'kuota' => 'required|integer',
            'benefit' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori = KategoriTiket::create($request->all());

        // Clear cache for this event
        Cache::forget("kategori_tiket_event_{$request->event_id}");

        return response()->json([
            'success' => true,
            'message' => 'Kategori tiket created successfully',
            'data' => $kategori
        ], 201);
    }

    // Update kategori tiket
    public function update(Request $request, $id)
    {
        $kategori = KategoriTiket::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori not found'
            ], 404);
        }

        $kategori->update($request->all());

        // Clear cache for this event
        Cache::forget("kategori_tiket_event_{$kategori->event_id}");

        return response()->json([
            'success' => true,
            'message' => 'Kategori updated successfully',
            'data' => $kategori
        ]);
    }

    // Delete kategori
    public function destroy($id)
    {
        $kategori = KategoriTiket::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori not found'
            ], 404);
        }

        $eventId = $kategori->event_id;
        $kategori->delete();

        // Clear cache for this event
        Cache::forget("kategori_tiket_event_{$eventId}");

        return response()->json([
            'success' => true,
            'message' => 'Kategori deleted successfully'
        ]);
    }
}