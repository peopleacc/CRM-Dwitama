<?php

namespace App\Http\Controllers;

use App\Models\cust;
use App\Models\User;
use App\Models\UserView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $users = User::with('userViews')->paginate(15);
            $customers = cust::all();

            return view('users.index', compact('users', 'customers'));
        } else {
        }

    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:100',
            'NPWP' => 'nullable|string|max:50',
            'cust_id' => 'nullable|array',         // nullable, bukan wajib
            'cust_id.*' => 'nullable',              // hapus type constraint 'string'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'pic',
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'company' => $request->company,
            'NPWP' => $request->NPWP,
            'password' => Hash::make($request->password),
        ]);

        if (! empty($request->cust_id)) {
            foreach ($request->cust_id as $custId) {
                UserView::create([
                    'user_id' => $user->id,
                    'cust_id' => $custId,

                ]);
            }
        }

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    /**
     * Return user data as JSON for the edit modal.
     */
    public function edit(User $user)
    {
        $user->load('userViews');

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'alamat' => $user->alamat,
            'no_telp' => $user->no_telp,
            'company' => $user->company,
            'NPWP' => $user->NPWP,
            'cust_ids' => $user->userViews->pluck('cust_id')->toArray(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'alamat' => 'nullable|string',
            'no_telp' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:100',
            'NPWP' => 'nullable|string|max:50',
            'cust_id' => 'array',
            'cust_id.*' => 'string',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'pic',
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'company' => $request->company,
            'NPWP' => $request->NPWP,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Handle UserView
        UserView::where('user_id', $user->id)->delete();
        if (! empty($request->cust_id)) {
            foreach ($request->cust_id as $custId) {
                UserView::create([
                    'user_id' => $user->id,
                    'cust_id' => $custId,
                ]);
            }
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }
}
