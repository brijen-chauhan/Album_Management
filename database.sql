-- Album Management: MySQL / MariaDB schema (rebuilt from the PHP source)
CREATE DATABASE IF NOT EXISTS album_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE album_management;

CREATE TABLE IF NOT EXISTS admin (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  email_id    VARCHAR(150) NOT NULL UNIQUE,
  password_id VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_master (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(100) NOT NULL,
  contact  VARCHAR(20),
  gender   VARCHAR(20),
  email    VARCHAR(150) NOT NULL UNIQUE,
  address  TEXT,
  password VARCHAR(255) NOT NULL,
  status   TINYINT(1) NOT NULL DEFAULT 0   -- 1 = approved by admin
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS albums (
  album_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  album_name VARCHAR(200) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES user_master(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS photos (
  photo_id    INT AUTO_INCREMENT PRIMARY KEY,
  album_id    INT NOT NULL,
  photo_path  VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (album_id) REFERENCES albums(album_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS album_shares (
  share_id            INT AUTO_INCREMENT PRIMARY KEY,
  album_id            INT NOT NULL,
  owner_id            INT NOT NULL,
  shared_with_user_id INT NOT NULL,
  shared_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at          DATETIME NULL,
  status              ENUM('active','expired') NOT NULL DEFAULT 'active',
  FOREIGN KEY (album_id) REFERENCES albums(album_id) ON DELETE CASCADE,
  FOREIGN KEY (owner_id) REFERENCES user_master(id) ON DELETE CASCADE,
  FOREIGN KEY (shared_with_user_id) REFERENCES user_master(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS photo_shares (
  share_id            INT AUTO_INCREMENT PRIMARY KEY,
  photo_id            INT NOT NULL,
  album_id            INT NOT NULL,
  owner_id            INT NOT NULL,
  shared_with_user_id INT NOT NULL,
  shared_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  share_token         VARCHAR(64),
  expires_at          DATETIME NULL,
  status              ENUM('active','expired') NOT NULL DEFAULT 'active',
  FOREIGN KEY (photo_id) REFERENCES photos(photo_id) ON DELETE CASCADE,
  FOREIGN KEY (album_id) REFERENCES albums(album_id) ON DELETE CASCADE,
  FOREIGN KEY (owner_id) REFERENCES user_master(id) ON DELETE CASCADE,
  FOREIGN KEY (shared_with_user_id) REFERENCES user_master(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcements (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  content    TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS competitions (
  competition_id INT AUTO_INCREMENT PRIMARY KEY,
  title          VARCHAR(200) NOT NULL,
  description    TEXT,
  `date`         DATE NOT NULL,
  is_published   TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS competition_entries (
  entry_id       INT AUTO_INCREMENT PRIMARY KEY,
  competition_id INT NOT NULL,
  user_id        INT NOT NULL,
  user_name      VARCHAR(100) NOT NULL,
  photo_path     VARCHAR(255) NOT NULL,
  uploaded_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (competition_id) REFERENCES competitions(competition_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES user_master(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- To create an admin login, edit and uncomment:
-- INSERT INTO admin (email_id, password_id) VALUES ('you@example.com', 'your-password');
