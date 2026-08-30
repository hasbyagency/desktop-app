<?php

namespace App\Http\Controllers;

use App\Models\DonaturLocal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DonaturClientController extends Controller
{
    private $apiUrl = 'http://127.0.0.1:8000/api/donatur';
    private $apiKey = 'rahasia123';

    // 1. Ambil data (Tarik dari API -> Simpan ke SQLite -> Tampilkan dari SQLite)
    public function index()
    {
        try {
            // Coba ambil data dari API Server
            $response = Http::timeout(3)->withHeaders([
                'X-API-KEY' => $this->apiKey,
                'Accept'    => 'application/json',
            ])->get($this->apiUrl);

            if ($response->successful()) {
                $apiDonaturs = $response->json()['data'] ?? [];

                // Simpan atau Perbarui Data dari API ke SQLite Lokal
                foreach ($apiDonaturs as $item) {
                    DonaturLocal::updateOrCreate(
                        ['kode_donatur' => $item['kode_donatur']],
                        [
                            'sapaan'          => $item['sapaan'],
                            'nama'            => $item['nama'],
                            'nomor_handphone' => $item['nomor_handphone'],
                            'alamat'          => $item['alamat'],
                            'npwz'            => $item['npwz'],
                            'npwp'            => $item['npwp'],
                            'kode_pos'        => $item['kode_pos'],
                            'is_synced'       => true,
                        ]
                    );
                }

                // Coba sinkronkan data lokal yang sebelumnya tertunda saat offline
                $this->syncPendingData();
            }
        } catch (\Exception $e) {
            // Jika koneksi ke API Server gagal (Offline), sistem akan mengabaikan error
            // dan langsung mengambil data yang tersimpan di SQLite lokal.
        }

        // Ambil data dari SQLite lokal untuk ditampilkan ke View
        $donaturs = DonaturLocal::latest()->get();

        return view('donatur.index', compact('donaturs'));
    }

    // 2. Simpan Data Baru (Mendukung Simpan Offline)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_donatur' => 'required',
            'sapaan'       => 'required',
            'nama'         => 'required',
        ]);

        $isSynced = false;

        try {
            // Kirim langsung ke API Server
            $response = Http::timeout(3)->withHeaders([
                'X-API-KEY' => $this->apiKey,
                'Accept'    => 'application/json',
            ])->post($this->apiUrl, $request->all());

            if ($response->successful()) {
                $isSynced = true;
            }
        } catch (\Exception $e) {
            // Server offline, data akan ditandai belum tersinkronisasi (is_synced = false)
            $isSynced = false;
        }

        // Simpan ke SQLite Lokal
        DonaturLocal::create([
            'kode_donatur'    => $request->kode_donatur,
            'sapaan'          => $request->sapaan,
            'nama'            => $request->nama,
            'nomor_handphone' => $request->nomor_handphone,
            'alamat'          => $request->alamat,
            'npwz'            => $request->npwz,
            'npwp'            => $request->npwp,
            'kode_pos'        => $request->kode_pos,
            'is_synced'       => $isSynced,
        ]);

        $message = $isSynced 
            ? 'Data berhasil disimpan dan disinkronkan ke Server API!' 
            : 'Server Offline. Data berhasil disimpan ke SQLite Lokal dan akan disinkronkan saat terhubung kembali.';

        return redirect()->back()->with('success', $message);
    }

    // 3. Fungsi Helper untuk Mengirim Data Pending ke Server
    private function syncPendingData()
    {
        $pendingData = DonaturLocal::where('is_synced', false)->get();

        foreach ($pendingData as $donatur) {
            try {
                $response = Http::timeout(3)->withHeaders([
                    'X-API-KEY' => $this->apiKey,
                    'Accept'    => 'application/json',
                ])->post($this->apiUrl, [
                    'kode_donatur'    => $donatur->kode_donatur,
                    'sapaan'          => $donatur->sapaan,
                    'nama'            => $donatur->nama,
                    'nomor_handphone' => $donatur->nomor_handphone,
                    'alamat'          => $donatur->alamat,
                    'npwz'            => $donatur->npwz,
                    'npwp'            => $donatur->npwp,
                    'kode_pos'        => $donatur->kode_pos,
                ]);

                if ($response->successful()) {
                    $donatur->update(['is_synced' => true]);
                }
            } catch (\Exception $e) {
                break; // Hentikan perulangan jika server tiba-tiba tidak merespons
            }
        }
    }
}