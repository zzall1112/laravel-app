<?php

class GenreController {
    public function index(): void {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => [
                ["id" => "g1", "name" => "Pop"],
                ["id" => "g2", "name" => "Rock"],
                ["id" => "g3", "name" => "Jazz"]
            ]
        ]);
    }

    public function create(array $input): void {
        if (empty($input['name'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Field 'name' wajib diisi"]);
            return;
        }

        $newGenre = [
            "id" => "g" . rand(10, 99),
            "name" => $input['name']
        ];

        http_response_code(201);
        echo json_encode(["success" => true, "message" => "Genre berhasil ditambahkan", "data" => $newGenre]);
    }
}