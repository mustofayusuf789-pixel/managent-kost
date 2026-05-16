<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Menampilkan daftar kamar dengan fitur Filter dan Search.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Room::query();

        // Fitur Search: Mencari berdasarkan nomor kamar atau nama penghuni
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('room_number', 'LIKE', "%{$search}%")
                  ->orWhere('tenant_name', 'LIKE', "%{$search}%");
            });
        }

        // Fitur Filter: Menyaring berdasarkan status Tersedia/Terisi
        if ($status) {
            $query->where('status', $status);
        }

        $rooms = $query->orderBy('room_number', 'asc')->get();
        
        return view('rooms.index', compact('rooms'));
    }

    /**
     * Menampilkan form tambah kamar.
     */
    public function create()
    {
        return view('rooms.create');
    }

    /**
     * Menyimpan data kamar baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms',
            'type'        => 'required',
            'price'       => 'required|numeric',
            'status'      => 'required',
        ]);

        Room::create($request->all());

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit kamar.
     */
    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    /**
     * Mengupdate data kamar di database.
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required',
            'price'       => 'required|numeric',
            'status'      => 'required',
        ]);

        $room->update($request->all());
        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil diupdate!');
    }

    /**
     * Menghapus data kamar.
     */
    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus!');
    }
}