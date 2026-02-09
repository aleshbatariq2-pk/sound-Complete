<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");

$id = $_GET["id"];

// Increment play count
mysqli_query($connection, "CALL increment_play_count($id)");
mysqli_next_result($connection);

// Get music details
$query = "CALL get_music_details($id)";
$result = mysqli_query($connection, $query);
$music = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_next_result($connection);

// Check if user liked this
$user_id = $_SESSION["user_id"];
$like_check = mysqli_query($connection, "SELECT * FROM music_likes WHERE music_id=$id AND user_id=$user_id");
$is_liked = mysqli_num_rows($like_check) > 0;

// Get reviews
$reviews = mysqli_query($connection, "SELECT mr.*, u.name, u.username FROM music_reviews mr JOIN users u ON mr.user_id=u.user_id WHERE mr.music_id=$id ORDER BY review_date DESC");

// Get user's rating
$user_rating_query = mysqli_query($connection, "SELECT rating FROM music_ratings WHERE music_id=$id AND user_id=$user_id");
$user_rating = mysqli_num_rows($user_rating_query) > 0 ? mysqli_fetch_assoc($user_rating_query)["rating"] : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $music["title"]; ?> - SOUND Group</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 1200px; margin: 30px auto; padding: 0 40px; }
        .music-player {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            border-radius: 15px;
            color: white;
            margin-bottom: 30px;
        }
        .player-content { display: grid; grid-template-columns: 300px 1fr; gap: 40px; }
        .album-art {
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 120px;
        }
        .player-info h1 { font-size: 36px; margin-bottom: 10px; }
        .player-info p { font-size: 18px; opacity: 0.9; margin: 5px 0; }
        audio {
            width: 100%;
            margin: 20px 0;
            height: 50px;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .action-btn {
            padding: 12px 25px;
            border: 2px solid white;
            background: rgba(255,255,255,0.2);
            color: white;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
        }
        .action-btn:hover {
            background: white;
            color: #667eea;
        }
        .action-btn.liked {
            background: #ff3838;
            border-color: #ff3838;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        .stat-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-item .number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-item .label {
            color: #666;
            margin-top: 5px;
        }
        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .section h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .rating-stars {
            font-size: 32px;
            margin: 15px 0;
        }
        .rating-stars span {
            cursor: pointer;
            color: #ddd;
            transition: color 0.2s;
        }
        .rating-stars span.active,
        .rating-stars span:hover {
            color: #ffa500;
        }
        .review-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .review-item:last-child {
            border-bottom: none;
        }
        .review-author {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        .review-text {
            color: #666;
            line-height: 1.6;
        }
        .review-date {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎵 SOUND Group Entertainment</h1>
        <p>Now Playing: <?php echo $music["title"]; ?></p>
    </div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="read_music.php">🎵 All Music</a>
        <a href="music_detail.php?id=<?php echo $id; ?>">🎧 Now Playing</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="detail-container">
        <div class="music-player">
            <div class="player-content">
                <div class="album-art">
                    <?php if($music["cover_image"] && file_exists($music["cover_image"])): ?>
                        <img src="<?php echo $music["cover_image"]; ?>" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">
                    <?php else: ?>
                        🎵
                    <?php endif; ?>
                </div>
                <div class="player-info">
                    <h1><?php echo $music["title"]; ?></h1>
                    <p><strong>Artist:</strong> <?php echo $music["artist_name"]; ?></p>
                    <p><strong>Album:</strong> <?php echo $music["album_name"] ?? "Single"; ?></p>
                    <p><strong>Genre:</strong> <?php echo $music["genre_name"]; ?> | <?php echo $music["language_name"]; ?></p>
                    <p><strong>Year:</strong> <?php echo $music["release_year"]; ?> | <strong>Duration:</strong> <?php echo $music["duration"]; ?></p>
                    
                    <?php if($music["file_path"] && file_exists($music["file_path"])): ?>
                    <audio controls autoplay>
                        <source src="<?php echo $music["file_path"]; ?>" type="audio/mpeg">
                        Your browser does not support audio playback.
                    </audio>
                    <?php else: ?>
                    <p style="background:rgba(255,255,255,0.2);padding:15px;border-radius:5px;margin-top:20px;">
                        ⚠️ Audio file not available
                    </p>
                    <?php endif; ?>
                    
                    <div class="action-buttons">
                        <button class="action-btn <?php echo $is_liked?'liked':''; ?>" onclick="toggleLike()">
                            <?php echo $is_liked ? '❤️ Liked' : '🤍 Like'; ?>
                        </button>
                        <button class="action-btn" onclick="window.location.href='#reviews'">💬 Reviews</button>
                        <button class="action-btn" onclick="window.location.href='#rate'">⭐ Rate</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats">
            <div class="stat-item">
                <div class="number"><?php echo number_format($music["play_count"]); ?></div>
                <div class="label">Plays</div>
            </div>
            <div class="stat-item">
                <div class="number"><?php echo number_format($music["total_likes"]); ?></div>
                <div class="label">Likes</div>
            </div>
            <div class="stat-item">
                <div class="number"><?php echo $music["avg_rating"] > 0 ? number_format($music["avg_rating"], 1) : "0"; ?></div>
                <div class="label">Rating</div>
            </div>
            <div class="stat-item">
                <div class="number"><?php echo $music["review_count"]; ?></div>
                <div class="label">Reviews</div>
            </div>
        </div>

        <?php if($music["description"]): ?>
        <div class="section">
            <h2>📝 Description</h2>
            <p><?php echo nl2br($music["description"]); ?></p>
        </div>
        <?php endif; ?>

        <div class="section" id="rate">
            <h2>⭐ Rate This Music</h2>
            <p>Your Rating:</p>
            <div class="rating-stars" id="ratingStars">
                <?php for($i=1; $i<=5; $i++): ?>
                <span class="star <?php echo $i<=$user_rating?'active':''; ?>" data-rating="<?php echo $i; ?>" onclick="rateSong(<?php echo $i; ?>)">★</span>
                <?php endfor; ?>
            </div>
            <p id="ratingMessage"></p>
        </div>

        <div class="section" id="reviews">
            <h2>💬 Reviews (<?php echo $music["review_count"]; ?>)</h2>
            
            <form method="post" action="add_review.php" style="margin-bottom:30px;">
                <input type="hidden" name="music_id" value="<?php echo $id; ?>">
                <div class="form-group">
                    <label>Write Your Review:</label>
                    <textarea name="review_text" rows="4" required placeholder="Share your thoughts..."></textarea>
                </div>
                <button type="submit" name="add_music_review" class="btn">Post Review</button>
            </form>

            <?php while($review = mysqli_fetch_assoc($reviews)): ?>
            <div class="review-item">
                <div class="review-author">👤 <?php echo $review["name"]; ?> (@<?php echo $review["username"]; ?>)</div>
                <div class="review-text"><?php echo nl2br($review["review_text"]); ?></div>
                <div class="review-date"><?php echo date("F j, Y, g:i a", strtotime($review["review_date"])); ?></div>
            </div>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($reviews) == 0): ?>
            <p>No reviews yet. Be the first to review!</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function toggleLike() {
        fetch('toggle_like.php?type=music&id=<?php echo $id; ?>')
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                }
            });
    }

    function rateSong(rating) {
        fetch('add_rating.php?type=music&id=<?php echo $id; ?>&rating=' + rating)
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    document.getElementById('ratingMessage').innerHTML = '<span style="color:green;">✓ Rated ' + rating + ' stars!</span>';
                    setTimeout(() => location.reload(), 1000);
                }
            });
    }
    </script>
</body>
</html>
