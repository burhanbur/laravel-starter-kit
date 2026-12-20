<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'key' => 'app_name',
                'value' => config('app.name', 'Laravel Starter Kit'),
                'group' => 'Identitas Aplikasi',
                'type' => 'text',
                'label' => 'Nama Aplikasi',
                'description' => 'Nama lengkap aplikasi yang ditampilkan di header dan dokumen.',
            ],
            [
                'key' => 'app_alias',
                'value' => config('app.alias', 'LSK'),
                'group' => 'Identitas Aplikasi',
                'type' => 'text',
                'label' => 'Alias / Singkatan',
                'description' => 'Nama singkat aplikasi untuk judul halaman (title bar).',
            ],
            [
                'key' => 'app_description',
                'value' => 'Starter kit Laravel dengan RBAC, dynamic menu, dan multi-theme.',
                'group' => 'Identitas Aplikasi',
                'type' => 'textarea',
                'label' => 'Deskripsi Aplikasi',
                'description' => 'Ringkasan singkat mengenai fungsi aplikasi.',
            ],
            [
                'key' => 'footer_text',
                'value' => config('app.name', 'Laravel Starter Kit'),
                'group' => 'Identitas Aplikasi',
                'type' => 'text',
                'label' => 'Teks Footer',
                'description' => 'Teks hak cipta yang ditampilkan pada bagian bawah halaman.',
            ],
            [
                'key' => 'contact_email',
                'value' => '',
                'group' => 'Kontak & Dukungan',
                'type' => 'email',
                'label' => 'Email Dukungan',
                'description' => 'Alamat email resmi untuk bantuan pengguna.',
            ],
            [
                'key' => 'contact_phone',
                'value' => '',
                'group' => 'Kontak & Dukungan',
                'type' => 'text',
                'label' => 'Nomor Telepon',
                'description' => 'Nomor telepon layanan atau helpdesk.',
            ],
            [
                'key' => 'contact_address',
                'value' => '',
                'group' => 'Kontak & Dukungan',
                'type' => 'textarea',
                'label' => 'Alamat',
                'description' => 'Alamat kantor atau instansi.',
            ],
        ];

        foreach ($defaults as $item) {
            Setting::firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
