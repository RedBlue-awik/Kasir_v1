<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }
        $penggunas = User::orderby('name')->paginate(25);

        return view('admin.pengguna', compact('penggunas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'nullable|string|in:admin,petugas',
            'status' => 'nullable|string',
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        if ($request->wantsJson()) {
            return response()->json($user, 201);
        }
        return redirect()->route('pengguna')->with('success', 'Pengguna dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => "sometimes|required|email|unique:users,email,$id",
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|string|in:petugas,admin',
            'status' => 'nullable|string',
        ]);

        // Hash password only when provided
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('pengguna')->with('success', 'Pengguna diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $user = User::findOrFail($id);
        if (Auth::id() == $user->id) {
            return response()->json(['error' => 'Tidak dapat menghapus akun sendiri'], 422);
        }
        $user->delete();
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Pengguna dihapus']);
        }
        return redirect()->route('pengguna')->with('success', 'Pengguna dihapus');
    }
}
