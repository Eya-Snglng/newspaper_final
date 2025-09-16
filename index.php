<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once 'writer/classloader.php'; // Using writer's classloader for consistency
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    :root {
      --primary: #FF9EC4;
      /* pastel pink */
      --secondary: #C9B6FF;
      /* light purple */
      --accent: #FFE08A;
      /* soft yellow */
      --light: #FFF5FB;
      /* very light pink */
      --white: #FFFFFF;
      --dark: #5A4A4A;
      /* soft dark */
      --bubble-shadow: 0 10px 20px rgba(255, 158, 196, 0.35);
      --bubble-shadow-strong: 0 14px 28px rgba(255, 158, 196, 0.45);
      --glow: 0 0 0 6px rgba(255, 158, 196, 0.2);
    }

    body {
      font-family: "Baloo 2", cursive;
      background: linear-gradient(180deg, #FFF8FC 0%, #FFEAF4 100%);
      color: var(--dark);
    }

    .navbar {
      background: linear-gradient(135deg, #FFB3D9 0%, #C9B6FF 100%);
      box-shadow: var(--bubble-shadow);
      border-bottom-left-radius: 24px;
      border-bottom-right-radius: 24px;
    }

    .navbar-brand {
      font-weight: 800;
      font-size: 1.8rem;
      display: flex;
      align-items: center;
      color: var(--white) !important;
      text-shadow: 0 2px 0 rgba(0, 0, 0, 0.08);
    }

    .navbar-brand i {
      margin-right: 10px;
      font-size: 1.5rem;
    }

    .nav-link {
      font-weight: 700;
      padding: 0.5rem 1rem !important;
      margin: 0 6px;
      border-radius: 9999px;
      transition: transform 0.2s ease, background-color 0.2s ease;
      color: var(--white) !important;
    }

    .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.25);
      transform: translateY(-2px) scale(1.03);
    }

    .badge-notification {
      background-color: var(--accent);
      color: var(--dark);
      border-radius: 9999px;
      padding: 0.25rem 0.6rem;
      font-size: 0.7rem;
      margin-left: 5px;
      box-shadow: var(--bubble-shadow);
    }

    .hero-section {
      background: radial-gradient(circle at 20% 20%, #FFE1F0 0%, #FFD3EB 30%, #FFCCE6 60%, #FFC2E0 100%);
      padding: 80px 0;
      text-align: center;
      color: var(--dark);
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: -40px;
      right: -40px;
      width: 240px;
      height: 240px;
      background: rgba(255, 224, 138, 0.5);
      filter: blur(30px);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
    }

    .hero-section::after {
      content: '';
      position: absolute;
      bottom: -40px;
      left: -40px;
      width: 200px;
      height: 200px;
      background: rgba(201, 182, 255, 0.45);
      filter: blur(24px);
      border-radius: 50%;
      animation: float 7s ease-in-out infinite reverse;
    }

    .hero-content {
      position: relative;
      z-index: 1;
    }

    .display-4 {
      font-weight: 800;
      margin-bottom: 20px;
      color: #ff6fa8;
      text-shadow: 0 3px 0 rgba(255, 255, 255, 0.6);
    }

    .section-title {
      position: relative;
      display: inline-block;
      margin-bottom: 30px;
      font-weight: 800;
      color: var(--primary);
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 70px;
      height: 6px;
      background: linear-gradient(90deg, var(--secondary), var(--accent));
      border-radius: 9999px;
      box-shadow: var(--bubble-shadow);
    }

    .card {
      border: none;
      border-radius: 24px;
      overflow: hidden;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      margin-bottom: 25px;
      box-shadow: var(--bubble-shadow);
      background-color: var(--white);
    }

    .card:hover {
      transform: translateY(-6px) scale(1.01);
      box-shadow: var(--bubble-shadow-strong);
    }

    .card-header {
      background: linear-gradient(90deg, #FFB3D9, #FFE08A);
      color: #5A4A4A;
      font-weight: 800;
      border: none;
      padding: 15px 20px;
    }

    .card-body {
      padding: 25px;
    }

    .role-card {
      text-align: center;
      padding: 20px;
      height: 100%;
    }

    .role-icon {
      font-size: 3rem;
      color: #ff78b5;
      margin-bottom: 15px;
      text-shadow: 0 3px 0 rgba(255, 255, 255, 0.6);
      animation: bounce 2.2s ease-in-out infinite;
    }

    .article-card {
      border-left: 6px solid var(--primary);
    }

    .admin-article {
      border-left: 6px solid var(--secondary);
    }

    .mascot {
      position: fixed;
      bottom: 20px;
      right: 20px;
      width: 120px;
      z-index: 100;
      filter: drop-shadow(0 10px 14px rgba(255, 158, 196, 0.35));
      animation: float 6s ease-in-out infinite;
    }

    .btn-primary {
      background: linear-gradient(135deg, #FFB3D9, #FF8EC5);
      border: none;
      border-radius: 9999px;
      padding: 12px 28px;
      font-weight: 800;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      box-shadow: var(--bubble-shadow);
      color: #5A4A4A;
    }

    .btn-primary:hover {
      transform: translateY(-2px) scale(1.03);
      box-shadow: var(--bubble-shadow-strong);
    }

    .welcome-banner {
      background: linear-gradient(135deg, #FFB3D9 0%, #FFE08A 100%);
      color: #5A4A4A;
      padding: 18px 25px;
      border-radius: 18px;
      margin: 30px 0;
      text-align: center;
      box-shadow: var(--bubble-shadow);
    }

    .featured-articles {
      background-color: var(--white);
      padding: 40px 0;
      border-radius: 24px;
      margin: 30px 0;
      box-shadow: var(--bubble-shadow);
    }

    .article-meta {
      color: #8a7a7a;
      font-size: 0.95rem;
      margin-bottom: 10px;
    }

    .article-author {
      color: #ff78b5;
      font-weight: 800;
    }

    .article-date {
      color: #a08f8f;
    }

    .admin-badge {
      background: linear-gradient(135deg, #C9B6FF, #FFB3D9);
      color: #5A4A4A;
      padding: 6px 12px;
      border-radius: 9999px;
      font-size: 0.85rem;
      font-weight: 800;
      display: inline-block;
      margin-bottom: 10px;
      box-shadow: var(--bubble-shadow);
    }

    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-6px);
      }
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark p-3">
    <a class="navbar-brand" href="#">
      <i class="fas fa-newspaper"></i>School Chronicle
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <?php if ($userObj->isLoggedIn()) { ?>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ($userObj->isAdmin()) ? 'admin/index.php' : 'writer/index.php'; ?>">
              <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ($userObj->isAdmin()) ? 'admin/notifications.php' : 'writer/notifications.php'; ?>">
              <i class="fas fa-bell mr-1"></i>Notifications
              <?php
              $unread_notifications = $articleObj->getNotificationsByUserID($_SESSION['user_id']);
              $unread_count = 0;
              foreach ($unread_notifications as $notification) {
                if ($notification['is_read'] == 0) {
                  $unread_count++;
                }
              }
              if ($unread_count > 0) {
                echo '<span class="badge badge-notification">' . $unread_count . '</span>';
              }
              ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo ($userObj->isAdmin()) ? 'admin/core/handleForms.php?logoutUserBtn=1' : 'writer/core/handleForms.php?logoutUserBtn=1'; ?>">
              <i class="fas fa-sign-out-alt mr-1"></i>Logout
            </a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link" href="writer/login.php">
              <i class="fas fa-pencil-alt mr-1"></i>Writer Login
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin/login.php">
              <i class="fas fa-user-shield mr-1"></i>Admin Login
            </a>
          </li>
        <?php } ?>
      </ul>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1 class="display-4 text-white">Welcome to School Chronicle!</h1>
        <p class="lead">Your platform for sharing stories, ideas, and school news</p>
        <?php if (!$userObj->isLoggedIn()) { ?>
          <div class="mt-4">
            <a href="writer/login.php" class="btn btn-light btn-lg mr-2"><i class="fas fa-pencil-alt mr-2"></i>Writer Login</a>
            <a href="admin/login.php" class="btn btn-outline-light btn-lg"><i class="fas fa-user-shield mr-2"></i>Admin Login</a>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <div class="container py-5">
    <!-- Welcome Message -->
    <div class="welcome-banner">
      <h2><i class="fas fa-graduation-cap mr-2"></i>Hello there and welcome to our school newspaper!</h2>
      <p class="mb-0">Share your stories, read the latest news, and be part of our writing community</p>
    </div>

    <!-- Roles Section -->
    <h2 class="section-title text-center my-5">Get Involved</h2>
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header text-center">
            <h3 class="mb-0"><i class="fas fa-pencil-alt mr-2"></i>Writer</h3>
          </div>
          <div class="card-body role-card">
            <div class="role-icon">
              <i class="fas fa-feather-alt"></i>
            </div>
            <img src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" class="img-fluid rounded mb-3" alt="Student writing">
            <p>As a writer for our school newspaper, you'll have the opportunity to express your creativity, report on school events, and share stories that matter to our community. Whether you're interested in sports, arts, or news, your voice is important!</p>
            <?php if (!$userObj->isLoggedIn()) { ?>
              <a href="writer/login.php" class="btn btn-primary mt-2">Become a Writer</a>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header text-center">
            <h3 class="mb-0"><i class="fas fa-user-shield mr-2"></i>Admin</h3>
          </div>
          <div class="card-body role-card">
            <div class="role-icon">
              <i class="fas fa-tasks"></i>
            </div>
            <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="img-fluid rounded mb-3" alt="Admin managing content">
            <p>Our administrators play a crucial role in maintaining the quality and vision of our school newspaper. They guide our editorial process, manage published content, and ensure that our publication reflects the values and standards of our school community.</p>
            <?php if (!$userObj->isLoggedIn()) { ?>
              <a href="admin/login.php" class="btn btn-primary mt-2">Admin Portal</a>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Featured Articles -->
    <div class="featured-articles">
      <div class="container">
        <h2 class="section-title text-center mb-5">Latest Articles</h2>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <?php $articles = $articleObj->getActiveArticles(); ?>
            <?php if (!empty($articles)): ?>
              <?php foreach ($articles as $article) { ?>
                <div class="card article-card <?php echo ($article['is_admin'] == 1) ? 'admin-article' : ''; ?>">
                  <div class="card-body">
                    <?php if ($article['is_admin'] == 1) { ?>
                      <div class="admin-badge">
                        <i class="fas fa-star mr-1"></i>Message From Admin
                      </div>
                    <?php } ?>
                    <h3 class="card-title"><?php echo $article['title']; ?></h3>
                    <div class="article-meta">
                      <span class="article-author"><i class="fas fa-user mr-1"></i><?php echo $article['username']; ?></span>
                      <span class="article-date ml-3"><i class="far fa-clock mr-1"></i><?php echo $article['created_at']; ?></span>
                    </div>
                    <?php if ($article['image_path']) { ?>
                      <img src="uploads/<?php echo $article['image_path']; ?>" class="img-fluid rounded mb-3" alt="Article Image">
                    <?php } ?>
                    <p class="card-text"><?php echo $article['content']; ?> </p>
                    <div class="d-flex justify-content-end">
                      <button class="btn btn-sm btn-outline-primary mr-2"><i class="far fa-thumbs-up mr-1"></i>Like</button>
                      <button class="btn btn-sm btn-outline-secondary"><i class="far fa-comment mr-1"></i>Comment</button>
                    </div>
                  </div>
                </div>
              <?php } ?>
            <?php else: ?>
              <div class="text-center py-4">
                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                <h4>No articles yet</h4>
                <p>Be the first to share a story!</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mascot -->
  <div class="mascot">
    <img src="https://i.imgur.com/9sBk9cy.png" alt="Scribble the Owl Mascot" class="img-fluid">
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5><i class="fas fa-newspaper mr-2"></i>School Chronicle</h5>
          <p>Your school's premier news platform</p>
        </div>
        <div class="col-md-6 text-right">
          <p>Made with <i class="fas fa-heart text-danger"></i> for students</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>