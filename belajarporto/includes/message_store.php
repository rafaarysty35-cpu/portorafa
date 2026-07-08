<?php
function message_store_path(): string
{
    return __DIR__ . '/../data/messages.json';
}

function load_messages(): array
{
    $file = message_store_path();

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $data = json_decode($content, true);

    return is_array($data) ? $data : [];
}

function save_message(array $data): bool
{
    $file = message_store_path();
    $dir = dirname($file);

    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        return false;
    }

    $messages = load_messages();

    $messages[] = [
        'id'         => uniqid('msg_', true),
        'nama'       => trim($data['nama'] ?? ''),
        'email'      => trim($data['email'] ?? ''),
        'subjek'     => trim($data['subjek'] ?? ''),
        'pesan'      => trim($data['pesan'] ?? ''),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $encoded = json_encode(array_reverse($messages), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    return file_put_contents($file, $encoded, LOCK_EX) !== false;
}

function delete_message(string $id): bool
{
    $file = message_store_path();

    if (!file_exists($file)) {
        return false;
    }

    $messages = load_messages();
    $filtered = array_values(array_filter($messages, static function ($message) use ($id): bool {
        return ($message['id'] ?? '') !== $id;
    }));

    $encoded = json_encode(array_reverse($filtered), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    return file_put_contents($file, $encoded, LOCK_EX) !== false;
}
