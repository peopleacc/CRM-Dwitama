<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VProjectInvoice;
use App\Models\cust;

class InvoiceController extends Controller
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

        return view('invoice.index', compact('perusahaans'));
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

        $query = VProjectInvoice::where('Cust_ID', $request->cust_id);

        $statsQuery = clone $query;
        $totalCount = $statsQuery->count();
        $lunasCount = (clone $statsQuery)->where('STATUS', 'Lunas')->count();
        $pendingCount = $totalCount - $lunasCount;
        $totalNilai = (clone $statsQuery)->sum('Total');

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('No_Inv', 'like', "%{$request->search}%")
                    ->orWhere('nama_invoice', 'like', "%{$request->search}%")
                    ->orWhere('ProjectName', 'like', "%{$request->search}%");
            });
        })
        ->when($request->status, function ($q) use ($request) {
            $q->where('STATUS', $request->status);
        })
        ->when($request->date_from, fn($q) => $q->whereDate('tglbuat', '>=', $request->date_from))
        ->when($request->date_to, fn($q) => $q->whereDate('tglbuat', '<=', $request->date_to));

        $data = $query->latest('tglbuat')->paginate(15);

        return response()->json([
            'data' => $data->items(),
            'stats' => [
                'total' => $totalCount,
                'lunas' => $lunasCount,
                'pending' => $pendingCount,
                'total_nilai' => $totalNilai,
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
        return view('invoice.show', compact('id'));
    }

    public function downloadPdf($id)
    {
        return back();
    }

    public function updateStatus(Request $request, $id)
    {
        return back()->with('success', 'Status invoice diupdate.');
    }
}
