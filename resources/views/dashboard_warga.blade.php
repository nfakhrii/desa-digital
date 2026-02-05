@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">
  Dashboard Warga
</h2>

{{-- Greeting --}}
<section class="bg-white rounded shadow p-6 mb-8">
  <p class="text-gray-600">Halo,</p>
  <p class="text-xl font-semibold">
    {{ auth()->user()->name }}
  </p>
</section>

{{-- Menu Warga --}}
<section class="bg-white rounded shadow p-6">
  <h3 class="font-semibold mb-4">Layanan Warga</h3>

  <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <li>
      <a href="/surat/create"
        class="block p-4 border rounded hover:bg-gray-50 transition">
        <p class="font-medium">Ajukan Surat</p>
        <p class="text-sm text-gray-500">
          Ajukan surat domisili, usaha, dan lainnya
        </p>
      </a>
    </li>

    <li>
      <a href="/surat"
        class="block p-4 border rounded hover:bg-gray-50 transition">
        <p class="font-medium">Tracking Surat</p>
        <p class="text-sm text-gray-500">
          Lihat status pengajuan surat Anda
        </p>
      </a>
    </li>
  </ul>
</section>

{{-- Logout --}}
<form method="POST" action="/logout" class="mt-8">
  @csrf
  <button
    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
    Logout
  </button>
</form>
@endsection