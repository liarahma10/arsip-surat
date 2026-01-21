<?php
// KHUSUS FILE DOWNLOAD (EXCEL / PDF)
// TIDAK BOLEH ADA echo, header redirect, HTML

if (!isset($_SESSION['r3su'])) {
    exit;
}

if ($_SESSION['r3su'] !== 'dmn') {
    exit;
}
