<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ZakatCalculator;
use InvalidArgumentException;

class ZakatController extends Controller
{
    public function index()
    {
        return view('calculator');
    }

    public function hitungFitrah(Request $request)
    {
        $request->validate([
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        $jumlahOrang = (int)$request->input('jumlah_orang');

        try {
            $hasil = ZakatCalculator::hitungZakatFitrah($jumlahOrang);
            return redirect()->route('zakat.index')->with([
                'hasil' => $hasil,
                'jenis_zakat' => 'fitrah'
            ]);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['gagal' => $e->getMessage()])->withInput();
        }
    }
    
    public function hitungPenghasilan(Request $request)
    {
        $request->validate([
            'pendapatan_bruto' => 'required|numeric', 
            'periode' => 'required|string|in:bulan,tahun',
            'pendapatan_lain' => 'nullable|numeric',
        ]);

        try {
            $bruto = (float)$request->input('pendapatan_bruto');
            $lain = (float)$request->input('pendapatan_lain', 0);
            $periode = $request->input('periode');

            $hasil = ZakatCalculator::hitungZakatPenghasilan($bruto, $lain, $periode);

            return redirect()->route('zakat.index')->with([
                'hasil' => $hasil,
                'jenis_zakat' => 'penghasilan'
            ]);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['gagal' => $e->getMessage()])->withInput();
        }
    }
    
    public function hitungLogamMulia(Request $request)
    {
        
        $request->validate([
            'berat_logam' => 'required|numeric',
            'jenis_logam' => 'required|string|in:emas,perak',
            'harga_per_gram' => 'required|numeric|min:1',
        ]);

        try {
            $berat = (float)$request->input('berat_logam');
            $jenis = $request->input('jenis_logam');
            $harga = (float)$request->input('harga_per_gram');

            $hasil = ZakatCalculator::hitungZakatLogamMulia($berat, $harga, $jenis);

            return redirect()->route('zakat.index')->with([
                'hasil' => $hasil,
                'jenis_zakat' => 'logam_mulia'
            ]);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['gagal' => $e->getMessage()])->withInput();
        }
    }

    public function hitungPerniagaan(Request $request)
    {
        
        $request->validate([
            'modal_setahun' => 'required|numeric',
            'utang_jangka_pendek' => 'nullable|numeric',
        ]);

        try {
            $modal = (float)$request->input('modal_setahun');
            $utang = (float)$request->input('utang_jangka_pendek', 0);

            $hasil = ZakatCalculator::hitungZakatPerniagaan($modal, $utang);

            return redirect()->route('zakat.index')->with([
                'hasil' => $hasil,
                'jenis_zakat' => 'perniagaan'
            ]);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['gagal' => $e->getMessage()])->withInput();
        }
    }

    public function hitungSaham(Request $request)
    {
        
        $request->validate([
            'total_aset' => 'required|numeric',
            'harga_emas_per_gram' => 'required|numeric|min:1',
        ]);

        try {
            $totalAset = (float)$request->input('total_aset');
            $hargaEmas = (float)$request->input('harga_emas_per_gram');

            $hasil = ZakatCalculator::hitungZakatSaham($totalAset, $hargaEmas);

            return redirect()->route('zakat.index')->with([
                'hasil' => $hasil,
                'jenis_zakat' => 'saham'
            ]);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withErrors(['gagal' => $e->getMessage()])->withInput();
        }
    }
}