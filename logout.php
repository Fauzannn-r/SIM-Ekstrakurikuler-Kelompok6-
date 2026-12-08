<?php
session_start();
session_unset();
session_destroy();
?>
<script>
    alert('Selamat, Anda berhasil logout.');
    location.href = 'login.php';
</script>
