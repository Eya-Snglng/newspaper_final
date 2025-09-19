<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}
?>
<!doctype html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin Dashboard - School Chronicle</title>


  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    :root {
      --primary: #FF9EC4;
      --secondary: #C9B6FF;
      --accent: #FFE08A;
      --light: #FFF5FB;
      --white: #FFFFFF;
      --dark: #5A4A4A;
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

    .page-header {
      text-align: center;
      margin: 30px 0;
      color: #ff6fa8;
      font-weight: 800;
      position: relative;
      text-shadow: 0 3px 0 rgba(255, 255, 255, 0.6);
    }

    .page-header::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 90px;
      height: 6px;
      background: linear-gradient(90deg, var(--secondary), var(--accent));
      border-radius: 9999px;
      box-shadow: var(--bubble-shadow);
    }

    .welcome-user {
      color: #ff78b5;
      font-weight: 800;
    }

    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    .create-article-card {
      background-color: var(--white);
      border-radius: 24px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: var(--bubble-shadow);
      border-left: 6px solid var(--primary);
    }

    .card-title {
      color: #ff6fa8;
      font-weight: 800;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      text-shadow: 0 2px 0 rgba(255, 255, 255, 0.6);
    }

    .card-title i {
      margin-right: 10px;
      font-size: 1.5rem;
    }

    .form-control {
      border-radius: 16px;
      padding: 15px;
      border: 2px solid #ffd0e6;
      transition: all 0.2s ease;
      background-color: #fff;
    }

    .form-control:focus {
      border-color: #ff9ec4;
      box-shadow: var(--glow);
    }

    .btn-primary {
      background: linear-gradient(135deg, #FFB3D9, #FF8EC5);
      border: none;
      border-radius: 9999px;
      padding: 12px 25px;
      font-weight: 800;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      box-shadow: var(--bubble-shadow);
      color: #5A4A4A;
    }

    .btn-primary:hover {
      transform: translateY(-2px) scale(1.03);
      box-shadow: var(--bubble-shadow-strong);
    }

    .article-card {
      background-color: var(--white);
      border-radius: 24px;
      overflow: hidden;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      margin-bottom: 25px;
      box-shadow: var(--bubble-shadow);
    }

    .article-card:hover {
      transform: translateY(-6px) scale(1.01);
      box-shadow: var(--bubble-shadow-strong);
    }

    .article-card.admin-article {
      border-left: 5px solid var(--secondary);
    }

    .article-card.writer-article {
      border-left: 5px solid var(--primary);
    }

    .card-body {
      padding: 25px;
    }

    .article-title {
      color: var(--dark);
      font-weight: 800;
      margin-bottom: 15px;
    }

    .article-meta {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .article-author {
      color: var(--primary);
      font-weight: 700;
    }

    .article-date {
      color: #6c757d;
    }

    .admin-badge {
      background: linear-gradient(135deg, #C9B6FF, #FFB3D9);
      color: #5A4A4A;
      padding: 6px 12px;
      border-radius: 9999px;
      font-size: 0.85rem;
      font-weight: 800;
      display: inline-block;
      margin-bottom: 15px;
      box-shadow: var(--bubble-shadow);
    }

    .writer-badge {
      background: linear-gradient(135deg, #FFB3D9, #FF8EC5);
      color: #5A4A4A;
      padding: 5px 12px;
      border-radius: 9999px;
      font-size: 0.8rem;
      font-weight: 800;
      display: inline-block;
      margin-bottom: 15px;
      box-shadow: var(--bubble-shadow);
    }

    .article-image {
      border-radius: 18px;
      margin-bottom: 15px;
      box-shadow: var(--bubble-shadow);
    }

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      background-color: var(--white);
      border-radius: 24px;
      box-shadow: var(--bubble-shadow);
    }

    .empty-state i {
      font-size: 4rem;
      color: #ffb3d9;
      margin-bottom: 20px;
      text-shadow: 0 3px 0 rgba(255, 255, 255, 0.6);
      animation: bounce 2.5s ease-in-out infinite;
    }

    .empty-state h4 {
      color: #7b6b6b;
      font-weight: 800;
    }

    .custom-file-label {
      border-radius: 16px;
      padding: 15px;
      border: 2px solid #ffd0e6;
    }

    .custom-file-input:focus~.custom-file-label {
      border-color: #ff9ec4;
      box-shadow: var(--glow);
    }

    @media (max-width: 768px) {
      .dashboard-container {
        padding: 15px;
      }

      .create-article-card {
        padding: 20px;
      }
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
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="dashboard-container">
    <h1 class="page-header">Admin Dashboard</h1>
    <p class="text-center lead">Hello there and welcome to the admin side! <span class="welcome-user"><?php echo $_SESSION['username']; ?></span>. Manage all articles below.</p>


    <div class="create-article-card">

      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <input type="text" class="form-control" name="title" placeholder="Article Title" required>
        </div>
        <div class="form-group">
          <textarea name="description" class="form-control" placeholder="Article Content" rows="5" required></textarea>
        </div>
        <div class="form-group">
          <select class="form-control" name="category_id">
            <option value="">Select Category (optional)</option>
            <?php $categories = $categoryObj->getCategories(); foreach ($categories as $category) { ?>
              <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group">
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="article_image" name="article_image">
            <label class="custom-file-label" for="article_image">Choose article image</label>
          </div>
        </div>
        <button type="submit" class="btn btn-primary float-right" name="insertAdminArticleBtn">
          <i class="fas fa-paper-plane mr-2"></i> Publish Article
        </button>
        <div class="clearfix"></div>
      </form>
    </div>


    <h3 class="card-title mt-5"><i class="fas fa-newspaper"></i> All Articles</h3>

    <?php $articles = $articleObj->getActiveArticles(); ?>
    <?php if (empty($articles)) { ?>
      <div class="empty-state">
        <i class="fas fa-newspaper"></i>
        <h4>No articles yet</h4>
        <p>When articles are published, they'll appear here.</p>
      </div>
    <?php } else { ?>
      <div class="row">
        <?php foreach ($articles as $article) { ?>
          <div class="col-md-6">
            <div class="article-card <?php echo ($article['is_admin'] == 1) ? 'admin-article' : 'writer-article'; ?>">
              <div class="card-body">
                <?php if ($article['is_admin'] == 1) { ?>
                  <span class="admin-badge"><i class="fas fa-star mr-1"></i>Admin Message</span>
                <?php } else { ?>
                  <span class="writer-badge"><i class="fas fa-pencil-alt mr-1"></i>Writer Article</span>
                <?php } ?>

                <h4 class="article-title"><?php echo $article['title']; ?></h4>

                <?php if ($article['image_path']) { ?>
                  <img src="../uploads/<?php echo $article['image_path']; ?>" class="article-image img-fluid" alt="Article Image">
                <?php } ?>

                <div class="article-meta">
                  <span class="article-author"><i class="fas fa-user mr-1"></i><?php echo $article['username']; ?></span>
                  <span class="article-date ml-3"><i class="far fa-clock mr-1"></i><?php echo $article['created_at']; ?></span>
                  <?php if (!empty($article['category_name'])) { ?>
                    <span class="badge badge-pill badge-info ml-3">Category: <?php echo htmlspecialchars($article['category_name']); ?></span>
                  <?php } ?>
                </div>

                <p class="card-text"><?php echo $article['content']; ?></p>

                <?php if ($article['is_admin'] != 1) { ?>
                  <div class="d-flex justify-content-end mt-3">
                    <button class="btn btn-sm btn-outline-primary mr-2"><i class="fas fa-edit mr-1"></i>Edit</button>
                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt mr-1"></i>Delete</button>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

  <script>
    $(document).ready(function() {
      $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
      });
    });
  </script>
</body>

</html>