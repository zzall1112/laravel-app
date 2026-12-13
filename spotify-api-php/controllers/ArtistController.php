<?php
require_once __DIR__ . '/../models/Database.php';

class ArtistController {
    public function index(): void {
        $db = Database::read();
        http_response_code(200);
        echo json_encode(["success" => true, "data" => $db['artists'] ?? []]);
    }
}