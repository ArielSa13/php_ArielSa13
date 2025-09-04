<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "testdb"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil input search (jika ada)
$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
            FROM hobi h
            WHERE h.hobi LIKE '%$search%'
            GROUP BY h.hobi
            ORDER BY jumlah_person DESC";
} else {
    $sql = "SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
            FROM hobi h
            GROUP BY h.hobi
            ORDER BY jumlah_person DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Laporan Hobi</title>
</head>

<body>
    <h2>Laporan Jumlah Orang per Hobi</h2>
    <form method="get">
        <label>Cari Hobi:</label>
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
    </form>
    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['hobi'] . "</td>";
                echo "<td>" . $row['jumlah_person'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Tidak ada data</td></tr>";
        }
        ?>
    </table>
</body>

</html>

<?php
$conn->close();
?>