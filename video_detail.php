<?php
session_start();
if(!isset($_SESSION["logged_in"])){ header("location:login.php"); exit; }
include("dbconnection.php");
$id = $_GET["id"];
mysqli_query($connection, "CALL increment_view_count($id)");
mysqli_next_result($connection);
$query = "CALL get_video_details($id)";
$result = mysqli_query($connection, $query);
$video = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_next_result($connection);
$user_id = $_SESSION["user_id"];
$like_check = mysqli_query($connection, "SELECT * FROM video_likes WHERE video_id=$id AND user_id=$user_id");
$is_liked = mysqli_num_rows($like_check) > 0;
$reviews = mysqli_query($connection, "SELECT vr.*, u.name, u.username FROM video_reviews vr JOIN users u ON vr.user_id=u.user_id WHERE vr.video_id=$id ORDER BY review_date DESC");
$user_rating_query = mysqli_query($connection, "SELECT rating FROM video_ratings WHERE video_id=$id AND user_id=$user_id");
$user_rating = mysqli_num_rows($user_rating_query) > 0 ? mysqli_fetch_assoc($user_rating_query)["rating"] : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $video["title"]; ?> - SOUND Group</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 1400px; margin: 30px auto; padding: 0 40px; }
        .video-player {
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .video-player video {
            width: 100%;
            max-height: 700px;
            display: block;
        }
        .video-info {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .video-info h1 { font-size: 28px; margin-bottom: 15px; }
        .video-meta { color: #666; font-size: 14px; margin: 10px 0; }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .action-btn {
            padding: 10px 20px;
            border: none;
            background: #667eea;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .action-btn:hover { opacity: 0.9; }
        .action-btn.liked { background: #ff3838; }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-box .number {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
        }
        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .section h2 { margin-bottom: 15px; color: #333; }
        .rating-stars {
            font-size: 28px;
            margin: 15px 0;
        }
        .rating-stars span {
            cursor: pointer;
            color: #ddd;
        }
        .rating-stars span.active,
        .rating-stars span:hover {
            color: #ffa500;
        }
        .review-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .review-author {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎬 SOUND Group Entertainment</h1>
        <p>Watching: <?php echo $video["title"]; ?></p>
    </div>
    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="read_videos.php">🎬 All Videos</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="detail-container">
        <div class="video-player">
            <?php if($video["file_path"] && file_exists($video["file_path"])): ?>
            <video controls autoplay>
                <source src="<?php echo $video["file_path"]; ?>" type="video/mp4">
                Your browser does not support video playback.
            </video>
            <?php else: ?>
            <div style="padding:100px;text-align:center;color:white;background:#333;">
                ⚠️ Video file not available
            </div>
            <?php endif; ?>
        </div>
        <div class="video-info">
            <h1><?php echo $video["title"]; ?></h1>
            <div class="video-meta">
                <strong>Artist:</strong> <?php echo $video["artist_name"]; ?> | 
                <strong>Genre:</strong> <?php echo $video["genre_name"]; ?> | 
                <strong>Language:</strong> <?php echo $video["language_name"]; ?> | 
                <strong>Year:</strong> <?php echo $video["release_year"]; ?>
            </div>
            <div class="action-buttons">
                <button class="action-btn <?php echo $is_liked?'liked':''; ?>" onclick="toggleLike()">
                    <?php echo $is_liked ? '❤️ Liked' : '🤍 Like'; ?>
                </button>
                <button class="action-btn" onclick="window.location.href='#reviews'">💬 Reviews</button>
                <button class="action-btn" onclick="window.location.href='#rate'">⭐ Rate</button>
            </div>
        </div>
        <div class="stats">
            <div class="stat-box">
                <div class="number"><?php echo number_format($video["view_count"]); ?></div>
                <div>Views</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo number_format($video["total_likes"]); ?></div>
                <div>Likes</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $video["avg_rating"]>0?number_format($video["avg_rating"],1):"0"; ?></div>
                <div>Rating</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $video["review_count"]; ?></div>
                <div>Reviews</div>
            </div>
        </div>
        <?php if($video["description"]): ?>
        <div class="section">
            <h2>📝 Description</h2>
            <p><?php echo nl2br($video["description"]); ?></p>
        </div>
        <?php endif; ?>
        <div class="section" id="rate">
            <h2>⭐ Rate This Video</h2>
            <div class="rating-stars">
                <?php for($i=1; $i<=5; $i++): ?>
                <span class="star <?php echo $i<=$user_rating?'active':''; ?>" onclick="rateVideo(<?php echo $i; ?>)">★</span>
                <?php endfor; ?>
            </div>
            <p id="ratingMessage"></p>
        </div>
        <div class="section" id="reviews">
            <h2>💬 Reviews (<?php echo $video["review_count"]; ?>)</h2>
            <form method="post" action="add_review.php" style="margin-bottom:30px;">
                <input type="hidden" name="video_id" value="<?php echo $id; ?>">
                <div class="form-group">
                    <label>Write Your Review:</label>
                    <textarea name="review_text" rows="4" required></textarea>
                </div>
                <button type="submit" name="add_video_review" class="btn">Post Review</button>
            </form>
            <?php while($review = mysqli_fetch_assoc($reviews)): ?>
            <div class="review-item">
                <div class="review-author">👤 <?php echo $review["name"]; ?></div>
                <div><?php echo nl2br($review["review_text"]); ?></div>
                <div style="font-size:12px;color:#999;margin-top:5px;"><?php echo date("F j, Y", strtotime($review["review_date"])); ?></div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
    function toggleLike() {
        fetch('toggle_like.php?type=video&id=<?php echo $id; ?>')
            .then(r => r.json())
            .then(d => { if(d.success) location.reload(); });
    }
    function rateVideo(rating) {
        fetch('add_rating.php?type=video&id=<?php echo $id; ?>&rating=' + rating)
            .then(r => r.json())
            .then(d => {
                if(d.success) {
                    document.getElementById('ratingMessage').innerHTML = '<span style="color:green;">✓ Rated!</span>';
                    setTimeout(() => location.reload(), 1000);
                }
            });
    }
    </script>
</body>
</html>