<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

$statuses   = ['pending', 'confirmed', 'rejected'];
$categories = ['Student', 'Professional', 'Academic'];

// The address of this page with the current search and filters (to come back to it)
$queryString = $_SERVER['QUERY_STRING'] ?? '';
$backUrl     = 'registrations.php' . ($queryString !== '' ? '?' . $queryString : '');

// ----- Actions: change a status, or delete (sent by small forms) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $_SESSION['flash'] = ['error', 'Your session expired. Please try again.'];
    } else {
        $id     = (int) ($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? '';

        if ($action === 'status') {
            if (change_status($pdo, $id, $_POST['status'] ?? '', $statusError)) {
                $_SESSION['flash'] = ['success', 'The status was changed.'];
            } else {
                $_SESSION['flash'] = ['error', $statusError];
            }
        } elseif ($action === 'delete') {
            $find = $pdo->prepare('SELECT certificate_path FROM participants WHERE id = ?');
            $find->execute([$id]);
            $row = $find->fetch();

            if ($row) {
                // The linked rows in registration_sessions are removed automatically (ON DELETE CASCADE)
                $del = $pdo->prepare('DELETE FROM participants WHERE id = ?');
                $del->execute([$id]);
                delete_certificate($row['certificate_path']);
                $_SESSION['flash'] = ['success', 'The registration was deleted.'];
            }
        }
    }

    header('Location: ' . $backUrl);
    exit;
}

// ----- Read the search and the filters -----
$q        = clean($_GET['q'] ?? '');
$status   = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';
$category = in_array($_GET['category'] ?? '', $categories, true) ? $_GET['category'] : '';

$where  = [];
$params = [];

if ($q !== '') {
    $where[] = '(last_name LIKE ? OR first_name LIKE ? OR email LIKE ? OR institution LIKE ?)';
    $like    = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
if ($status !== '') {
    $where[]  = 'status = ?';
    $params[] = $status;
}
if ($category !== '') {
    $where[]  = 'category = ?';
    $params[] = $category;
}

$sql = 'SELECT * FROM participants'
     . (empty($where) ? '' : ' WHERE ' . implode(' AND ', $where))
     . ' ORDER BY registered_at DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$people = $stmt->fetchAll();

// ----- Message to show after an action -----
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pageTitle = 'Registrations';
require '../includes/admin_header.php';
?>

<h1>Registrations</h1>

<?php if (isset($_GET['saved'])): ?>
    <div class="success-box">The registration was saved.</div>
<?php endif; ?>

<?php if ($flash): ?>
    <div class="<?php echo $flash[0] === 'success' ? 'success-box' : 'error-box'; ?>">
        <?php echo htmlspecialchars($flash[1]); ?>
    </div>
<?php endif; ?>

<form action="registrations.php" method="get" class="filter-form">
    <input type="text" name="q" placeholder="Search name, email, institution"
           value="<?php echo htmlspecialchars($q); ?>">

    <select name="status">
        <option value="">All statuses</option>
        <?php foreach ($statuses as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $status === $s ? 'selected' : ''; ?>>
                <?php echo ucfirst($s); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?php echo $c; ?>" <?php echo $category === $c ? 'selected' : ''; ?>>
                <?php echo $c; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn-submit">Search</button>
    <a href="registrations.php">Reset</a>
</form>

<p><strong><?php echo count($people); ?></strong> registration(s) found.</p>

<div class="table-wrap">
<table class="admin-table">
    <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Institution</th>
        <th>Category</th><th>Status</th><th>Date</th><th>Certificate</th><th>Actions</th>
    </tr>

    <?php foreach ($people as $p): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['last_name'] . ' ' . $p['first_name']); ?></td>
            <td><?php echo htmlspecialchars($p['email']); ?></td>
            <td><?php echo htmlspecialchars((string) $p['phone']); ?></td>
            <td><?php echo htmlspecialchars((string) $p['institution']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td>
                <span class="badge badge-<?php echo htmlspecialchars($p['status']); ?>">
                    <?php echo htmlspecialchars($p['status']); ?>
                </span>
            </td>
            <td><?php echo htmlspecialchars(substr($p['registered_at'], 0, 10)); ?></td>
            <td>
                <?php if (!empty($p['certificate_path'])): ?>
                    <a href="certificate.php?id=<?php echo (int) $p['id']; ?>" target="_blank" rel="noopener">View</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td>
                <a href="registration_edit.php?id=<?php echo (int) $p['id']; ?>">Edit</a>

                <form action="<?php echo htmlspecialchars($backUrl); ?>" method="post" class="inline-form">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int) $p['id']; ?>">
                    <input type="hidden" name="action" value="status">
                    <select name="status">
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $p['status'] === $s ? 'selected' : ''; ?>>
                                <?php echo ucfirst($s); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="link-button">Update</button>
                </form>

                <form action="<?php echo htmlspecialchars($backUrl); ?>" method="post" class="inline-form"
                      onsubmit="return confirm('Delete this registration? This cannot be undone.');">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int) $p['id']; ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="link-button">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php require '../includes/admin_footer.php'; ?>