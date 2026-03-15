<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Dwitama CRM</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=DM+Sans:opsz,wght@9..40,400;9..40,500&display=swap"
    rel="stylesheet">
  <style>
    body {
      font-family: 'DM Sans', sans-serif;
    }

    .lora {
      font-family: 'Lora', serif;
    }

    input:focus {
      outline: none;
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-[#F5F4F1] px-4 py-8">

  <div class="w-full max-w-[380px] flex flex-col items-center gap-6">

    {{-- Brand --}}
    <div class="flex flex-col items-center gap-3">
      <div
        class="w-24 h-24 rounded-2xl bg-red-700 border border-black/[0.06] flex items-center justify-center shadow-md p-2">
        <img src="{{ asset('image/logodtps2.png') }}" alt="Dwitama Logo" class="w-full h-full object-contain">
      </div>
      <div class="text-center">
        <p class="text-[11px] font-medium tracking-[0.13em] uppercase text-red-700/50 mb-0.5">Enterprise Platform</p>
        <h1 class="lora text-[22px] font-semibold text-stone-900 tracking-tight">Dwitama CRM</h1>
      </div>
    </div>

    {{-- Divider --}}
    <div class="w-full h-px bg-red-700/10"></div>

    {{-- Card --}}
    <div class="w-full bg-white border border-black/[0.07] rounded-2xl p-8 shadow-sm">

      <div class="mb-6">
        <h2 class="lora text-[20px] font-medium text-stone-900 mb-1">Masuk ke akun</h2>
        <p class="text-[13px] text-stone-400">Selamat datang kembali</p>
      </div>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
          <label for="email" class="block text-[11px] font-medium tracking-[0.08em] uppercase text-stone-500 mb-1.5">
            Alamat Email
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-300 pointer-events-none flex">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </span>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="nama@perusahaan.com"
              required autofocus autocomplete="name"
              class="w-full pl-9 pr-3 py-2.5 text-[14px] text-stone-900 bg-stone-50 border border-stone-200 rounded-[10px] placeholder-stone-300 transition-all duration-200 focus:bg-white focus:border-red-700 focus:ring-[3px] focus:ring-red-700/10" />
          </div>
          @error('email')
            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        {{-- Password --}}
        <div class="mb-2">
          <label for="password" class="block text-[11px] font-medium tracking-[0.08em] uppercase text-stone-500 mb-1.5">
            Kata Sandi
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-300 pointer-events-none flex">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </span>
            <input type="password" name="password" id="password" placeholder="••••••••" required
              autocomplete="current-password"
              class="w-full pl-9 pr-10 py-2.5 text-[14px] text-stone-900 bg-stone-50 border border-stone-200 rounded-[10px] placeholder-stone-300 transition-all duration-200 focus:bg-white focus:border-red-700 focus:ring-[3px] focus:ring-red-700/10" />
            <button type="button" onclick="togglePassword()" aria-label="Tampilkan kata sandi"
              class="absolute right-3 top-1/2 -translate-y-1/2 flex text-stone-300 hover:text-stone-500 transition-colors">
              <svg id="eye-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>
          @error('password')
            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        {{-- Remember & Forgot --}}
        <div class="flex items-center justify-between mt-4 mb-5">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
              class="w-3.5 h-3.5 accent-red-700 cursor-pointer" />
            <span class="text-[13px] text-stone-500">Ingat saya</span>
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}"
              class="text-[13px] text-red-700 opacity-75 hover:opacity-100 transition-opacity">
              Lupa kata sandi?
            </a>
          @endif
        </div>

        {{-- Submit --}}
        <button type="submit"
          class="w-full py-3 bg-red-700 hover:bg-red-800 text-white text-[14px] font-medium tracking-wide rounded-[10px] transition-all duration-200 hover:-translate-y-px hover:shadow-[0_6px_20px_rgba(185,28,28,0.28)] active:translate-y-0 active:shadow-none">
          Login
        </button>

      </form>
    </div>

    {{-- Footer --}}
    <p class="text-[12px] text-stone-400 text-center">
      Butuh akses? Hubungi
      <a href="mailto:it@dwitama.com" class="text-red-700 font-medium hover:underline">administrator IT</a>
    </p>
    <p class="text-[11px] text-stone-300 text-center">© 2025 Dwitama CRM. All rights reserved.</p>

  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      const icon = document.getElementById('eye-icon');
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      icon.innerHTML = isHidden
        ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`
        : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
    }
  </script>

</body>

</html>