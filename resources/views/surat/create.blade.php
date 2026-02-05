@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold">
      Pengajuan Surat
    </h2>

    <a href="/dashboard"
      class="text-sm text-blue-600 hover:underline">
      ← Kembali ke Dashboard
    </a>
  </div>

  <div class="bg-white rounded shadow p-6">
    <form method="POST" action="/surat" class="space-y-6">
      @csrf

      {{-- Jenis Surat --}}
      <div>
        <label class="block text-sm font-medium mb-1">
          Jenis Surat
        </label>

        <select name="jenis_surat"
          required
          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-500">
          <option value="">-- Pilih Jenis Surat --</option>
          <option value="Domisili">Surat Domisili</option>
          <option value="Usaha">Surat Usaha</option>
          <option value="Tidak Mampu">Surat Tidak Mampu</option>
        </select>
      </div>

      {{-- Keterangan --}}
      <div>
        <label class="block text-sm font-medium mb-1">
          Keterangan
        </label>

        <textarea name="keterangan"
          rows="4"
          required
          placeholder="Tuliskan keterangan pengajuan surat..."
          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-500"></textarea>
      </div>

      {{-- Submit --}}
      <div class="flex items-center gap-4">
        <button type="submit"
          class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
          Ajukan Surat
        </button>

        <a href="/dashboard"
          class="text-sm text-gray-600 hover:underline">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection