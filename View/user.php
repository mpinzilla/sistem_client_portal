<?php
include '../Config/koneksi.php';
include '../Layout/sidebar.php';
echo '<link rel="stylesheet" href="../Style/style.css">';

// Handle tambah user
if (isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $sql = "INSERT INTO user (username, password, nama, email) VALUES ('$username', '$password', '$nama', '$email')";
    mysqli_query($conn, $sql);
    header('Location: user.php');
}

// Handle edit user
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $updatePassword = '';
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $updatePassword = ", password='$password'";
    }
    $sql = "UPDATE user SET username='$username', nama='$nama', email='$email' $updatePassword WHERE id=$id";
    mysqli_query($conn, $sql);
    header('Location: user.php');
}

// Handle hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM user WHERE id=$id";
    mysqli_query($conn, $sql);
    header('Location: user.php');
}

// Ambil data user
$users = mysqli_query($conn, "SELECT * FROM user");

// Form tambah/edit
$editMode = false;
$editUser = null;
if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE id=$id");
    $editUser = mysqli_fetch_assoc($result);
}
?>
<div class="main">
    <h1>Manajemen User</h1>
    <div class="form-container">
    <form method="post">
        <?php if ($editMode): ?>
            <input type="hidden" name="id" value="<?php echo $editUser['id']; ?>">
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" required value="<?php echo $editMode ? $editUser['username'] : ''; ?>">
        <input type="password" name="password" placeholder="Password" <?php echo $editMode ? '' : 'required'; ?>>
        <input type="text" name="nama" placeholder="Nama" required value="<?php echo $editMode ? $editUser['nama'] : ''; ?>">
        <input type="email" name="email" placeholder="Email" required value="<?php echo $editMode ? $editUser['email'] : ''; ?>">
        <button class="btn" type="submit" name="<?php echo $editMode ? 'edit' : 'tambah'; ?>">
            <?php echo $editMode ? 'Update' : 'Tambah'; ?>
        </button>
        <?php if ($editMode): ?>
            <a href="user.php" class="btn">Batal</a>
        <?php endif; ?>
    </form>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($users)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <a class="btn" href="?edit=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn" href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
