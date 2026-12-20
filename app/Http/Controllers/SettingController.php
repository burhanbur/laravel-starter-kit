<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('pages.setting.index', get_defined_vars());
    }

    public function update(UpdateSettingRequest $request)
    {
        $values = $request->validated()['settings'];

        DB::beginTransaction();

        try {
            $existing = Setting::whereIn('key', array_keys($values))->get();

            foreach ($existing as $setting) {
                $newValue = $values[$setting->key] ?? null;
                $setting->update([
                    'value' => $newValue,
                    'updated_by' => auth()->id(),
                ]);
                Cache::forget('setting.' . $setting->key);
            }

            logActivity('UPDATE', 'Pengaturan', 'Memperbarui konfigurasi aplikasi (' . $existing->count() . ' item).');

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'Pengaturan aplikasi berhasil disimpan.']);

            return redirect()->route('setting.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal menyimpan pengaturan aplikasi.']);

            return redirect()->back()->withInput();
        }
    }
}
