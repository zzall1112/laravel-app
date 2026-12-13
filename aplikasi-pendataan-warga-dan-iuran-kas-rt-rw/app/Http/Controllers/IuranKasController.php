<?php

namespace App\Http\Controllers;

use App\Models\IuranKas;
use App\Models\KartuKeluarga;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IuranKasController extends Controller
{
    /**
     * Menampilkan daftar transaksi iuran kas & ringkasan statistik.
     */
    public function index(Request $request)
    {
        $query = IuranKas::with(['warga:id,nama_lengkap'])
            ->latest('tanggal_bayar');

        /** @var \Illuminate\Pagination\LengthAwarePaginator $iuranKas */
        $iuranKas = $query->paginate(10)->withQueryString();

        // Total Pemasukan Keseluruhan (Status Lunas)
        $totalPemasukan = IuranKas::where('status', 'Lunas')->sum('jumlah');

        // Pemasukan Bulan Ini berdasarkan tanggal_bayar
        $pemasukanBulanIni = IuranKas::where('status', 'Lunas')
            ->whereMonth('tanggal_bayar', date('m'))
            ->whereYear('tanggal_bayar', date('Y'))
            ->sum('jumlah');

        $wargaList = Warga::select('id', 'nama_lengkap')->orderBy('nama_lengkap', 'asc')->get();
        $kkList = KartuKeluarga::select('id', 'nomor_kk')->get();

        // --- GRAFIK TREN BERDASARKAN TANGGAL BAYAR ---
        $tahunSaatIni = (int) date('Y');

        // Ambil akumulasi pemasukan per bulan berdasarkan tanggal_bayar
        $pemasukanPerBulanRaw = IuranKas::where('status', 'Lunas')
            ->whereYear('tanggal_bayar', $tahunSaatIni)
            ->select(
                DB::raw('MONTH(tanggal_bayar) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal_bayar)'))
            ->pluck('total', 'bulan')
            ->toArray();

        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartData = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $chartData[] = (float) ($pemasukanPerBulanRaw[$bulan] ?? 0);
        }

        return view('iuran_kas.index', compact(
            'iuranKas',
            'totalPemasukan',
            'pemasukanBulanIni',
            'wargaList',
            'kkList',
            'chartLabels',
            'chartData',
            'tahunSaatIni'
        ));
    }

    public function create()
    {
        $wargaList = Warga::select('id', 'nama_lengkap')
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('iuran_kas.create', compact('wargaList'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        IuranKas::create($validated);

        return redirect()->route('iuran-kas.index')
            ->with('success', 'Pembayaran iuran kas berhasil dicatat!');
    }

    public function show($id)
    {
        $iuran = IuranKas::with(['warga'])->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($iuran);
        }

        return view('iuran_kas.show', compact('iuran'));
    }

    public function edit($id)
    {
        $iuran = IuranKas::findOrFail($id);

        $wargaList = Warga::select('id', 'nama_lengkap')
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('iuran_kas.edit', compact('iuran', 'wargaList'));
    }

    public function update(Request $request, $id)
    {
        $iuran = IuranKas::findOrFail($id);

        $validated = $this->validateRequest($request);

        $iuran->update($validated);

        return redirect()->route('iuran-kas.index')
            ->with('success', 'Data iuran kas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $iuran = IuranKas::findOrFail($id);
        $iuran->delete();

        return redirect()->route('iuran-kas.index')
            ->with('success', 'Data iuran kas berhasil dihapus!');
    }

    /**
     * Helper method untuk validasi request.
     */
    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'warga_id' => 'required|exists:wargas,id',
            'jenis_iuran' => 'required|in:Iuran,Donasi',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:Lunas,Pending',
            'keterangan' => 'nullable|string|max:255',
        ]);
    }
}