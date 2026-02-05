@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

  {{-- HEADER --}}
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">
      Galeri Desa
    </h1>

    <div class="flex gap-3">
      <a href="/dashboard"
        class="text-sm text-blue-600 hover:underline">
        ← Dashboard
      </a>

      <a href="/admin/galeri/create"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-sm">
        + Upload Foto
      </a>
    </div>
  </div>

  {{-- GRID GALERI --}}
  @if($galleries->count())
  <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($galleries as $foto)
    <div class="bg-white rounded shadow overflow-hidden">

      {{-- IMAGE --}}
      <img
        src="{{ asset('storage/'.$foto->foto) }}"
        class="w-full h-40 object-cover">

      {{-- CONTENT --}}
      <div class="p-3 text-sm">

        {{-- EDIT JUDUL --}}
        <form
          method="POST"
          action="/admin/galeri/{{ $foto->id }}/update"
          class="mb-2">
          @csrf
          <input
            name="judul"
            value="{{ $foto->judul }}"
            class="w-full border rounded px-2 py-1 text-sm text-center focus:ring focus:border-blue-500">
          <button
            class="block mx-auto mt-1 text-xs text-blue-600 hover:underline">
            Simpan Judul
          </button>
        </form>

        {{-- HAPUS --}}
        <form
          method="POST"
          action="/admin/galeri/{{ $foto->id }}/delete"
          onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
          class="text-center">
          @csrf
          <button
            class="text-red-600 hover:underline text-xs">
            Hapus Foto
          </button>
        </form>

      </div>

    </div>
    @endforeach
  </div>
  @else
  <div class="bg-white rounded shadow p-6 text-center text-gray-500">
    Belum ada foto di galeri desa.
  </div>
  @endif

</div>
@endsection