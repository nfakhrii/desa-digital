@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

  {{-- KIRI: Kembali --}}
  <a href="/dashboard"
    class="text-sm text-blue-600 hover:underline w-fit">
    ← Kembali ke Dashboard
  </a>

  {{-- TENGAH: Judul --}}
  <h2 class="text-2xl font-bold text-center md:text-left">
    Data Warga
  </h2>

  {{-- KANAN: Tambah --}}
  <a href="/admin/warga/create"
    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition w-fit">
    + Tambah Warga
  </a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full border border-gray-200">
    <thead class="bg-gray-100 text-left">
      <tr>
        <th class="px-4 py-3 border-b">NIK</th>
        <th class="px-4 py-3 border-b">Nama</th>
        <th class="px-4 py-3 border-b">Jenis Kelamin</th>
        <th class="px-4 py-3 border-b">Alamat</th>
        <th class="px-4 py-3 border-b text-center">Aksi</th>
      </tr>
    </thead>

    <tbody>
      @forelse($wargas as $warga)
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-3 border-b">
          {{ $warga->nik }}
        </td>

        <td class="px-4 py-3 border-b font-medium">
          {{ $warga->nama }}
        </td>

        <td class="px-4 py-3 border-b capitalize">
          {{ $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
        </td>

        <td class="px-4 py-3 border-b">
          {{ $warga->alamat }}
        </td>

        <td class="px-4 py-3 border-b text-center space-x-2">
          <a href="/admin/warga/{{ $warga->id }}/edit"
            class="inline-block px-3 py-1 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
            Edit
          </a>

          <form method="POST"
            action="/admin/warga/{{ $warga->id }}/delete"
            class="inline-block"
            onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
            @csrf
            <button
              class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition">
              Hapus
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
          Belum ada data warga.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection