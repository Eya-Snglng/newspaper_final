<nav class="navbar navbar-expand-lg p-0 bubble-admin-nav">
  <a class="navbar-brand d-flex align-items-center bubble-brand" href="index.php">
    <span class="brand-icon"><i class="fas fa-crown"></i></span>
    <span class="brand-text">Admin Hub</span>
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"><i class="fas fa-bars"></i></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto bubble-menu">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center bubble-link" href="manage_categories.php">
          <span class="icon-chip"><i class="fas fa-tags"></i></span>
          <span>Categories</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center bubble-link" href="articles_from_students.php">
          <span class="icon-chip"><i class="fas fa-hourglass-half"></i></span>
          <span>Pending</span>
          <?php
          $pending_articles = array_filter($articleObj->getArticles(), function ($article) {
            return $article['is_active'] == 0;
          });
          $pending_count = count($pending_articles);
          if ($pending_count > 0) {
            echo '<span class="count-dot">' . $pending_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center bubble-link" href="articles_submitted.php">
          <span class="icon-chip"><i class="fas fa-newspaper"></i></span>
          <span>Published</span>
          <?php
          $published_articles = array_filter($articleObj->getArticles(), function ($article) {
            return $article['is_active'] == 1;
          });
          $published_count = count($published_articles);
          if ($published_count > 0) {
            echo '<span class="count-dot">' . $published_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center bubble-link" href="edit_requests.php">
          <span class="icon-chip"><i class="fas fa-pencil-alt"></i></span>
          <span>Requests</span>
          <?php
          $edit_requests = $articleObj->getEditRequestsForAuthor($_SESSION['user_id']);
          $pending_requests = array_filter($edit_requests, function ($request) {
            return $request['status'] == 'pending';
          });
          $requests_count = count($pending_requests);
          if ($requests_count > 0) {
            echo '<span class="count-dot">' . $requests_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center bubble-link" href="notifications.php">
          <span class="icon-chip"><i class="fas fa-bell"></i></span>
          <span>Alerts</span>
          <?php
          $unread_notifications = $articleObj->getNotificationsByUserID($_SESSION['user_id']);
          $unread_count = 0;
          foreach ($unread_notifications as $notification) {
            if ($notification['is_read'] == 0) {
              $unread_count++;
            }
          }
          if ($unread_count > 0) {
            echo '<span class="count-dot">' . $unread_count . '</span>';
          }
          ?>
        </a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center bubble-link user-pill" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <span class="avatar-bubble"><i class="fas fa-user"></i></span>
          <span class="ml-2"><?php echo $_SESSION['username']; ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="core/handleForms.php?logoutUserBtn=1">
            <i class="fas fa-sign-out-alt mr-2"></i>Logout
          </a>
        </div>
      </li>
    </ul>
  </div>
</nav>

<style>
  .bubble-admin-nav {
    background: #fff;
    border-radius: 24px;
    margin: 12px 16px;
    padding: 8px 14px;
    box-shadow: 0 12px 24px rgba(255, 158, 196, 0.35);
    border: 2px solid #ffe0f0;
    font-family: 'Baloo 2', 'Nunito', cursive;
  }

  .bubble-brand {
    padding: 8px 12px;
  }

  .brand-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #FFB3D9, #C9B6FF);
    color: #5A4A4A;
    box-shadow: 0 6px 14px rgba(201, 182, 255, 0.35);
    margin-right: 10px;
  }

  .brand-text {
    font-weight: 800;
    color: #ff6fa8;
    text-shadow: 0 2px 0 rgba(255, 255, 255, 0.6);
  }

  .bubble-menu .nav-item {
    margin-left: 6px;
  }

  .bubble-link {
    position: relative;
    border-radius: 9999px;
    padding: 10px 14px !important;
    font-weight: 800;
    color: #5A4A4A !important;
    background: #fff7fb;
    border: 2px solid #ffd0e6;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
  }

  .bubble-link:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 10px 18px rgba(255, 158, 196, 0.35);
    background: #fff;
  }

  .icon-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    margin-right: 8px;
    background: linear-gradient(135deg, #FFB3D9, #FFE08A);
    color: #5A4A4A;
  }

  .count-dot {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 9999px;
    background: #FF9EC4;
    color: #fff;
    font-size: 12px;
    margin-left: 8px;
    box-shadow: 0 6px 12px rgba(255, 158, 196, 0.45);
  }

  .user-pill {
    background: #FFEAF4;
  }

  .avatar-bubble {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #C9B6FF;
    color: #5A4A4A;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .dropdown-menu {
    border: none;
    border-radius: 18px;
    box-shadow: 0 12px 24px rgba(201, 182, 255, 0.35);
    overflow: hidden;
  }

  .dropdown-item {
    font-weight: 700;
    color: #5A4A4A;
  }

  .dropdown-item:hover {
    background: #FFB3D9;
    color: #5A4A4A;
  }

  .navbar-toggler {
    border: none;
    color: #ff6fa8;
  }

  .navbar-toggler:focus {
    outline: none;
  }
</style>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">