<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('roles');

        return view('pages.profile.index', get_defined_vars());
    }

    public function update(UpdateProfileRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $user = auth()->user();
            $data['updated_by'] = $user->id;
            $user->update($data);

            logActivity('UPDATE', 'Profil', "Memperbarui informasi profil pribadi.");

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'Profil Anda berhasil diperbarui.']);

            return redirect()->route('profile.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal memperbarui profil.']);

            return redirect()->back()->withInput();
        }
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $user = auth()->user();
            $user->password = Hash::make($data['password']);
            $user->updated_by = $user->id;
            $user->save();

            logActivity('UPDATE_PASSWORD', 'Profil', "Mengubah password akun secara mandiri.");

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'Password Anda berhasil diperbarui.']);

            return redirect()->route('profile.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal memperbarui password.']);

            return redirect()->back();
        }
    }
}
