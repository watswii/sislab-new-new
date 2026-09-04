<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Inventaris;
use App\Models\Peminjaman;
use App\Models\PeminjamanRuangan;
use App\Models\Sanksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Single User Role: Admin Gudang
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@lab.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin_gudang',
            'no_hp' => '081234567890',
        ]);

        // 2. Data Kategori
        $kat1 = Kategori::create(['nama_kategori' => 'Hardware & Elektronik']);
        $kat2 = Kategori::create(['nama_kategori' => 'Audio Visual']);

        // 3. Data Ruangan
        $ruangan1 = Ruangan::create([
            'kode_ruangan' => 'LAB-PPLG',
            'nama_ruangan' => 'Lab RPL & PPLG',
        ]);

        $ruangan2 = Ruangan::create([
            'kode_ruangan' => 'LAB-HARDWARE',
            'nama_ruangan' => 'Lab Hardware & Jaringan',
        ]);

        // 4. Data Barang
        $barang1 = Barang::create([
            'kode_barang' => 'BRG-0001',
            'nama_barang' => 'Laptop Asus ROG',
            'kategori_id' => $kat1->id,
            'merk' => 'Asus',
            'spesifikasi' => 'Core i7, RAM 16GB, SSD 512GB',
        ]);

        $barang2 = Barang::create([
            'kode_barang' => 'BRG-0002',
            'nama_barang' => 'Proyektor Epson EB-E500',
            'kategori_id' => $kat2->id,
            'merk' => 'Epson',
            'spesifikasi' => '3300 Lumens, XGA',
        ]);

        // 5. Data Inventaris Stok
        Inventaris::create([
            'barang_id' => $barang1->id,
            'ruangan_id' => $ruangan1->id,
            'stok_total' => 10,
            'stok_tersedia' => 8,
            'kondisi' => 'Baik',
            'keterangan' => 'Laptop Lab Siap Pakai',
        ]);

        Inventaris::create([
            'barang_id' => $barang2->id,
            'ruangan_id' => $ruangan1->id,
            'stok_total' => 5,
            'stok_tersedia' => 4,
            'kondisi' => 'Baik',
            'keterangan' => 'Proyektor Lengkap',
        ]);

        // 6. Data Dummy Peminjaman Barang (Nama Peminjam Manual)
        $peminjaman1 = Peminjaman::create([
            'kode_peminjaman' => 'PNJ-0001',
            'nama_peminjam' => 'Budi Santoso',
            'barang_id' => $barang1->id,
            'jumlah' => 1,
            'tgl_pinjam' => '2026-08-20',
            'tgl_kembali_rencana' => '2026-08-23',
            'tgl_kembali_realisasi' => '2026-08-26', // Terlambat 3 hari
            'keperluan' => 'Pengerjaan Tugas Praktikum PPLG',
            'status' => 'Bermasalah',
        ]);

        $peminjaman2 = Peminjaman::create([
            'kode_peminjaman' => 'PNJ-0002',
            'nama_peminjam' => 'Siti Aminah',
            'barang_id' => $barang2->id,
            'jumlah' => 1,
            'tgl_pinjam' => '2026-08-25',
            'tgl_kembali_rencana' => '2026-08-28',
            'tgl_kembali_realisasi' => '2026-08-28',
            'keperluan' => 'Presentasi Project Kelompok',
            'status' => 'Bermasalah',
        ]);

        $peminjaman3 = Peminjaman::create([
            'kode_peminjaman' => 'PNJ-0003',
            'nama_peminjam' => 'Ahmad Fauzi',
            'barang_id' => $barang1->id,
            'jumlah' => 1,
            'tgl_pinjam' => '2026-08-30',
            'tgl_kembali_rencana' => '2026-09-02',
            'keperluan' => 'Pengerjaan Uji Kompetensi',
            'status' => 'Sedang Dipinjam',
        ]);

        // 7. Data Dummy Sanksi (Terhubung ke Peminjaman Bermasalah)
        Sanksi::create([
            'peminjaman_id' => $peminjaman1->id,
            'jenis_sanksi' => 'Keterlambatan',
            'jumlah_hari_terlambat' => 3,
            'nominal_denda' => 15000.00, // 3 hari x Rp 5.000
            'kondisi_akhir_barang' => 'Baik',
            'deskripsi_kerusakan' => NULL,
            'status_sanksi' => 'Menunggu Pembayaran',
            'catatan_verifikasi' => 'Terlambat mengembalikan laptop selama 3 hari.',
        ]);

        Sanksi::create([
            'peminjaman_id' => $peminjaman2->id,
            'jenis_sanksi' => 'Kerusakan Barang',
            'jumlah_hari_terlambat' => 0,
            'nominal_denda' => 50000.00,
            'kondisi_akhir_barang' => 'Rusak Ringan',
            'deskripsi_kerusakan' => 'Kabel HDMI proyektor agak longgar dan port berdebu.',
            'status_sanksi' => 'Lunas / Selesai',
            'catatan_verifikasi' => 'Denda perbaikan sudah dibayar lunas.',
        ]);

        // 8. Data Dummy Peminjaman Ruangan / Maintenance Ruangan
        PeminjamanRuangan::create([
            'kode_peminjaman' => 'PRU-0001',
            'nama_peminjam' => 'Rizky Febrian',
            'ruangan_id' => $ruangan1->id,
            'tgl_pinjam' => '2026-09-01',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'keperluan' => 'Kegiatan Workshop Coding',
            'status' => 'Disetujui',
        ]);

        
        }
    }