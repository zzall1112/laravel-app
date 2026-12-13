<?php
require_once __DIR__ . '/../models/Database.php';

class AlbumController {
    public function index(): void {
        $db = Database::read();
        http_response_code(200);
        echo json_encode(["success" => true, "data" => $db['albums'] ?? []]);
    }

    public function create(array $input): void {
        if (empty($input['title']) || empty($input['artist_id'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Field 'title' dan 'artist_id' wajib diisi"]);
            return;
        }

        $db = Database::read();
        $albums = $db['albums'] ?? [];

        $newAlbum = [
            "id" => "a" . (count($albums) + 1),
            "title" => $input['title'],
            "artist_id" => $input['artist_id'],
            "release_year" => $input['release_year'] ?? date("Y")
        ];

        $db['albums'][] = $newAlbum;
        Database::write($db);

        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Album berhasil ditambahkan", "data" => $newAlbum]);
    }
}