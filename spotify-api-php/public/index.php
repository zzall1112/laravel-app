<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../controllers/SongController.php';
require_once __DIR__ . '/../controllers/PlaylistController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/GenreController.php';
require_once __DIR__ . '/../controllers/AlbumController.php';
require_once __DIR__ . '/../controllers/ArtistController.php';
require_once __DIR__ . '/../controllers/PodcastController.php';
require_once __DIR__ . '/../controllers/FavoriteController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$rawInput = file_get_contents("php://input");
$input = json_decode($rawInput, true);

if (!empty($rawInput) && json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Format JSON tidak valid / rusak secara syntax"]);
    exit;
}

switch (true) {
    // Users
    case ($uri === '/users' && $method === 'GET'):
        (new UserController())->index();
        break;
    case ($uri === '/users' && $method === 'POST'):
        (new UserController())->create($input ?? []);
        break;

    // Playlists
    case ($uri === '/playlists' && $method === 'GET'):
        (new PlaylistController())->index();
        break;
    case ($uri === '/playlists' && $method === 'POST'):
        (new PlaylistController())->create($input ?? []);
        break;

    // Songs
    case ($uri === '/songs' && $method === 'GET'):
        (new SongController())->index();
        break;
    case ($uri === '/songs' && $method === 'POST'):
        (new SongController())->create($input ?? []);
        break;

    // Genres
    case ($uri === '/genres' && $method === 'GET'):
        (new GenreController())->index();
        break;
    case ($uri === '/genres' && $method === 'POST'):
        (new GenreController())->create($input ?? []);
        break;

    // Albums
    case ($uri === '/albums' && $method === 'GET'):
        (new AlbumController())->index();
        break;
    case ($uri === '/albums' && $method === 'POST'):
        (new AlbumController())->create($input ?? []);
        break;

    // Artists
    case ($uri === '/artists' && $method === 'GET'):
        (new ArtistController())->index();
        break;

    // Podcasts
    case ($uri === '/podcasts' && $method === 'GET'):
        (new PodcastController())->index();
        break;

    // Favorites
    case ($uri === '/favorites' && $method === 'GET'):
        (new FavoriteController())->index();
        break;

    // 404 Handler
    default:
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Endpoint / URL tidak ditemukan"]);
        break;
}