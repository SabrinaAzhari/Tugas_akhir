<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VisitorController extends Controller
{
    public function index()
    {
        // Ambil data pengunjung dari database dan hitung jumlah per bulan
        $visitors = Visitor::selectRaw('COUNT(*) as count, MONTH(created_at) as month')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Siapkan array untuk bulan dan jumlah
        $months = [];
        $counts = [];

        foreach ($visitors as $visitor) {
            $months[] = Carbon::create()->month($visitor->month)->format('F');
            $counts[] = $visitor->count;
        }

        return view('visitors.index', compact('months', 'counts'));
    }
}
