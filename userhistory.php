
<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pixel Arcade - User History</title>

  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/combined-style.css"/>
</head>

<body class="dashboard-body">
  <header class="main-header">
    <div class="logo">PIXEL ARCADE</div>
    <nav>
      <ul>
        <li><a href="dashboard.php">DASHBOARD</a></li>
        <li><a href="userinfo.php">USER INFO</a></li>
        <li><a href="userhistory.php" class="active">GAME HISTORY</a></li>
        <li><a href="logout.php" class="sign-out">SIGN OUT</a></li>
      </ul>
    </nav>
  </header>

  <div class="dashboard-container user-history-wrap">
    <section class="history-board">
      <div class="history-content">

        <div class="history-panel">
          <div class="history-columns">
            <div class="col">GAME</div>
            <div class="col">OPPONENT</div>
            <div class="col">OUTCOME</div>
            <div class="col">DATE</div>
          </div>

          <div class="history-body">
            <div class="history-row">
              <div class="history-cell">PONG</div>
              <div class="history-cell">Chris</div>
              <div class="history-cell">WIN</div>
              <div class="history-cell">JAN-14-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">TETRIS</div>
              <div class="history-cell">Dana</div>
              <div class="history-cell">LOSS</div>
              <div class="history-cell">JAN-13-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">SNAKE</div>
              <div class="history-cell">Elliot</div>
              <div class="history-cell">WIN</div>
              <div class="history-cell">JAN-12-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">BREAKOUT</div>
              <div class="history-cell">Sam</div>
              <div class="history-cell">LOSS</div>
              <div class="history-cell">JAN-11-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">PAC-MAN</div>
              <div class="history-cell">Jordan</div>
              <div class="history-cell">WIN</div>
              <div class="history-cell">JAN-10-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">ASTEROIDS</div>
              <div class="history-cell">Taylor</div>
              <div class="history-cell">TIE</div>
              <div class="history-cell">JAN-09-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">PONG</div>
              <div class="history-cell">Riley</div>
              <div class="history-cell">WIN</div>
              <div class="history-cell">JAN-08-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">TETRIS</div>
              <div class="history-cell">Casey</div>
              <div class="history-cell">LOSS</div>
              <div class="history-cell">JAN-07-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">SNAKE</div>
              <div class="history-cell">Drew</div>
              <div class="history-cell">WIN</div>
              <div class="history-cell">JAN-06-2026</div>
            </div>

            <div class="history-row">
              <div class="history-cell">BREAKOUT</div>
              <div class="history-cell">Morgan</div>
              <div class="history-cell">LOSS</div>
              <div class="history-cell">JAN-05-2026</div>
            </div>
          </div>

          <div class="history-pagination">
            <a class="page-btn" href="#">PREV</a>
            <span class="page-btn active">1</span>
            <a class="page-btn" href="#">2</a>
            <a class="page-btn" href="#">3</a>
            <a class="page-btn" href="#">NEXT</a>
          </div>
        </div>

      </div>
    </section>
  </div>

</body>
</html>
