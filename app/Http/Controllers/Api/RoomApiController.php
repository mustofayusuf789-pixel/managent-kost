<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;

class RoomApiController extends Controller
{
    // 1. Fungsi Ambil Semua Data Kamar
    public function index()
    {
        $rooms = Room::orderBy('room_number', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data kamar kost dari API',
            'data' => $rooms
        ], 200);
    }

    // 2. Fungsi Tambah Kamar Baru dari Flutter
    public function store(Request $request)
    {
        // Validasi inputan dari form Flutter
        $validated = $request->validate([
            'room_number' => 'required',
            'type'        => 'nullable',
            'price'       => 'required|numeric',
            'status'      => 'required',
            'tenant_name' => 'nullable',
        ]);

        // Simpan ke database MySQL via Model Room
        $room = Room::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kamar berhasil ditambahkan!',
            'data'    => $room
        ], 201);
    }
}