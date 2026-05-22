@extends('layouts.user')

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl bg-white p-8 shadow-sm">
            <h1 class="text-3xl font-semibold text-gray-900">Dashboard Pengguna</h1>
            <p class="mt-2 text-gray-600">Selamat datang di dashboard Anda. Di sini Anda bisa melihat status akun dan mengakses halaman absensi.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">Status Akun</h2>
                <div class="mt-4 space-y-2 text-gray-600">
                    <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">Aksi Cepat</h2>
                <p class="mt-4 text-gray-600">Klik tombol berikut untuk mengisi atau melihat riwayat absensi Anda.</p>
                <a href="/attendance" class="mt-6 inline-flex rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Buka Kehadiran</a>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.user')

@section('content')
    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h1 class="text-3xl font-semibold text-gray-900">Dashboard Pengguna</h1>
            <p class="mt-2 text-gray-600">Selamat datang, {{ Auth::user()->name }}. Ini adalah halaman dashboard Anda untuk melihat status absensi dan akses cepat ke fitur.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">Status Akun</h2>
                <div class="mt-4 space-y-2 text-gray-700">
                    <p><span class="font-medium">Email:</span> {{ Auth::user()->email }}</p>
                    <p><span class="font-medium">Role:</span> {{ Auth::user()->role }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">Aksi Cepat</h2>
                <p class="mt-4 text-gray-600">Akses fitur absensi untuk mengisi data kehadiran harian Anda.</p>
                <a href="/attendance" class="mt-4 inline-block rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Isi Kehadiran</a>
            </div>
        </div>
    </div>
@endsection
