<?php
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM users 
         WHERE username='$username' 
         AND password='$password'"
    );

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['user'] = $data;

        echo "
        <script>
            window.location='index.php';
        </script>
        ";

        exit;

    } else {

        $error = "Login gagal";

    }
}
?>

<div class="card shadow p-4" style="width: 350px;">

    <h3 class="text-center mb-4">Login</h3>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>

            <input type="text"
                   name="username"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   required>
        </div>

        <button type="submit"
                name="login"
                class="btn btn-dark w-100">
            Login
        </button>

    </form>

</div>