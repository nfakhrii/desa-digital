@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">
  Dashboard Admin Desa
</h2>

{{-- Statistik --}}
<section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
  <div class="bg-white rounded shadow p-6">
    <p class="text-sm text-gray-500">Total Warga</p>
    <p class="text-3xl font-bold">{{ $totalWarga }}</p>
  </div>

  <div class="bg-white rounded shadow p-6">
    <p class="text-sm text-gray-500">Laki-laki</p>
    <p class="text-3xl font-bold text-blue-600">{{ $lakiLaki }}</p>
  </div>

  <div class="bg-white rounded shadow p-6">
    <p class="text-sm text-gray-500">Perempuan</p>
    <p class="text-3xl font-bold text-pink-600">{{ $perempuan }}</p>
  </div>
</section>

{{-- Menu Admin --}}
<section class="bg-white rounded shadow p-6">
  <h3 class="font-semibold mb-4">Menu Admin</h3>

  <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <li>
      <a href="/admin/warga"
        class="block p-4 border rounded hover:bg-gray-50">
        Manajemen Data Warga
      </a>
    </li>

    <li>
      <a href="/admin/surat"
        class="block p-4 border rounded hover:bg-gray-50">
        Manajemen Surat
      </a>
    </li>

    <li>
      <a href="/admin/desa"
        class="block p-4 border rounded hover:bg-gray-50">
        Profil Desa
      </a>
    </li>

    <li>
      <a href="/admin/galeri"
        class="block p-4 border rounded hover:bg-gray-50">
        Galeri Desa
      </a>
    </li>
  </ul>
</section>

{{-- Logout --}}
<form method="POST" action="/logout" class="mt-8">
  @csrf
  <button
    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
    Logout
  </button>
</form>
@endsection