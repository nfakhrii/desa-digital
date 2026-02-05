@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">
      Upload Foto Desa
    </h1>

    <a href="/dashboard"
      class="text-sm text-blue-600 hover:underline">
      ← Kembali ke Dashboard
    </a>
  </div>

  <div class="bg-white rounded shadow p-6">
    <form
      method="POST"
      action="/admin/galeri"
      enctype="multipart/form-data"
      class="space-y-5">
      @csrf

      {{-- Judul --}}
      <div>
        <label class="block text-sm font-medium mb-1">
          Judul Foto
        </label>
        <input
          name="judul"
          required
          placeholder="Contoh: Kegiatan Gotong Royong"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
      </div>

      {{-- Foto --}}
      <div>
        <label class="block text-sm font-medium mb-1">
          Foto
        </label>
        <input
          type="file"
          name="foto"
          required
          accept="image/*"
          class="w-full text-sm">
        <p class="text-xs text-gray-500 mt-1">
          Format JPG/PNG, maksimal 2MB
        </p>
      </div>

      {{-- Submit --}}
      <div class="flex gap-4 pt-2">
        <button
          type="submit"
          class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
          Upload
        </button>

        <a href="/dashboard"
          class="px-5 py-2 border rounded hover:bg-gray-50 transition">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection