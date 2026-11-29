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


// Delete a stored certificate file (only inside uploads/certificates)
function delete_certificate($path)
{
    if (!$path || strpos($path, 'uploads/certificates/') !== 0 || strpos($path, '..') !== false) {
        return;
    }
    $full = __DIR__ . '/../' . $path;
    if (is_file($full)) {
        unlink($full);
    }
}

// Change the status of a registration. Returns true if it worked.
// If it fails, $error contains the reason.
function change_status($pdo, $id, $newStatus, &$error)
{
    $error = '';

    if (!in_array($newStatus, ['pending', 'confirmed', 'rejected'], true)) {
        $error = 'Invalid status.';
        return false;
    }

    $pdo->beginTransaction();

    // Lock the conference row so two organizers cannot take the last place together
    $capacity = (int) $pdo->query('SELECT capacity FROM conference_info LIMIT 1 FOR UPDATE')->fetchColumn();

    $find = $pdo->prepare('SELECT status FROM participants WHERE id = ? FOR UPDATE');
    $find->execute([$id]);
    $old = $find->fetchColumn();

    if ($old === false) {
        $pdo->rollBack();
        $error = 'This registration does not exist.';
        return false;
    }

    // A rejected person does not count. Bringing them back takes a place again.
    if ($old === 'rejected' && $newStatus !== 'rejected') {
        $taken = (int) $pdo->query(
            "SELECT COUNT(*) FROM participants WHERE status IN ('pending', 'confirmed')"
        )->fetchColumn();

        if ($taken >= $capacity) {
            $pdo->rollBack();
            $error = 'No place is left, so this registration cannot be brought back.';
            return false;
        }
    }

    $update = $pdo->prepare('UPDATE participants SET status = ? WHERE id = ?');
    $update->execute([$newStatus, $id]);
    $pdo->commit();

    return true;
}