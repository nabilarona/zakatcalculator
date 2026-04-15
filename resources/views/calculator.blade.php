<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Zakat - Zakat Lebih Mudah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        :root {
            --color-primary: #0a3d62;
            --color-primary-light: #1e5a8e;
            --color-secondary: #f39c12;
            --color-accent: #e67e22;
            --color-background: #f8f9fa;
            --color-text: #2c3e50;
            --color-success: #27ae60;
            --color-danger: #e74c3c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--color-text);
            overflow-x: hidden;
        }

        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--color-primary) 0%, #1e5a8e 50%, #2980b9 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,96C1248,75,1344,53,1392,42.7L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            animation: wave 15s ease-in-out infinite;
        }

        @keyframes wave {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(-50px); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 2rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 2rem;
            opacity: 0.95;
            animation: fadeInUp 1.2s ease-out;
        }

        .hero-btn {
            background: var(--color-secondary);
            color: white;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            box-shadow: 0 10px 30px rgba(243, 156, 18, 0.4);
            transition: all 0.3s ease;
            animation: fadeInUp 1.4s ease-out;
        }

        .hero-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(243, 156, 18, 0.6);
            background: var(--color-accent);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
            animation: fadeInUp 1.6s ease-out;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
            color: var(--color-secondary);
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .calculator-section {
            background: var(--color-background);
            padding: 4rem 0;
            position: relative;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 3rem;
        }

        .zakat-nav-item {
            cursor: pointer;
            padding: 1.5rem 0.5rem;
            margin: 0 0.5rem;
            border-radius: 1rem;
            transition: all 0.3s ease;
            text-align: center;
            border: 2px solid transparent;
            background: white;
            color: var(--color-text);
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            min-width: 120px;
            flex-grow: 1;
        }

        @media (min-width: 768px) {
            .zakat-nav-item {
                flex-grow: 0;
            }
        }

        .zakat-nav-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .zakat-nav-item.active {
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-light));
            color: white;
            border-color: var(--color-secondary);
            box-shadow: 0 10px 30px rgba(10, 61, 98, 0.3);
            transform: translateY(-5px);
        }

        .zakat-nav-item i {
            margin-bottom: 0.5rem;
        }

        .form-card, .info-card {
            border-radius: 2rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            background: white;
            border: none;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .form-card h3, .info-card h3 {
            color: var(--color-primary);
            border-bottom: 3px solid var(--color-secondary);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        .input-group-text-custom {
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-light));
            color: white;
            border: none;
            font-weight: 600;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 0.2rem rgba(243, 156, 18, 0.25);
        }

        .btn-primary-premium {
            background: linear-gradient(135deg, var(--color-secondary), var(--color-accent));
            border: none;
            transition: all 0.3s ease;
            padding: 1rem 2rem;
            border-radius: 0.75rem;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }

        .btn-primary-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
        }

        .result-box {
            border-radius: 1.5rem;
            padding: 2rem;
            margin-top: 2rem;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-left: 5px solid var(--color-success);
            display: none;
            animation: slideInDown 0.5s ease-out;
            box-shadow: 0 10px 30px rgba(39, 174, 96, 0.2);
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .info-box {
            background: linear-gradient(135deg, #fff9e6 0%, #ffe5b4 100%);
            border-left: 4px solid var(--color-secondary);
            transition: all 0.3s ease;
        }

        .info-box:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(243, 156, 18, 0.2);
        }

        footer {
            background: var(--color-primary);
            color: white;
            padding: 2rem 0;
            text-align: center;
        }

        .scroll-to-calc {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-20px); }
            60% { transform: translateX(-50%) translateY(-10px); }
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1rem; }
            .hero-stats { flex-direction: column; gap: 1.5rem; }
        }
    </style>
</head>
<body>

    <section class="hero-section" id="home">
        <div class="hero-content">
            <h1 class="hero-title">
                <i class="fas fa-hand-holding-heart"></i> Kalkulator Zakat
            </h1>
            <p class="hero-subtitle">
                Kami disini akan membantu Kamu menghitung zakat dengan mudah, cepat, dan akurat.<br>
                Tunaikan kewajiban dengan penuh ketenangan hati.
            </p>
            <button class="hero-btn" onclick="document.getElementById('calculator').scrollIntoView({behavior: 'smooth'})">
                Mulai Hitung Zakat <i class="fas fa-arrow-down ms-2"></i>
            </button>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number"><i class="fas fa-calculator"></i> 6</span>
                    <span class="stat-label">Jenis Zakat</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><i class="fas fa-clock"></i> 30s</span>
                    <span class="stat-label">Perhitungan Cepat</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><i class="fas fa-shield-alt"></i> 100%</span>
                    <span class="stat-label">Akurat & Aman</span>
                </div>
            </div>
        </div>
        
        <div class="scroll-to-calc">
            <i class="fas fa-chevron-down fa-2x text-white"></i>
        </div>
    </section>

    <section class="calculator-section" id="calculator">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-mosque me-2"></i> Pilih Jenis Zakat
            </h2>

            <div class="row justify-content-center mb-5">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center">
                        <div class="zakat-nav-item active" data-zakat="penghasilan">
                            <i class="fas fa-wallet d-block mb-2 fa-2x"></i> Zakat Penghasilan
                        </div>
                        <div class="zakat-nav-item" data-zakat="fitrah">
                            <i class="fas fa-utensils d-block mb-2 fa-2x"></i> Zakat Fitrah
                        </div>
                        <div class="zakat-nav-item" data-zakat="logam_mulia">
                            <i class="fas fa-gem d-block mb-2 fa-2x"></i> Zakat Logam Mulia
                        </div>
                        <div class="zakat-nav-item" data-zakat="perniagaan">
                            <i class="fas fa-store d-block mb-2 fa-2x"></i> Zakat Perniagaan
                        </div>
                        <div class="zakat-nav-item" data-zakat="saham">
                            <i class="fas fa-chart-line d-block mb-2 fa-2x"></i> Zakat Saham/Tabungan
                        </div>
                        <div class="zakat-nav-item" data-zakat="info_more">
                            <i class="fas fa-book-open d-block mb-2 fa-2x"></i> Info & Doa
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div id="result-box" class="result-box">
                        <h4 class="fw-bold mb-3" style="color: var(--color-success);">
                            <i class="fas fa-check-circle me-2"></i> Hasil Perhitungan Zakat Anda
                        </h4>
                        <div id="result-details"></div>
                    </div>

                    <div id="zakat-content">
                        
                        <!-- Zakat Penghasilan -->
                        <div id="penghasilan" class="zakat-form form-card active">
                            <h3 class="fw-bold mb-4"><i class="fas fa-wallet me-2"></i> Kalkulator Zakat Penghasilan</h3>
                            <p class="text-muted">Nisab standar yang digunakan adalah <strong>Rp 5.240.000,- / bulan</strong> atau <strong>Rp 62.880.000,- / tahun</strong>. Zakat dihitung <strong>2.5%</strong> dari total pendapatan bruto.</p>
                            <form id="form_penghasilan" onsubmit="return false;">
                                <input type="hidden" name="jenis_zakat" value="penghasilan">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilihan Periode Gaji</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="periode" id="gajiBulanan" value="bulan" checked>
                                        <label class="form-check-label" for="gajiBulanan">Per Bulan</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="periode" id="gajiTahunan" value="tahun">
                                        <label class="form-check-label" for="gajiTahunan">Per Tahun</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="pendapatan_bruto" class="form-label">Pendapatan Utama Bruto</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="pendapatan_bruto" id="pendapatan_bruto" class="form-control" placeholder="Contoh: 6.000.000" required min="1">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="pendapatan_lain" class="form-label">Pendapatan Lain (Opsional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="pendapatan_lain" id="pendapatan_lain" class="form-control" placeholder="Contoh: 500000" value="0">
                                    </div>
                                    <small class="text-muted">Zakat dihitung dari total pendapatan bruto (2.5%) jika mencapai nisab.</small>
                                </div>
                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary-premium">
                                        <i class="fas fa-calculator me-2"></i> Hitung Zakat Penghasilan
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Zakat Fitrah -->
                        <div id="fitrah" class="zakat-form form-card" style="display: none;">
                            <h3 class="fw-bold mb-4"><i class="fas fa-utensils me-2"></i> Kalkulator Zakat Fitrah</h3>
                            <p class="text-muted">Zakat Fitrah ditunaikan dalam bentuk uang setara 1 sha' makanan, senilai <strong>Rp 40.000</strong> per orang.</p>
                            <form id="form_fitrah" onsubmit="return false;">
                                <input type="hidden" name="jenis_zakat" value="fitrah">
                                <div class="mb-4">
                                    <label for="jumlah_orang" class="form-label fw-bold">Jumlah Orang yang Ingin Zakat</label>
                                    <input type="number" name="jumlah_orang" id="jumlah_orang" class="form-control" placeholder="Masukkan jumlah jiwa" required min="1">
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-premium">
                                        <i class="fas fa-calculator me-2"></i> Hitung Total Zakat Fitrah
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Zakat Logam Mulia -->
                        <div id="logam_mulia" class="zakat-form form-card" style="display: none;">
                            <h3 class="fw-bold mb-4"><i class="fas fa-gem me-2"></i> Kalkulator Zakat Logam Mulia</h3>
                            <p class="text-muted">Nisab Emas <strong>85 gram</strong> atau Perak <strong>595 gram</strong>. Tarif zakat <strong>2.5%</strong> dari nilai simpanan setelah haul.</p>
                            <form id="form_logam_mulia" onsubmit="return false;">
                                <input type="hidden" name="jenis_zakat" value="logam_mulia">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Jenis Logam</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_logam" id="radioEmas" value="emas" checked>
                                        <label class="form-check-label" for="radioEmas">Emas (Nisab 85g)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_logam" id="radioPerak" value="perak">
                                        <label class="form-check-label" for="radioPerak">Perak (Nisab 595g)</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="berat_logam" class="form-label">Total Berat Logam Tersimpan (Gram)</label>
                                    <div class="input-group">
                                        <input type="number" name="berat_logam" id="berat_logam" class="form-control" placeholder="Contoh: 100" required min="1">
                                        <span class="input-group-text input-group-text-custom">gram</span>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="harga_logam" class="form-label">Harga Logam per Gram (IDR)</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="harga_logam" id="harga_logam" class="form-control" placeholder="Contoh: 1.300.000" required min="1">
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-premium">
                                        <i class="fas fa-calculator me-2"></i> Hitung Zakat Logam Mulia
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Zakat Perniagaan -->
                        <div id="perniagaan" class="zakat-form form-card" style="display: none;">
                            <h3 class="fw-bold mb-4"><i class="fas fa-store me-2"></i> Kalkulator Zakat Perniagaan/Dagang</h3>
                            <p class="text-muted">Nisab setara <strong>85 gram emas</strong>. Tarif zakat <strong>2.5%</strong> dari harta bersih setelah haul.</p>
                            
                            <form id="form_perniagaan" onsubmit="return false;">
                                <input type="hidden" name="jenis_zakat" value="perniagaan">
                                
                                <div class="mb-3">
                                    <label for="modal" class="form-label">Modal Selama Setahun</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="modal_setahun" id="modal" class="form-control" placeholder="Contoh: 200.000.000" required min="1">
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="utang_dagang" class="form-label">Utang Dagang (Opsional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="utang_jangka_pendek" id="utang_dagang" class="form-control" placeholder="Utang Jangka Pendek" value="0">
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-premium">
                                        <i class="fas fa-calculator me-2"></i> Hitung Zakat Perniagaan
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Zakat Saham/Tabungan -->
                        <div id="saham" class="zakat-form form-card" style="display: none;">
                            <h3 class="fw-bold mb-4"><i class="fas fa-chart-line me-2"></i> Kalkulator Zakat Saham / Tabungan</h3>
                            <p class="text-muted">Nisab setara <strong>85 gram emas</strong>. Tarif zakat <strong>2.5%</strong> dari total harta yang tersimpan selama 1 tahun.</p>
                            
                            <form id="form_saham" onsubmit="return false;">
                                <input type="hidden" name="jenis_zakat" value="saham">
                                
                                <div class="mb-3">
                                    <label for="total_aset" class="form-label">Total Nilai Aset Saham/Tabungan</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="total_aset" id="total_aset" class="form-control" placeholder="Contoh: 100.000.000" value="0" required min="1">
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="harga_emas_saham" class="form-label">Harga Emas per Gram (IDR)</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom">Rp</span>
                                        <input type="number" name="harga_emas_per_gram" id="harga_emas_saham" class="form-control" placeholder="Contoh: 1.300.000" value="1300000" required min="1">
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-premium">
                                        <i class="fas fa-calculator me-2"></i> Hitung Zakat Saham/Tabungan
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Info & Doa -->
                        <div id="info_more" class="zakat-form info-card" style="display: none;">
                            <h3 class="fw-bold mb-4"><i class="fas fa-book me-2"></i> Info & Doa Zakat</h3>
                            
                            <div class="info-sections">
                                <div class="info-box rounded-3 mb-4 p-4 border">
                                    <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fas fa-info-circle me-2"></i> Tentang Zakat</h5>
                                    <p><strong>Zakat</strong> adalah salah satu pilar utama dalam Islam yang berfungsi sebagai pembersihan harta sekaligus membantu sesama. Secara bahasa, <em>zakat</em> berarti bersih, suci, dan berkembang.</p>
                                    
                                    <p class="mb-2"><strong>Dasar Hukum:</strong></p>
                                    <p class="fst-italic mb-2">"Ambillah zakat dari harta mereka guna membersihkan dan menyucikan mereka..." (QS. At-Taubah: 103)</p>
                                    <p class="fst-italic mb-2">"Dan laksanakanlah sholat, tunaikanlah zakat..." (QS. Al-Baqarah: 43)</p>
                                    <p class="fst-italic mb-3">Rasulullah SAW bersabda: "Islam dibangun di atas lima perkara... menunaikan zakat..." (HR. Bukhari & Muslim)</p>
                                    
                                    <p class="mb-2"><strong>Manfaat Zakat:</strong></p>
                                    <ul>
                                        <li>Membersihkan harta dari unsur tidak halal</li>
                                        <li>Mendekatkan diri kepada Allah</li>
                                        <li>Mengentaskan kemiskinan dan kesenjangan ekonomi</li>
                                        <li>Mewujudkan keadilan sosial dalam masyarakat</li>
                                    </ul>
                                </div>
                                
                                <div class="info-box rounded-3 mb-3 p-4 border">
                                    <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fas fa-pray me-2"></i> Doa Saat Membayar Zakat</h5>
                                    
                                    <div class="mb-4 pb-3 border-bottom">
                                        <h6 class="fw-bold mb-2">Niat Zakat Fitrah</h6>
                                        <h6 class="text-center mb-2 fw-bold">نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنْ نَفْسِي فَرْضًا لِلَّهِ تَعَالَى</h6>
                                        <p class="text-center"><em>Nawaitu an ukhrija zakatal fithri 'an nafsî fardhan lillâhi ta'âlâ.</em></p>
                                        <p class="text-center fst-italic">"Aku niat mengeluarkan zakat fitrah untuk diriku sendiri, fardu karena Allah Ta'âlâ."</p>
                                    </div>
                                    
                                    <div>
                                        <h6 class="fw-bold mb-2">Niat Zakat Maal</h6>
                                        <h6 class="text-center mb-2 fw-bold">نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْمَالِ عَنْ نَفْسِي فَرْضًا لِلَّهِ تَعَالَى</h6>
                                        <p class="text-center"><em>Nawaitu an ukhrija zakatal maali 'an nafsii fardhol lillahi ta'ala.</em></p>
                                        <p class="text-center fst-italic">"Aku niat mengeluarkan zakat maal dari diriku sendiri, fardhu karena Allah Ta'ala."</p>
                                    </div>
                                </div>
                                
                                <div class="info-box rounded-3 mb-3 p-4 border">
                                    <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fas fa-hands me-2"></i> Doa Setelah Menunaikan Zakat</h5>
                                    <h6 class="text-center mb-2 fw-bold">رَبَّنَا تَقَبَّلْ مِنَّا إِنَّكَ أَنْتَ السَّمِيعُ الْعَلِيمُ</h6>
                                    <p class="text-center"><em>Rabbana taqabbal minna innaka antassamii'ul 'aliim.</em></p>
                                    <p class="text-center fst-italic">"Ya Tuhan kami, terimalah (amal) dari kami. Sesungguhnya Engkau Maha Mendengar lagi Maha Mengetahui."</p>
                                </div>
                                
                                <div class="info-box rounded-3 mb-3 p-4 border">
                                    <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fas fa-gift me-2"></i> Doa Saat Menerima Zakat (Untuk Amil/Penerima)</h5>
                                    <h6 class="text-center mb-2 fw-bold">آجَرَكَ اللهُ فِيمَا أَعْطَيْتَ وَبَارَكَ فِيمَا أَبْقَيْتَ وَجَعَلَهُ لَكَ طَهُورًا</h6>
                                    <p class="text-center"><em>Aajaraka Allahu fiimaa a'thaita, wa baaraka fiimaa abqaita, wa ja'alahu laka thuhuuraa.</em></p>
                                    <p class="text-center fst-italic">"Semoga Allah memberikan pahala atas apa yang engkau berikan, dan semoga Dia memberikan berkah atas harta yang kau tinggalkan, dan menjadikannya suci untukmu."</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p class="mb-2"><i class="fas fa-mosque me-2"></i> <strong>Kalkulator Zakat Premium</strong></p>
            <p class="mb-0"><small>&copy; 2025 NabDev. Dibuat dengan semangat berbagi kebaikan.</small></p>
            <p class="mb-0"><small>Nisab dapat berubah sesuai harga emas/ketetapan pemerintah.</small></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        
        const NISAB_PENGHASILAN_BULANAN = 5240000; 
        const NISAB_EMAS_GRAM = 85;
        const NISAB_PERAK_GRAM = 595;
        const ZAKAT_RATE = 0.025;
        const ZAKAT_FITRAH_PER_ORANG = 40000;
        const HARGA_EMAS_PATOKAN = 1300000; 
        const NISAB_MAL_TAHUNAN = NISAB_EMAS_GRAM * HARGA_EMAS_PATOKAN;
        

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        function displayResult(zakatLabel, totalZakat, wajibBayar, nisabInfo) {
            const resultBox = document.getElementById('result-box');
            const resultDetails = document.getElementById('result-details');
            const statusClass = wajibBayar ? 'text-success' : 'text-danger';
            const statusText = wajibBayar ? 'WAJIB BAYAR ZAKAT' : 'TIDAK WAJIB BAYAR ZAKAT';
            const zakatRupiah = formatRupiah(totalZakat);
            
            let zakatNominalText = totalZakat > 0 ? zakatRupiah : 'Rp 0';
            const keteranganTotalZakat = totalZakat > 0 ? 
                `<small class="text-muted d-block">Zakat yang Wajib Dibayar</small>
                 <h3 class="fw-bolder text-primary m-0">${zakatNominalText}</h3>` :
                `<small class="text-muted d-block">Zakat yang harus dikeluarkan</small>
                 <h3 class="fw-bolder text-primary m-0">${zakatNominalText}</h3>`;

            let html = `
                <div class="result-detail" style="border-bottom: 1px dashed #ccc; padding-bottom: 1rem; margin-bottom: 1rem;">
                    <p class="mb-1"><strong><i class="fas fa-tag me-2"></i>Jenis Zakat:</strong> ${zakatLabel}</p>
                </div>
                <div class="result-detail" style="border-bottom: 1px dashed #ccc; padding-bottom: 1rem; margin-bottom: 1rem;">
                    <p class="mb-1"><strong><i class="fas fa-info-circle me-2"></i>Keterangan Nisab:</strong> ${nisabInfo}</p>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2">
                    <div>
                        <p class="m-0 fw-bold fs-5 ${statusClass}">
                            <i class="fas ${wajibBayar ? 'fa-check-circle' : 'fa-times-circle'} me-2"></i> ${statusText}
                        </p>
                    </div>
                    <div class="text-end">
                        ${keteranganTotalZakat}
                    </div>
                </div>
            `;

            resultDetails.innerHTML = html;
            resultBox.style.display = 'block';
            window.scrollTo({ top: resultBox.offsetTop - 100, behavior: 'smooth' });
            
        }

        function hitungPenghasilan() {
            const pendapatanBruto = parseFloat(document.getElementById('pendapatan_bruto').value) || 0;
            const pendapatanLain = parseFloat(document.getElementById('pendapatan_lain').value) || 0;
            const periode = document.querySelector('input[name="periode"]:checked').value;

            let totalPendapatanBruto = pendapatanBruto + pendapatanLain;
            let nisab = 0;
            let nisabLabel = '';

            if (periode === 'bulan') {
                nisab = NISAB_PENGHASILAN_BULANAN;
                nisabLabel = `Nisab Bulanan: ${formatRupiah(nisab)}`;
            } else {
                nisab = NISAB_MAL_TAHUNAN;
                totalPendapatanBruto = totalPendapatanBruto * 12;
                nisabLabel = `Nisab Tahunan: ${formatRupiah(nisab)}`;
            }

            const wajibBayar = totalPendapatanBruto >= nisab;
            let totalZakat = 0;

            if (wajibBayar) {
                totalZakat = totalPendapatanBruto * ZAKAT_RATE;
            }

            if (periode === 'tahun') {
                const zakatPerBulan = totalZakat / 12;
                nisabLabel = `${nisabLabel}. Total pendapatan/tahun: ${formatRupiah(totalPendapatanBruto)}. Zakat per bulan: ${formatRupiah(zakatPerBulan)}`;
            } else {
                nisabLabel = `${nisabLabel}. Total pendapatan: ${formatRupiah(totalPendapatanBruto)}`;
            }

            displayResult("Zakat Penghasilan", totalZakat, wajibBayar, nisabLabel);
        }

        function hitungFitrah() {
            const jumlahOrang = parseInt(document.getElementById('jumlah_orang').value) || 0;
            const nisabLabel = `Berdasarkan jumlah jiwa (${jumlahOrang} orang). Setara ${formatRupiah(ZAKAT_FITRAH_PER_ORANG)} / jiwa.`;
            let totalZakat = 0;
            let wajibBayar = jumlahOrang > 0;

            if (wajibBayar) {
                totalZakat = jumlahOrang * ZAKAT_FITRAH_PER_ORANG;
            }

            displayResult("Zakat Fitrah", totalZakat, wajibBayar, nisabLabel);
        }

        function hitungLogamMulia() {
            const jenisLogam = document.querySelector('input[name="jenis_logam"]:checked').value;
            const beratLogam = parseFloat(document.getElementById('berat_logam').value) || 0;
            const hargaLogam = parseFloat(document.getElementById('harga_logam').value) || 0;

            let nisabGram = jenisLogam === 'emas' ? NISAB_EMAS_GRAM : NISAB_PERAK_GRAM;
            let nisabLabelJenis = jenisLogam === 'emas' ? 'Emas' : 'Perak';

            const nilaiLogam = beratLogam * hargaLogam;
            const nisabRupiah = nisabGram * hargaLogam;
            const wajibBayar = beratLogam >= nisabGram;
            let totalZakat = 0;

            if (wajibBayar) {
                totalZakat = nilaiLogam * ZAKAT_RATE;
            }

            const nisabInfo = `Nisab ${nisabLabelJenis}: ${nisabGram} gram (${formatRupiah(nisabRupiah)}). Total simpanan: ${beratLogam.toFixed(2)} gram.`;
            displayResult("Zakat Logam Mulia (" + nisabLabelJenis.toUpperCase() + ")", totalZakat, wajibBayar, nisabInfo);
        }

        function hitungPerniagaan() {
            const modal = parseFloat(document.getElementById('modal').value) || 0;
            const utangDagang = parseFloat(document.getElementById('utang_dagang').value) || 0;

            const asetBersih = modal - utangDagang;
            const nisab = NISAB_MAL_TAHUNAN;
            const wajibBayar = asetBersih >= nisab;
            let totalZakat = 0;

            if (wajibBayar) {
                totalZakat = asetBersih * ZAKAT_RATE;
            }

            const nisabInfo = `Nisab: ${formatRupiah(nisab)}. Aset Bersih Haul: ${formatRupiah(asetBersih)}.`;
            displayResult("Zakat Perniagaan/Dagang", totalZakat, wajibBayar, nisabInfo);
        }

        function hitungSaham() {
            const totalAset = parseFloat(document.getElementById('total_aset').value) || 0;
            const hargaEmas = parseFloat(document.getElementById('harga_emas_saham').value) || 1300000;
    
            const nisab = 85 * hargaEmas;
            const wajibBayar = totalAset >= nisab;
            let totalZakat = 0;

            if (wajibBayar) {
            totalZakat = totalAset * ZAKAT_RATE;
            }

            const nisabInfo = `Nisab: ${formatRupiah(nisab)}. Total Aset: ${formatRupiah(totalAset)}.`;
            displayResult("Zakat Saham/Tabungan", totalZakat, wajibBayar, nisabInfo);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.zakat-nav-item');
            const forms = document.querySelectorAll('.zakat-form');
            const resultBox = document.getElementById('result-box');
            
            const calculationMap = {
                'form_penghasilan': hitungPenghasilan,
                'form_fitrah': hitungFitrah,
                'form_logam_mulia': hitungLogamMulia,
                'form_perniagaan': hitungPerniagaan,
                'form_saham': hitungSaham
            };

            function showForm(zakatType) {
                forms.forEach(form => form.style.display = 'none');
                navItems.forEach(item => item.classList.remove('active'));

                const activeForm = document.getElementById(zakatType);
                if (activeForm) {
                    activeForm.style.display = 'block';
                }

                const activeNavItem = document.querySelector(`[data-zakat="${zakatType}"]`);
                if (activeNavItem) {
                    activeNavItem.classList.add('active');
                }
            }

            navItems.forEach(item => {
                item.addEventListener('click', function() {
                    const zakatType = this.getAttribute('data-zakat');
                    showForm(zakatType);
                    resultBox.style.display = 'none';
                });
            });

            Object.keys(calculationMap).forEach(formId => {
                const form = document.getElementById(formId);
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        if (!form.checkValidity()) {
                            form.classList.add('was-validated');
                            return;
                        }
                        
                        const calculateFunction = calculationMap[formId];
                        calculateFunction();
                        form.classList.remove('was-validated');
                    });
                }
            });

            showForm('penghasilan');
        });
    </script>
</body>
</html>