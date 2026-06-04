<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MahasiswaDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MahasiswaProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        // Ambil relasi mahasiswaDetail secara langsung
        $mahasiswaDetail = MahasiswaDetail::where('user_id', $user->id)->first();
        
        // Jika mahasiswaDetail belum ada, buat instance kosong untuk form
        if (!$mahasiswaDetail) {
            $mahasiswaDetail = new MahasiswaDetail();
        }
        
        return view('mahasiswa.profile', compact('user', 'mahasiswaDetail'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'nim' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'universitas' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'tanggal_mulai_magang' => 'nullable|date',
            'tanggal_selesai_magang' => 'nullable|date|after_or_equal:tanggal_mulai_magang',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        
        try {
            // Update user basic info
            User::where('id', $user->id)->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Prepare mahasiswa data
            $mahasiswaData = $request->only([
                'nim', 'jurusan', 'universitas', 'no_hp', 'alamat',
                'tanggal_mulai_magang', 'tanggal_selesai_magang'
            ]);

            // Handle foto profil upload if provided
            if ($request->hasFile('foto_profil')) {
                // Delete old photo if exists
                if ($user->mahasiswaDetail && $user->mahasiswaDetail->foto_profil) {
                    Storage::disk('public')->delete($user->mahasiswaDetail->foto_profil);
                }
                
                $path = $request->file('foto_profil')->store('profile-photos', 'public');
                $mahasiswaData['foto_profil'] = $path;
            }

            // Update or create mahasiswa details
            MahasiswaDetail::updateOrCreate(
                ['user_id' => $user->id],
                $mahasiswaData
            );

            DB::commit();
            
            return redirect()->route('mahasiswa.profile')->with('success', 'Profile berhasil diperbarui!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui profile. Silakan coba lagi.')
                ->withInput();
        }
    }
}