<?php
session_start();
include 'includes/koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,"
        SELECT *
        FROM admin
        WHERE username='$username'
        AND password='$password'
    ");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

/*
|------------------------------------------------
| Simpan data login
|------------------------------------------------
*/

$_SESSION['admin'] = $data['username'];
$_SESSION['role']  = $data['role'];
$_SESSION['nama']  = $data['nama_lengkap'];

/*
|------------------------------------------------
| Ambil permission sesuai role
|------------------------------------------------
*/

$role = $data['role'];

$qPermission = mysqli_query($conn,"
SELECT *
FROM role_permission
WHERE role_name='$role'
");

$_SESSION['permission'] = mysqli_fetch_assoc($qPermission);

/*
|------------------------------------------------
*/

header("Location: admin/dashboard.php");
exit;

    }else{
        $error = "Username atau password salah.";
    }
}

include 'includes/header.php';
?>

<div class="container py-5">

    <div class="card shadow rounded-4 mx-auto p-4"
         style="max-width:450px;">

        <h2 class="text-center mb-4">
            Login NyamBakery
        </h2>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">

            <div class="mb-3">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>
            </div>

            <button
                type="submit"
                name="login"
                class="btn btn-primary w-100">

                Login

            </button>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>