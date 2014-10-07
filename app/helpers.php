<?php

function metaTruncate($str, $len)
{
    if (strlen($str) > $len) {
        $str = substr($str, 0, $len);
        $pos = strrpos($str, ' ');
        $str = substr($str, 0, $pos);
    }

    return $str;
}
