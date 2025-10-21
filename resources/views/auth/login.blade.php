<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
    />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Sign In | Admin</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
  </head>
  <body
    x-data="{ page: 'login', darkMode: false }"
    x-init="
      // default LIGHT for this page unless user toggled it here before
      (() => {
        try {
          const v = localStorage.getItem('admin.darkMode');
          darkMode = v === 'true' ? true : false;
        } catch(e) { darkMode = false }
      })();
      $watch('darkMode', v => localStorage.setItem('admin.darkMode', String(v)))
    "
    :class="{'dark bg-gray-900': darkMode === true}"
  >
    <div class="min-h-screen bg-white p-6 dark:bg-gray-900 sm:p-0">
      <div class="mx-auto flex min-h-screen max-w-md items-center">
        <div class="w-full">
          <div class="mb-6 sm:mb-8">
            <h1 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90 sm:text-3xl">
              Sign In
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
              Enter your email and password to sign in.
            </p>
          </div>

          {{-- Session Status --}}
          @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
              {{ session('status') }}
            </div>
          @endif

          {{-- Validation Errors --}}
          @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
              <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
              <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                Email <span class="text-error-500">*</span>
              </label>
              <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="you@example.com"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
              />
            </div>

            <!-- Password -->
            <div>
              <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                Password <span class="text-error-500">*</span>
              </label>
              <div x-data="{ showPassword: false }" class="relative">
                <input
                  :type="showPassword ? 'text' : 'password'"
                  id="password"
                  name="password"
                  required
                  autocomplete="current-password"
                  placeholder="Enter your password"
                  class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 placeholder:text-gray-400 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                />
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400"
                  aria-label="Toggle password visibility"
                >
                  <svg x-cloak x-show="!showPassword" class="fill-current" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10 13.862c-2.766 0-5.132-1.725-6.077-4.16C4.868 7.267 7.234 5.543 10 5.543s5.132 1.725 6.077 4.16c-.945 2.436-3.311 4.16-6.077 4.16Zm0-9.819c-3.518 0-6.505 2.266-7.585 5.416a1 1 0 0 0 0 .486C3.495 13.095 6.482 15.362 10 15.362s6.505-2.266 7.585-5.416a1 1 0 0 0 0-.486C16.505 6.309 13.518 4.043 10 4.043Zm-.009 3.801a1.86 1.86 0 1 0 0 3.72h.015a1.86 1.86 0 0 0 0-3.72h-.015Z"/>
                  </svg>
                  <svg x-cloak x-show="showPassword" class="fill-current" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.577 3.577a.875.875 0 0 1 1.237 0l11.809 11.809a.875.875 0 0 1-1.237 1.237l-1.987-1.987A9.3 9.3 0 0 1 10 15.362c-3.518 0-6.505-2.266-7.585-5.416a1 1 0 0 1 0-.486c.478-1.395 1.33-2.617 2.438-3.545L3.577 4.814a.875.875 0 0 1 0-1.237ZM10 5.543c1.255 0 2.442.288 3.499.802l1.234 1.234c.873.712 1.567 1.648 1.984 2.723-.945 2.435-3.311 4.06-6.077 4.06-.832 0-1.628-.156-2.36-.44l1.913-1.913c.141.034.29.053.442.053h.015a1.86 1.86 0 0 0 0-3.72h-.015c-.146 0-.289.017-.426.049L8.135 6.979A7.28 7.28 0 0 1 10 5.543Z"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between">
              <label class="inline-flex cursor-pointer select-none items-center text-sm text-gray-700 dark:text-gray-400">
                <input type="checkbox" name="remember" class="peer sr-only">
                <span
                  class="mr-3 grid h-5 w-5 place-items-center rounded-md border border-gray-300 transition-colors peer-checked:border-brand-500 peer-checked:bg-brand-500 dark:border-gray-700"
                  aria-hidden="true"
                >
                  <svg class="hidden peer-checked:block" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M11.6666 3.5L5.24992 9.91667L2.33325 7" stroke="white" stroke-width="1.94437" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </span>
                Keep me logged in
              </label>

              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-400">
                  Forgot password?
                </a>
              @endif
            </div>

            <!-- Submit -->
            <div>
              <button
                type="submit"
                class="group inline-flex h-11 w-full items-center justify-center rounded-lg
                       bg-brand-600 text-white shadow-lg shadow-brand-600/30
                       transition will-change-transform
                       hover:bg-brand-700 active:scale-[.99]
                       focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/30"
              >
                <span class="text-sm font-semibold tracking-wide">Sign In</span>
              </button>
              <!-- If your Tailwind config doesn't define brand-*, this keeps it visible anyway -->
              <style>
                @supports not (color: var(--tw)) {
                  /* no-op */
                }
                /* Fallback to indigo if brand-* isn't present */
                .bg-brand-600 { background-color: rgb(79 70 229) !important; }     /* indigo-600 */
                .hover\:bg-brand-700:hover { background-color: rgb(67 56 202) !important; } /* indigo-700 */
                .shadow-brand-600\/30 { --tw-shadow-color: rgb(79 70 229 / .3); }
                .focus-visible\:ring-brand-500\/30:focus-visible { --tw-ring-color: rgb(99 102 241 / .3); }
                .text-brand-600 { color: rgb(79 70 229) !important; }
                .hover\:text-brand-700:hover { color: rgb(67 56 202) !important; }
              </style>
            </div>
          </form>



          <!-- Optional dark-mode FAB (kept) -->
          <div class="fixed bottom-6 right-6 z-50 sm:block">
            <button
              class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-brand-600 text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700"
              @click.prevent="darkMode = !darkMode"
              aria-label="Toggle dark mode"
            >
              <svg x-show="!darkMode" class="fill-current" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 1.75a.75.75 0 0 1 .75.75v1.25a.75.75 0 0 1-1.5 0V2.5A.75.75 0 0 1 10 1.75Zm0 12.957A4.707 4.707 0 1 0 10 5.293a4.707 4.707 0 0 0 0 9.414Z"/>
              </svg>
              <svg x-cloak x-show="darkMode" class="fill-current" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                <path d="M12.04 1.98a.75.75 0 0 1 .9.98 6.75 6.75 0 1 0 4.1 8.5.75.75 0 0 1 1.2.83A8.25 8.25 0 1 1 12.04 1.98Z"/>
              </svg>
            </button>
          </div>
          <!-- /Optional dark-mode FAB -->
        </div>
      </div>
    </div>
  </body>
</html>
