<?php
declare(strict_types=1);

/**
 * Komponen tampilan Rapor Karier Terpadu (dipakai di pages/report.php & bk/student_report.php).
 * Menjawab Catatan General Dosen No. 5: Hasil keseluruhan yang mencakup semua fitur + Cetak PDF.
 */

require_once __DIR__ . '/../data/theories_materials.php';
require_once __DIR__ . '/../data/screening_items.php';
require_once __DIR__ . '/../data/holland_items.php';
require_once __DIR__ . '/../data/careers.php';
require_once __DIR__ . '/../data/majors.php';
require_once __DIR__ . '/../data/evaluation_items.php';

function render_rapor_terpadu(array $rapor): void
{
    $siswa = $rapor['siswa'];
    $skrining = $rapor['skrining'];
    $holland = $rapor['holland'];
    $eksplor = $rapor['eksplorasi'];
    $jurusanIds = $rapor['jurusan'];
    $rencana = $rapor['rencana'];
    $konsul = $rapor['konsultasi'];
    $refleksi = $rapor['refleksi'];

    $riasec = data_riasec();
    $skriningMeta = data_skrining();
    $instrumenHolland = data_holland();
    $pertanyaanRefl = data_refleksi_akhir();

    $hitungHolland = null;
    if ($holland) {
        $hitungHolland = hitung_skor_holland(json_decode_arr($holland['jawaban_json']), $instrumenHolland);
    }

    $seenCareers = array_values(array_filter(array_map('cari_profesi', json_decode_arr($eksplor['profesi_dilihat_json'] ?? null))));
    $cmpCareers  = array_values(array_filter(array_map('cari_profesi', json_decode_arr($eksplor['profesi_dibandingkan_json'] ?? null))));
    $ratings     = json_decode_arr($eksplor['penilaian_profesi_json'] ?? null);
    $savedMajors = array_values(array_filter(array_map('cari_jurusan', $jurusanIds)));
    $langkahPlan = array_values(array_filter(json_decode_arr($rencana['langkah_konkret_json'] ?? null)));
    $jawabRefl   = json_decode_arr($refleksi['jawaban_json'] ?? null);
    ?>

    <!-- 1. Identitas & Status Persetujuan -->
    <section class="card stack">
      <div class="row between">
        <div>
          <div class="small text-accent">Rapor Karier Terpadu NEXTU</div>
          <h2 style="margin:2px 0 0"><?= e($siswa['nama_lengkap'] ?? '-') ?></h2>
        </div>
        <div class="small muted" style="text-align:right">
          Dicetak: <?= e(format_tanggal_id(date('Y-m-d H:i:s'), true)) ?>
        </div>
      </div>
      <div class="grid-3 small">
        <div>
          <div class="muted">Jenjang dan kelas</div>
          <strong><?= e($siswa['jenjang_kelas'] ?? '-') ?></strong>
        </div>
        <div>
          <div class="muted">Asal sekolah</div>
          <strong><?= e($siswa['asal_sekolah'] ?: '-') ?></strong>
        </div>
        <div>
          <div class="muted">Informed Consent (UU PDP)</div>
          <strong><?= !empty($siswa['persetujuan_pada']) ? 'Disetujui (' . e(format_tanggal_id($siswa['persetujuan_pada'])) . ')' : 'Belum tercatat' ?></strong>
        </div>
      </div>
      <div class="small muted">
        Progres penyelesaian tahap utama: <strong class="tabular"><?= (int)$rapor['selesai_count'] ?> dari <?= (int)$rapor['total_tahap'] ?></strong> tahap.
      </div>
    </section>

    <!-- 2. Hasil Skrining Awal -->
    <section class="card stack">
      <h3>1. Hasil Kuesioner Skrining Awal</h3>
      <?php if (!$skrining): ?>
        <p class="small muted">Belum mengerjakan Kuesioner Skrining Awal.</p>
      <?php else:
        $prioritas = json_decode_arr($skrining['area_prioritas_json']);
      ?>
        <p class="small"><?= e($skrining['ringkasan_rekomendasi']) ?></p>
        <?php if (!empty($prioritas)): ?>
          <ul class="small">
            <?php foreach ($prioritas as $kode):
              $m = $skriningMeta['area'][$kode] ?? null;
              if (!$m) continue;
            ?>
              <li><strong><?= e($m['judul']) ?></strong>: <?= e($m['deskripsi']) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      <?php endif; ?>
    </section>

    <!-- 3. Hasil Tes Holland & Refleksi Kemampuan Diri -->
    <section class="card stack">
      <h3>2. Hasil Tes Minat Karier Holland (RIASEC) & Refleksi Kemampuan Diri</h3>
      <?php if (!$holland || !$hitungHolland): ?>
        <p class="small muted">Belum mengerjakan Tes Minat Holland (RIASEC).</p>
      <?php else:
        $top3 = array_slice($hitungHolland['urutan'], 0, 3);
      ?>
        <div class="row between">
          <div>
            <div class="small muted">Kode 3 Huruf Minat</div>
            <div class="riasec-code" style="font-size:1.75rem"><?= e($holland['kode_minat']) ?></div>
          </div>
          <div class="small muted">
            Tiga tipe terkuat:<br>
            <strong><?= e(implode(', ', array_map(fn($k) => $riasec[$k]['nama'] . ' (' . $riasec[$k]['indonesia'] . ')', $top3))) ?></strong>
          </div>
        </div>

        <div class="stack" style="gap:8px">
          <?php foreach ($hitungHolland['urutan'] as $k):
            $info = $riasec[$k];
            $persen = (float)$hitungHolland['persen'][$k];
          ?>
            <div class="bar-row">
              <div><strong><?= e($k) ?></strong> - <?= e($info['indonesia']) ?></div>
              <div class="progress-track">
                <div class="progress-fill" style="width:<?= max(4, (int)round($persen)) ?>%;background:<?= e($info['warna']) ?>"></div>
              </div>
              <div class="tabular" style="text-align:right"><?= e((string)$persen) ?>%</div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($holland['refleksi_keunggulan'] || $holland['refleksi_pencapaian'] || $holland['refleksi_pengembangan']): ?>
          <hr class="divider">
          <div class="grid-3 small">
            <div>
              <div class="muted">Keunggulan diri</div>
              <p><?= e($holland['refleksi_keunggulan'] ?: '-') ?></p>
            </div>
            <div>
              <div class="muted">Pencapaian membanggakan</div>
              <p><?= e($holland['refleksi_pencapaian'] ?: '-') ?></p>
            </div>
            <div>
              <div class="muted">Hal yang ingin dikembangkan</div>
              <p><?= e($holland['refleksi_pengembangan'] ?: '-') ?></p>
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </section>

    <!-- 4. Eksplorasi Profesi & Jurusan -->
    <section class="card stack">
      <h3>3. Eksplorasi Profesi & Rekomendasi Jurusan</h3>
      <div class="grid-2 small">
        <div>
          <div class="muted">Profesi yang telah dijelajahi (<?= count($seenCareers) ?>)</div>
          <p><strong><?= !empty($seenCareers) ? e(implode(', ', array_column($seenCareers, 'nama'))) : 'Belum ada profesi yang dibuka' ?></strong></p>

          <div class="muted" style="margin-top:8px">Profesi yang dibandingkan</div>
          <?php if (empty($cmpCareers)): ?>
            <p>-</p>
          <?php else: ?>
            <ul>
              <?php foreach ($cmpCareers as $c):
                $rVal = isset($ratings[$c['id']]) ? ' (Ketertarikan: ' . (int)$ratings[$c['id']] . '/5)' : '';
              ?>
                <li><strong><?= e($c['nama']) ?></strong><?= e($rVal) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <?php if (!empty($eksplor['pertanyaan_untuk_bk'])): ?>
            <div class="muted" style="margin-top:8px">Pertanyaan eksplorasi untuk Guru BK / keluarga</div>
            <p><?= nl2br(e($eksplor['pertanyaan_untuk_bk'])) ?></p>
          <?php endif; ?>
        </div>

        <div>
          <div class="muted">Jurusan yang disimpan sebagai pertimbangan (<?= count($savedMajors) ?>)</div>
          <?php if (empty($savedMajors)): ?>
            <p>Belum ada jurusan yang disimpan.</p>
          <?php else: ?>
            <ul>
              <?php foreach ($savedMajors as $m): ?>
                <li><strong><?= e($m['nama']) ?></strong> (<?= e($m['rumpun']) ?>)</li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- 5. Perencanaan Karier & Nilai Keislaman -->
    <section class="card stack">
      <h3>4. Rencana Karier & Penguatan Nilai Keislaman</h3>
      <?php if (!$rencana): ?>
        <p class="small muted">Belum menyusun Rencana Karier.</p>
      <?php else: ?>
        <div class="grid-2 small">
          <div>
            <div class="muted">Fokus belajar saat ini</div>
            <p><?= e($rencana['fokus_belajar'] ?: '-') ?></p>
            <div class="muted">Pilihan sekolah lanjutan / jurusan</div>
            <p><strong><?= e($rencana['pilihan_jurusan'] ?: '-') ?></strong></p>
            <div class="muted">Profesi / cita-cita</div>
            <p><strong><?= e($rencana['target_karier'] ?: '-') ?></strong></p>
            <div class="muted">Alasan pilihan</div>
            <p><?= e($rencana['alasan_pilihan'] ?: '-') ?></p>
          </div>
          <div>
            <div class="muted">Langkah konkret (target: <?= e($rencana['waktu_pelaksanaan'] ?: '-') ?>)</div>
            <?php if (!empty($langkahPlan)): ?>
              <ol>
                <?php foreach ($langkahPlan as $lk): ?><li><?= e($lk) ?></li><?php endforeach; ?>
              </ol>
            <?php else: ?>
              <p>-</p>
            <?php endif; ?>
            <div class="muted">Keterampilan dikembangkan</div>
            <p><?= e($rencana['keterampilan_dikembangkan'] ?: '-') ?></p>
            <div class="muted">Sumber bantuan</div>
            <p><?= e($rencana['sumber_bantuan'] ?: '-') ?></p>
            <div class="muted">Hambatan dan cara mengatasinya</div>
            <p><?= e(($rencana['hambatan'] ?: '-') . ' | Solusi: ' . ($rencana['cara_mengatasi'] ?: '-')) ?></p>
          </div>
        </div>
        <div class="small muted">
          Jadwal tinjau ulang: <strong><?= e($rencana['jadwal_tinjau_ulang'] ?: '-') ?></strong>
          <?php if (!empty($rencana['komitmen_nilai_islami'])): ?>
            | Komitmen nilai keislaman: <strong><?= e($rencana['komitmen_nilai_islami']) ?></strong>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- 6. Refleksi Akhir -->
    <section class="card stack">
      <h3>5. Refleksi Akhir</h3>
      <?php if (empty(array_filter($jawabRefl))): ?>
        <p class="small muted">Belum mengisi Refleksi Akhir.</p>
      <?php else: ?>
        <ol class="small">
          <?php foreach ($pertanyaanRefl as $i => $tanya): ?>
            <li>
              <strong><?= e($tanya) ?></strong><br>
              <span><?= e($jawabRefl[$i] ?? '-') ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </section>

    <!-- 7. Ringkasan Konsultasi Guru BK -->
    <section class="card stack">
      <h3>6. Riwayat Konsultasi Guru BK</h3>
      <?php if (empty($konsul)): ?>
        <p class="small muted">Belum ada pengajuan konsultasi dengan Guru BK.</p>
      <?php else: ?>
        <?php foreach ($konsul as $k):
          $topikArr = json_decode_arr($k['topik_json']);
        ?>
          <div style="border-top:1px solid var(--border);padding-top:10px" class="small">
            <div class="row between">
              <strong><?= e(format_tanggal_id($k['dibuat_pada'], true)) ?></strong>
              <span>Status: <strong><?= e(ucfirst($k['status_konsultasi'])) ?></strong></span>
            </div>
            <div class="muted">Usulan jadwal: <?= e(trim(($k['hari_usulan'] ?: '-') . ', ' . ($k['waktu_usulan'] ?: '-'))) ?></div>
            <?php if (!empty($topikArr)): ?>
              <div>Topik: <?= e(implode('; ', $topikArr)) ?></div>
            <?php endif; ?>
            <?php if (!empty($k['pesan_siswa'])): ?>
              <div>Pesan siswa: <?= e($k['pesan_siswa']) ?></div>
            <?php endif; ?>
            <?php if (!empty($k['balasan_guru_bk'])): ?>
              <div style="margin-top:4px"><strong>Balasan Guru BK:</strong> <?= e($k['balasan_guru_bk']) ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <p class="small muted" style="text-align:center">
      Dokumen ini dihasilkan oleh NEXTU sebagai bahan pendampingan layanan Bimbingan dan Konseling Karier (bukan diagnosis psikologis).
      Bersifat rahasia dan hanya untuk siswa yang bersangkutan serta Guru BK yang berwenang.
    </p>
    <?php
}
