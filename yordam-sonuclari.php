<?php

// CALL, yordam sonucuna ek olarak bir bitiş paketi döndürür.
// İlk sonucu tamponlayıp bağlantıyı sonraki yordam çağrısına hazırlarız.
function yordamSorgula(mysqli $baglanti, string $cagri): mysqli_result|bool
{
    $sonuc = mysqli_query($baglanti, $cagri);
    while (mysqli_more_results($baglanti) && mysqli_next_result($baglanti)) {
        $ekSonuc = mysqli_store_result($baglanti);
        if ($ekSonuc !== false) {
            mysqli_free_result($ekSonuc);
        }
    }
    return $sonuc;
}

function yordamSonucu(mysqli_stmt $sorgu): mysqli_result|false
{
    $sonuc = mysqli_stmt_get_result($sorgu);
    while (mysqli_stmt_more_results($sorgu) && mysqli_stmt_next_result($sorgu)) {
        $ekSonuc = mysqli_stmt_get_result($sorgu);
        if ($ekSonuc !== false) {
            mysqli_free_result($ekSonuc);
        }
    }
    return $sonuc;
}

function yordamEtkilenenSatir(mysqli_stmt $sorgu): int
{
    $sonuc = yordamSonucu($sorgu);
    if ($sonuc === false) {
        throw new RuntimeException('Yordam etkilenen satır sayısını döndürmedi.');
    }

    $satir = mysqli_fetch_assoc($sonuc);
    mysqli_free_result($sonuc);
    return (int) $satir['etkilenen_satir'];
}
