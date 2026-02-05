<?php 
    if(!isset($_SESSION)){
        session_start();
    }
    function cekAkses(array $roleDizinkan){
        if(!isset($_SESSION['role'])){
            echo"<h2 class='text-red-500 text-center mt-5'>Akses ditolak!. session role tidak ditemukan</h2>";
        exit(); 
        }elseif(!in_array($_SESSION['role'], $roleDizinkan)){
            echo"<h2 class='text-red-500 text-center mt-5'>Anda tidak meimiliki akses ke halaman ini!</h2>";
        exit();

        }

    }
?>