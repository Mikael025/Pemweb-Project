<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Surat Bebas Lab - {{ $suratBebasLab->nomor_surat }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            color: #000;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
        }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm 25mm;
            margin: 20px auto;
            background: #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 25px;
            text-align: center;
        }
        .kop-surat h4, .kop-surat h5, .kop-surat h6 {
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-surat p {
            margin: 2px 0;
            font-size: 10pt;
        }
        .nomor-surat-section {
            text-align: center;
            margin-bottom: 25px;
        }
        .nomor-surat-section h5 {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 4px;
        }
        .content-body {
            text-align: justify;
            margin-bottom: 30px;
        }
        .table-identitas {
            width: 100%;
            margin-left: 20px;
            margin-bottom: 20px;
        }
        .table-identitas td {
            padding: 4px 0;
            vertical-align: top;
        }
        .ttd-section {
            float: right;
            width: 250px;
            text-align: left;
            margin-top: 40px;
        }
        @media print {
            body {
                background: none;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                box-shadow: none;
                padding: 0;
                margin: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container my-4 no-print text-center">
    <div class="alert alert-success d-inline-block py-2 px-4 mb-3">
        <strong>Preview Surat Berhasil Dibuat!</strong> Petugas dapat mencetak atau menyesuaikan data jika diperlukan.
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-primary btn-lg px-4">Cetak / Simpan PDF</button>
        <a href="{{ route('surat-bebas-lab.index') }}" class="btn btn-secondary btn-lg px-4 ms-2">Kembali ke Daftar</a>
    </div>
</div>

<div class="sheet">
    {{-- Kop Surat --}}
    <div class="kop-surat">
        <h6>{{ config('labkom.instansi', 'KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI') }}</h6>
        <h6>{{ config('labkom.fakultas', 'FAKULTAS / JURUSAN TERKAIT') }}</h6>
        <h4>{{ config('labkom.laboratorium', 'LABORATORIUM KOMPUTER PTIK') }}</h4>
        <p>{{ config('labkom.alamat', 'Jl. Kampus PTIK No. 1') }} | Email: {{ config('labkom.email', 'labkom.ptik@university.ac.id') }}</p>
    </div>

    {{-- Nomor Surat --}}
    <div class="nomor-surat-section">
        <h5>SURAT KETERANGAN BEBAS LABORATORIUM</h5>
        <p class="mb-0">Nomor: {{ $suratBebasLab->nomor_surat }}</p>
    </div>

    {{-- Isi Surat --}}
    <div class="content-body">
        <p>Yang bertanda tangan di bawah ini, Kepala Laboratorium Komputer PTIK menerangkan bahwa:</p>

        <table class="table-identitas">
            <tr>
                <td width="150">Nama Mahasiswa</td>
                <td width="20">:</td>
                <td><strong>{{ $suratBebasLab->nama }}</strong></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td><strong>{{ $suratBebasLab->nim }}</strong></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $suratBebasLab->alamat }}</td>
            </tr>
            <tr>
                <td>Tanggal Diterbitkan</td>
                <td>:</td>
                <td>{{ $suratBebasLab->tanggal_terbit->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        <p>
            Menyatakan dengan sebenarnya bahwa mahasiswa tersebut di atas <strong>TELAH BEBAS</strong> dari segala tanggungan peminjaman alat, inventaris, maupun administrasi peminjaman pada Laboratorium Komputer PTIK.
        </p>

        <p>
            Surat keterangan ini dapat dipergunakan sebagaimana mestinya untuk keperluan administrasi akademik (seperti persyaratan pendaftaran tugas akhir, sidang skripsi, atau yudisium).
        </p>

        @if ($suratBebasLab->catatan)
            <p class="mt-3">
                <strong>Catatan:</strong> {{ $suratBebasLab->catatan }}
            </p>
        @endif
    </div>

    {{-- Tanda Tangan --}}
    <div class="clearfix">
        <div class="ttd-section">
            <p class="mb-1">Ditetapkan di : Labkom PTIK</p>
            <p class="mb-4">Pada Tanggal : {{ $suratBebasLab->tanggal_terbit->translatedFormat('d F Y') }}</p>
            <p class="mb-1">{{ config('labkom.penandatangan.jabatan', 'Kepala Laboratorium Komputer PTIK') }},</p>
            <br><br><br>
            <p class="mb-0 fw-bold"><u>{{ config('labkom.penandatangan.nama', 'Dr. Labkom PTIK, M.Kom.') }}</u></p>
            <p class="mb-0">NIP. {{ config('labkom.penandatangan.nip', '198501012010121001') }}</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
