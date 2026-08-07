<?php

declare(strict_types=1);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function respondJson(string $message, int $code = 422): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['message' => $message]);
    exit;
}

function getFreeDiskSpace(): float
{
    $path = DIRECTORY_SEPARATOR === '\\' ? 'C:\\' : '/';
    return disk_free_space($path) ?: 0.0;
}

function isUploadAllowed(string $extension, array $allowed = ['gpg']): bool
{
    return in_array($extension, $allowed, true);
}

function baseUrl(): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    return $protocol . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/';
}

function handleGet(float $diskSpace): void
{
    echo "It's uploader!<br>";
    echo "Free disk space: $diskSpace<br>";
    echo '---------------------------------------------------------------------------------';
}

function handlePost(float $diskSpace): void
{
    $saveDirectory = 'saves';
    if (!is_dir($saveDirectory) && !mkdir($saveDirectory, 0755, true)) {
        respondJson("Save directory can't be created", 500);
    }

    if (!isset($_FILES['userfile'])) {
        respondJson('Userfile not found', 422);
    }

    $file = $_FILES['userfile'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        respondJson('Something error with file', 500);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isUploadAllowed($extension)) {
        respondJson('File extension is not allowed', 422);
    }

    $fileName = basename($file['name']);
    $targetPath = rtrim($saveDirectory, '/\\') . DIRECTORY_SEPARATOR . $fileName;

    if (getFreeDiskSpace() < 314572800) {
        $files  = glob("$saveDirectory/*");
        foreach ($files as $file)
            if(is_file($file))
                unlink($file);

    }
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        respondJson('Error uploading', 500);
    }

    echo json_encode([
        'message' => 'File has successfully uploaded!',
        'free' => $diskSpace,
        'fileType' => $extension,
        'url' => baseUrl() . $targetPath,
    ]);
}

function handleMethodNotAllowed(string $method): void
{
    http_response_code(405);
    echo "Method $method is not allowed";
}

match ($method) {
    'GET' => handleGet(getFreeDiskSpace()),
    'POST' => handlePost(getFreeDiskSpace()),
    default => handleMethodNotAllowed($method),
};
