<?php
session_start();

$id_session = session_id();
echo "Session ID Anda adalah " . $id_session;
echo "<br><br>";
session_destroy();
$id_session = session_id();
echo "Session ID setelah session_destroy() adalah " . $id_session;
$id_session2 = session_id();
echo "Session ID setelah session_destroy() adalah " . $id_session2;
?>