<?php
declare(strict_types=1);

/**
 * Endpoint sinkronisasi otomatis untuk data yang disimpan secara luring (offline)
 * oleh assets/js/offline.js ketika jaringan kembali tersambung.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/scoring.php';
require_once __DIR__ . '/../data/screening_items.php';
require_once __DIR__ . '/../data/holland_items.php';
require_once __DIR__ . '/../data/evaluation_items.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'pesan' => 'Metode tidak diizinkan.'], 405);
}

$user = current_user();
if (!$user || $user['peran'] !== 'siswa') {
    json_response(['ok' => false, 'pesan' => 'Sesi siswa diperlukan.'], 401);
}

if (!verify_csrf()) {
    json_response(['ok' => false, 'pesan' => 'Token keamanan tidak valid.'], 403);
}

$raw = file_get_contents('php://input');
$body = json_decode($raw ?: '', true);
if (!is_array($body) || empty($body['tipe']) || !is_array($body['data'] ?? null)) {
    json_response(['ok' => false, 'pesan' => 'Format data tidak valid.'], 400);
}

$idPengguna = (int)$user['id_pengguna'];
$tipe = (string)$body['tipe'];
$data = $body['data'];
$pdo = db();

try {
    if ($tipe === 'skrining') {
        $instrumen = data_skrining();
        $jawaban = [];
        foreach ($instrumen['butir'] as $idx => $_) {
            $jawaban[$idx] = max(1, min(4, (int)($data['q_' . $idx] ?? 1)));
        }
        $hasil = hitung_skor_skrining($jawaban, $instrumen);
        $stmt = $pdo->prepare(
            'INSERT INTO hasil_skrining (id_pengguna, jawaban_json, skor_area_json, area_prioritas_json, ringkasan_rekomendasi)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               jawaban_json = VALUES(jawaban_json),
               skor_area_json = VALUES(skor_area_json),
               area_prioritas_json = VALUES(area_prioritas_json),
               ringkasan_rekomendasi = VALUES(ringkasan_rekomendasi)'
        );
        $stmt->execute([
            $idPengguna,
            json_encode($jawaban),
            json_encode($hasil['skor_area']),
            json_encode($hasil['area_prioritas']),
            $hasil['ringkasan'],
        ]);
        json_response(['ok' => true, 'tipe' => 'skrining']);
    }

    if ($tipe === 'holland') {
        $instrumen = data_holland();
        $jawaban = [];
        foreach ($instrumen['butir'] as $idx => $_) {
            $jawaban[$idx] = max(1, min(4, (int)($data['h_' . $idx] ?? 1)));
        }
        $hasil = hitung_skor_holland($jawaban, $instrumen);
        $stmt = $pdo->prepare(
            'INSERT INTO hasil_tes_holland
               (id_pengguna, versi_instrumen, jawaban_json, skor_riasec_json, kode_minat,
                refleksi_keunggulan, refleksi_pencapaian, refleksi_pengembangan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               versi_instrumen = VALUES(versi_instrumen),
               jawaban_json = VALUES(jawaban_json),
               skor_riasec_json = VALUES(skor_riasec_json),
               kode_minat = VALUES(kode_minat),
               refleksi_keunggulan = VALUES(refleksi_keunggulan),
               refleksi_pencapaian = VALUES(refleksi_pencapaian),
               refleksi_pengembangan = VALUES(refleksi_pengembangan)'
        );
        $stmt->execute([
            $idPengguna,
            $instrumen['versi'],
            json_encode($jawaban),
            json_encode($hasil['skor']),
            $hasil['kode_minat'],
            trim((string)($data['refleksi_keunggulan'] ?? '')),
            trim((string)($data['refleksi_pencapaian'] ?? '')),
            trim((string)($data['refleksi_pengembangan'] ?? '')),
        ]);
        json_response(['ok' => true, 'tipe' => 'holland']);
    }

    if ($tipe === 'rencana') {
        $langkah = array_values(array_filter(array_map('trim', (array)($data['langkah'] ?? []))));
        $stmt = $pdo->prepare(
            'INSERT INTO rencana_karier
               (id_pengguna, fokus_belajar, pilihan_jurusan, target_karier, alasan_pilihan,
                langkah_konkret_json, waktu_pelaksanaan, keterampilan_dikembangkan, sumber_bantuan,
                hambatan, cara_mengatasi, jadwal_tinjau_ulang, komitmen_nilai_islami)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               fokus_belajar = VALUES(fokus_belajar),
               pilihan_jurusan = VALUES(pilihan_jurusan),
               target_karier = VALUES(target_karier),
               alasan_pilihan = VALUES(alasan_pilihan),
               langkah_konkret_json = VALUES(langkah_konkret_json),
               waktu_pelaksanaan = VALUES(waktu_pelaksanaan),
               keterampilan_dikembangkan = VALUES(keterampilan_dikembangkan),
               sumber_bantuan = VALUES(sumber_bantuan),
               hambatan = VALUES(hambatan),
               cara_mengatasi = VALUES(cara_mengatasi),
               jadwal_tinjau_ulang = VALUES(jadwal_tinjau_ulang),
               komitmen_nilai_islami = VALUES(komitmen_nilai_islami)'
        );
        $stmt->execute([
            $idPengguna,
            trim((string)($data['fokus_belajar'] ?? '')),
            trim((string)($data['pilihan_jurusan'] ?? '')),
            trim((string)($data['target_karier'] ?? '')),
            trim((string)($data['alasan_pilihan'] ?? '')),
            json_encode($langkah, JSON_UNESCAPED_UNICODE),
            trim((string)($data['waktu_pelaksanaan'] ?? '1 bulan')),
            trim((string)($data['keterampilan_dikembangkan'] ?? '')),
            trim((string)($data['sumber_bantuan'] ?? '')),
            trim((string)($data['hambatan'] ?? '')),
            trim((string)($data['cara_mengatasi'] ?? '')),
            trim((string)($data['jadwal_tinjau_ulang'] ?? 'Tiap bulan')),
            trim((string)($data['komitmen_nilai_islami'] ?? '')),
        ]);
        json_response(['ok' => true, 'tipe' => 'rencana']);
    }

    if ($tipe === 'refleksi') {
        $jawab = [];
        for ($i = 0; $i < 5; $i++) {
            $jawab[$i] = trim((string)($data['r_' . $i] ?? ''));
        }
        $stmt = $pdo->prepare(
            'INSERT INTO refleksi_akhir (id_pengguna, jawaban_json) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE jawaban_json = VALUES(jawaban_json)'
        );
        $stmt->execute([$idPengguna, json_encode($jawab, JSON_UNESCAPED_UNICODE)]);
        json_response(['ok' => true, 'tipe' => 'refleksi']);
    }

    json_response(['ok' => false, 'pesan' => 'Tipe sinkronisasi tidak dikenali.'], 400);
} catch (Throwable $e) {
    json_response(['ok' => false, 'pesan' => 'Gagal menyimpan sinkronisasi.'], 500);
}
