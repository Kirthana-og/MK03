<?php
/**
 * Data pengguna contoh | Sample user data
 * Kata laluan disimpan sebagai hash (bukan teks biasa).
 * Passwords are stored as hashes (never plain text).
 *   admin   -> admin123
 *   pelajar -> pelajar123
 */
function get_users(): array
{
    return [
        'admin' => [
            'name'     => 'Pentadbir Sistem',
            'role'     => 'Admin',
            'password' => '$2y$10$vRZ4aqGCaGlelq1R0c4BPexgaZ4nUZuJEVWqm1M4h5XwDlYknkvSC',
        ],
        'pelajar' => [
            'name'     => 'Aisyah binti Ali',
            'role'     => 'Pelajar',
            'password' => '$2y$10$FyI.aNd0GwijXl1qrRtlM.pfbnqCT3VatDf9IqR9fFrq7hrR88tZW',
        ],
    ];
}