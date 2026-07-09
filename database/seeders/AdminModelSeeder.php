<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admin_models')->insert([
            'username'      => 'admnpttsbp',
            'password'      => Hash::make('bpbatamaju'),
            'nama_lengkap'  => 'Administrator PTSP Digital',
            'photo_profile' => null,
            'email'         => 'ptsP@bpbatam.go.id',
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ]);
    }
}