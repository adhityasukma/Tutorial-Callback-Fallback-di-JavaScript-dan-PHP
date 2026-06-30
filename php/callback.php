<?php
function selesai()
{
    echo "Proses telah selesai.";
}

function kerjakan($callback)
{
    echo "Sedang mengerjakan...";
    echo "<br>";
    $callback();
}

kerjakan('selesai');
