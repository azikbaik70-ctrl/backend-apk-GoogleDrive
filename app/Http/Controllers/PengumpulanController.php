<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Tugas;
use App\Models\Pengumpulan;

class PengumpulanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'file_tugas' => 'required|file|mimes:jpg,jepg,png,pdf,doc,docx|max:5120',
            'kelas' => 'required|string|max:10',
            'absen' => 'required|integer|min:1|max:50',

        ]);
        $user = $request->user();

        if (empty($user->kelas) || empty($user->absen)) {
            $user->update([
                'kelas' => strtoupper($request->kelas),
                'absen' => $request->absen,
                    ]);
        }
        $tugas = Tugas::findOrFail($request->tugas_id);
        $file = $request->file('file_tugas');
        $extension = $file('file_tugas');
        $extension =$file->getClientOriginalExtension();

        $kelas = strtoupper($request->kelas);
        $absen = str_pad($request->absen, 2, '0, STR_PAD_LEFT');
        $namaTugasSlug = Str::slug($tugas->nama_tugas);
        $namaSiswaSlug = Str::slug($user->name);
        
        if ($request->hasFile('file_tugas')) {
            $file = $request->file('file_tugas');
            $extension = $file->getClientOriginalExtension();

            $namaTugasSlug = Str::slug($tugas->nama_tugas);
            $namaSiswaSlug = Str::slug($user->name);

            
             $namaFileBaru = "{$kelas}_{$absen}_{$namaTugasSlug}_{$namaSiswaSlug}.{$extension}";            $path = $file->storeAs('tugas_siswa', $namaFileBaru, 'public');
            $pengumpulan = Pengumpulan::updateOrCreate(
                [
                    'tugas_id' => $tugas->id,
                    'user_id' => $user->id,
                    
                ],
                [
                    'file_path' => $path,
                    'nama_file_tampil' => $namaFileBaru,
                ]
            );
            return response()->json([
                'message' => 'Tugas berhasil dikumpulkan',
                'nama_file' => $namaFileBaru,
                'data' => $pengumpulan
            ], 200);
        }
        return response()->json(['message' =>'File tidak ditemukan'], 400);
    }
}