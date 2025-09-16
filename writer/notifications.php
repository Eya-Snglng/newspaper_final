<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Notifications - School Chronicle</title>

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
      --bubble-shadow: 0 10px 20px rgba(255, 158, 196, .35);
      --bubble-shadow-strong: 0 14px 28px rgba(255, 158, 196, .45);
      --glow: 0 0 0 6px rgba(255, 158, 196, .2);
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
      text-shadow: 0 3px 0 rgba(255, 255, 255, .6);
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

    .notifications-container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }

    .notification-card {
      background-color: var(--white);
      border-radius: 24px;
      overflow: hidden;
      transition: transform .2s ease, box-shadow .2s ease;
      margin-bottom: 20px;
      box-shadow: var(--bubble-shadow);
    }

    .notification-card.unread {
      border-left: 6px solid var(--accent);
      background-color: #fff7fb;
    }

    .notification-card.read {
      border-left: 6px solid #ddd;
      opacity: .95;
    }

    .notification-card:hover {
      transform: translateY(-6px) scale(1.01);
      box-shadow: var(--bubble-shadow-strong);
    }

    .card-body {
      padding: 20px;
    }

    .notification-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      flex-shrink: 0;
      box-shadow: var(--bubble-shadow);
    }

    .icon-deletion {
      background-color: rgba(244, 67, 54, 0.2);
      color: #f44336;
    }

    .icon-edit {
      background-color: rgba(33, 150, 243, 0.2);
      color: #2196f3;
    }

    .icon-accepted {
      background-color: rgba(76, 175, 80, 0.2);
      color: #4caf50;
    }

    .icon-rejected {
      background-color: rgba(244, 67, 54, 0.2);
      color: #f44336;
    }

    .icon-general {
      background-color: rgba(156, 39, 176, 0.2);
      color: #9c27b0;
    }

    .notification-title {
      font-weight: 800;
      margin-bottom: 5px;
      color: var(--dark);
    }

    .notification-message {
      color: #555;
      margin-bottom: 10px;
    }

    .notification-time {
      color: #888;
      font-size: 0.85rem;
    }

    .mark-as-read-btn {
      background: linear-gradient(135deg, #FFB3D9, #FF8EC5);
      color: #5A4A4A;
      border: none;
      border-radius: 9999px;
      padding: 10px 22px;
      font-weight: 800;
      box-shadow: var(--bubble-shadow);
    }

    .mark-as-read-btn:hover {
      transform: translateY(-2px) scale(1.02);
      box-shadow: var(--bubble-shadow-strong);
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
      color: #ddd;
      margin-bottom: 20px;
    }

    .empty-state h4 {
      color: #888;
      font-weight: 600;
    }

    .notification-badge {
      background-color: var(--secondary);
      color: white;
      border-radius: 50%;
      padding: 3px 8px;
      font-size: 0.8rem;
      margin-left: 5px;
    }

    .filter-buttons {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
      gap: 10px;
    }

    .filter-btn {
      background-color: var(--white);
      border: 2px solid #ffd0e6;
      border-radius: 9999px;
      padding: 10px 18px;
      font-weight: 800;
      color: #5A4A4A;
      transition: all .2s ease;
      box-shadow: var(--bubble-shadow);
    }

    .filter-btn.active,
    .filter-btn:hover {
      background: linear-gradient(135deg, #FFB3D9, #C9B6FF);
      color: #5A4A4A;
      border-color: transparent;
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
      .notifications-container {
        padding: 15px;
      }

      .filter-buttons {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="notifications-container">
    <h1 class="page-header">Your Notifications</h1>

    <!-- Filter Buttons -->
    <div class="filter-buttons">
      <button class="filter-btn active" data-filter="all">All Notifications</button>
      <button class="filter-btn" data-filter="unread">Unread</button>
      <button class="filter-btn" data-filter="read">Read</button>
    </div>

    <?php $notifications = $articleObj->getNotificationsByUserID($_SESSION['user_id']); ?>
    <?php if (empty($notifications)) { ?>
      <div class="empty-state">
        <i class="fas fa-bell-slash"></i>
        <h4>No notifications yet</h4>
        <p>When you have notifications, they'll appear here.</p>
      </div>
    <?php } else { ?>
      <div class="row">
        <?php foreach ($notifications as $notification) {
          $icon_class = "icon-general";
          if ($notification['type'] == 'deletion') {
            $icon_class = "icon-deletion";
          } elseif ($notification['type'] == 'edit_request') {
            $icon_class = "icon-edit";
          } elseif ($notification['type'] == 'edit_request_accepted') {
            $icon_class = "icon-accepted";
          } elseif ($notification['type'] == 'edit_request_rejected') {
            $icon_class = "icon-rejected";
          }
        ?>
          <div class="col-md-12">
            <div class="notification-card <?php echo ($notification['is_read'] == 0) ? 'unread' : 'read'; ?>" data-notification-id="<?php echo $notification['notification_id']; ?>" data-read-status="<?php echo $notification['is_read']; ?>">
              <div class="card-body">
                <div class="d-flex align-items-start">
                  <div class="notification-icon <?php echo $icon_class; ?>">
                    <?php
                    if ($notification['type'] == 'deletion') {
                      echo '<i class="fas fa-trash-alt"></i>';
                    } elseif ($notification['type'] == 'edit_request') {
                      echo '<i class="fas fa-edit"></i>';
                    } elseif ($notification['type'] == 'edit_request_accepted') {
                      echo '<i class="fas fa-check-circle"></i>';
                    } elseif ($notification['type'] == 'edit_request_rejected') {
                      echo '<i class="fas fa-times-circle"></i>';
                    } else {
                      echo '<i class="fas fa-bell"></i>';
                    }
                    ?>
                  </div>
                  <div class="flex-grow-1">
                    <h5 class="notification-title">
                      <?php
                      if ($notification['type'] == 'deletion') {
                        echo 'Article Deleted';
                      } elseif ($notification['type'] == 'edit_request') {
                        echo 'Edit Request';
                      } elseif ($notification['type'] == 'edit_request_accepted') {
                        echo 'Edit Request Accepted';
                      } elseif ($notification['type'] == 'edit_request_rejected') {
                        echo 'Edit Request Rejected';
                      } else {
                        echo 'Notification';
                      }
                      ?>
                      <?php if ($notification['is_read'] == 0) { ?>
                        <span class="notification-badge">New</span>
                      <?php } ?>
                    </h5>
                    <p class="notification-message"><?php echo $notification['message']; ?></p>
                    <small class="notification-time"><i class="far fa-clock mr-1"></i><?php echo $notification['created_at']; ?></small>
                  </div>
                  <?php if ($notification['is_read'] == 0) { ?>
                    <button class="btn mark-as-read-btn">Mark as Read</button>
                  <?php } ?>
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
      $('.mark-as-read-btn').on('click', function() {
        var notificationCard = $(this).closest('.notification-card');
        var notificationId = notificationCard.data('notification-id');
        var button = $(this);

        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: {
            notification_id: notificationId,
            markNotificationAsRead: 1
          },
          success: function(data) {
            if (data == "1") {
              notificationCard.removeClass('unread').addClass('read');
              notificationCard.attr('data-read-status', '1');
              button.remove();
              notificationCard.find('.notification-badge').remove();

              // Update notification count in navbar if exists
              var notificationCount = parseInt($('.notification-count').text()) || 0;
              if (notificationCount > 0) {
                $('.notification-count').text(notificationCount - 1);
                if (notificationCount - 1 === 0) {
                  $('.notification-count').hide();
                }
              }
            } else {
              alert("Failed to mark notification as read.");
            }
          }
        });
      });

      // Filter buttons functionality
      $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        var filter = $(this).data('filter');

        $('.notification-card').each(function() {
          var readStatus = $(this).data('read-status');

          if (filter === 'all') {
            $(this).show();
          } else if (filter === 'unread' && readStatus == 0) {
            $(this).show();
          } else if (filter === 'read' && readStatus == 1) {
            $(this).show();
          } else {
            $(this).hide();
          }
        });
      });
    });
  </script>
</body>

</html>