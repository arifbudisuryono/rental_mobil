<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Password lama masih tersimpan sebagai MD5 (32 karakter heksadesimal)
function password_masih_md5($hash) {
    return preg_match('/^[a-f0-9]{32}$/i', (string) $hash) === 1;
}

function cek_password($password, $hash) {
    if (password_masih_md5($hash)) {
        return hash_equals(strtolower($hash), md5($password));
    }
    return password_verify($password, (string) $hash);
}
