<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'slug'             => 'admin-cost-estimator-surabaya',
                'title'            => 'Admin Cost Estimator',
                'division'         => 'Komersial & QHSE',
                'location'         => 'Surabaya, Jawa Timur',
                'employment_type'  => 'FULL_TIME',
                'closing_date'     => '2027-01-31',
                'closing_label'    => '31 Januari 2027',
                'apply_email'      => 'office@mse.co.id',
                'summary'          => 'Menyiapkan perhitungan biaya dan dokumen penawaran untuk pekerjaan gardu induk, transmisi, kabel, dan trafo.',
                'responsibilities' => [
                    'Menghitung volume pekerjaan dari gambar, spesifikasi teknis, dan daftar kuantitas (BoQ)',
                    'Menyusun Rencana Anggaran Biaya (RAB) bersama tim teknik',
                    'Meminta dan membandingkan harga material, alat, dan jasa dari pemasok',
                    'Menyiapkan dokumen penawaran dan tender sesuai jadwal',
                    'Merapikan data harga dan arsip penawaran agar mudah dipakai kembali',
                ],
                'requirements'     => [
                    'Pendidikan minimal D3, diutamakan Teknik Elektro, Teknik Sipil, atau Teknik Mesin',
                    'Mampu mengolah data dan rumus di Microsoft Excel',
                    'Mampu membaca gambar teknik dan BoQ',
                    'Teliti dalam angka dan terbiasa bekerja dengan tenggat',
                    'Pengalaman menyusun RAB atau tender di kontraktor kelistrikan menjadi nilai tambah',
                ],
                'meta_title'       => 'Lowongan Admin Cost Estimator di Surabaya | PT Mardika Sarana Engineering',
                'meta_desc'        => 'Menyiapkan perhitungan biaya dan dokumen penawaran untuk pekerjaan gardu induk, transmisi, kabel, dan trafo.',
                'order'            => 1,
            ],
            [
                'slug'             => 'admin-keuangan-surabaya',
                'title'            => 'Admin Keuangan',
                'division'         => 'Keuangan & Pajak',
                'location'         => 'Surabaya, Jawa Timur',
                'employment_type'  => 'FULL_TIME',
                'closing_date'     => '2027-01-31',
                'closing_label'    => '31 Januari 2027',
                'apply_email'      => 'office@mse.co.id',
                'summary'          => 'Mencatat transaksi dan menyiapkan dokumen keuangan agar administrasi kantor dan proyek selalu rapi.',
                'responsibilities' => [
                    'Mencatat transaksi harian kantor dan proyek beserta buktinya',
                    'Menyiapkan tagihan ke klien dan memeriksa kelengkapan dokumennya',
                    'Memeriksa tagihan pemasok sebelum diajukan untuk pembayaran',
                    'Mencocokkan catatan dengan rekening koran',
                    'Menyiapkan data untuk laporan keuangan dan pajak, serta mengarsipkan dokumennya',
                ],
                'requirements'     => [
                    'Pendidikan minimal D3, diutamakan Akuntansi, Keuangan, atau Perpajakan',
                    'Memahami dasar pembukuan, PPN, dan PPh',
                    'Mampu mengolah data di Microsoft Excel',
                    'Jujur, teliti, dan mampu menjaga kerahasiaan data',
                    'Pengalaman administrasi keuangan di perusahaan kontraktor menjadi nilai tambah',
                ],
                'meta_title'       => 'Lowongan Admin Keuangan di Surabaya | PT Mardika Sarana Engineering',
                'meta_desc'        => 'Mencatat transaksi dan menyiapkan dokumen keuangan agar administrasi kantor dan proyek selalu rapi.',
                'order'            => 2,
            ],
            [
                'slug'             => 'admin-gudang-surabaya',
                'title'            => 'Admin Gudang',
                'division'         => 'Pengadaan & Logistik',
                'location'         => 'Surabaya, Jawa Timur',
                'employment_type'  => 'FULL_TIME',
                'closing_date'     => '2027-01-31',
                'closing_label'    => '31 Januari 2027',
                'apply_email'      => 'office@mse.co.id',
                'summary'          => 'Mengelola catatan material dan alat kerja agar kebutuhan proyek tersedia tepat waktu.',
                'responsibilities' => [
                    'Memeriksa dan mencatat barang masuk dan keluar',
                    'Membuat surat jalan dan mengarsipkan bukti serah terima barang',
                    'Mencatat peminjaman, pengembalian, dan kondisi alat kerja',
                    'Menghitung stok secara berkala dan melaporkan selisihnya',
                    'Menyiapkan material dan alat bersama tim pengadaan dan tim proyek',
                ],
                'requirements'     => [
                    'Pendidikan minimal SMA atau SMK',
                    'Mampu memakai Microsoft Excel untuk mencatat stok',
                    'Teliti, rapi, dan jujur',
                    'Siap bekerja di area gudang dan mengikuti aturan keselamatan kerja',
                    'Mengenal material atau alat kelistrikan menjadi nilai tambah',
                ],
                'meta_title'       => 'Lowongan Admin Gudang di Surabaya | PT Mardika Sarana Engineering',
                'meta_desc'        => 'Mengelola catatan material dan alat kerja agar kebutuhan proyek tersedia tepat waktu.',
                'order'            => 3,
            ],
            [
                'slug'             => 'driver-proyek-surabaya',
                'title'            => 'Driver Proyek',
                'division'         => 'SDM & Umum',
                'location'         => 'Surabaya, Jawa Timur',
                'employment_type'  => 'FULL_TIME',
                'closing_date'     => '2027-01-31',
                'closing_label'    => '31 Januari 2027',
                'apply_email'      => 'office@mse.co.id',
                'summary'          => 'Mengantar tim, material, dan alat kerja dari Surabaya ke lokasi proyek dengan aman dan tepat waktu.',
                'responsibilities' => [
                    'Mengantar tim, material, dan alat kerja ke lokasi proyek',
                    'Memeriksa kondisi kendaraan sebelum dan sesudah perjalanan',
                    'Memastikan muatan terikat aman dan sesuai surat jalan',
                    'Mencatat perjalanan, bahan bakar, dan jadwal servis kendaraan',
                    'Menjaga kebersihan kendaraan dan kelengkapan suratnya',
                ],
                'requirements'     => [
                    'Memiliki SIM A atau SIM B1 yang masih berlaku',
                    'Berpengalaman mengemudi ke luar kota',
                    'Siap bertugas ke luar kota mengikuti jadwal proyek',
                    'Tertib berlalu lintas dan mengutamakan keselamatan',
                    'Memahami perawatan dasar kendaraan',
                ],
                'meta_title'       => 'Lowongan Driver Proyek di Surabaya | PT Mardika Sarana Engineering',
                'meta_desc'        => 'Mengantar tim, material, dan alat kerja dari Surabaya ke lokasi proyek dengan aman dan tepat waktu.',
                'order'            => 4,
            ],
        ];

        foreach ($jobs as $job) {
            Career::updateOrCreate(
                ['slug' => $job['slug']],
                array_merge($job, ['is_active' => true])
            );
        }
    }
}
