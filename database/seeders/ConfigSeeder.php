<?php

namespace Database\Seeders;

use App\Models\Config;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Config::insert([
            [
                'code' => 'default_password',
                'value' => 'glen123',
            ],
            [
                'code' => 'page_size',
                'value' => '5',
            ],
            [
                'code' => 'app_name',
                'value' => 'Tata Naskah',
            ],
            [
                'code' => 'institution_name',
                'value' => 'PT Tritunggal Sentra Utama',
            ],
            [
                'code' => 'institution_address',
                'value' => 'Jl. Taman Ade Irma Suryani Nasution No.5, Surabaya 60271, Jawa Timur - Indonesia',
            ],
            [
                'code' => 'institution_phone',
                'value' => '+62 813 3453 4535',
            ],
            [
                'code' => 'institution_email',
                'value' => 'info@gleneagles.co.id',
            ],
            [
                'code' => 'language',
                'value' => 'id',
            ],
        ]);
    }
}