<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cust;
use App\Models\pic_customer;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = cust::query();

        if ($user->role !== 'admin') {
            $userCustIds = $user->userViews->pluck('cust_id')->toArray();
            $query->whereIn('Cust_id', $userCustIds);
        }

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('Company', 'like', "%{$request->search}%")
                    ->orWhere('Cust_id', 'like', "%{$request->search}%")
                    ->orWhere('city', 'like', "%{$request->search}%")
                    ->orWhere('Phone', 'like', "%{$request->search}%");
            });
        })
        ->when($request->status, fn($q) => $q->where('status', $request->status))
        ->when($request->jns_customer, fn($q) => $q->where('jns_customer', $request->jns_customer));

        $customers = $query->orderBy('Company')->paginate(15)->withQueryString();

        return view('customer.index', compact('customers'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $customer = cust::where('Cust_id', $id)->firstOrFail();

        // Security check
        if ($user->role !== 'admin') {
            $userCustIds = $user->userViews->pluck('cust_id')->toArray();
            if (!in_array($id, $userCustIds)) {
                abort(403);
            }
        }

        $poList = $customer->vpo()->latest('TGLMULAI')->get();
        $picList = $customer->pic_customer()->get();

        return view('customer.show', compact('customer', 'poList', 'picList'));
    }

    public function storePic(Request $request, $custId)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'telp' => 'nullable|string|max:30',
            'telp1' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
        ]);

        pic_customer::create([
            'Cust_id' => $custId,
            'nama' => $request->nama,
            'email' => $request->email,
            'telp' => $request->telp,
            'telp1' => $request->telp1,
            'jabatan' => $request->jabatan,
        ]);

        return redirect()->route('customer.show', $custId)->with('success', 'PIC berhasil ditambahkan.');
    }

    public function destroyPic($custId, $picId)
    {
        $pic = pic_customer::where('id', $picId)->where('Cust_id', $custId)->firstOrFail();
        $pic->delete();

        return redirect()->route('customer.show', $custId)->with('success', 'PIC berhasil dihapus.');
    }
}
