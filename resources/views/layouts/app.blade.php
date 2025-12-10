<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    {{-- Tailwind CSS --}}
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    {{-- Custom CSS tambahan tiap halaman --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    @yield('css')
</head>

<body class="bg-gray-100 text-gray-900">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT WRAPPER --}}
    <div class="ml-64 min-h-screen">

        {{-- NAVBAR --}}
        @include('layouts.navbar')

        {{-- MAIN CONTENT --}}
        <main class="p-6">
            @yield('content')
        </main>

    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- SESSION ALERT --}}
    @if(session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                title: "Error!",
                text: "{{ session('error') }}",
                icon: "error",
            });
        </script>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll(".confirm-btn").forEach(btn => {
                btn.addEventListener("click", function(e) {
                    e.preventDefault();

                    const form = this.closest("form");

                    const title = this.dataset.title || "Yakin melakukan aksi ini?";
                    const text = this.dataset.text || "Aksi ini akan memproses data.";
                    const icon = this.dataset.icon || "warning";
                    const color = this.dataset.color || "#2563eb"; // default biru

                    Swal.fire({
                        title: title,
                        text: text,
                        icon: icon,
                        showCancelButton: true,
                        confirmButtonColor: color,
                        cancelButtonColor: "#6b7280",
                        confirmButtonText: this.dataset.confirmText || "Lanjutkan"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    {{-- Custom JS halaman --}}
    @yield('javascript')
</body>
</html>
