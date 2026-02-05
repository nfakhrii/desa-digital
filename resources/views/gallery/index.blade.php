@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
  <h1 class="text-2xl font-bold mb-6 text-center">
    Galeri Desa
  </h1>

  <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($galleries as $foto)
    <div class="bg-white rounded shadow overflow-hidden">
      <img
        src="{{ asset('storage/'.$foto->foto) }}"
        class="w-full h-40 object-cover">
      <div class="p-3 text-center text-sm font-medium">
        {{ $foto->judul }}
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection