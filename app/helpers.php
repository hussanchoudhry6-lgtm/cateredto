<?php

function metaTruncate($str, $len)
{
    $str = substr($str, 0, $len);
    $pos = strrpos($str, ' ');
    return substr($str, 0, $pos);
}
