<?php

namespace App\Http\Controllers\Pakrt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PakrtUserController extends Controller
{
    public function index()
    {   
        $user = Auth::user();
        $idRole = $user->id_role;
        $id_user = $user->id;
        $data['user_rt'] = User::where('dari_rt', $id_user)->get();
        $data['role']    = DB::table('role')->whereIn('id', [3, 4])->get();
        
        return $this->sendResponse($data, 'Sukses Mengambil Data');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $dariRT = $user->id;
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'id_role'   => 'required|exists:role,id',
            'email'     => 'required|email|unique:users,email',
            'username'  => 'required|string|unique:users,username',
            'password'  => 'required|string|min:4',
            'dari_rt'   => 'nullable|integer',
            'no_hp'     => 'nullable|string|max:20',
            'no_rumah'  => 'nullable|string|max:10',
            'rt'        => 'nullable|integer',
            'rw'        => 'nullable|integer',
            'status'    => 'nullable|in:aktif,tidak aktif',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['dari_rt'] = $dariRT;

        $user = User::create($validated);
        return $this->sendResponse($user, 'User berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $dariRT = $user->id;
        // dd(request()->bearerToken());
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name'      => 'sometimes|required|string|max:255',
            'id_role'   => 'required|exists:role,id',
            'email'     => 'sometimes|required|email|unique:users,email,' . $user->id,
            'username'  => 'sometimes|required|string|unique:users,username,' . $user->id,
            'password'  => 'nullable|string|min:4',
            'status'    => 'sometimes|required|in:aktif,nonaktif',
            'no_hp'     => 'nullable|string|max:20',
            'no_rumah'  => 'nullable|string|max:10',
            'rt'        => 'nullable|integer',
            'rw'        => 'nullable|integer',
            'status'    => 'nullable|in:aktif,tidak aktif',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']); // jangan overwrite password kalau kosong
        }
        $validated['dari_rt'] = $dariRT;

        $user->update($validated);
        
        return $this->sendResponse($user, 'User berhasil diupdate');
    }
}
