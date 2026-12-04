<?php

namespace Database\Seeders\Kalender;

use App\Models\Kalender\AcademicEvent;
use Illuminate\Database\Seeder;

class AcademicEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Masa Perkuliahan & Praktikum Semester Ganjil',
                'category' => 'perkuliahan',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-18',
                'location' => 'Seluruh Fakultas & Laboratorium',
                'description' => 'Pertemuan perkuliahan minggu ke-11 hingga ke-13 serta penyelesaian tugas akhir mata kuliah.',
                'is_holiday' => false,
                'is_public' => true,
            ],
            [
                'title' => 'Pembukaan PMB Gelombang 1 TA 2027/2028',
                'category' => 'pmb',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2026-12-02',
                'end_date' => '2026-12-30',
                'location' => 'Portal PMB Online & Gedung Rektorat Lt. 1',
                'description' => 'Pendaftaran jalur prestasi akademik dan jalur reguler gelombang pertama.',
                'is_holiday' => false,
                'is_public' => true,
            ],
            [
                'title' => 'Rapat Koordinasi Senat & Evaluasi Kurikulum',
                'category' => 'kegiatan',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2026-12-08',
                'end_date' => '2026-12-08',
                'location' => 'Aula Utama Universitas Tiara Bunda',
                'description' => 'Evaluasi capaian pembelajaran semester ganjil bersama seluruh ketua program studi.',
                'is_holiday' => false,
                'is_public' => false,
            ],
            [
                'title' => 'Minggu Tenang & Persiapan Ujian Akhir Semester',
                'category' => 'perkuliahan',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2026-12-21',
                'end_date' => '2026-12-23',
                'location' => 'Perpustakaan & Ruang Belajar Mandiri',
                'description' => 'Masa tenang belajar mandiri mahasiswa sebelum pelaksanaan UAS.',
                'is_holiday' => false,
                'is_public' => true,
            ],
            [
                'title' => 'Libur Hari Raya Natal & Cuti Bersama',
                'category' => 'libur',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2026-12-24',
                'end_date' => '2026-12-26',
                'location' => 'Nasional',
                'description' => 'Kegiatan perkuliahan dan layanan administrasi kampus diliburkan.',
                'is_holiday' => true,
                'is_public' => true,
            ],
            [
                'title' => 'Ujian Akhir Semester (UAS) Ganjil TA 2026/2027',
                'category' => 'ujian',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2026-12-28',
                'end_date' => '2027-01-08',
                'location' => 'Gedung Kuliah Terpadu & Lab CBT',
                'description' => 'Pelaksanaan ujian tertulis dan berbasis komputer untuk seluruh program studi.',
                'is_holiday' => false,
                'is_public' => true,
            ],
            [
                'title' => 'Libur Tahun Baru Masehi 2027',
                'category' => 'libur',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2027-01-01',
                'end_date' => '2027-01-01',
                'location' => 'Nasional',
                'description' => 'Libur nasional Tahun Baru 2027.',
                'is_holiday' => true,
                'is_public' => true,
            ],
            [
                'title' => 'Input Nilai Akhir & Pengumuman KHS Ganjil',
                'category' => 'perkuliahan',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2027-01-11',
                'end_date' => '2027-01-18',
                'location' => 'Sistem Informasi Akademik (SIAKAD)',
                'description' => 'Batas akhir pengisian nilai dosen dan penerbitan Kartu Hasil Studi.',
                'is_holiday' => false,
                'is_public' => true,
            ],
            [
                'title' => 'Yudisium Periode I Tahun Akademik 2026/2027',
                'category' => 'wisuda',
                'academic_year' => '2026/2027',
                'semester' => 'ganjil',
                'start_date' => '2027-01-25',
                'end_date' => '2027-01-25',
                'location' => 'Auditorium Universitas Tiara Bunda',
                'description' => 'Pengukuhan kelulusan mahasiswa tingkat akhir periode semester ganjil.',
                'is_holiday' => false,
                'is_public' => true,
            ],
        ];

        foreach ($events as $item) {
            AcademicEvent::query()->updateOrCreate(
                [
                    'title' => $item['title'],
                    'start_date' => $item['start_date'],
                ],
                $item
            );
        }
    }
}
