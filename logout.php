<?php
session_start();
session_destroy();

echo "<script>
localStorage.setItem('toast','Logged out successfully');
window.location='index.php';
</script>";
?>