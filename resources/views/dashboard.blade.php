<x-app-layout>
    <x-slot name="header">
        <h3>Dashboard - Sistem Peminjaman Peralatan Laboratorium</h3>
    </x-slot>

    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong> (Peran: {{ Auth::user()->peran }}).</p>

    <ul>
        <li>Jumlah Jenis Peralatan: {{ $totalPeralatan }}</li>
        <li>Total Stok Tersedia: {{ $totalStok }}</li>
        <li>Total Transaksi Peminjaman: {{ $totalTransaksi }}</li>
        <li>Sedang Dipinjam: {{ $sedangDipinjam }}</li>
    </ul>

    <p>
        <a href="{{ route('peralatan.index') }}">Daftar Peralatan</a> |
        <a href="{{ route('peminjaman.index') }}">Transaksi Peminjaman</a> |
        <a href="{{ route('peminjaman.pdf') }}" target="_blank">Cetak Laporan PDF</a>
    </p>
</x-app-layout>
