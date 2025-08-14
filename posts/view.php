<?php
require_once '../includes/functions.php';

$post_id = (int)($_GET['id'] ?? 0);

if ($post_id <= 0) {
    setFlashMessage('error', 'Invalid post ID.');
    header('Location: ../index.php');
    exit();
}

$db = new Database();
$post = $db->fetch("
    SELECT p.*, u.username 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = ?
", [$post_id]);

if (!$post) {
    setFlashMessage('error', 'Post not found.');
    header('Location: ../index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - <?php echo SITE_NAME; ?></title>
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
                <?php if (isLoggedIn()): ?>
                    <a class="nav-link" href="create.php">New Post</a>
                    <a class="nav-link" href="../auth/logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="../auth/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php displayFlashMessage(); ?>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <article class="card">
                    <div class="card-body">
                        <header class="mb-4">
                            <h1 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                            <div class="text-muted">
                                <small>
                                    By <?php echo htmlspecialchars($post['username']); ?> • 
                                    <?php echo formatDate($post['created_at']); ?>
                                    <?php if ($post['updated_at'] != $post['created_at']): ?>
                                        • Updated <?php echo formatDate($post['updated_at']); ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </header>
                        
                        <div class="card-text">
                            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                        </div>
                        
                        <?php if (isLoggedIn() && getCurrentUserId() == $post['user_id']): ?>
                            <footer class="mt-4 pt-3 border-top">
                                <div class="btn-group">
                                    <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-primary">Edit Post</a>
                                    <a href="delete.php?id=<?php echo $post['id']; ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this post?')">Delete Post</a>
                                </div>
                            </footer>
                        <?php endif; ?>
                    </div>
                </article>
                
                <div class="mt-3">
                    <a href="../index.php" class="btn btn-secondary">← Back to All Posts</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
