<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\dwt_kembali;
use App\Models\cust;

class SuratKembaliController extends Controller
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

        return view('surat-kembali.index', compact('perusahaans'));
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

        $query = dwt_kembali::where('Cust_id', $request->cust_id);

        $statsQuery = clone $query;
        $totalCount = $statsQuery->count();
        $selesaiCount = (clone $statsQuery)->where('STATUS', 'Selesai')->count();
        $prosesCount = (clone $statsQuery)->where('STATUS', '!=', 'Selesai')->count();

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('No_KBL', 'like', "%{$request->search}%")
                    ->orWhere('Ket', 'like', "%{$request->search}%");
            });
        })
        ->when($request->status, function ($q) use ($request) {
            $q->where('STATUS', $request->status);
        })
        ->when($request->date_from, fn($q) => $q->whereDate('tglkembali', '>=', $request->date_from))
        ->when($request->date_to, fn($q) => $q->whereDate('tglkembali', '<=', $request->date_to));

        $data = $query->latest('tglkembali')->paginate(15);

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
        return view('surat-kembali.show', compact('id'));
    }

    public function downloadPdf($id)
    {
        return back();
    }

    public function cetak(Request $request)
    {
        return view('surat-kembali.cetak');
    }
}
