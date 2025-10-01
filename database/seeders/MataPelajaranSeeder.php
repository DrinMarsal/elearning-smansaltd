<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
       public function run(): void
    {
        MataPelajaran::create(['nama'=>'Kelas 10 IPA 1 - Matematika','kode'=>'MTK101','guru_id'=>1]);
        MataPelajaran::create(['nama'=>'Kelas 10 IPA 2 - Fisika','kode'=>'FIS102','guru_id'=>1]);
        MataPelajaran::create(['nama'=>'Kelas 10 IPS 1 - Sejarah','kode'=>'SEJ101','guru_id'=>2]);
        MataPelajaran::create(['nama'=>'Kelas 11 IPA 1 - Kimia','kode'=>'KIM111','guru_id'=>1]);
        MataPelajaran::create(['nama'=>'Kelas 11 IPS 2 - Geografi','kode'=>'GEO112','guru_id'=>2]);
        MataPelajaran::create(['nama'=>'Kelas 12 IPA 3 - Biologi','kode'=>'BIO123','guru_id'=>3]);
    }
}
