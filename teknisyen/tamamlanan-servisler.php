<?php
require_once(__DIR__ . "/../yetki-kontrol.php");
yetkiKontrol(["teknisyen", "teknik"]);
require_once(__DIR__ . "/../baglanti.php");



 // Sayfalama ayarları
$limit = 5;

$sayfa = filter_input(INPUT_GET, "sayfa", FILTER_VALIDATE_INT);
$sayfa = ($sayfa && $sayfa > 0) ? $sayfa : 1;

$teknisyen_id = (int) $_SESSION["kullanici_id"];

// Tamamlanan toplam servis sayısını bul
$sayac = mysqli_prepare(
    $baglanti,
    "CALL teknisyen_tamamlanan_servis_sayisi(?)"
);

mysqli_stmt_bind_param($sayac, "i", $teknisyen_id);
mysqli_stmt_execute($sayac);
mysqli_stmt_bind_result($sayac, $toplam_servis);
mysqli_stmt_fetch($sayac);
mysqli_stmt_free_result($sayac);
    while (mysqli_stmt_more_results($sayac) && mysqli_stmt_next_result($sayac)) { mysqli_stmt_free_result($sayac); }
    mysqli_stmt_close($sayac);

// Toplam sayfa sayısını hesapla
$toplam_sayfa = max(1, (int) ceil($toplam_servis / $limit));
$sayfa = min($sayfa, $toplam_sayfa);
$baslangic = ($sayfa - 1) * $limit;

// Seçilen sayfadaki servisleri getir
$sql = "CALL teknisyen_tamamlanan_servis_listesi(?, ?, ?)";

$stmt = mysqli_prepare($baglanti, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "iii",
    $teknisyen_id,
    $limit,
    $baslangic
);

mysqli_stmt_execute($stmt);
$sonuc = yordamSonucu($stmt);

if (!$sonuc) {
    die("Tamamlanan servis kayıtları alınamadı.");
}

?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamamlanan Servisler | Bilgisayar Teknik Servis</title>

    <link rel="stylesheet" href="teknisyen-style.css">
</head>

<body>

    <div class="teknisyen-panel">

        <h1>Tamamlanan Servisler</h1>
        
<a href="teknisyen-panel.php" class="geri-butonu">
    ← Teknisyen Paneline Dön
</a>

        <p>Tamamlanmış servis kayıtlarını aşağıdan görüntüleyebilirsiniz.</p>

        
<table>
    <tr>
        <th>Servis No</th>
        <th>Müşteri</th>
        <th>Cihaz</th>
        <th>Şikayet</th>
        <th>Durum</th>
        <th>İşlem</th>
    </tr>

    <?php if (mysqli_num_rows($sonuc) > 0): ?>

        <?php while ($servis = mysqli_fetch_assoc($sonuc)): ?>
            <tr>
                <td>
                    SRV-<?= str_pad($servis["id"], 3, "0", STR_PAD_LEFT) ?>
                </td>

                <td>
                    <?= htmlspecialchars($servis["adsoyad"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $servis["cihaz"] . " - " .
                        $servis["marka"] . " " .
                        $servis["model"]
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars($servis["ariza"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($servis["durum"]) ?>
                </td>

                <td>
                    <a href="servis-detay.php?id=<?= (int)$servis["id"] ?>">
                        <button type="button">Detay</button>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>

    <?php else: ?>
        <tr>
            <td colspan="6">
                Henüz tamamlanan servis kaydı bulunmuyor.
            </td>
        </tr>
    <?php endif; ?>
</table>

<div style="margin-top: 25px; display: flex; align-items: center; gap: 12px;">

    <?php if ($sayfa > 1): ?>
        <a href="?sayfa=<?= $sayfa - 1 ?>" class="geri-butonu">
            Önceki
        </a>
    <?php endif; ?>

    <span>Sayfa <?= $sayfa ?> / <?= $toplam_sayfa ?></span>

    <?php if ($sayfa < $toplam_sayfa): ?>
        <a href="?sayfa=<?= $sayfa + 1 ?>" class="geri-butonu">
            Sonraki
        </a>
    <?php endif; ?>

</div>

    </div>

</body>

</html>