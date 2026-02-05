@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-12">
  <div class="bg-white rounded shadow p-6">

    {{-- Alert sukses --}}
    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
      {{ session('success') }}
    </div>
    @endif

    {{-- Alert error --}}
    @if(session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
      {{ session('error') }}
    </div>
    @endif

    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

    <form method="POST" action="/login" id="loginForm" class="space-y-5">
      @csrf

      {{-- Email --}}
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" id="email" name="email"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="emailError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      {{-- Password --}}
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" id="password" name="password"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
        <p id="passwordError" class="text-sm text-red-500 mt-1 hidden"></p>
      </div>

      <button type="submit" id="loginBtn"
        class="w-full py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition disabled:opacity-50"
        disabled>
        Login
      </button>
    </form>

    <p class="text-sm text-center text-gray-600 mt-6">
      Belum punya akun?
      <a href="/register" class="text-blue-600 hover:underline">Daftar</a>
    </p>
  </div>
</div>

<script>
  const email = document.getElementById('email');
  const password = document.getElementById('password');
  const loginBtn = document.getElementById('loginBtn');

  const errors = {
    email: true,
    password: true
  };

  function validate() {
    loginBtn.disabled = Object.values(errors).includes(true);
  }

  email.addEventListener('input', () => {
    if (!email.value.includes('@')) {
      emailError.textContent = 'Email tidak valid';
      emailError.classList.remove('hidden');
      errors.email = true;
    } else {
      emailError.classList.add('hidden');
      errors.email = false;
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