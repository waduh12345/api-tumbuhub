<?php

function numberToCurrency($value)
{
    return number_format($value, 0, ',', '.');
}

function currencyToNumber($value)
{
    return (int) str_replace('.', '', $value);
}

function randomString($length = 8, $timestamp = true)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $referralCode = '';
    for ($i = 0; $i < $length; $i++) {
        $referralCode .= $characters[random_int(0, strlen($characters) - 1)];
    }

    if (!$timestamp) {
        return $referralCode;
    }

    return $referralCode . time();
}
