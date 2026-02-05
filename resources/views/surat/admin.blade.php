@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h2 class="text-2xl font-bold">
    Manajemen Surat Masuk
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
        <th class="px-4 py-3 border-b">Nama Warga</th>
        <th class="px-4 py-3 border-b">Jenis Surat</th>
        <th class="px-4 py-3 border-b">Keterangan</th>
        <th class="px-4 py-3 border-b">Status</th>
        <th class="px-4 py-3 border-b text-center">Aksi</th>
      </tr>
    </thead>

    <tbody>
      @forelse ($surats as $surat)
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-3 border-b">
          {{ $loop->iteration }}
        </td>

        <td class="px-4 py-3 border-b font-medium">
          {{ $surat->user->name }}
        </td>

        <td class="px-4 py-3 border-b capitalize">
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

        <td class="px-4 py-3 border-b text-center">
          <form method="POST"
            action="/admin/surat/{{ $surat->id }}/status"
            class="flex items-center justify-center gap-2">
            @csrf

            <select name="status"
              class="border rounded px-2 py-1 text-sm">
              <option value="diajukan" {{ $surat->status === 'diajukan' ? 'selected' : '' }}>
                Diajukan
              </option>
              <option value="diproses" {{ $surat->status === 'diproses' ? 'selected' : '' }}>
                Diproses
              </option>
              <option value="selesai" {{ $surat->status === 'selesai' ? 'selected' : '' }}>
                Selesai
              </option>
            </select>

            <button type="submit"
              class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition">
              Ubah
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6"
          class="px-4 py-6 text-center text-gray-500">
          Belum ada surat masuk.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection