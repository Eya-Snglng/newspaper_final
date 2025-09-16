<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Writer Registration - School Chronicle</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  
  <style>
    :root { --primary:#FF9EC4; --secondary:#C9B6FF; --accent:#FFE08A; --light:#FFF5FB; --white:#FFFFFF; --dark:#5A4A4A; --bubble-shadow:0 10px 20px rgba(255,158,196,.35); --bubble-shadow-strong:0 14px 28px rgba(255,158,196,.45); --glow:0 0 0 6px rgba(255,158,196,.2); }
    
    body { font-family:"Baloo 2", cursive; background: linear-gradient(180deg, #FFF8FC 0%, #FFEAF4 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
    
    .register-container { background-color: var(--white); border-radius: 24px; overflow:hidden; box-shadow: var(--bubble-shadow-strong); max-width:1000px; width:100%; border:2px solid #ffe0f0; }
    
    .register-left { background: linear-gradient(135deg,#FFB3D9,#C9B6FF); color:#5A4A4A; padding:40px; display:flex; flex-direction:column; justify-content:center; position:relative; overflow:hidden; }
    
    .register-left::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://www.transparenttextures.com/patterns/absurdity.png');
      opacity: 0.05;
    }
    
    .register-right {
      padding: 40px;
    }
    
    .school-logo {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .school-logo i { font-size:3.5rem; color:#ff6fa8; background-color:rgba(255,158,196,.15); padding:20px; border-radius:50%; box-shadow: var(--bubble-shadow); }
    
    .welcome-title { font-weight:800; color:#ff6fa8; margin-bottom:10px; font-size:2rem; text-shadow:0 2px 0 rgba(255,255,255,.6); }
    
    .welcome-subtitle {
      color: #6c757d;
      margin-bottom: 30px;
    }
    
    .form-group {
      margin-bottom: 25px;
      position: relative;
    }
    
    .form-group label {
      font-weight: 600;
      margin-bottom: 8px;
      color: #495057;
      display: flex;
      align-items: center;
    }
    
    .form-group label i {
      margin-right: 10px;
      color: var(--primary);
    }
    
    .form-control { padding:15px 15px 15px 45px; border-radius:16px; border:2px solid #ffd0e6; font-size:1rem; transition:all .2s ease; background:#fff; }
    
    .form-control:focus { border-color:#ff9ec4; box-shadow: var(--glow); }
    
    .input-icon {
      position: absolute;
      left: 15px;
      top: 42px;
      color: #6c757d;
    }
    
    .btn-register { background: linear-gradient(135deg,#FFB3D9,#FF8EC5); color:#5A4A4A; border:none; padding:15px 30px; border-radius:9999px; font-weight:800; font-size:1.1rem; width:100%; box-shadow: var(--bubble-shadow); }
    
    .btn-register:hover { transform: translateY(-2px) scale(1.02); box-shadow: var(--bubble-shadow-strong); }
    
    .alert-box {
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 25px;
      font-weight: 600;
      display: flex;
      align-items: center;
    }
    
    .alert-success {
      background-color: rgba(126, 211, 33, 0.2);
      color: #4caf50;
      border: 2px solid #4caf50;
    }
    
    .alert-error {
      background-color: rgba(244, 67, 54, 0.2);
      color: #f44336;
      border: 2px solid #f44336;
    }
    
    .alert-box i {
      margin-right: 10px;
      font-size: 1.2rem;
    }
    
    .mascot {
      text-align: center;
      margin-top: 20px;
    }
    
    .mascot img {
      max-width: 120px;
    }
    
    .feature-list {
      list-style-type: none;
      padding: 0;
      margin-top: 30px;
    }
    
    .feature-list li {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }
    
    .feature-list i {
      background-color: rgba(255, 255, 255, 0.2);
      padding: 10px;
      border-radius: 50%;
      margin-right: 15px;
      font-size: 1.2rem;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .login-link {
      text-align: center;
      margin-top: 20px;
    }
    
    @media (max-width: 768px) {
      .register-left {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="register-container">
    <div class="row no-gutters">
      <!-- Left side with information -->
      <div class="col-md-5 register-left">
        <h2 class="font-weight-bold">Join Our Writing Community</h2>
        <p>Become a writer for our school newspaper and share your stories with the community.</p>
        
        <ul class="feature-list">
          <li><i class="fas fa-pencil-alt"></i> Create engaging articles</li>
          <li><i class="fas fa-users"></i> Join a community of writers</li>
          <li><i class="fas fa-share-alt"></i> Share your ideas and stories</li>
          <li><i class="fas fa-trophy"></i> Develop your writing skills</li>
        </ul>
        
        <div class="mascot">
          <img src="https://i.imgur.com/9sBk9cy.png" alt="Scribble the Owl" class="img-fluid">
        </div>
      </div>
      
      <!-- Right side with form -->
      <div class="col-md-7 register-right">
        <div class="school-logo">
          <i class="fas fa-feather-alt"></i>
        </div>
        
        <h1 class="welcome-title">Writer Registration</h1>
        <p class="welcome-subtitle">Create your writer account</p>
        
        <!-- Message Display -->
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
        
        <form action="core/handleForms.php" method="POST">
          <div class="form-group">
            <label for="username"><i class="fas fa-user"></i> Username</label>
            <div class="position-relative">
              <i class="fas fa-user input-icon"></i>
              <input type="text" class="form-control" name="username" placeholder="Choose a username" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
            <div class="position-relative">
              <i class="fas fa-envelope input-icon"></i>
              <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Password</label>
            <div class="position-relative">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" class="form-control" name="password" placeholder="Create a password" required>
            </div>
          </div>
          
          <div class="form-group">
            <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password</label>
            <div class="position-relative">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" class="form-control" name="confirm_password" placeholder="Confirm your password" required>
            </div>
          </div>
          
          <button type="submit" class="btn btn-register" name="insertNewUserBtn">
            <i class="fas fa-user-plus mr-2"></i> Register Now
          </button>
          
          <div class="login-link">
            <p class="mt-3">Already have an account? <a href="login.php" class="text-primary font-weight-bold">Login here</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>