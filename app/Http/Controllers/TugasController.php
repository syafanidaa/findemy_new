<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Tugas::with('jadwal')->where('user_id',  Auth::id());

        if ($request->has('hari') && !empty($request->hari)) {
            $query->where('hari', $request->hari);
        }


        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $tugass = $query->orderBy('deadline', 'asc')->get();

        return response()->json([
            'message' => 'Berhasil mendapatkan daftar tugas',
            'data' => $tugass
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255',
            'deadline' => 'required|string',
            'status' => 'required|string',
            'pasang_pengingat' => 'required',
        ]);

        $tugas = Tugas::create([
            'user_id' => $request->user()->id,
            'jadwal_id' => $request->jadwal_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'pasang_pengingat' => $request->pasang_pengingat,
        ]);

        return response()->json([
            'message' => 'Tugas berhasil ditambahkan.',
            'data' => $tugas
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255',
            'deadline' => 'required|string',
            'status' => 'required|string',
            'pasang_pengingat' => 'required',
        ]);

        $tugas = Tugas::where('user_id', $request->user()->id)->find($id);

        if (!$tugas) {
            return response()->json([
                'message' => 'Tugas tidak ditemukan atau tidak memiliki akses.'
            ], 404);
        }

        $tugas->update([
            'user_id' => $request->user()->id,
            'jadwal_id' => $request->jadwal_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'pasang_pengingat' => $request->pasang_pengingat,
        ]);

        return response()->json([
            'message' => 'Tugas berhasil diperbarui.',
            'data' => $tugas
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $tugas = Tugas::where('user_id', $request->user()->id)->find($id);

        if (!$tugas) {
            return response()->json([
                'message' => 'Tugas tidak ditemukan atau tidak memiliki akses.'
            ], 404);
        }

        $tugas->delete();

        return response()->json([
            'message' => 'Tugas berhasil dihapus.'
        ], 200);
    }
}
