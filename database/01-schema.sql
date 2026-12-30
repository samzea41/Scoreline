CREATE TABLE teams (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL UNIQUE,
    badge VARCHAR(5) NOT NULL UNIQUE
);

CREATE TABLE matches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    played_on DATE NOT NULL,
    venue VARCHAR(150) NOT NULL,
    team_a_id INT UNSIGNED NOT NULL,
    team_b_id INT UNSIGNED NOT NULL,
    status ENUM('scheduled', 'live', 'final') NOT NULL DEFAULT 'scheduled',
    is_forfeit BOOLEAN NOT NULL DEFAULT FALSE,
    score_note VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (team_a_id) REFERENCES teams(id),
    FOREIGN KEY (team_b_id) REFERENCES teams(id),
    CHECK (team_a_id <> team_b_id)
);

-- points_a belongs to team_a_id, points_b to team_b_id.
CREATE TABLE sets (
    match_id INT UNSIGNED NOT NULL,
    set_number TINYINT UNSIGNED NOT NULL,
    points_a TINYINT UNSIGNED NOT NULL DEFAULT 0,
    points_b TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (match_id, set_number),
    FOREIGN KEY (match_id) REFERENCES matches(id),
    CHECK (set_number BETWEEN 1 AND 3)
);

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE job_runs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job VARCHAR(50) NOT NULL,
    started_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    finished_at DATETIME DEFAULT NULL,
    status ENUM('running', 'ok', 'problems', 'failed') NOT NULL DEFAULT 'running',
    message TEXT
);
