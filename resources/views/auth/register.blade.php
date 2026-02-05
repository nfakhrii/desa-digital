@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-12">
  <div class="bg-white rounded shadow p-6">
    <h2 class="text-2xl font-bold mb-6 text-center">
      Registrasi Akun Warga
    </h2>

    <form method="POST" action="/register" id="registerForm" class="space-y-5">
      @csrf

      {{-- Nama --}}
      <div>
        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
        <input type="text" id="name" name="name"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="nameError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Email --}}
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" id="email" name="email"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="emailError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- NIK --}}
      <div>
        <label class="block text-sm font-medium mb-1">NIK</label>
        <input type="text" id="nik" name="nik"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="nikError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Password --}}
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" id="password" name="password"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="passwordError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      <button type="submit" id="submitBtn"
        class="w-full py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition disabled:opacity-50"
        disabled>
        Daftar
      </button>
    </form>

    <p class="text-sm text-center text-gray-600 mt-6">
      Sudah punya akun?
      <a href="/login" class="text-blue-600 hover:underline">Login</a>
    </p>
  </div>
</div>

<script>
  const name = document.getElementById('name');
  const email = document.getElementById('email');
  const nik = document.getElementById('nik');
  const password = document.getElementById('password');
  const submitBtn = document.getElementById('submitBtn');

  const errors = {
    name: true,
    email: true,
    nik: true,
    password: true
  };

  function validate() {
    submitBtn.disabled = Object.values(errors).includes(true);
  }

  name.addEventListener('input', () => {
    if (name.value.trim() === '') {
      nameError.textContent = 'Nama tidak boleh kosong';
      nameError.classList.remove('hidden');
      errors.name = true;
    } else {
      nameError.classList.add('hidden');
      errors.name = false;
    }
    validate();
  });

  email.addEventListener('input', () => {
    if (!email.value.includes('@')) {
      emailError.textContent = 'Format email tidak valid';
      emailError.classList.remove('hidden');
      errors.email = true;
    } else {
      emailError.classList.add('hidden');
      errors.email = false;
    }
    validate();
  });

  nik.addEventListener('input', () => {
    if (!/^\d{16}$/.test(nik.value)) {
      nikError.textContent = 'NIK harus 16 digit angka';
      nikError.classList.remove('hidden');
      errors.nik = true;
    } else {
      nikError.classList.add('hidden');
      errors.nik = false;
    }
    validate();
  });

  password.addEventListener('input', () => {
    if (password.value.length < 8) {
      passwordError.textContent = 'Password minimal 8 karakter';
      passwordError.classList.remove('hidden');
      errors.password = true;
    } else {
      passwordError.classList.add('hidden');
      errors.password = false;
    }
    validate();
  });
</script>
@endsection