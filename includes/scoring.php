<?php
declare(strict_types=1);

/**
 * Mesin skoring dinamis untuk:
 * 1. Kuesioner Skrining Awal
 * 2. Tes Minat Holland (RIASEC) - 100% data-driven sesuai jumlah butir & skala instrumen aktif
 * 3. Kecocokan (afinitas) profesi dan jurusan
 * 4. Angket Evaluasi Produk 18 butir (rumus Proposal BAB IV)
 * 5. Pengumpulan data Rapor Karier Terpadu milik satu siswa
 */

function hitung_skor_skrining(array $jawaban, array $instrumen): array
{
    $areaMeta = $instrumen['area'];
    $butir = $instrumen['butir'];
    $maxSkala = (int)$instrumen['skor_maks_per_butir'];

    $akumulasi = [];
    $jumlahButirArea = [];
    foreach (array_keys($areaMeta) as $kodeArea) {
        $akumulasi[$kodeArea] = 0;
        $jumlahButirArea[$kodeArea] = 0;
    }

    foreach ($butir as $idx => $item) {
        $area = $item['area'];
        $nilai = isset($jawaban[$idx]) ? (int)$jawaban[$idx] : 0;
        if ($nilai < 1 || $nilai > $maxSkala) {
            $nilai = 1;
        }
        $akumulasi[$area] += $nilai;
        $jumlahButirArea[$area]++;
    }

    $persenArea = [];
    foreach ($akumulasi as $area => $skor) {
        $maks = max(1, $jumlahButirArea[$area] * $maxSkala);
        $persenArea[$area] = round(($skor / $maks) * 100, 1);
    }

    arsort($persenArea);
    $prioritas = [];
    foreach ($persenArea as $area => $persen) {
        if ($persen >= 60 || count($prioritas) < 2) {
            $prioritas[] = $area;
        }
        if (count($prioritas) >= 3) {
            break;
        }
    }

    $namaPrioritas = array_map(fn($k) => $areaMeta[$k]['judul'] ?? $k, $prioritas);
    $ringkasan = 'Berdasarkan jawaban skrining awal, fokus pendampingan yang paling disarankan untukmu saat ini meliputi: '
        . implode(', ', $namaPrioritas) . '. Kamu tetap bebas menjelajahi seluruh fitur NEXTU sesuai kebutuhanmu.';

    return [
        'skor_area'      => $persenArea,
        'area_prioritas' => $prioritas,
        'ringkasan'      => $ringkasan,
    ];
}

/**
 * Menghitung skor RIASEC secara dinamis tanpa hardcode jumlah soal.
 */
function hitung_skor_holland(array $jawaban, array $instrumen): array
{
    $tipeOrder = ['R', 'I', 'A', 'S', 'E', 'C'];
    $skor = array_fill_keys($tipeOrder, 0);
    $maksPerTipe = array_fill_keys($tipeOrder, 0);
    $minPerTipe = array_fill_keys($tipeOrder, 0);

    $minSkala = (int)$instrumen['skor_min_per_butir'];
    $maxSkala = (int)$instrumen['skor_maks_per_butir'];

    foreach ($instrumen['butir'] as $idx => $item) {
        $t = $item['tipe'];
        $maksPerTipe[$t] += $maxSkala;
        $minPerTipe[$t] += $minSkala;
        $val = isset($jawaban[$idx]) ? (int)$jawaban[$idx] : $minSkala;
        if ($val < $minSkala || $val > $maxSkala) {
            $val = $minSkala;
        }
        $skor[$t] += $val;
    }

    $persen = [];
    foreach ($tipeOrder as $t) {
        $rentang = max(1, $maksPerTipe[$t] - $minPerTipe[$t]);
        $persen[$t] = round((($skor[$t] - $minPerTipe[$t]) / $rentang) * 100, 1);
    }

    $urut = $tipeOrder;
    usort($urut, function ($a, $b) use ($skor, $tipeOrder) {
        if ($skor[$b] !== $skor[$a]) {
            return $skor[$b] <=> $skor[$a];
        }
        return array_search($a, $tipeOrder, true) <=> array_search($b, $tipeOrder, true);
    });

    $kode = implode('', array_slice($urut, 0, 3));

    return [
        'skor'           => $skor,
        'persen'         => $persen,
        'maks_per_tipe'  => $maksPerTipe,
        'urutan'         => $urut,
        'kode_minat'     => $kode,
    ];
}

/**
 * Menghitung tingkat kedekatan (0..100) antara profesi/jurusan dengan profil RIASEC siswa.
 */
function hitung_afinitas_riasec(array $tipeTarget, array $persenRiasec): float
{
    if (empty($tipeTarget) || empty($persenRiasec)) {
        return 0.0;
    }
    $total = 0.0;
    foreach ($tipeTarget as $t) {
        $total += (float)($persenRiasec[$t] ?? 0.0);
    }
    return round($total / count($tipeTarget), 1);
}

function label_kecocokan(float $afinitas): string
{
    if ($afinitas >= 72.0) {
        return 'Sangat dekat dengan minatmu';
    }
    if ($afinitas >= 52.0) {
        return 'Cukup dekat dengan minatmu';
    }
    return 'Layak dijelajahi sebagai alternatif';
}

/**
 * Kategori persentase angket evaluasi sesuai Proposal BAB IV Tabel 10 & Modul Tabel 12.
 */
function kategori_evaluasi(float $persentase): string
{
    $r = (int)round($persentase);
    if ($r >= 81) {
        return 'Sangat Baik';
    }
    if ($r >= 61) {
        return 'Baik';
    }
    if ($r >= 41) {
        return 'Cukup';
    }
    if ($r >= 21) {
        return 'Kurang';
    }
    return 'Sangat Kurang';
}

/**
 * Hitung hasil evaluasi individu (18 butir x skor maksimal 4 = 72).
 */
function hitung_evaluasi_individu(array $jawabanSkala): array
{
    $jumlah = 18;
    $total = 0;
    for ($i = 0; $i < $jumlah; $i++) {
        $v = isset($jawabanSkala[$i]) ? (int)$jawabanSkala[$i] : 1;
        $v = max(1, min(4, $v));
        $total += $v;
    }
    $persentase = round(($total / ($jumlah * 4)) * 100, 2);
    return [
        'total_skor' => $total,
        'persentase' => $persentase,
        'kategori'   => kategori_evaluasi($persentase),
    ];
}

/**
 * Mengambil seluruh data perjalanan & Rapor Karier Terpadu seorang siswa.
 */
function ambil_rapor_siswa(int $idPengguna): array
{
    $pdo = db();

    $uStmt = $pdo->prepare(
        'SELECT id_pengguna, peran, nama_lengkap, nama_pengguna, jenjang_kelas, asal_sekolah,
                persetujuan_pada, versi_persetujuan, dibuat_pada
         FROM pengguna WHERE id_pengguna = ? LIMIT 1'
    );
    $uStmt->execute([$idPengguna]);
    $siswa = $uStmt->fetch() ?: null;

    $qOne = function (string $sql) use ($pdo, $idPengguna): ?array {
        $st = $pdo->prepare($sql);
        $st->execute([$idPengguna]);
        return $st->fetch() ?: null;
    };

    $skrining = $qOne('SELECT * FROM hasil_skrining WHERE id_pengguna = ?');
    $holland  = $qOne('SELECT * FROM hasil_tes_holland WHERE id_pengguna = ?');
    $eksplor  = $qOne('SELECT * FROM eksplorasi_karier WHERE id_pengguna = ?');
    $rencana  = $qOne('SELECT * FROM rencana_karier WHERE id_pengguna = ?');
    $refleksi = $qOne('SELECT * FROM refleksi_akhir WHERE id_pengguna = ?');
    $evaluasi = $qOne('SELECT * FROM evaluasi_aplikasi WHERE id_pengguna = ?');

    $jStmt = $pdo->prepare('SELECT kode_jurusan, disimpan_pada FROM jurusan_tersimpan WHERE id_pengguna = ? ORDER BY disimpan_pada DESC');
    $jStmt->execute([$idPengguna]);
    $jurusan = array_column($jStmt->fetchAll(), 'kode_jurusan');

    $kStmt = $pdo->prepare(
        'SELECT k.*, g.nama_lengkap AS nama_guru_bk
         FROM konsultasi_bk k
         LEFT JOIN pengguna g ON g.id_pengguna = k.id_guru_penanggap
         WHERE k.id_pengguna = ?
         ORDER BY k.dibuat_pada DESC'
    );
    $kStmt->execute([$idPengguna]);
    $konsultasi = $kStmt->fetchAll();

    // Hitung progres 6 tahap utama
    $tahap = [
        'skrining'   => $skrining !== null,
        'holland'    => $holland !== null,
        'eksplorasi' => $eksplor !== null && count(json_decode_arr($eksplor['profesi_dilihat_json'] ?? null)) >= 2,
        'jurusan'    => count($jurusan) > 0,
        'rencana'    => $rencana !== null && (!empty($rencana['target_karier']) || !empty($rencana['pilihan_jurusan']) || !empty($rencana['fokus_belajar'])),
        'konsultasi' => count($konsultasi) > 0,
    ];
    $selesaiCount = count(array_filter($tahap));

    return [
        'siswa'         => $siswa,
        'skrining'      => $skrining,
        'holland'       => $holland,
        'eksplorasi'    => $eksplor,
        'jurusan'       => $jurusan,
        'rencana'       => $rencana,
        'konsultasi'    => $konsultasi,
        'refleksi'      => $refleksi,
        'evaluasi'      => $evaluasi,
        'tahap'         => $tahap,
        'selesai_count' => $selesaiCount,
        'total_tahap'   => count($tahap),
    ];
}
