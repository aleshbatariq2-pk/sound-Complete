-- ================================================================================
-- SOUND ENTERTAINMENT - CLEAN DATABASE (NO DUPLICATION)
-- ================================================================================

DROP DATABASE IF EXISTS sound_entertainment;
CREATE DATABASE sound_entertainment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sound_entertainment;

-- ================================================================================
-- TABLES
-- ================================================================================

CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('Administrator', 'User') DEFAULT 'User',
    status ENUM('Active', 'Blocked') DEFAULT 'Active',
    profile_image VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME NULL,
    login_count INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE genres (
    genre_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE languages (
    language_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    code VARCHAR(10) NULL
) ENGINE=InnoDB;

CREATE TABLE artists (
    artist_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    bio TEXT NULL,
    profile_image VARCHAR(255) NULL,
    country VARCHAR(50) NULL,
    birth_year INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE albums (
    album_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    artist_id INT,
    release_year INT,
    cover_image VARCHAR(255) NULL,
    total_tracks INT DEFAULT 0,
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE music (
    music_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    artist_id INT,
    album_id INT,
    genre_id INT,
    language_id INT,
    release_year INT,
    duration VARCHAR(10),
    file_path VARCHAR(255),
    file_size INT NULL,
    cover_image VARCHAR(255),
    lyrics TEXT NULL,
    description TEXT NULL,
    play_count INT DEFAULT 0,
    download_count INT DEFAULT 0,
    like_count INT DEFAULT 0,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_new BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE SET NULL,
    FOREIGN KEY (album_id) REFERENCES albums(album_id) ON DELETE SET NULL,
    FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE SET NULL,
    FOREIGN KEY (language_id) REFERENCES languages(language_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE videos (
    video_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    artist_id INT,
    genre_id INT,
    language_id INT,
    release_year INT,
    duration VARCHAR(10),
    description TEXT,
    file_path VARCHAR(255),
    file_size INT NULL,
    thumbnail VARCHAR(255),
    view_count INT DEFAULT 0,
    like_count INT DEFAULT 0,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_new BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    video_quality VARCHAR(20) DEFAULT 'HD',
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE SET NULL,
    FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE SET NULL,
    FOREIGN KEY (language_id) REFERENCES languages(language_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE music_reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    music_id INT NOT NULL,
    user_id INT NOT NULL,
    review_text TEXT NOT NULL,
    review_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (music_id) REFERENCES music(music_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE video_reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    video_id INT NOT NULL,
    user_id INT NOT NULL,
    review_text TEXT NOT NULL,
    review_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (video_id) REFERENCES videos(video_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE music_ratings (
    rating_id INT PRIMARY KEY AUTO_INCREMENT,
    music_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    rated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_music (music_id, user_id),
    FOREIGN KEY (music_id) REFERENCES music(music_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE video_ratings (
    rating_id INT PRIMARY KEY AUTO_INCREMENT,
    video_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    rated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_video (video_id, user_id),
    FOREIGN KEY (video_id) REFERENCES videos(video_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE music_likes (
    like_id INT PRIMARY KEY AUTO_INCREMENT,
    music_id INT NOT NULL,
    user_id INT NOT NULL,
    liked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_music_like (music_id, user_id),
    FOREIGN KEY (music_id) REFERENCES music(music_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE video_likes (
    like_id INT PRIMARY KEY AUTO_INCREMENT,
    video_id INT NOT NULL,
    user_id INT NOT NULL,
    liked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_video_like (video_id, user_id),
    FOREIGN KEY (video_id) REFERENCES videos(video_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE site_info (
    site_id INT PRIMARY KEY AUTO_INCREMENT,
    site_name VARCHAR(100),
    description TEXT,
    logo VARCHAR(255) NULL,
    contact_email VARCHAR(100),
    contact_phone VARCHAR(20),
    address TEXT
) ENGINE=InnoDB;

-- ================================================================================
-- VIEWS
-- ================================================================================

CREATE VIEW music_full_details AS
SELECT 
    m.*,
    a.name AS artist_name,
    a.country AS artist_country,
    al.title AS album_name,
    g.name AS genre_name,
    l.name AS language_name,
    IFNULL(AVG(mr.rating), 0) AS avg_rating,
    COUNT(DISTINCT mr.rating_id) AS rating_count,
    COUNT(DISTINCT rev.review_id) AS review_count,
    COUNT(DISTINCT ml.like_id) AS total_likes
FROM music m
LEFT JOIN artists a ON m.artist_id = a.artist_id
LEFT JOIN albums al ON m.album_id = al.album_id
LEFT JOIN genres g ON m.genre_id = g.genre_id
LEFT JOIN languages l ON m.language_id = l.language_id
LEFT JOIN music_ratings mr ON m.music_id = mr.music_id
LEFT JOIN music_reviews rev ON m.music_id = rev.music_id
LEFT JOIN music_likes ml ON m.music_id = ml.music_id
GROUP BY m.music_id;

CREATE VIEW video_full_details AS
SELECT 
    v.*,
    a.name AS artist_name,
    g.name AS genre_name,
    l.name AS language_name,
    IFNULL(AVG(vr.rating), 0) AS avg_rating,
    COUNT(DISTINCT vr.rating_id) AS rating_count,
    COUNT(DISTINCT rev.review_id) AS review_count,
    COUNT(DISTINCT vl.like_id) AS total_likes
FROM videos v
LEFT JOIN artists a ON v.artist_id = a.artist_id
LEFT JOIN genres g ON v.genre_id = g.genre_id
LEFT JOIN languages l ON v.language_id = l.language_id
LEFT JOIN video_ratings vr ON v.video_id = vr.video_id
LEFT JOIN video_reviews rev ON v.video_id = rev.video_id
LEFT JOIN video_likes vl ON v.video_id = vl.video_id
GROUP BY v.video_id;

CREATE VIEW artist_stats AS
SELECT 
    a.*,
    COUNT(DISTINCT m.music_id) AS total_music,
    COUNT(DISTINCT v.video_id) AS total_videos,
    IFNULL(SUM(m.play_count), 0) AS total_plays,
    IFNULL(SUM(v.view_count), 0) AS total_views
FROM artists a
LEFT JOIN music m ON a.artist_id = m.artist_id
LEFT JOIN videos v ON a.artist_id = v.artist_id
GROUP BY a.artist_id;

-- ================================================================================
-- STORED PROCEDURES
-- ================================================================================

DELIMITER //

CREATE PROCEDURE get_latest_music(IN items_limit INT)
BEGIN
    SELECT * FROM music_full_details ORDER BY upload_date DESC LIMIT items_limit;
END //

CREATE PROCEDURE get_latest_videos(IN items_limit INT)
BEGIN
    SELECT * FROM video_full_details ORDER BY upload_date DESC LIMIT items_limit;
END //

CREATE PROCEDURE get_music_details(IN music_item_id INT)
BEGIN
    SELECT * FROM music_full_details WHERE music_id = music_item_id;
END //

CREATE PROCEDURE get_video_details(IN video_item_id INT)
BEGIN
    SELECT * FROM video_full_details WHERE video_id = video_item_id;
END //

CREATE PROCEDURE increment_play_count(IN music_item_id INT)
BEGIN
    UPDATE music SET play_count = play_count + 1 WHERE music_id = music_item_id;
END //

CREATE PROCEDURE increment_view_count(IN video_item_id INT)
BEGIN
    UPDATE videos SET view_count = view_count + 1 WHERE video_id = video_item_id;
END //

CREATE PROCEDURE toggle_music_like(IN music_item_id INT, IN user_item_id INT)
BEGIN
    DECLARE like_exists INT;
    SELECT COUNT(*) INTO like_exists FROM music_likes WHERE music_id = music_item_id AND user_id = user_item_id;
    IF like_exists > 0 THEN
        DELETE FROM music_likes WHERE music_id = music_item_id AND user_id = user_item_id;
        UPDATE music SET like_count = like_count - 1 WHERE music_id = music_item_id;
    ELSE
        INSERT INTO music_likes (music_id, user_id) VALUES (music_item_id, user_item_id);
        UPDATE music SET like_count = like_count + 1 WHERE music_id = music_item_id;
    END IF;
END //

CREATE PROCEDURE toggle_video_like(IN video_item_id INT, IN user_item_id INT)
BEGIN
    DECLARE like_exists INT;
    SELECT COUNT(*) INTO like_exists FROM video_likes WHERE video_id = video_item_id AND user_id = user_item_id;
    IF like_exists > 0 THEN
        DELETE FROM video_likes WHERE video_id = video_item_id AND user_id = user_item_id;
        UPDATE videos SET like_count = like_count - 1 WHERE video_id = video_item_id;
    ELSE
        INSERT INTO video_likes (video_id, user_id) VALUES (video_item_id, user_item_id);
        UPDATE videos SET like_count = like_count + 1 WHERE video_id = video_item_id;
    END IF;
END //

DELIMITER ;

-- ================================================================================
-- TRIGGERS
-- ================================================================================

DELIMITER //

CREATE TRIGGER after_music_insert AFTER INSERT ON music
FOR EACH ROW
BEGIN
    IF NEW.album_id IS NOT NULL THEN
        UPDATE albums SET total_tracks = total_tracks + 1 WHERE album_id = NEW.album_id;
    END IF;
END //

DELIMITER ;

-- ================================================================================
-- SAMPLE DATA
-- ================================================================================

INSERT INTO users (username, password, name, address, phone, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 'Administrator', 'Karachi', '03001234567', 'admin@soundgroup.com', 'Administrator'),
('testuser', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Test User', 'Lahore', '03009876543', 'test@example.com', 'User');

INSERT INTO site_info (site_name, description, contact_email, contact_phone, address) VALUES
('SOUND Group Entertainment', 'Music & Video Entertainment Platform',
 'contact@soundgroup.com', '0300-1234567', 'Karachi, Pakistan');

INSERT INTO genres (name, description) VALUES
('Pop', 'Popular music'), ('Rock', 'Rock music'), ('Classical', 'Classical'),
('Hip Hop', 'Hip hop'), ('Jazz', 'Jazz'), ('Electronic', 'Electronic'),
('Folk', 'Folk'), ('R&B', 'R&B'), ('Qawwali', 'Qawwali'), ('Ghazal', 'Ghazal');

INSERT INTO languages (name, code) VALUES
('English', 'EN'), ('Urdu', 'UR'), ('Punjabi', 'PA'), ('Sindhi', 'SD'),
('Hindi', 'HI'), ('Bengali', 'BN'), ('Arabic', 'AR'), ('Persian', 'FA');

INSERT INTO artists (name, bio, country, birth_year) VALUES
('Atif Aslam', 'Pakistani pop singer', 'Pakistan', 1983),
('Nusrat Fateh Ali Khan', 'Legendary qawwali', 'Pakistan', 1948),
('Abida Parveen', 'Sufi singer', 'Pakistan', 1954),
('Ali Zafar', 'Singer and actor', 'Pakistan', 1980),
('Rahat Fateh Ali Khan', 'Playback singer', 'Pakistan', 1974);

INSERT INTO albums (title, artist_id, release_year) VALUES
('Jal Pari', 1, 2004), ('Shahen-Shah', 2, 1989),
('Tere Ishq', 3, 2000), ('Huqa Pani', 4, 2003);

INSERT INTO music (title, artist_id, album_id, genre_id, language_id, release_year, duration, description, is_new, is_featured, play_count, like_count) VALUES
('Aadat', 1, 1, 1, 2, 2004, '4:38', 'Romantic song', 1, 1, 1250, 450),
('Tajdar-e-Haram', 1, NULL, 9, 2, 2015, '6:47', 'Qawwali', 1, 1, 8920, 2340),
('Dama Dam', 2, NULL, 9, 2, 1979, '8:25', 'Sufi', 0, 1, 5670, 1200);

INSERT INTO videos (title, artist_id, genre_id, language_id, release_year, duration, description, is_new, is_featured, view_count, like_count) VALUES
('Aadat Video', 1, 1, 2, 2004, '4:38', 'Music video', 1, 1, 45000, 12000),
('Tajdar Live', 1, 9, 2, 2015, '6:47', 'Live', 1, 1, 125000, 34000);

INSERT INTO music_reviews (music_id, user_id, review_text) VALUES
(1, 2, 'Amazing song!'), (2, 2, 'Beautiful qawwali');

INSERT INTO music_ratings (music_id, user_id, rating) VALUES
(1, 2, 5), (2, 2, 5);

SELECT 'Clean Database Created Successfully!' AS Status;
