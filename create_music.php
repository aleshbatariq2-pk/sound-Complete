<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["role"] != "Administrator"){ 
    header("location:login.php"); 
    exit; 
}

include("dbconnection.php");
include("config.php");

// Create upload directories if they don't exist
if (!file_exists(UPLOAD_MUSIC_PATH)) {
    mkdir(UPLOAD_MUSIC_PATH, 0777, true);
}
if (!file_exists(UPLOAD_IMAGE_PATH)) {
    mkdir(UPLOAD_IMAGE_PATH, 0777, true);
}

$errors = [];
$success = "";

if(isset($_POST["add_music"])){
    
    // Validate inputs
    if(empty($_POST["title"])){
        $errors[] = "Title is required!";
    }
    if(empty($_POST["artist_id"])){
        $errors[] = "Artist is required!";
    }
    if(empty($_POST["release_year"])){
        $errors[] = "Release year is required!";
    }
    if(empty($_POST["duration"])){
        $errors[] = "Duration is required!";
    }
    if(empty($_FILES["music_file"]["name"])){
        $errors[] = "Music file is required!";
    }
    
    if(empty($errors)){
        // Clean inputs
        $title = clean($_POST["title"]);
        $artist_id = intval($_POST["artist_id"]);
        $album_id = !empty($_POST["album_id"]) ? intval($_POST["album_id"]) : NULL;
        $genre_id = !empty($_POST["genre_id"]) ? intval($_POST["genre_id"]) : NULL;
        $language_id = !empty($_POST["language_id"]) ? intval($_POST["language_id"]) : NULL;
        $release_year = intval($_POST["release_year"]);
        $duration = clean($_POST["duration"]);
        $description = clean($_POST["description"]);
        
        // Handle music file upload
        $music_file = $_FILES["music_file"];
        $music_ext = strtolower(pathinfo($music_file["name"], PATHINFO_EXTENSION));
        $music_name = time() . "_" . uniqid() . "." . $music_ext;
        $music_path = UPLOAD_MUSIC_PATH . $music_name;
        
        // Validate music file
        if($music_file["size"] > MAX_FILE_SIZE){
            $errors[] = "Music file is too large! Max 50MB allowed.";
        }
        if(!in_array($music_file["type"], ALLOWED_MUSIC_TYPES)){
            $errors[] = "Invalid music file type! Only MP3, WAV allowed.";
        }
        
        // Handle cover image upload
        $cover_path = NULL;
        if(!empty($_FILES["cover_image"]["name"])){
            $cover_file = $_FILES["cover_image"];
            $cover_ext = strtolower(pathinfo($cover_file["name"], PATHINFO_EXTENSION));
            $cover_name = time() . "_cover_" . uniqid() . "." . $cover_ext;
            $cover_path_full = UPLOAD_IMAGE_PATH . $cover_name;
            
            // Validate cover image
            if($cover_file["size"] > 5 * 1024 * 1024){ // 5MB
                $errors[] = "Cover image is too large! Max 5MB allowed.";
            }
            if(!in_array($cover_file["type"], ALLOWED_IMAGE_TYPES)){
                $errors[] = "Invalid image type! Only JPG, PNG, GIF allowed.";
            }
            
            if(empty($errors)){
                if(move_uploaded_file($cover_file["tmp_name"], $cover_path_full)){
                    $cover_path = $cover_path_full;
                }else{
                    $errors[] = "Failed to upload cover image!";
                }
            }
        }
        
        // If no errors, insert into database
        if(empty($errors)){
            // Use prepared statement for security
            $query = "INSERT INTO music (title, artist_id, album_id, genre_id, language_id, release_year, duration, file_path, cover_image, description, upload_date, is_new) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 1)";
            
            $stmt = mysqli_prepare($connection, $query);
            
            if($stmt){
                mysqli_stmt_bind_param($stmt, "siiiiissss", 
                    $title, 
                    $artist_id, 
                    $album_id, 
                    $genre_id, 
                    $language_id, 
                    $release_year, 
                    $duration, 
                    $music_path, 
                    $cover_path, 
                    $description
                );
                
                if(mysqli_stmt_execute($stmt)){
                    // Upload music file
                    if(move_uploaded_file($music_file["tmp_name"], $music_path)){
                        $success = "Music added successfully!";
                        echo "<script>alert('Music Added Successfully!'); window.location.href='read_music.php'</script>";
                        exit;
                    }else{
                        $errors[] = "Failed to upload music file!";
                        // Delete the database entry if file upload fails
                        $delete_id = mysqli_insert_id($connection);
                        mysqli_query($connection, "DELETE FROM music WHERE id = $delete_id");
                    }
                }else{
                    $errors[] = "Database error: " . mysqli_stmt_error($stmt);
                }
                
                mysqli_stmt_close($stmt);
            }else{
                $errors[] = "Failed to prepare statement: " . mysqli_error($connection);
            }
        }
    }
}

// Fetch artists for dropdown
$artists_query = "SELECT id, name FROM artists ORDER BY name ASC";
$artists_result = mysqli_query($connection, $artists_query);

// Fetch albums for dropdown
$albums_query = "SELECT id, title FROM albums ORDER BY title ASC";
$albums_result = mysqli_query($connection, $albums_query);

// Fetch genres for dropdown
$genres_query = "SELECT id, name FROM genres ORDER BY name ASC";
$genres_result = mysqli_query($connection, $genres_query);

// Fetch languages for dropdown
$languages_query = "SELECT id, name FROM languages ORDER BY name ASC";
$languages_result = mysqli_query($connection, $languages_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Music - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        
        .error-box {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .error-box ul {
            margin-left: 20px;
        }
        
        .success-box {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 600;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            margin-left: 10px;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .required {
            color: red;
        }
        
        .file-info {
            font-size: 12px;
            color: #777;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎵 Add New Music</h1>
        
        <?php if(!empty($errors)): ?>
            <div class="error-box">
                <strong>⚠️ Please fix the following errors:</strong>
                <ul>
                    <?php foreach($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if(!empty($success)): ?>
            <div class="success-box">
                <strong>✅ <?php echo $success; ?></strong>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title <span class="required">*</span></label>
                <input type="text" name="title" required placeholder="Enter song title" 
                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Artist <span class="required">*</span></label>
                <select name="artist_id" required>
                    <option value="">-- Select Artist --</option>
                    <?php while($artist = mysqli_fetch_assoc($artists_result)): ?>
                        <option value="<?php echo $artist['id']; ?>" 
                                <?php echo (isset($_POST['artist_id']) && $_POST['artist_id'] == $artist['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($artist['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Album</label>
                <select name="album_id">
                    <option value="">-- Select Album (Optional) --</option>
                    <?php while($album = mysqli_fetch_assoc($albums_result)): ?>
                        <option value="<?php echo $album['id']; ?>"
                                <?php echo (isset($_POST['album_id']) && $_POST['album_id'] == $album['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($album['title']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Genre</label>
                <select name="genre_id">
                    <option value="">-- Select Genre (Optional) --</option>
                    <?php while($genre = mysqli_fetch_assoc($genres_result)): ?>
                        <option value="<?php echo $genre['id']; ?>"
                                <?php echo (isset($_POST['genre_id']) && $_POST['genre_id'] == $genre['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($genre['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Language</label>
                <select name="language_id">
                    <option value="">-- Select Language (Optional) --</option>
                    <?php while($language = mysqli_fetch_assoc($languages_result)): ?>
                        <option value="<?php echo $language['id']; ?>"
                                <?php echo (isset($_POST['language_id']) && $_POST['language_id'] == $language['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($language['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Release Year <span class="required">*</span></label>
                <input type="number" name="release_year" required min="1900" max="2099" 
                       placeholder="e.g., 2024" value="<?php echo isset($_POST['release_year']) ? $_POST['release_year'] : date('Y'); ?>">
            </div>
            
            <div class="form-group">
                <label>Duration <span class="required">*</span></label>
                <input type="text" name="duration" required placeholder="e.g., 3:45 or 03:45:00" 
                       value="<?php echo isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Music File <span class="required">*</span></label>
                <input type="file" name="music_file" required accept="audio/*">
                <div class="file-info">Allowed: MP3, WAV (Max 50MB)</div>
            </div>
            
            <div class="form-group">
                <label>Cover Image</label>
                <input type="file" name="cover_image" accept="image/*">
                <div class="file-info">Allowed: JPG, PNG, GIF (Max 5MB)</div>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Enter song description..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div class="button-group">
                <button type="submit" name="add_music" class="btn">Add Music</button>
                <a href="read_music.php" class="btn btn-secondary" style="text-decoration:none; display:inline-block; text-align:center; line-height:20px;">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
```

## 4. Upload folders banayein:

Apne project folder mein yeh structure banayein:
```
sound_COMPLETE/
├── uploads/
│   ├── music/
│   └── images/