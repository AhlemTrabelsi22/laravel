<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
<title>@yield('title','Admin')</title>

{{-- Template’s compiled CSS (from public/vendor/tailadmin) --}}
<link rel="stylesheet" href="{{ asset('vendor/tailadmin/style.css') }}">


{{-- Keep base so src/images/... resolve correctly --}}
<base href="{{ asset('vendor/tailadmin') }}/">
  </head>

  {{-- Keep the same Alpine state the template used --}}
<body
  x-data='{
    page: @json(trim(View::yieldContent("page","ecommerce"))),
    loaded: true,
    darkMode: false,
    stickyMenu: false,
    sidebarToggle: false,
    scrollTop: false
  }'
  x-init="
    darkMode = JSON.parse(localStorage.getItem('darkMode') || 'false');
    $watch('darkMode', v => localStorage.setItem('darkMode', JSON.stringify(v)))
  "
  :class="{'dark bg-gray-900': darkMode === true}"
>


    {{-- Preloader --}}
    @include('admin.partials.preloader')

    <div class="flex h-screen overflow-hidden">
      {{-- Sidebar --}}
      @include('admin.partials.sidebar')

      {{-- Content area --}}
      <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
        {{-- Small device overlay --}}
        @include('admin.partials.overlay')

        {{-- Header --}}
        @include('admin.partials.header')

        {{-- Page content --}}
        <main>
          @yield('content')
        </main>
      </div>
    </div>

{{-- USE Vite for JS now --}}
@vite('resources/js/admin/index.js')


  </body>
</html>
