<?php

// Tahap 1: Input jumlah baris & kolom
if (!isset($_POST['step'])) {
?>
<form method="post">
    <label>Inputkan Jumlah Baris :</label>
    <input type="number" name="baris" required> Contoh : 1 <br><br>
    <label>Inputkan Jumlah Kolom :</label>
    <input type="number" name="kolom" required> Contoh : 3 <br><br>
    <input type="hidden" name="step" value="1">
    <input type="submit" value="SUBMIT">
</form>
<?php
}

// Tahap 2: Generate text box sesuai baris x kolom
elseif ($_POST['step'] == 1) {
    $baris = (int)$_POST['baris'];
    $kolom = (int)$_POST['kolom'];

    echo "<form method='post'>";
    for ($i = 1; $i <= $baris; $i++) {
        for ($j = 1; $j <= $kolom; $j++) {
            echo "$i.$j : <input type='text' name='data[$i][$j]'> ";
        }
        echo "<br><br>";
    }
    echo "<input type='hidden' name='baris' value='$baris'>";
    echo "<input type='hidden' name='kolom' value='$kolom'>";
    echo "<input type='hidden' name='step' value='2'>";
    echo "<input type='submit' value='SUBMIT'>";
    echo "</form>";
}

// Tahap 3: Menampilkan hasil input
elseif ($_POST['step'] == 2) {
    $baris = (int)$_POST['baris'];
    $kolom = (int)$_POST['kolom'];
    $data = $_POST['data'];

    foreach ($data as $i => $row) {
        foreach ($row as $j => $value) {
            echo "$i.$j : $value <br>";
        }
    }
}
?>