<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VPoProject;
use App\Models\cust;

class ProjectController extends Controller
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

        return view('project.index', compact('perusahaans'));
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

        $query = VPoProject::where('Cust_ID', $request->cust_id);

        $statsQuery = clone $query;
        $totalCount = $statsQuery->count();
        $activeCount = (clone $statsQuery)->where('Status', 'Active')->count();
        $closedCount = $totalCount - $activeCount;

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('Projc_ID', 'like', "%{$request->search}%")
                    ->orWhere('ProjectName', 'like', "%{$request->search}%")
                    ->orWhere('project_title', 'like', "%{$request->search}%")
                    ->orWhere('No_PO', 'like', "%{$request->search}%");
            });
        })
        ->when($request->status, function ($q) use ($request) {
            $q->where('Status', $request->status);
        })
        ->when($request->date_from, fn($q) => $q->whereDate('TGLMULAI', '>=', $request->date_from))
        ->when($request->date_to, fn($q) => $q->whereDate('TGLMULAI', '<=', $request->date_to));

        $data = $query->latest('TGLMULAI')->paginate(15);

        return response()->json([
            'data' => $data->items(),
            'stats' => [
                'total' => $totalCount,
                'active' => $activeCount,
                'closed' => $closedCount,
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
        return view('project.show', compact('id'));
    }
}
