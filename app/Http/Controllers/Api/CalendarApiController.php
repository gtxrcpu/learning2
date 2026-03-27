<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tugas;
use Carbon\Carbon;

class CalendarApiController extends Controller
{
    /**
     * Get calendar events for a specific month
     */
    public function getEvents(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        // Get all tugas with deadlines in the specified month
        $events = Tugas::with(['sesi'])
            ->where('status', true)
            ->whereNotNull('waktu_selesai')
            ->whereYear('waktu_selesai', $year)
            ->whereMonth('waktu_selesai', $month)
            ->get()
            ->groupBy(function ($tugas) {
                return Carbon::parse($tugas->waktu_selesai)->day;
            })
            ->map(function ($tugasGroup) {
                return $tugasGroup->map(function ($tugas) {
                    return [
                        'id' => $tugas->id,
                        'title' => $tugas->judul,
                        'type' => $tugas->tipe,
                        'deadline' => Carbon::parse($tugas->waktu_selesai)->format('H:i'),
                        'modules' => $tugas->sesi->sum('jumlah_soal'),
                    ];
                })->values();
            });

        return response()->json([
            'success' => true,
            'year' => (int) $year,
            'month' => (int) $month,
            'month_name' => Carbon::create($year, $month, 1)->format('F Y'),
            'events' => $events,
        ]);
    }
}
