<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>My Articles - School Chronicle</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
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
      color: var(--primary);
      font-weight: 700;
    }

    .dashboard-container {
      max-width: 1000px;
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

    .btn-danger {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
      border: none;
      border-radius: 12px;
      padding: 8px 20px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(244, 67, 54, 0.3);
    }

    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(244, 67, 54, 0.4);
    }

    .article-card {
      background-color: var(--white);
      border-radius: 24px;
      overflow: hidden;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      margin-bottom: 25px;
      box-shadow: var(--bubble-shadow);
      cursor: pointer;
    }

    .article-card:hover {
      transform: translateY(-6px) scale(1.01);
      box-shadow: var(--bubble-shadow-strong);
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

    .article-image {
      border-radius: 18px;
      margin-bottom: 15px;
      max-height: 250px;
      object-fit: cover;
      width: 100%;
      box-shadow: var(--bubble-shadow);
    }

    .status-badge {
      padding: 6px 12px;
      border-radius: 9999px;
      font-size: 0.8rem;
      font-weight: 800;
      display: inline-block;
      margin-bottom: 15px;
      box-shadow: var(--bubble-shadow);
      color: #5A4A4A;
    }

    .status-pending {
      background: linear-gradient(135deg, #C9B6FF, #FFB3D9);
    }

    .status-active {
      background: linear-gradient(135deg, #FFE08A, #FFB3D9);
    }

    .update-article-form {
      background-color: #fff7fb;
      border-radius: 16px;
      padding: 20px;
      margin-top: 20px;
      border-left: 4px solid var(--primary);
      box-shadow: var(--bubble-shadow);
    }

    .edit-header {
      color: #ff6fa8;
      font-weight: 800;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .edit-header i {
      margin-right: 10px;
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

    .mascot-corner {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 100;
    }

    .mascot-corner img {
      width: 120px;
      transition: transform 0.3s ease;
    }

    .mascot-corner img:hover {
      transform: scale(1.05);
    }

    .double-click-hint {
      text-align: center;
      color: #8a7a7a;
      font-style: italic;
      margin-bottom: 20px;
    }

    .double-click-hint i {
      color: var(--secondary);
      margin-right: 5px;
      animation: bounce 2.2s ease-in-out infinite;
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
    <h1 class="page-header">My Articles</h1>
    <p class="text-center lead">Hello there and welcome! <span class="welcome-user"><?php echo $_SESSION['username']; ?></span>. Manage your articles below.</p>

    <!-- Create Article Form -->
    <div class="create-article-card">

      <div class="form-group">
        <input type="text" class="form-control" name="title" placeholder="Article Title" required>
      </div>
      <div class="form-group">
        <textarea name="description" class="form-control" placeholder="Write your article content here..." rows="5" required></textarea>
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
      <button type="submit" class="btn btn-primary float-right" name="insertArticleBtn">
        <i class="fas fa-paper-plane mr-2"></i> Submit Article
      </button>
      <div class="clearfix"></div>
      </form>
    </div>

    <!-- Articles List -->
    <h3 class="card-title mt-5"><i class="fas fa-newspaper"></i> Your Articles</h3>
    <p class="double-click-hint"><i class="fas fa-info-circle"></i> Double click on any article to edit it</p>

    <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
    <?php if (empty($articles)) { ?>
      <div class="empty-state">
        <i class="fas fa-feather-alt"></i>
        <h4>No articles yet</h4>
        <p>Start writing your first article using the form above!</p>
      </div>
    <?php } else { ?>
      <div class="row">
        <?php foreach ($articles as $article) { ?>
          <div class="col-md-12">
            <div class="article-card" data-article-id="<?php echo $article['article_id']; ?>">
              <div class="card-body">
                <?php if ($article['is_active'] == 0) { ?>
                  <span class="status-badge status-pending"><i class="fas fa-clock mr-1"></i>PENDING APPROVAL</span>
                <?php } else { ?>
                  <span class="status-badge status-active"><i class="fas fa-check-circle mr-1"></i>PUBLISHED</span>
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

                <form class="deleteArticleForm">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                  <button type="submit" class="btn btn-danger float-right deleteArticleBtn">
                    <i class="fas fa-trash-alt mr-1"></i> Delete
                  </button>
                </form>

                <div class="update-article-form d-none">
                  <h4 class="edit-header"><i class="fas fa-edit"></i> Edit Article</h4>
                  <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                      <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                    </div>
                    <div class="form-group">
                      <textarea name="description" class="form-control" rows="5"><?php echo $article['content']; ?></textarea>
                    </div>
                    <div class="form-group">
                      <select class="form-control" name="category_id">
                        <option value="">Select Category (optional)</option>
                        <?php $categories = $categoryObj->getCategories(); foreach ($categories as $category) { ?>
                          <option value="<?php echo $category['category_id']; ?>" <?php echo ($article['category_id'] == $category['category_id']) ? 'selected' : '' ?>><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="edit_article_image_<?php echo $article['article_id']; ?>" name="article_image">
                        <label class="custom-file-label" for="edit_article_image_<?php echo $article['article_id']; ?>">Change article image</label>
                      </div>
                      <?php if ($article['image_path']) { ?>
                        <small class="form-text text-muted">Current image: <?php echo $article['image_path']; ?></small>
                      <?php } ?>
                    </div>
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <button type="submit" class="btn btn-primary float-right" name="editArticleBtn">
                      <i class="fas fa-save mr-1"></i> Save Changes
                    </button>
                    <div class="clearfix"></div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <!-- Mascot Corner -->
  <div class="mascot-corner">
    <img src="https://i.imgur.com/9sBk9cy.png" alt="Scribble the Owl" class="img-fluid">
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

  <script>
    $(document).ready(function() {
      // Add Bootstrap custom file input functionality
      $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
      });

      // Double click to edit article
      $('.article-card').on('dblclick', function(event) {
        var updateArticleForm = $(this).find('.update-article-form');
        updateArticleForm.toggleClass('d-none');

        // Scroll to the form if it's being shown
        if (!updateArticleForm.hasClass('d-none')) {
          $('html, body').animate({
            scrollTop: updateArticleForm.offset().top - 100
          }, 500);
        }
      });

      // Delete article functionality
      $('.deleteArticleForm').on('submit', function(event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        }
        if (confirm("Are you sure you want to delete this article? This action cannot be undone.")) {
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function(data) {
              if (data) {
                location.reload();
              } else {
                alert("Deletion failed. Please try again.");
              }
            }
          })
        }
      })
    });
  </script>
</body>

</html>