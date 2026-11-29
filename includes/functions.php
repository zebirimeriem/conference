<?php
// Shared helper functions

// Remove spaces and HTML tags from a text
function clean($value)
{
    if (!is_string($value)) {
        return '';
    }
    return trim(strip_tags($value));
}


// Check an uploaded photo (real JPG or PNG, max 2 MB) and store it.
// Returns the path, or null. $error is empty when everything is fine.
function store_photo($file, &$error)
{
    $error = '';

    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // no photo sent: not an error, photos are optional
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'The photo could not be uploaded. Try again.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $error = 'The photo is too big (maximum 2 MB).';
        return null;
    }

    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

    if (!isset($allowed[$mime])) {
        $error = 'The photo must be a real JPG or PNG image.';
        return null;
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/photos/' . $name)) {
        $error = 'The photo could not be stored.';
        return null;
    }

    return 'uploads/photos/' . $name;
}

// Delete a stored photo file (only inside uploads/photos)
function delete_photo($path)
{
    if (!$path || strpos($path, 'uploads/photos/') !== 0 || strpos($path, '..') !== false) {
        return;
    }
    $full = __DIR__ . '/../' . $path;
    if (is_file($full)) {
        unlink($full);
    }
}