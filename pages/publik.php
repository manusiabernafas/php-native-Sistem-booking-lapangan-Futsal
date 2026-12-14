<?php
// Halaman jadwal publik (tanpa login) — pelanggan bisa cek slot kosong sebelum menghubungi admin
$set = setting();
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal < date('Y-m-d')) $tanggal = date('Y-m-d');
$lapangan = q("SELECT * FROM lapangan WHERE status = 'aktif' ORDER BY nama")->fetchAll();
$terpakai = [];
foreach (q("SELECT lapangan_id, jam_mulai, jam_selesai FROM booking WHERE tanggal = ? AND status <> 'batal'", [$tanggal])->fetchAll() as $b) {
    for ($h = $b['jam_mulai']; $h < $b['jam_selesai']; $h++) $terpakai[$b['lapangan_id']][$h] = true;
}
$wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $set['telepon']));
$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w', strtotime($tanggal))];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Lapangan · <?= e($set['nama_usaha']) ?></title>
    <meta name="theme-color" content="#B8E3FF">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body class="public-page">
<div class="public-shell">
    <header class="public-top">
        <div class="public-brand">
            <span class="brand-mark" aria-hidden="true"><?= icon('goal', 20) ?></span>
            <div><strong><?= e($set['nama_usaha']) ?></strong><small><?= e($set['alamat']) ?></small></div>
        </div>
        <a class="btn btn-light" href="<?= url('login') ?>">Login Admin <?= icon('external', 15) ?></a>
    </header>
    <main>
        <section class="public-hero" aria-labelledby="public-title">
            <div class="hero-copy">
                <h1 id="public-title">Cari jadwal <span>futsal</span></h1>
                <p>Pilih tanggal, cek slot yang kosong, lalu booking lewat WhatsApp.</p>
                <form class="public-date" method="get" action="#jadwal">
                    <input type="hidden" name="page" value="publik">
                    <label for="tanggal-publik"><?= icon('calendar', 21) ?> <span>Tanggal main</span></label>
                    <input id="tanggal-publik" type="date" name="tanggal" min="<?= date('Y-m-d') ?>" value="<?= e($tanggal) ?>" required>
                    <button class="btn btn-primary" type="submit"><?= icon('search', 17) ?> Cek jadwal</button>
                </form>
            </div>
        </section>
        <div class="public-wrap">
            <section aria-labelledby="tarif-title">
                <h2 id="tarif-title">Lapangan &amp; tarif</h2>
                <?php if ($lapangan): ?>
                <div class="price-list">
                    <?php foreach ($lapangan as $l): ?>
                        <article class="card court-card">
                            <div class="court-art" aria-hidden="true"><span></span></div>
                            <div class="court-info">
                                <h3><?= e($l['nama']) ?></h3>
                                <p><?= e($l['jenis']) ?></p>
                                <dl class="court-rates">
                                    <div><dt>Siang / jam</dt><dd><?= rupiah($l['harga_siang']) ?></dd></div>
                                    <div><dt>Malam / jam</dt><dd><?= rupiah($l['harga_malam']) ?></dd></div>
                                </dl>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <p class="muted" id="jadwal">Belum ada lapangan aktif.</p>
                <?php endif; ?>
            </section>
            <?php if ($lapangan): ?>
            <section class="card public-schedule" id="jadwal" aria-labelledby="jadwal-title">
                <div class="card-head">
                    <h2 id="jadwal-title">Jadwal <?= $hari ?>, <?= tgl($tanggal) ?></h2>
                    <div class="legend">
                        <span class="legend-free">Kosong</span>
                        <span class="legend-booked">Terisi</span>
                        <span class="legend-off">Lewat</span>
                    </div>
                </div>
                <div class="schedule" tabindex="0" role="region" aria-labelledby="jadwal-title">
                    <table>
                        <thead><tr><th scope="col">Jam</th><?php foreach ($lapangan as $l): ?><th scope="col"><?= e($l['nama']) ?></th><?php endforeach; ?></tr></thead>
                        <tbody>
                        <?php for ($h = (int) $set['jam_buka']; $h < (int) $set['jam_tutup']; $h++):
                            $lewat = $tanggal === date('Y-m-d') && $h <= (int) date('G'); ?>
                            <tr><th class="time" scope="row"><?= jam($h) ?></th>
                                <?php foreach ($lapangan as $l): ?>
                                    <?php if (!empty($terpakai[$l['id']][$h])): ?>
                                        <td class="slot-booked">Terisi</td>
                                    <?php elseif ($lewat): ?>
                                        <td class="slot-off">Lewat</td>
                                    <?php else:
                                        $text = "Halo, saya mau booking {$l['nama']} tanggal " . tgl($tanggal) . ' jam ' . jam($h) . '. Apakah masih kosong?'; ?>
                                        <td class="slot-free"><a target="_blank" rel="noopener" href="https://wa.me/<?= $wa ?>?text=<?= rawurlencode($text) ?>">Booking via WA <?= icon('external', 13) ?></a></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tr>
                        <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
