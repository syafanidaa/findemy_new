<?php

namespace App\Http\Controllers;

use App\Models\Rekening;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekeningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rekenings = Rekening::where('user_id',  Auth::id())->get();;

        return response()->json([
            'message' => 'Rekenings retrieved successfully',
            'data' => $rekenings
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'saldo' => 'required',
        ]);

        $rekening = Rekening::create([
            'user_id' => $request->user()->id,
            'nama' => $request->nama,
            'saldo' => $request->saldo,
        ]);

        Transaksi::create([
            'user_id' => $request->user()->id,
            'rekening_id' => $rekening->id,
            'jenis' => 'pemasukan',
            'keterangan' => 'Saldo Awal Rekening',
            'jumlah' => $request->saldo,
        ]);

        return response()->json([
            'message' => 'Rekening berhasil ditambahkan.',
            'data' => $rekening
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
            'nama' => 'required|string|max:255',
            'saldo' => 'required|numeric',
        ]);

        $rekening = Rekening::where('user_id', $request->user()->id)->find($id);

        if (!$rekening) {
            return response()->json([
                'message' => 'Rekening tidak ditemukan atau tidak memiliki akses.'
            ], 404);
        }

        $saldoLama = $rekening->saldo;
        $saldoBaru = $request->saldo;
        $selisih = $saldoBaru - $saldoLama;

        $rekening->update([
            'nama' => $request->nama,
            'saldo' => $saldoBaru,
        ]);

        if ($selisih != 0) {
            Transaksi::create([
                'user_id' => $request->user()->id,
                'rekening_id' => $rekening->id,
                'jenis' => $selisih > 0 ? 'pemasukan' : 'pengeluaran',
                'keterangan' => 'Penyesuaian saldo rekening',
                'jumlah' => abs($selisih),
            ]);
        }

        return response()->json([
            'message' => 'Rekening berhasil diperbarui.',
            'data' => $rekening
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $rekening = Rekening::where('user_id', $request->user()->id)->find($id);

        if (!$rekening) {
            return response()->json([
                'message' => 'Rekening tidak ditemukan atau tidak memiliki akses.'
            ], 404);
        }

        if ($rekening->saldo > 0) {
            Transaksi::create([
                'user_id' => $request->user()->id,
                'rekening_id' => $rekening->id,
                'jenis' => 'pengeluaran',
                'jumlah' => $rekening->saldo,
                'keterangan' => 'Rekening dihapus',
                'tanggal' => now(),
            ]);
        }
        $rekening->delete();

        return response()->json([
            'message' => 'Rekening berhasil dihapus.'
        ], 200);
    }
}
