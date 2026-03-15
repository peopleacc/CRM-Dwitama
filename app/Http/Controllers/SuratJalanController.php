<?php
// app/Http/Controllers/SuratJalanController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VSj;
use App\Models\cust;
use App\Models\User;

class SuratJalanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'admin') {
            $userCustIds = $user->userViews->pluck('cust_id')->toArray();
            $perusahaans = cust::whereIn('Cust_ID', $userCustIds)->orderBy('Company')->get();
        } else {
            $perusahaans = cust::orderBy('Company')->get();
        }

        return view('surat-jalan.index', compact('perusahaans'));
    }

    /**
     * AJAX endpoint — return surat jalan data as JSON
     */
    public function getData(Request $request)
    {
        $request->validate([
            'cust_id' => 'required|string',
        ]);

        $user = auth()->user();

        // Security: pastikan user punya akses ke cust_id ini
        if ($user->role !== 'admin') {
            $userCustIds = $user->userViews->pluck('cust_id')->toArray();
            if (!in_array($request->cust_id, $userCustIds)) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $query = VSj::where('Cust_ID', $request->cust_id);

        // Clone for stats
        $statsQuery = clone $query;
        $totalCount = $statsQuery->count();
        $terkirimCount = (clone $statsQuery)->whereNotNull('tglterima')->count();
        $prosesCount = (clone $statsQuery)->whereNull('tglterima')->count();

        // Apply filters
        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('no_sj', 'like', "%{$request->search}%")
                    ->orWhere('NoPolis', 'like', "%{$request->search}%")
                    ->orWhere('NamaSupir', 'like', "%{$request->search}%");
            });
        })
        ->when($request->status, function ($q) use ($request) {
            if ($request->status === 'Terkirim') {
                $q->whereNotNull('tglterima');
            } elseif ($request->status === 'Proses') {
                $q->whereNull('tglterima');
            }
        })
        ->when($request->date_from, fn($q) => $q->whereDate('tglbrk', '>=', $request->date_from))
        ->when($request->date_to, fn($q) => $q->whereDate('tglbrk', '<=', $request->date_to));

        $suratJalans = $query->latest('tglbrk')->paginate(15);

        return response()->json([
            'data' => $suratJalans->items(),
            'stats' => [
                'total' => $totalCount,
                'terkirim' => $terkirimCount,
                'proses' => $prosesCount,
            ],
            'pagination' => [
                'current_page' => $suratJalans->currentPage(),
                'last_page' => $suratJalans->lastPage(),
                'per_page' => $suratJalans->perPage(),
                'total' => $suratJalans->total(),
                'from' => $suratJalans->firstItem(),
                'to' => $suratJalans->lastItem(),
            ],
        ]);
    }

    public function show($id)
    {
        return view('surat-jalan.show', compact('id'));
    }

    public function downloadPdf($id)
    {
        return back();
    }

    public function cetak(Request $request)
    {
        return view('surat-jalan.cetak');
    }
}