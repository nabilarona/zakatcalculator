<?php

namespace App\Models;

class ZakatCalculator 
{
    const NISAB_PENGHASILAN_BULANAN = 5240000;
    const NISAB_EMAS_GRAM = 85;
    const NISAB_PERAK_GRAM = 595;
    const TARIF_ZAKAT = 0.025;
    const ZAKAT_FITRAH_PER_ORANG = 40000; 
    const HARGA_EMAS_PER_GRAM_DEFAULT = 1300000;

    public static function hitungZakatFitrah(int $jumlahOrang): array
    {
        if ($jumlahOrang <= 0) {
            throw new \InvalidArgumentException('Jumlah orang harus lebih dari 0');
        }

        $totalZakat = $jumlahOrang * self::ZAKAT_FITRAH_PER_ORANG;

        return [
            'wajib' => true,
            'nisab_tercapai' => true,
            'total_zakat' => $totalZakat,
            'keterangan' => 'Zakat Fitrah wajib dibayarkan, disalurkan sebelum salat Idul Fitri.'
        ];
    }

    public static function hitungZakatPenghasilan(float $pendapatanBruto, float $pendapatanLain, string $periode): array
    {
        if ($pendapatanBruto < 0 || $pendapatanLain < 0) {
            throw new \InvalidArgumentException('Pendapatan tidak boleh negatif');
        }

        if (!in_array($periode, ['bulan', 'tahun'])) {
            throw new \InvalidArgumentException('Periode harus "bulan" atau "tahun"');
        }

        $totalPenghasilan = $pendapatanBruto + $pendapatanLain;
        $nisab = ($periode === 'tahun') ? (self::NISAB_PENGHASILAN_BULANAN * 12) : self::NISAB_PENGHASILAN_BULANAN;
        $nisabTercapai = $totalPenghasilan >= $nisab;
        $totalZakat = 0;

        if ($nisabTercapai) {
            $totalZakat = $totalPenghasilan * self::TARIF_ZAKAT;
            $status = 'Wajib Zakat: Penghasilan sudah mencapai Nisab.';
        } else {
            $status = 'Tidak Wajib Zakat: Penghasilan belum mencapai Nisab ' . number_format($nisab, 0, ',', '.') . ' IDR.';
        }

        return [
            'wajib' => $nisabTercapai,
            'nisab_tercapai' => $nisabTercapai,
            'total_zakat' => $totalZakat,
            'keterangan' => $status
        ];
    }

    public static function hitungZakatLogamMulia(float $beratLogam, float $hargaLogamPerGram, string $jenisLogam): array
    {
        if ($beratLogam < 0 || $hargaLogamPerGram < 0) {
            throw new \InvalidArgumentException('Berat dan harga logam tidak boleh negatif');
        }

        if (!in_array($jenisLogam, ['emas', 'perak'])) {
            throw new \InvalidArgumentException('Jenis logam harus "emas" atau "perak"');
        }

        $nisabGram = ($jenisLogam === 'emas') ? self::NISAB_EMAS_GRAM : self::NISAB_PERAK_GRAM;
        $nilaiHarta = $beratLogam * $hargaLogamPerGram;
        $nisabTercapai = $beratLogam >= $nisabGram;
        $totalZakat = 0;

        if ($nisabTercapai) {
            $totalZakat = $nilaiHarta * self::TARIF_ZAKAT;
            $status = 'Wajib Zakat: Berat ' . ucfirst($jenisLogam) . ' telah melebihi nisab ' . $nisabGram . ' gram.';
        } else {
            $status = 'Tidak Wajib Zakat: Berat ' . ucfirst($jenisLogam) . ' belum mencapai nisab ' . $nisabGram . ' gram.';
        }

        return [
            'wajib' => $nisabTercapai,
            'nisab_tercapai' => $nisabTercapai,
            'total_zakat' => $totalZakat,
            'keterangan' => $status
        ];
    }
    
    public static function hitungZakatPerniagaan(
        float $modalSetahun, 
        float $utangJangkaPendek,
        float $hargaEmasPerGram = null
    ): array
    {
        if ($modalSetahun < 0 || $utangJangkaPendek < 0) {
            throw new \InvalidArgumentException('Semua nilai tidak boleh negatif');
        }

        $hargaEmas = $hargaEmasPerGram ?? self::HARGA_EMAS_PER_GRAM_DEFAULT;

        $hartaBersih = $modalSetahun - $utangJangkaPendek;
        $nisabUang = self::NISAB_EMAS_GRAM * $hargaEmas;
        $nisabTercapai = $hartaBersih >= $nisabUang && $hartaBersih > 0;
        $totalZakat = 0;

        if ($nisabTercapai) {
            $totalZakat = $hartaBersih * self::TARIF_ZAKAT;
            $status = 'Wajib Zakat: Harta Perniagaan mencapai nisab dan sudah haul.';
        } else {
            $status = 'Tidak Wajib Zakat: Harta Perniagaan belum mencapai nisab ' . number_format($nisabUang, 0, ',', '.') . ' IDR, atau harta bersih kurang dari nol.';
        }

        return [
            'wajib' => $nisabTercapai,
            'nisab_tercapai' => $nisabTercapai,
            'total_zakat' => $totalZakat,
            'keterangan' => $status
        ];
    }

    public static function hitungZakatSaham(float $totalAset, float $hargaEmasPerGram = null): array
    {
        if ($totalAset < 0) {
            throw new \InvalidArgumentException('Total aset tidak boleh negatif');
        }

        $hargaEmas = $hargaEmasPerGram ?? self::HARGA_EMAS_PER_GRAM_DEFAULT;

        $nisabUang = self::NISAB_EMAS_GRAM * $hargaEmas;
        $nisabTercapai = $totalAset >= $nisabUang;
        $totalZakat = 0;

        if ($nisabTercapai) {
            $totalZakat = $totalAset * self::TARIF_ZAKAT;
            $status = 'Wajib Zakat: Total aset Saham/Tabungan mencapai nisab ' . number_format($nisabUang, 0, ',', '.') . ' IDR dan sudah haul (1 tahun).';
        } else {
            $status = 'Tidak Wajib Zakat: Total aset Saham/Tabungan belum mencapai nisab ' . number_format($nisabUang, 0, ',', '.') . ' IDR.';
        }

        return [
            'wajib' => $nisabTercapai,
            'nisab_tercapai' => $nisabTercapai,
            'total_zakat' => $totalZakat,
            'keterangan' => $status
        ];
    }
}
