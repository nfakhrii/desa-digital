@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Edit Data Warga</h2>
    <a href="/admin/warga" class="text-sm text-blue-600 hover:underline">
      ← Kembali
    </a>
  </div>

  <div class="bg-white rounded shadow p-6">
    <form method="POST" action="/admin/warga/{{ $warga->id }}" class="space-y-5">
      @csrf

      {{-- NIK --}}
      <div>
        <label class="block text-sm font-medium mb-1">NIK</label>
        <input type="text" id="nik" name="nik"
          value="{{ $warga->nik }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="nikError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Nama --}}
      <div>
        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
        <input type="text" id="nama" name="nama"
          value="{{ $warga->nama }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="namaError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Jenis Kelamin --}}
      <div>
        <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
        <select id="jk" name="jenis_kelamin"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
          <option value="">-- Pilih --</option>
          <option value="L" {{ $warga->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
          <option value="P" {{ $warga->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        <p id="jkError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Tanggal Lahir --}}
      <div>
        <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
          value="{{ $warga->tanggal_lahir }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="tglError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Alamat --}}
      <div>
        <label class="block text-sm font-medium mb-1">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">{{ $warga->alamat }}</textarea>
        <p id="alamatError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Submit --}}
      <div class="flex gap-4">
        <button type="submit" id="submitBtn"
          class="px-5 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition disabled:opacity-50"
          disabled>
          Update
        </button>

        <a href="/admin/warga"
          class="px-5 py-2 border rounded hover:bg-gray-50 transition">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

<script>
  const nik = document.getElementById('nik');
  const nama = document.getElementById('nama');
  const jk = document.getElementById('jk');
  const tgl = document.getElementById('tanggal_lahir');
  const alamat = document.getElementById('alamat');
  const submitBtn = document.getElementById('submitBtn');

  const errors = {
    nik: false,
    nama: false,
    jk: false,
    tgl: false,
    alamat: false
  };

  function validate() {
    submitBtn.disabled = Object.values(errors).includes(true);
  }

  function showError(id, condition, message) {
    const el = document.getElementById(id);
    el.textContent = condition ? message : '';
    el.classList.toggle('hidden', !condition);
  }

  nik.addEventListener('input', () => {
    errors.nik = !/^\d{16}$/.test(nik.value);
    showError('nikError', errors.nik, 'NIK harus 16 digit angka');
    validate();
  });

  nama.addEventListener('input', () => {
    errors.nama = nama.value.trim().length < 3;
    showError('namaError', errors.nama, 'Nama minimal 3 karakter');
    validate();
  });

  jk.addEventListener('change', () => {
    errors.jk = jk.value === '';
    showError('jkError', errors.jk, 'Pilih jenis kelamin');
    validate();
  });

  tgl.addEventListener('change', () => {
    errors.tgl = tgl.value === '';
    showError('tglError', errors.tgl, 'Tanggal lahir wajib diisi');
    validate();
  });

  alamat.addEventListener('input', () => {
    errors.alamat = alamat.value.trim().length < 5;
    showError('alamatError', errors.alamat, 'Alamat minimal 5 karakter');
    validate();
  });

  /* VALIDASI AWAL SAAT PAGE LOAD */
  nik.dispatchEvent(new Event('input'));
  nama.dispatchEvent(new Event('input'));
  jk.dispatchEvent(new Event('change'));
  tgl.dispatchEvent(new Event('change'));
  alamat.dispatchEvent(new Event('input'));
</script>
@endsection