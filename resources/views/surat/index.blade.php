@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold">
    Status Pengajuan Surat
  </h2>

  <a href="/dashboard"
    class="text-sm text-blue-600 hover:underline">
    ← Kembali ke Dashboard
  </a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full border border-gray-200">
    <thead class="bg-gray-100 text-left">
      <tr>
        <th class="px-4 py-3 border-b">No</th>
        <th class="px-4 py-3 border-b">Jenis Surat</th>
        <th class="px-4 py-3 border-b">Keterangan</th>
        <th class="px-4 py-3 border-b">Status</th>
        <th class="px-4 py-3 border-b">Tanggal</th>
        <th class="px-4 py-3 border-b text-center">Aksi</th>
      </tr>
    </thead>

    <tbody>
      @forelse ($surats as $surat)
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-3 border-b">
          {{ $loop->iteration }}
        </td>

        <td class="px-4 py-3 border-b capitalize font-medium">
          {{ $surat->jenis_surat }}
        </td>

        <td class="px-4 py-3 border-b">
          {{ $surat->keterangan }}
        </td>

        <td class="px-4 py-3 border-b">
          <span
            class="
                  px-2 py-1 rounded text-sm
                  @if($surat->status === 'diajukan') bg-gray-200 text-gray-800
                  @elseif($surat->status === 'diproses') bg-yellow-200 text-yellow-800
                  @elseif($surat->status === 'selesai') bg-green-200 text-green-800
                  @endif
                ">
            {{ ucfirst($surat->status) }}
          </span>
        </td>

        <td class="px-4 py-3 border-b text-sm text-gray-600">
          {{ $surat->created_at->format('d M Y H:i') }}
        </td>

        <td class="px-4 py-3 border-b text-center">
          @if($surat->status === 'selesai')
          <a href="/surat/{{ $surat->id }}/download"
            class="inline-block px-3 py-1 text-sm bg-green-600 text-white rounded hover:bg-green-700 transition">
            Download
          </a>
          @else
          <span class="text-gray-400 text-sm">-</span>
          @endif
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6"
          class="px-4 py-6 text-center text-gray-500">
          Belum ada pengajuan surat.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection