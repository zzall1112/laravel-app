<?php

class SongController {
    public function index(): void {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Berhasil mengambil daftar lagu",
            "data" => [
                ["id" => "s1", "title" => "Bohemian Rhapsody", "artist" => "Queen", "duration" => "5:55", "album_id" => "a1"],
                ["id" => "s2", "title" => "Hotel California", "artist" => "Eagles", "duration" => "6:30", "album_id" => "a2"]
            ]
        ]);
    }

    public function create(array $input): void {
        // Cek Header Authorization (401 Unauthorized)
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if ($authHeader !== 'Bearer token123') {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Unauthorized / Token tidak valid"]);
            return;
        }

        // Cek Validasi Data (400 Bad Request)
        if (empty($input['title']) || empty($input['artist'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Field 'title' dan 'artist' wajib diisi"]);
            return;
        }

        $newSong = [
            "id" => "s" . rand(10, 99),
            "title" => $input['title'],
            "artist" => $input['artist'],
            "duration" => $input['duration'] ?? "3:00",
            "album_id" => $input['album_id'] ?? "a1"
        ];

        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Lagu berhasil ditambahkan", "data" => $newSong]);
    }
}