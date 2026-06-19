<?php
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function format_fecha(?string $ymd): string {
    if (!$ymd) return '';
    $t = strtotime($ymd);
    return $t ? date('d/m/Y', $t) : $ymd;
}
function format_num($n): string { return number_format((float)$n, 2, ',', '.'); }
