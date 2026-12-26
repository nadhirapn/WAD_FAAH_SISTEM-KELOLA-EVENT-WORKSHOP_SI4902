<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    // 1. GET: Menampilkan semua event
    public function index()
    {
        $events = Event::orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data event berhasil diambil',
            'data' => $events
        ], 200);
    }

    // 2. POST: Menambahkan event
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_event' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:180',
            'kategori' => 'required|in:Teknologi,Bisnis',
            'silabus' => 'required|string',
            'durasi_sesi' => 'required|integer|min:1',
        ]);

        $event = Event::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil ditambahkan',
            'data' => $event
        ], 201);
    }

    // 3. GET: Menampilkan detail event
    public function show($id)
    {
        $event = Event::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail event berhasil diambil',
            'data' => $event
        ], 200);
    }

    // 4. PUT: Mengubah event
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'judul_event' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:180',
            'kategori' => 'required|in:Teknologi,Bisnis',
            'silabus' => 'required|string',
            'durasi_sesi' => 'required|integer|min:1',
        ]);

        $event->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil diperbarui',
            'data' => $event
        ], 200);
    }

    // 5. DELETE: Menghapus event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil dihapus'
        ], 200);
    }
}
