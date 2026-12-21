<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../config/database.php";

$uploadDirectory = __DIR__ . "/../data/gallery_uploads";
$newImage = null;

function reply($data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data);
}

function removeImage(string $filename): void
{
    global $uploadDirectory;
    $path = $uploadDirectory . DIRECTORY_SEPARATOR . basename($filename);
    if (is_file($path) && !@unlink($path)) {
        error_log("Could not remove gallery image: " . $path);
    }
}

try {
    $db = database::get_connexion();
    $method = $_SERVER["REQUEST_METHOD"] ?? "GET";

    if ($method === "GET") {
        $artworks = $db->query(
            "SELECT id, title, artist, description, image FROM artworks ORDER BY id DESC"
        )->fetchAll();
        reply($artworks);
        return;
    }

    if ($method === "POST") {
        $id = trim($_POST["id"] ?? "");
        $title = trim($_POST["title"] ?? "");
        $artist = trim($_POST["artist"] ?? "");
        $description = trim($_POST["description"] ?? "");

        if ($title === "" || $artist === "") {
            reply(["message" => "Le titre et le nom de l'artiste sont obligatoires."], 400);
            return;
        }
        if (mb_strlen($title) > 120 || mb_strlen($artist) > 120 || mb_strlen($description) > 1000) {
            reply(["message" => "Un des champs est trop long."], 400);
            return;
        }

        $currentImage = null;
        if ($id !== "") {
            $find = $db->prepare("SELECT image FROM artworks WHERE id = ?");
            $find->execute([$id]);
            $currentImage = $find->fetchColumn();
            if ($currentImage === false) {
                reply(["message" => "Cette œuvre n'existe pas."], 404);
                return;
            }
        }

        $image = $currentImage;
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES["image"];
            if ($file["error"] !== UPLOAD_ERR_OK) {
                reply(["message" => "L'image n'a pas pu être téléversée."], 400);
                return;
            }
            if ($file["size"] > 5 * 1024 * 1024) {
                reply(["message" => "L'image doit faire 5 Mo maximum."], 400);
                return;
            }

            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
            $extensions = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/gif" => "gif",
                "image/webp" => "webp",
            ];
            if (!isset($extensions[$mime])) {
                reply(["message" => "Choisissez une image JPEG, PNG, GIF ou WebP."], 400);
                return;
            }

            if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
                throw new RuntimeException("Could not create the gallery image directory.");
            }
            $image = bin2hex(random_bytes(16)) . "." . $extensions[$mime];
            $imagePath = $uploadDirectory . DIRECTORY_SEPARATOR . $image;
            if (!move_uploaded_file($file["tmp_name"], $imagePath)) {
                throw new RuntimeException("Could not save the uploaded gallery image.");
            }
            $newImage = $image;
        }

        if ($id !== "") {
            $update = $db->prepare(
                "UPDATE artworks SET title = ?, artist = ?, description = ?, image = ? WHERE id = ?"
            );
            $update->execute([$title, $artist, $description, $image, $id]);
            if ($newImage !== null && $currentImage !== "") {
                removeImage($currentImage);
            }
            reply(["success" => true, "message" => "L'œuvre a été modifiée."]);
            return;
        }

        if ($image === null) {
            reply(["message" => "Choisissez une image pour cette œuvre."], 400);
            return;
        }

        $insert = $db->prepare(
            "INSERT INTO artworks (title, artist, description, image) VALUES (?, ?, ?, ?)"
        );
        $insert->execute([$title, $artist, $description, $image]);
        reply(["success" => true, "message" => "L'œuvre a été ajoutée."]);
        return;
    }

    if ($method === "DELETE") {
        $input = json_decode(file_get_contents("php://input"), true);
        $id = filter_var($input["id"] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            reply(["message" => "Identifiant d'œuvre invalide."], 400);
            return;
        }

        $find = $db->prepare("SELECT image FROM artworks WHERE id = ?");
        $find->execute([$id]);
        $image = $find->fetchColumn();
        if ($image === false) {
            reply(["message" => "Cette œuvre n'existe pas."], 404);
            return;
        }

        $delete = $db->prepare("DELETE FROM artworks WHERE id = ?");
        $delete->execute([$id]);
        removeImage($image);
        reply(["success" => true, "message" => "L'œuvre a été supprimée."]);
        return;
    }

    header("Allow: GET, POST, DELETE");
    reply(["message" => "Méthode non autorisée."], 405);
} catch (Throwable $error) {
    if ($newImage !== null) {
        removeImage($newImage);
    }
    error_log((string) $error);
    reply(["message" => "Le serveur n'a pas pu traiter la demande."], 500);
}
