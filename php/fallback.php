<?php
function selesai()
{
    echo "Proses telah selesai.";
}
function fallback()
{
    echo "Tidak ada callback, menjalankan proses cadangan.";
}
function kerjakan($callback = null)
{
    echo "Sedang mengerjakan...";
    echo "<br>";
    if (is_callable($callback)) {
        $callback();
    } else {
        fallback();
    }
}

kerjakan('finish');
