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
  <title>Article Management - School Chronicle</title>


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
      box-shadow: var(--bubble-shadow);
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

    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    .filter-tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
      gap: 10px;
    }

    .filter-tab {
      background-color: var(--white);
      border: 2px solid #ffd0e6;
      border-radius: 9999px;
      padding: 10px 25px;
      font-weight: 800;
      color: #5A4A4A;
      transition: all 0.2s ease;
      cursor: pointer;
      box-shadow: var(--bubble-shadow);
    }

    .filter-tab.active,
    .filter-tab:hover {
      background: linear-gradient(135deg, #FFB3D9, #C9B6FF);
      color: #5A4A4A;
      border-color: transparent;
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

    .article-card.pending {
      border-left: 6px solid var(--secondary);
    }

    .article-card.active {
      border-left: 6px solid var(--accent);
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
      color: #ff78b5;
      font-weight: 800;
    }

    .article-date {
      color: #6c757d;
    }

    .article-image {
      border-radius: 18px;
      margin-bottom: 15px;
      max-height: 200px;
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

    .action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }

    .btn-danger {
      background: linear-gradient(135deg, #FFB3D9, #FF8EC5);
      border: none;
      border-radius: 9999px;
      padding: 10px 22px;
      font-weight: 800;
      box-shadow: var(--bubble-shadow);
      color: #5A4A4A;
    }

    .btn-danger:hover {
      transform: translateY(-2px) scale(1.02);
      box-shadow: var(--bubble-shadow-strong);
    }

    .status-select {
      border-radius: 16px;
      padding: 8px 15px;
      border: 2px solid #ffd0e6;
      transition: all 0.2s ease;
      font-weight: 800;
      background: #fff;
    }

    .status-select:focus {
      border-color: #ff9ec4;
      box-shadow: var(--glow);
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
    }

    .empty-state h4 {
      color: #888;
      font-weight: 600;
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
      color: #6c757d;
      font-style: italic;
      margin-bottom: 20px;
    }

    .double-click-hint i {
      color: var(--secondary);
      margin-right: 5px;
    }

    @media (max-width: 768px) {
      .dashboard-container {
        padding: 15px;
      }

      .filter-tabs {
        flex-direction: column;
        align-items: center;
      }

      .action-buttons {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
  <script>
    $(document).ready(function() {

      $('.mascot-corner').append('<img src="https://i.imgur.com/4AiXzf8.png" alt="Cute Cartoon Character" class="img-fluid">');
    });
  </script>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="dashboard-container">
    <h1 class="page-header">Article Management</h1>
    <p class="text-center lead">Manage all articles from writers and admins. Approve, edit, or delete content.</p>


    <div class="filter-tabs">
      <div class="filter-tab active" data-filter="all">All Articles</div>
      <div class="filter-tab" data-filter="pending">Pending Approval</div>
      <div class="filter-tab" data-filter="active">Published</div>
    </div>


    <?php $articles = $articleObj->getArticles(); ?>
    <?php if (empty($articles)) { ?>
      <div class="empty-state">
        <i class="fas fa-newspaper"></i>
        <h4>No articles yet</h4>
        <p>When writers submit articles, they'll appear here for review.</p>
      </div>
    <?php } else { ?>
      <p class="double-click-hint"><i class="fas fa-info-circle"></i> Double click on any article to edit it</p>

      <div class="row">
        <?php foreach ($articles as $article) { ?>
          <div class="col-md-6 article-item" data-status="<?php echo $article['is_active'] == 1 ? 'active' : 'pending'; ?>">
            <div class="article-card <?php echo $article['is_active'] == 1 ? 'active' : 'pending'; ?>" data-article-id="<?php echo $article['article_id']; ?>">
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

                <div class="action-buttons">
                  <form class="updateArticleStatus">
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <select name="is_active" class="status-select" article_id="<?php echo $article['article_id']; ?>">
                      <option value="0" <?php echo ($article['is_active'] == 0) ? 'selected' : ''; ?>>Pending</option>
                      <option value="1" <?php echo ($article['is_active'] == 1) ? 'selected' : ''; ?>>Publish</option>
                    </select>
                  </form>

                  <form class="deleteArticleForm">
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <button type="submit" class="btn btn-danger deleteArticleBtn">
                      <i class="fas fa-trash-alt mr-1"></i> Delete
                    </button>
                  </form>
                </div>

                <div class="update-article-form d-none">
                  <h4 class="edit-header"><i class="fas fa-edit"></i> Edit Article</h4>
                  <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <input type="file" name="image">
                    <button type="submit" name="uploadImageBtn">Upload</button>
                  </form>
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


  <div class="mascot-corner">
    <img src="https://i.imgur.com/9sBk9cy.png" alt="Scribble the Owl" class="img-fluid">
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

  <script>
    $(document).ready(function() {

      $('.article-card').on('dblclick', function(event) {
        var updateArticleForm = $(this).find('.update-article-form');
        updateArticleForm.toggleClass('d-none');


        if (!updateArticleForm.hasClass('d-none')) {
          $('html, body').animate({
            scrollTop: updateArticleForm.offset().top - 100
          }, 500);
        }
      });


      $('.deleteArticleForm').on('submit', function(event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('input[name="article_id"]').val(),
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


      $('.status-select').on('change', function(event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).attr('article_id'),
          status: $(this).val(),
          updateArticleVisibility: 1
        }

        if (formData.article_id != "" && formData.status != "") {
          $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function(data) {
              if (data) {
                location.reload();
              } else {
                alert("Status update failed. Please try again.");
              }
            }
          })
        }
      })


      $('.filter-tab').on('click', function() {
        $('.filter-tab').removeClass('active');
        $(this).addClass('active');

        var filter = $(this).data('filter');

        if (filter === 'all') {
          $('.article-item').show();
        } else {
          $('.article-item').hide();
          $('.article-item[data-status="' + filter + '"]').show();
        }
      });
    });
  </script>
</body>

</html>