<?php

class PlaylistController {
    public function index(): void {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => [
                [
                    "id" => "p1",
                    "playlist_name" => "Favorit Santai",
                    "creator_id" => "u1",
                    "is_collaborative" => false
                ]
            ]
        ]);
    }

    public function create(array $input): void {
        if (empty($input['playlist_name'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Field 'playlist_name' wajib diisi"]);
            return;
        }

        $newPlaylist = [
            "id" => "p" . rand(10, 99),
            "playlist_name" => $input['playlist_name'],
            "creator_id" => $input['creator_id'] ?? "u1",
            "is_collaborative" => $input['is_collaborative'] ?? false
        ];

        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Playlist berhasil dibuat", "data" => $newPlaylist]);
    }
}