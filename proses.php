<?php
session_start();

if (isset($_POST['register'])) {
    $_SESSION['user'] = [
        'username' => $_POST['username'],
        'password' => $_POST['password']
    ];

    echo "Registrasi berhasil! <a href='login.php'>Login sekarang</a>";
}

if (isset($_POST['login'])) {

    if ($_POST['username'] == $_SESSION['user']['username'] &&
        $_POST['password'] == $_SESSION['user']['password']) {

        $_SESSION['login'] = true;

        // pindah ke soal 2
        header("Location: home.php");

    } else {
        echo "Login gagal! Username / Password salah";
    }
}