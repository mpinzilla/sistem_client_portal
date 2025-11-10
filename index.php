<?php
include 'Config/koneksi.php';
include 'Layout/sidebar.php';
echo '<link rel="stylesheet" href="Style/style.css">';

// Hitung total user
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user");
$data = mysqli_fetch_assoc($result);
$totalUser = $data['total'];
?>

<div class="main">
    <h1>Dashboard</h1>

    <div class="dashboard-grid">
        <div class="card stats-card">
            <h2>Total User</h2>
            <p class="stats-number"><?php echo $totalUser; ?></p>
        </div>

        <div class="card stats-card">
            <h2>Time</h2>
            <p class="stats-number" id="realTime">--:--:--</p>
        </div>

        <div class="card stats-card">
            <h2>Date</h2>
            <p class="stats-number" id="realDate">Memuat...</p>
        </div>

        <div class="card stats-card">
            <h2>Server Status</h2>
            <p class="stats-number">Online</p>
        </div>
    </div>

<script>
function updateDateTime() {
    const now = new Date();

    // Waktu
    let h = String(now.getHours()).padStart(2, '0');
    let m = String(now.getMinutes()).padStart(2, '0');
    let s = String(now.getSeconds()).padStart(2, '0');
    document.getElementById("realTime").textContent = `${h}:${m}:${s}`;

    // Tanggal versi Indonesia
    const hari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
    const bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];

    let hri = hari[now.getDay()];
    let tgl = now.getDate();
    let bln = bulan[now.getMonth()];
    let thn = now.getFullYear();

    document.getElementById("realDate").textContent = `${hri}, ${tgl} ${bln} ${thn}`;
}

setInterval(updateDateTime, 1000);
updateDateTime();
</script>


</div>
