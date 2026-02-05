<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Surat {{ $surat->jenis_surat }}</title>

  <style>
    @page {
      size: A4;
      margin: 3cm;
    }

    body {
      font-family: "Times New Roman", serif;
      font-size: 12pt;
      line-height: 1.6;
      color: #000;
    }

    .kop {
      text-align: center;
      border-bottom: 3px solid #000;
      padding-bottom: 10px;
      margin-bottom: 30px;
    }

    .kop h1 {
      margin: 0;
      font-size: 16pt;
      text-transform: uppercase;
    }

    .kop p {
      margin: 2px 0;
      font-size: 11pt;
    }

    .judul {
      text-align: center;
      font-weight: bold;
      text-decoration: underline;
      margin-bottom: 30px;
      font-size: 14pt;
      text-transform: uppercase;
    }

    .isi {
      text-align: justify;
      margin-bottom: 30px;
    }

    .data {
      margin: 20px 0;
    }

    .data td {
      padding: 4px 8px;
      vertical-align: top;
    }

    .ttd {
      width: 100%;
      margin-top: 50px;
    }

    .ttd .kanan {
      width: 40%;
      float: right;
      text-align: center;
    }

    .btn-print {
      margin-top: 40px;
      text-align: center;
    }

    .btn-print button {
      padding: 8px 16px;
      font-size: 12pt;
      cursor: pointer;
    }

    @media print {
      .btn-print {
        display: none;
      }
    }
  </style>
</head>

<body>

  {{-- KOP SURAT --}}
  <div class="kop">
    <h1>Pemerintah Desa {{ strtoupper($desa->nama_desa ?? 'DESA') }}</h1>
    <p>Kecamatan {{ $desa->kecamatan ?? '-' }}, Kabupaten {{ $desa->kabupaten ?? '-' }}</p>
    <p>Alamat Kantor Desa</p>
  </div>

  {{-- JUDUL --}}
  <div class="judul">
    Surat {{ $surat->jenis_surat }}
  </div>

  {{-- ISI --}}
  <div class="isi">
    <p>
      Yang bertanda tangan di bawah ini, Kepala Desa
      {{ $desa->nama_desa ?? '________' }},
      Kecamatan {{ $desa->kecamatan ?? '________' }},
      Kabupaten {{ $desa->kabupaten ?? '________' }},
      dengan ini menerangkan bahwa:
    </p>

    <table class="data">
      <tr>
        <td width="150">Nama</td>
        <td width="10">:</td>
        <td>{{ auth()->user()->name }}</td>
      </tr>
      <tr>
        <td>NIK</td>
        <td>:</td>
        <td>{{ auth()->user()->nik }}</td>
      </tr>
    </table>

    <p>
      Benar bahwa yang bersangkutan telah mengajukan
      <strong>Surat {{ $surat->jenis_surat }}</strong>
      melalui Sistem Informasi Desa Digital dan surat ini
      dibuat untuk digunakan sebagaimana mestinya.
    </p>
  </div>

  {{-- TANDA TANGAN --}}
  <div class="ttd">
    <div class="kanan">
      <p>
        Katingan, {{ date('d F Y') }}
      </p>
      <p>
        Kepala Desa
      </p>

      <br><br><br>

      <p>
        <strong>(............................)</strong>
      </p>
    </div>
  </div>

  <div style="clear: both;"></div>

  {{-- BUTTON PRINT --}}
  <div class="btn-print">
    <button onclick="window.print()">
      Cetak / Download PDF
    </button>
  </div>

</body>

</html>