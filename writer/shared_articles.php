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
  <title>Shared Articles - School Chronicle</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  
  <style>
    :root { --primary:#FF9EC4; --secondary:#C9B6FF; --accent:#FFE08A; --light:#FFF5FB; --white:#FFFFFF; --dark:#5A4A4A; --bubble-shadow:0 10px 20px rgba(255,158,196,.35); --bubble-shadow-strong:0 14px 28px rgba(255,158,196,.45); --glow:0 0 0 6px rgba(255,158,196,.2); }
    
    body { font-family:"Baloo 2", cursive; background: linear-gradient(180deg, #FFF8FC 0%, #FFEAF4 100%); color: var(--dark); }
    
    .navbar { box-shadow: var(--bubble-shadow); }
    
    .page-header { text-align:center; margin:30px 0; color:#ff6fa8; font-weight:800; position:relative; text-shadow:0 3px 0 rgba(255,255,255,.6); }
    
    .page-header::after { content:''; position:absolute; bottom:-10px; left:50%; transform:translateX(-50%); width:90px; height:6px; background:linear-gradient(90deg,var(--secondary),var(--accent)); border-radius:9999px; box-shadow: var(--bubble-shadow); }
    
    .shared-container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .shared-card { background-color: var(--white); border-radius:24px; overflow:hidden; transition: transform .2s ease, box-shadow .2s ease; margin-bottom:25px; box-shadow: var(--bubble-shadow); border-left:6px solid var(--accent); }
    
    .shared-card:hover { transform: translateY(-6px) scale(1.01); box-shadow: var(--bubble-shadow-strong); }
    
    .card-body {
      padding: 25px;
    }
    
    .article-title { color: var(--dark); font-weight:800; margin-bottom:15px; display:flex; align-items:center; }
    
    .article-title i { color: var(--accent); margin-right:10px; font-size:1.5rem; text-shadow:0 2px 0 rgba(255,255,255,.6); }
    
    .article-meta {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }
    
    .article-author { color:#ff78b5; font-weight:800; }
    
    .article-date {
      color: #6c757d;
    }
    
    .article-image { border-radius:18px; margin-bottom:15px; max-height:250px; object-fit:cover; width:100%; box-shadow: var(--bubble-shadow); }
    
    .shared-badge { background: linear-gradient(135deg,#FFE08A,#FFB3D9); color:#5A4A4A; padding:6px 12px; border-radius:9999px; font-size:.85rem; font-weight:800; display:inline-block; margin-bottom:15px; box-shadow: var(--bubble-shadow); }
    
    .edit-form { background-color:#fff7fb; border-radius:16px; padding:20px; margin-top:20px; border-left:4px solid var(--primary); box-shadow: var(--bubble-shadow); }
    
    .edit-header { color:#ff6fa8; font-weight:800; margin-bottom:15px; display:flex; align-items:center; }
    
    .edit-header i {
      margin-right: 10px;
    }
    
    .form-control { border-radius:16px; padding:15px; border:2px solid #ffd0e6; transition: all .2s ease; background:#fff; }
    
    .form-control:focus { border-color:#ff9ec4; box-shadow: var(--glow); }
    
    .btn-primary { background: linear-gradient(135deg,#FFB3D9,#FF8EC5); border:none; border-radius:9999px; padding:12px 25px; font-weight:800; box-shadow: var(--bubble-shadow); color:#5A4A4A; }
    
    .btn-primary:hover { transform: translateY(-2px) scale(1.03); box-shadow: var(--bubble-shadow-strong); }
    
    .custom-file-label { border-radius:16px; padding:15px; border:2px solid #ffd0e6; }
    
    .custom-file-input:focus ~ .custom-file-label { border-color:#ff9ec4; box-shadow: var(--glow); }
    
    .empty-state { text-align:center; padding:40px 20px; background-color:var(--white); border-radius:24px; box-shadow: var(--bubble-shadow); }
    
    .empty-state i { font-size:4rem; color:#ffb3d9; margin-bottom:20px; text-shadow:0 3px 0 rgba(255,255,255,.6); }
    
    .empty-state h4 {
      color: #888;
      font-weight: 600;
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
    
    @media (max-width: 768px) {
      .shared-container {
        padding: 15px;
      }
    }
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>
  
  <div class="shared-container">
    <h1 class="page-header">Shared Articles</h1>
    <p class="text-center lead">Articles shared with you for collaboration and editing</p>
    
    <?php $shared_articles = $articleObj->getSharedArticlesForUser($_SESSION['user_id']); ?>
    <?php if (empty($shared_articles)) { ?>
      <div class="empty-state">
        <i class="fas fa-share-alt"></i>
        <h4>No articles shared yet</h4>
        <p>When other writers share articles with you for collaboration, they'll appear here.</p>
      </div>
    <?php } else { ?>
      <div class="row">
        <?php foreach ($shared_articles as $article) { ?>
          <div class="col-md-12">
            <div class="shared-card">
              <div class="card-body">
                <span class="shared-badge">
                  <i class="fas fa-share-alt mr-1"></i>Shared for Collaboration
                </span>
                
                <h4 class="article-title">
                  <i class="fas fa-file-alt"></i>
                  <?php echo $article['title']; ?>
                </h4>
                
                <?php if ($article['image_path']) { ?>
                  <img src="../uploads/<?php echo $article['image_path']; ?>" class="article-image img-fluid" alt="Article Image">
                <?php } ?>
                
                <div class="article-meta">
                  <span class="article-author"><i class="fas fa-user-edit mr-1"></i>Author: <?php echo $article['author_username']; ?></span>
                  <span class="article-date ml-3"><i class="far fa-clock mr-1"></i>Shared on: <?php echo $article['shared_at']; ?></span>
                </div>
                
                <p class="card-text"><?php echo $article['content']; ?></p>
                
                <div class="edit-form">
                  <h4 class="edit-header"><i class="fas fa-edit"></i> Edit Article</h4>
                  <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                      <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>" placeholder="Article Title">
                    </div>
                    <div class="form-group">
                      <textarea name="description" class="form-control" rows="5" placeholder="Article Content"><?php echo $article['content']; ?></textarea>
                    </div>
                    <div class="form-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="article_image_<?php echo $article['article_id']; ?>" name="article_image">
                        <label class="custom-file-label" for="article_image_<?php echo $article['article_id']; ?>">Change article image</label>
                      </div>
                      <?php if ($article['image_path']) { ?>
                        <small class="form-text text-muted">Current image: <?php echo $article['image_path']; ?></small>
                      <?php } ?>
                    </div>
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <button type="submit" class="btn btn-primary float-right" name="editArticleBtn">
                      <i class="fas fa-save mr-2"></i> Save Changes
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
    // Add Bootstrap custom file input functionality
    $(document).ready(function() {
      $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
      });
    });
  </script>
</body>

</html>