@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">Tambah Data Warga</h2>
    <a href="/admin/warga" class="text-sm text-blue-600 hover:underline">
      ← Kembali
    </a>
  </div>

  <div class="bg-white rounded shadow p-6">
    <form method="POST" action="/admin/warga" class="space-y-5">
      @csrf

      {{-- NIK --}}
      <div>
        <label class="block text-sm font-medium mb-1">NIK</label>
        <input type="text" id="nik" name="nik"
          placeholder="16 digit NIK"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="nikError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Nama --}}
      <div>
        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
        <input type="text" id="nama" name="nama"
          placeholder="Masukkan nama lengkap"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="namaError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Jenis Kelamin --}}
      <div>
        <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
        <select id="jk" name="jenis_kelamin"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
          <option value="">-- Pilih --</option>
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
        <p id="jkError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Tanggal Lahir --}}
      <div>
        <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="tglError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Alamat --}}
      <div>
        <label class="block text-sm font-medium mb-1">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3"
          placeholder="Masukkan alamat lengkap"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500"></textarea>
        <p id="alamatError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Submit --}}
      <div class="flex gap-4">
        <button type="submit" id="submitBtn"
          class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition disabled:opacity-50"
          disabled>
          Simpan
        </button>

        <a href="/admin/warga"
          class="px-5 py-2 border rounded hover:bg-gray-50 transition">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

{{-- VALIDASI REALTIME --}}
<script>
  const nik = document.getElementById('nik');
  const nama = document.getElementById('nama');
  const jk = document.getElementById('jk');
  const tgl = document.getElementById('tanggal_lahir');
  const alamat = document.getElementById('alamat');
  const submitBtn = document.getElementById('submitBtn');

  const errors = {
    nik: true,
    nama: true,
    jk: true,
    tgl: true,
    alamat: true
  };

  function validate() {
    submitBtn.disabled = Object.values(errors).includes(true);
  }

  nik.addEventListener('input', () => {
    errors.nik = !/^\d{16}$/.test(nik.value);
    document.getElementById('nikError').textContent =
      errors.nik ? 'NIK harus 16 digit angka' : '';
    document.getElementById('nikError').classList.toggle('hidden', !errors.nik);
    validate();
  });

  nama.addEventListener('input', () => {
    errors.nama = nama.value.trim().length < 3;
    document.getElementById('namaError').textContent =
      errors.nama ? 'Nama minimal 3 karakter' : '';
    document.getElementById('namaError').classList.toggle('hidden', !errors.nama);
    validate();
  });

  jk.addEventListener('change', () => {
    errors.jk = jk.value === '';
    document.getElementById('jkError').textContent =
      errors.jk ? 'Pilih jenis kelamin' : '';
    document.getElementById('jkError').classList.toggle('hidden', !errors.jk);
    validate();
  });

  tgl.addEventListener('change', () => {
    errors.tgl = tgl.value === '';
    document.getElementById('tglError').textContent =
      errors.tgl ? 'Tanggal lahir wajib diisi' : '';
    document.getElementById('tglError').classList.toggle('hidden', !errors.tgl);
    validate();
  });

  alamat.addEventListener('input', () => {
    errors.alamat = alamat.value.trim().length < 5;
    document.getElementById('alamatError').textContent =
      errors.alamat ? 'Alamat minimal 5 karakter' : '';
    document.getElementById('alamatError').classList.toggle('hidden', !errors.alamat);
    validate();
  });
</script>
@endsection