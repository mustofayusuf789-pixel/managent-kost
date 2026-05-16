<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan statistik kamar di Dashboard.
     */
    public function index(): View
    {
        // Mengambil data statistik langsung dari database
        $stats = [
            'total_rooms'     => Room::count(),
            'available_rooms' => Room::where('status', 'Tersedia')->count(),
            'occupied_rooms'  => Room::where('status', 'Terisi')->count(),
            'total_income'    => Room::where('status', 'Terisi')->sum('price'),
        ];

        return view('dashboard', compact('stats'));
    }
}