<?php

const SETTINGS_FILE = __DIR__ . '/settings.json';

function loadSettings(): array
{
    if (!file_exists(SETTINGS_FILE)) {
        $default = [
            'store_name' => 'Londriyuk Laundry',
            'store_address' => 'Jl. Contoh No. 123, Kota Anda',
            'store_phone' => '0821-0000-0000',
            'admin_user' => 'admin',
            'admin_password' => password_hash('admin', PASSWORD_DEFAULT),
        ];
        file_put_contents(SETTINGS_FILE, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $default;
    }

    $raw = file_get_contents(SETTINGS_FILE);
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return [];
    }
    return $data;
}

function saveSettings(array $settings): bool
{
    return file_put_contents(SETTINGS_FILE, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}
