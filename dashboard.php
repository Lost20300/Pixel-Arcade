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
    <title>Web Gaming Center - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="css/combined-style.css"/>
</head>
<body class="dashboard-body">

    <header class="main-header">
        <?= $_SESSION['nickname'] ?>
        <div class="logo">PIXEL ARCADE</div>
        <nav>
            <ul>
                <li><a href="dashboard.php" class="active">DASHBOARD</a></li>
                <li><a href="userinfo.php">USER INFO</a></li> 
                <li><a href="userhistory.php">GAME HISTORY</a></li> 
                <li><a href="logout.php" class="sign-out">SIGN OUT</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-container">

        <section class="hero-section">
            
            <div class="scrolling-background">
                <div class="scrolling-track">
                    <div class="slide-item"><img src="images/chess.png" alt="Chess"></div>
                    <div class="slide-item"><img src="images/coin.gif" alt="Coin"></div>
                    <div class="slide-item"><img src="images/tictactoe.jpg" alt="TicTacToe"></div>
                    
                    <div class="slide-item"><img src="images/chess.png" alt="Chess"></div>
                    <div class="slide-item"><img src="images/coin.gif" alt="Coin"></div>
                    <div class="slide-item"><img src="images/tictactoe.jpg" alt="TicTacToe"></div>
                </div>
                <div class="hero-overlay"></div>
            </div>

            <div class="hero-content">
                <span class="tag">FEATURED COLLECTION</span>
                <h1>YOUR FAVORITE GAMING CENTER</h1>
                <p>JOIN US AND HAVE FUN.</p>
                <a href="#mes-jeux" class="play-link-btn">PLAY NOW</a>
            </div>

        </section>
        <section class="games-section" id="mes-jeux">
            <h2 class="section-title">AVAILABLE GAMES</h2>
            
            <div class="games-grid">
                
                <article class="game-card">
                    <div class="card-image">
                        <img src="images/chess.png" alt="Chess">
                    </div>
                    <div class="card-info">
                        <h3>CHESS</h3>
                        <a href="game.php" class="play-link">PLAY ></a>
                    </div>
                </article>

                <article class="game-card">
                    <div class="card-image">
                        <img src="images/coin.gif" alt="Coin Flip">
                    </div>
                    <div class="card-info">
                        <h3>COIN FLIP</h3>
                        <a href="game.php" class="play-link">PLAY ></a>
                    </div>
                </article>

                <article class="game-card">
                    <div class="card-image">
                        <img src="images/tictactoe.jpg" alt="Tic Tac Toe">
                    </div>
                    <div class="card-info">
                        <h3>TIC TAC TOE</h3>
                        <a href="game.php" class="play-link">PLAY ></a>
                    </div>
                </article>

                <article class="game-card locked">
                    <div class="card-info">
                        <h3>COMING SOON...</h3>
                    </div>
                </article>

            </div>
        </section>

    </div>

</body>
</html>