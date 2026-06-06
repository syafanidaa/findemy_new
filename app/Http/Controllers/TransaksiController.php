<?php

namespace App\Http\Controllers;

use App\Models\Rekening;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $transactions = Transaksi::with(['rekening'])
            ->where('user_id', $userId)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPemasukan = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('jumlah');

        $totalPengeluaran = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('jumlah');

        $totalPemasukanAll = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaranAll = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldo = $totalPemasukanAll - $totalPengeluaranAll;

        $selisih = $totalPemasukan - $totalPengeluaran;

        return response()->json([
            'message' => 'Success',
            'data' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'transaksi' => $transactions,
                'saldo' => strval($saldo),
                'pemasukan' => strval($totalPemasukan),
                'pengeluaran' => strval($totalPengeluaran),
                'selisih' => strval($selisih),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rekening_id' => 'required|exists:rekening,id',
            'jenis' => 'required|string|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
        ]);

        $user = $request->user();

        $rekening = Rekening::where('user_id', $user->id)
            ->findOrFail($request->rekening_id);

        $transaksi = Transaksi::create([
            'user_id' => $user->id,
            'rekening_id' => $rekening->id,
            'jenis' => $request->jenis,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
        ]);

        if ($request->jenis === 'pemasukan') {
            $rekening->saldo += $request->jumlah;
        } elseif ($request->jenis === 'pengeluaran') {
            $rekening->saldo -= $request->jumlah;
        }

        $rekening->save();

        return response()->json([
            'message' => 'Transaksi berhasil ditambahkan dan saldo rekening diperbarui.',
            'data' => [
                'transaksi' => $transaksi,
                'rekening' => $rekening
            ]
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
