<?php

use Illuminate\Support\Facades\DB;

require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

ob_start();

// soal_id=4 belongs to which tugas?
$soal4 = DB::table('soal')->where('id', 4)->first();
echo "soal_id=4: sesi_id={$soal4->sesi_id} urutan={$soal4->urutan} tipe={$soal4->tipe}\n";

$sesi4 = DB::table('sesi')->where('id', $soal4->sesi_id)->first();
echo "sesi_id={$sesi4->id} nama={$sesi4->nama} tugas_id={$sesi4->tugas_id}\n";

$tugas4 = DB::table('tugas')->where('id', $sesi4->tugas_id)->first();
echo "tugas_id={$tugas4->id} nama={$tugas4->nama}\n";

// List all tryout_siswa with their tryout names
echo "\n=== ALL TRYOUT_SISWA ===\n";
$all = DB::table('tryout_siswa as ts')
    ->join('tugas as t', 't.id', '=', 'ts.tugas_id')
    ->select('ts.id', 'ts.user_id', 'ts.tugas_id', 't.nama')
    ->orderBy('ts.id','desc')
    ->get();
foreach ($all as $r) {
    echo "tryout_siswa.id={$r->id} user_id={$r->user_id} tugas={$r->nama}\n";
}

echo "\n=== CONCLUSION ===\n";
echo "Admin added pembahasan to soal in tugas '{$tugas4->nama}' (id={$tugas4->id})\n";
echo "But student's tryout uses tugas_id=9 which has soal.id 21-35 with NO pembahasan\n";
echo "Admin needs to add pembahasan to soal in tugas_id=9\n";

file_put_contents('/app/diagnose_output.txt', ob_get_flush());
