<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Desa Digital</title>

  {{-- Tailwind + Vite --}}
  @vite(['resources/js/app.js'])

  {{-- SweetAlert (GLOBAL) --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

  {{-- HEADER --}}
  <header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="font-bold text-lg">
        <a href="/" class="hover:text-blue-600">
          Desa Digital
        </a>
      </h1>

      <nav class="space-x-4 text-sm">
        <a href="/dashboard" class="hover:text-blue-600">Dashboard</a>
        <a href="/desa" class="hover:text-blue-600">Profil Desa</a>
        <a href="/galeri" class="hover:text-blue-600">Galeri</a>

        @auth
        <form action="/logout" method="POST" class="inline">
          @csrf
          <button class="text-red-600 hover:underline">
            Logout
          </button>
        </form>
        @endauth
      </nav>
    </div>
  </header>

  {{-- CONTENT --}}
  <main class="flex-1 max-w-7xl mx-auto px-6 py-8 w-full">
    @yield('content')
  </main>

  {{-- FOOTER --}}
  <footer class="text-center text-sm text-gray-500 py-6">
    © {{ date('Y') }} Desa Digital
  </footer>

</body>

</html>