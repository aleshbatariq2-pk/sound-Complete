<?php
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$databasename = "sound_entertainment";






// config.php
define('UPLOAD_MUSIC_PATH', 'uploads/music/');
define('UPLOAD_IMAGE_PATH', 'uploads/images/');
define('UPLOAD_VIDEO_PATH', 'uploads/videos/'); // Yeh add karein
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB for music
define('MAX_VIDEO_SIZE', 200 * 1024 * 1024); // 200MB for videos
define('ALLOWED_MUSIC_TYPES', ['audio/mpeg', 'audio/mp3', 'audio/wav']);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg', 'video/avi']);

?>
