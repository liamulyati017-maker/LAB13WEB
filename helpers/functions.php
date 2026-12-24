<?php
// Escape teks sebelum ditampilkan
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}
