<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VBa;
use App\Models\cust;

class BeritaAcaraController extends Controller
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

        return view('berita-acara.index', compact('perusahaans'));
    }

    public function getData(Request $request)
    {
        $request->validate(['cust_id' => 'required|string']);
        $user = auth()->user();

        if ($user->role !== 'admin') {
            $userCustIds = $user->userViews->pluck('cust_id')->toArray();
            if (!in_array($request->cust_id, $userCustIds)) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $query = VBa::where('Cust_ID', $request->cust_id);

        $statsQuery = clone $query;
        $totalCount = $statsQuery->count();
        $selesaiCount = (clone $statsQuery)->where('sts', 'Selesai')->count();
        $prosesCount = $totalCount - $selesaiCount;

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('no_ba', 'like', "%{$request->search}%")
                    ->orWhere('ket', 'like', "%{$request->search}%")
                    ->orWhere('Ket_Pekerjaan', 'like', "%{$request->search}%")
                    ->orWhere('ProjectName', 'like', "%{$request->search}%");
            });
        })
        ->when($request->status, function ($q) use ($request) {
            $q->where('sts', $request->status);
        })
        ->when($request->date_from, fn($q) => $q->whereDate('tglba', '>=', $request->date_from))
        ->when($request->date_to, fn($q) => $q->whereDate('tglba', '<=', $request->date_to));

        $data = $query->latest('tglba')->paginate(15);

        return response()->json([
            'data' => $data->items(),
            'stats' => [
                'total' => $totalCount,
                'selesai' => $selesaiCount,
                'proses' => $prosesCount,
            ],
            'pagination' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ],
        ]);
    }

    public function show($id)
    {
        return view('berita-acara.show', compact('id'));
    }

    public function downloadPdf($id)
    {
        return back();
    }
}