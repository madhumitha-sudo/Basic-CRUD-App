<?php
require_once '../includes/functions.php';

// Require login to edit posts
requireLogin();

$post_id = (int)($_GET['id'] ?? 0);
$errors = [];

if ($post_id <= 0) {
    setFlashMessage('error', 'Invalid post ID.');
    header('Location: ../index.php');
    exit();
}

$db = new Database();
$post = $db->fetch("SELECT * FROM posts WHERE id = ? AND user_id = ?", [$post_id, getCurrentUserId()]);

if (!$post) {
    setFlashMessage('error', 'Post not found or you do not have permission to edit it.');
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $content = sanitizeInput($_POST['content'] ?? '');
    
    // Validate input
    $titleError = validatePostTitle($title);
    if ($titleError) {
        $errors[] = $titleError;
    }
    
    $contentError = validatePostContent($content);
    if ($contentError) {
        $errors[] = $contentError;
    }
    
    // Update post if no errors
    if (empty($errors)) {
        try {
            $db->query(
                "UPDATE posts SET title = ?, content = ? WHERE id = ? AND user_id = ?",
                [$title, $content, $post_id, getCurrentUserId()]
            );
            
            setFlashMessage('success', 'Post updated successfully!');
            header('Location: view.php?id=' . $post_id);
            exit();
        } catch (Exception $e) {
            $errors[] = "Failed to update post. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><?php echo SITE_NAME; ?></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../index.php">Back to Posts</a>
                <a class="nav-link" href="../auth/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Post</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($title ?? $post['title']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="10" required><?php echo htmlspecialchars($content ?? $post['content']); ?></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="view.php?id=<?php echo $post_id; ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Post</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
