<?php
class Database {
    private static string $filePath = __DIR__ . '/../spotify_database.json';

    public static function read(): array {
        if (!file_exists(self::$filePath)) {
            return [];
        }
        $content = file_get_contents(self::$filePath);
        return json_decode($content, true) ?? [];
    }

    public static function write(array $data): void {
        file_put_contents(self::$filePath, json_encode($data, JSON_PRETTY_PRINT));
    }
}