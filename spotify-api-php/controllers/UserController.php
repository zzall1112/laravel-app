<?php

class UserController {
    public function index(): void {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => [
                [
                    "id" => "u1",
                    "username" => "ijal_dev",
                    "email" => "ijl@example.com",
                    "subscription_type" => "Free"
                ]
            ]
        ]);
    }

    public function create(array $input): void {
        if (empty($input['username']) || empty($input['email'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Username dan email wajib diisi"]);
            return;
        }

        $newUser = [
            "id" => "u" . rand(10, 99),
            "username" => $input['username'],
            "email" => $input['email'],
            "subscription_type" => $input['subscription_type'] ?? "Free"
        ];

        http_response_code(201);
        echo json_encode(["success" => true, "message" => "User berhasil terdaftar", "data" => $newUser]);
    }
} 