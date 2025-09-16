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
  <title>Edit Requests - School Chronicle</title>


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

    .requests-container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
    }

    .alert-box {
      padding: 15px;
      border-radius: 16px;
      margin-bottom: 25px;
      font-weight: 700;
      display: flex;
      align-items: center;
      box-shadow: var(--bubble-shadow);
      background: #fff;
    }

    .alert-success {
      background-color: rgba(255, 224, 138, 0.25);
      color: #8a7a3b;
      border: 2px solid #ffe08a;
    }

    .alert-error {
      background-color: rgba(255, 179, 217, 0.25);
      color: #9a526f;
      border: 2px solid #ffb3d9;
    }

    .alert-box i {
      margin-right: 10px;
      font-size: 1.2rem;
    }

    .request-card {
      background-color: var(--white);
      border-radius: 24px;
      overflow: hidden;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      margin-bottom: 25px;
      box-shadow: var(--bubble-shadow);
      border-left: 6px solid var(--secondary);
    }

    .request-card:hover {
      transform: translateY(-6px) scale(1.01);
      box-shadow: var(--bubble-shadow-strong);
    }

    .card-body {
      padding: 25px;
    }

    .request-title {
      color: var(--dark);
      font-weight: 800;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .request-title i {
      color: var(--secondary);
      margin-right: 10px;
      font-size: 1.5rem;
      text-shadow: 0 2px 0 rgba(255, 255, 255, 0.6);
    }

    .request-meta {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .request-author {
      color: var(--primary);
      font-weight: 700;
    }

    .request-date {
      color: #6c757d;
    }

    .request-message {
      background-color: #fff7fb;
      border-radius: 16px;
      padding: 15px;
      margin: 15px 0;
      border-left: 4px solid var(--primary);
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

    .status-accepted {
      background: linear-gradient(135deg, #FFE08A, #FFB3D9);
    }

    .status-rejected {
      background: linear-gradient(135deg, #FF9EC4, #FF6FA8);
      color: #fff;
    }

    .action-buttons {
      display: flex;
      gap: 10px;
      margin-top: 20px;
    }

    .btn-success {
      background: linear-gradient(135deg, #FFE08A, #C9B6FF);
      border: none;
      border-radius: 9999px;
      padding: 10px 22px;
      font-weight: 800;
      box-shadow: var(--bubble-shadow);
      color: #5A4A4A;
    }

    .btn-success:hover {
      transform: translateY(-2px) scale(1.02);
      box-shadow: var(--bubble-shadow-strong);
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

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
      font-size: 4rem;
      color: #ddd;
      margin-bottom: 20px;
    }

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
      .requests-container {
        padding: 15px;
      }

      .action-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="requests-container">
    <h1 class="page-header">Edit Requests</h1>
    <p class="text-center lead">Manage edit requests for your articles</p>


    <?php
    if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
      if ($_SESSION['status'] == "200") {
        echo '<div class="alert-box alert-success">';
        echo '<i class="fas fa-check-circle"></i> ' . $_SESSION['message'];
        echo '</div>';
      } else {
        echo '<div class="alert-box alert-error">';
        echo '<i class="fas fa-exclamation-circle"></i> ' . $_SESSION['message'];
        echo '</div>';
      }
      unset($_SESSION['message']);
      unset($_SESSION['status']);
    }
    ?>

    <?php $edit_requests = $articleObj->getEditRequestsForAuthor($_SESSION['user_id']); ?>
    <?php if (empty($edit_requests)) { ?>
      <div class="empty-state">
        <i class="fas fa-clipboard-list"></i>
        <h4>No edit requests found</h4>
        <p>When someone requests to edit your articles, they'll appear here.</p>
      </div>
    <?php } else { ?>
      <div class="row">
        <?php foreach ($edit_requests as $request) { ?>
          <div class="col-md-12">
            <div class="request-card">
              <div class="card-body">
                <h4 class="request-title">
                  <i class="fas fa-edit"></i>
                  Edit Request for: "<?php echo $request['article_title']; ?>"
                </h4>

                <div class="request-meta">
                  <span class="request-author"><i class="fas fa-user mr-1"></i><?php echo $request['requester_username']; ?></span>
                  <span class="request-date ml-3"><i class="far fa-clock mr-1"></i><?php echo $request['created_at']; ?></span>
                </div>

                <div class="request-message">
                  <strong><i class="fas fa-comment-dots mr-2"></i>Message:</strong>
                  <p class="mb-0 mt-2"><?php echo $request['request_message']; ?></p>
                </div>

                <div class="status-badge <?php echo 'status-' . $request['status']; ?>">
                  <i class="fas fa-<?php echo $request['status'] == 'pending' ? 'clock' : ($request['status'] == 'accepted' ? 'check-circle' : 'times-circle'); ?> mr-1"></i>
                  <?php echo ucfirst($request['status']); ?>
                </div>

                <?php if ($request['status'] == 'pending') { ?>
                  <div class="action-buttons">
                    <form action="core/handleForms.php" method="POST" class="d-inline">
                      <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                      <input type="hidden" name="article_id" value="<?php echo $request['article_id']; ?>">
                      <input type="hidden" name="requester_id" value="<?php echo $request['requester_id']; ?>">
                      <input type="hidden" name="article_title" value="<?php echo $request['article_title']; ?>">
                      <button type="submit" name="acceptEditRequestBtn" class="btn btn-success">
                        <i class="fas fa-check mr-1"></i> Accept
                      </button>
                    </form>
                    <form action="core/handleForms.php" method="POST" class="d-inline">
                      <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                      <input type="hidden" name="article_id" value="<?php echo $request['article_id']; ?>">
                      <input type="hidden" name="requester_id" value="<?php echo $request['requester_id']; ?>">
                      <input type="hidden" name="article_title" value="<?php echo $request['article_title']; ?>">
                      <button type="submit" name="rejectEditRequestBtn" class="btn btn-danger">
                        <i class="fas fa-times mr-1"></i> Reject
                      </button>
                    </form>
                  </div>
                <?php } ?>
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
</body>

</html>