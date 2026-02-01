@extends('layouts.mobile.app')
@section('content')
    <style>
        body {
            background: var(--bg-body, #dff9fb);
        }

        .idcard-container {
            width: 400px;
            min-height: 520px;
            margin: 100px auto 40px auto;
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 8px 32px 0 rgba(50, 116, 94, 0.13);
            overflow: hidden;
            font-family: 'Segoe UI', Arial, sans-serif;
            position: relative;
            border: 1.5px solid #e0e7ef;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .idcard-header-modern {
            background: linear-gradient(120deg, #00254a 70%, #2f6fa3 100%);
            height: 120px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 36px;
        }

        .profile-pic-modern {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 2px 16px rgba(50, 116, 94, 0.13);
            position: absolute;
            top: 80px;
            left: 36px;
            background: #fff;
        }

        .company-logo-modern {
            position: absolute;
            top: 24px;
            right: 32px;
            width: 60px;
            opacity: 0.95;
        }

        .idcard-body-modern {
            padding: 110px 28px 18px 28px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .idcard-name-modern {
            font-size: 1.5rem;
            font-weight: 700;
            color: #00254a;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .idcard-position-modern {
            font-size: 1.08rem;
            color: #00254a;
            font-weight: 500;
        }

        .idcard-position-modern_jabatan {
            font-size: 1rem;
            color: #00254a;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .idcard-info-modern {
            display: flex;
            align-items: center;
            font-size: 1.01rem;
            color: #444;
            margin-bottom: 10px;
        }

        .idcard-info-modern i {
            font-size: 1.13rem;
            color: #00254a;
            margin-right: 10px;
            width: 22px;
            text-align: center;
        }

        .barcode-modern {
            margin: 32px 0 16px 0;
            text-align: center;
        }

        .barcode-modern img {
            height: 54px;
        }

        .idcard-footer-modern {
            text-align: center;
            font-size: 1.01rem;
            color: #00254a;
            font-weight: 500;
            margin-bottom: 18px;
            letter-spacing: 0.5px;
        }

        .company-name-modern {
            position: absolute;
            left: 36px;
            top: 30px;
            color: #fff;
            font-size: 1.08rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 8px rgba(50, 116, 94, 0.13);
            max-width: 60%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 400px) {
            .idcard-container {
                width: 90%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <div id="header-section">
        <div class="appHeader bg-primary text-light">
            <div class="left">
                <a href="{{ route('dashboard.index') }}" class="headerButton goBack">
                    <ion-icon name="chevron-back-outline"></ion-icon>
                </a>
            </div>
            <div class="pageTitle">ID Card</div>
            <div class="right"></div>
        </div>
    </div>
    <div id="content-section">
        <div class="idcard-container" id="idcard-area">
            <div class="idcard-header-modern">
                @if ($generalsetting->logo && Storage::exists('public/logo/' . $generalsetting->logo))
                    <img src="{{ asset('storage/logo/' . $generalsetting->logo) }}" alt="Logo Perusahaan" class="company-logo-modern" alt="Company Logo">
                @else
                    <img src="data:image/jpeg;base64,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" class="company-logo-modern" alt="Company Logo">
                @endif
                <div class="company-name-modern">
                    {{ $generalsetting->nama_perusahaan ?? 'Nama Perusahaan' }}
                </div>
            </div>

            @if (!empty($karyawan->foto))
                @if (Storage::disk('public')->exists('/karyawan/' . $karyawan->foto))
                    <img src="{{ getfotoKaryawan($karyawan->foto) }}" class="profile-pic-modern" alt="Profile Picture">
                @else
                    <img src="{{ asset('assets/template/img/sample/avatar/avatar1.jpg') }}" class="profile-pic-modern" alt="Profile Picture">
                @endif
            @else
                <img src="{{ asset('assets/template/img/sample/avatar/avatar1.jpg') }}" class="profile-pic-modern" alt="Profile Picture">
            @endif

            <div class="idcard-body-modern">
                <div class="idcard-name-modern">{{ textUpperCase($karyawan->nama_karyawan) }}</div>
                <div class="idcard-position-modern">{{ $karyawan->nama_dept }}</div>

                <!-- <div class="idcard-info-modern"><i class="fa-solid fa-id-badge"></i> ID: {{ $karyawan->nik }}</div> -->
                <!-- <div class="idcard-info-modern"><i class="fa-solid fa-calendar-plus"></i> Join Date:
                    {{ date('d-m-Y', strtotime($karyawan->tanggal_masuk)) }}</div> -->
                <!-- <div class="idcard-info-modern"><i class="fa-solid fa-phone"></i> {{ $karyawan->no_hp }}</div> -->
                <!-- <div class="idcard-info-modern"><i class="fa-solid fa-user"></i> {{ $karyawan->nama_jabatan }}</div> -->
                <div class="barcode-modern d-flex justify-content-center">
                    {!! DNS1D::getBarcodeHTML($karyawan->nik, 'C128', 2, 54) !!}
                </div>
            </div>
            <div class="idcard-footer-modern">
                {{ $generalsetting->nama_perusahaan }}
            </div>
        </div>
        <div style="text-align:center; margin: 24px 0 0 0; z-index:2; position:relative;">
            <button id="download-idcard" class="btn btn-success"
                style="background:#32745e; color:#fff; border:none; border-radius:8px; padding:8px 18px; font-size:1rem; box-shadow:0 2px 8px rgba(50,116,94,0.13);">
                <i class="fa-solid fa-download"></i> Download JPG
            </button>
        </div>
    </div>
    <script>
        // Ketika dokumen selesai dimuat, jalankan fungsi ini
        document.addEventListener('DOMContentLoaded', function() {
            // Temukan tombol dengan id 'download-idcard'
            var btn = document.getElementById('download-idcard');
            // Jika tombol ditemukan, tambahkan event listener untuk klik
            if (btn) {
                btn.addEventListener('click', function() {
                    // Temukan area dengan id 'idcard-area'
                    var area = document.getElementById('idcard-area');
                    // Jika area tidak ditemukan, tampilkan pesan error
                    if (!area) {
                        alert('ID Card tidak ditemukan!');
                        return;
                    }
                    // Jika html2canvas tidak terdefinisi, tampilkan pesan error
                    if (typeof html2canvas === 'undefined') {
                        alert('Gagal memuat html2canvas. Pastikan koneksi internet Anda stabil.');
                        return;
                    }
                    // Gunakan html2canvas untuk mengubah area menjadi canvas
                    html2canvas(area, {
                        backgroundColor: null, // Tidak mengubah warna latar belakang
                        scale: 2 // Meningkatkan skala gambar untuk kualitas lebih baik
                    }).then(function(canvas) {
                        // Buat elemen 'a' untuk download gambar
                        var link = document.createElement('a');
                        // Tentukan nama file yang akan diunduh
                        link.download = 'idcard-{{ $karyawan->nik }}.jpg';
                        // Tentukan URL gambar yang akan diunduh
                        link.href = canvas.toDataURL('image/jpeg', 0.95); // Kualitas gambar 95%
                        // Klik elemen 'a' untuk memulai unduhan
                        link.click();
                    }).catch(function(e) {
                        // Jika terjadi error saat membuat gambar, tampilkan pesan error
                        alert('Gagal membuat gambar: ' + e);
                    });
                });
            }
        });
    </script>
@endsection
