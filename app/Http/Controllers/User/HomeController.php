<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Kategori::all();

        $eventsQuery = Event::withMin('tikets', 'harga')
            ->orderBy('tanggal_waktu', 'asc');

        if ($request->filled('kategori')) {
            $eventsQuery->where('kategori_id', $request->kategori);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $eventsQuery->where(function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $events = $eventsQuery->get();

        return view('home', compact('events', 'categories'));
    }
}
