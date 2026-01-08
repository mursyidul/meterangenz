<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminuserController extends Controller
{
    public function index()
    {   
        // $user = Auth::user();
        // $idRole = $user->id_role;
        // $id_user = $user->id;
        // if($idRole == 1){
        // } else {
        //     $data['user_rt'] = User::where('id_role', $idRole)->where('dari_rt', $id_user)->get();
        // }
        $data['user'] = User::all();
        
        return $this->sendResponse($data, 'Sukses Mengambil Data');
    }

    // public function store(Request $request)
    // {
    //     $user = Auth::user();
    //     $dariRT = $user->id;
    //     $validated = $request->validate([
    //         'name'      => 'required|string|max:255',
    //         'email'     => 'required|email|unique:users,email',
    //         'username'  => 'required|string|unique:users,username',
    //         'password'  => 'required|string|min:6',
    //         'dari_rt'   => 'nullable|integer',
    //         'status'    => 'required|in:aktif,nonaktif',
    //         'no_hp'     => 'nullable|string|max:20',
    //         'no_rumah'  => 'nullable|string|max:10',
    //         'rt'        => 'nullable|integer',
    //         'rw'        => 'nullable|integer',
    //         'status'    => 'nullable|in:aktif,tidak aktif',
    //     ]);

    //     $validated['password'] = Hash::make($validated['password']);
    //     $validated['id_role'] = '3';
    //     $validated['dari_rt'] = $dariRT;

    //     $user = User::create($validated);
    //     return $this->sendResponse($user, 'User berhasil ditambahkan');
    // }

    // public function update(Request $request, $id)
    // {
    //     $user = Auth::user();
    //     $dariRT = $user->id;
    //     // dd(request()->bearerToken());
    //     $user = User::findOrFail($id);
    //     $validated = $request->validate([
    //         'name'      => 'sometimes|required|string|max:255',
    //         'email'     => 'sometimes|required|email|unique:users,email,' . $user->id,
    //         'username'  => 'sometimes|required|string|unique:users,username,' . $user->id,
    //         'password'  => 'nullable|string|min:6',
    //         'status'    => 'sometimes|required|in:aktif,nonaktif',
    //         'no_hp'     => 'nullable|string|max:20',
    //         'no_rumah'  => 'nullable|string|max:10',
    //         'rt'        => 'nullable|integer',
    //         'rw'        => 'nullable|integer',
    //         'status'    => 'nullable|in:aktif,tidak aktif',
    //     ]);

    //     if (!empty($validated['password'])) {
    //         $validated['password'] = Hash::make($validated['password']);
    //     } else {
    //         unset($validated['password']); // jangan overwrite password kalau kosong
    //     }
    //     $validated['id_role'] = '3';
    //     $validated['dari_rt'] = $dariRT;

    //     $user->update($validated);
        
    //     return $this->sendResponse($user, 'User berhasil diupdate');
    // }

}
