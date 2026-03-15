CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(100)
);

CREATE TABLE posts (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
media VARCHAR(200),
caption TEXT
);

CREATE TABLE likes (
id INT AUTO_INCREMENT PRIMARY KEY,
post_id INT,
user_id INT
);

CREATE TABLE comments (
id INT AUTO_INCREMENT PRIMARY KEY,
post_id INT,
user_id INT,
text TEXT
);

/* Default Login User */

INSERT INTO users (username,password)
VALUES ('alone', '$2y$10$3m4W0Yg9X7g7q6V9VbTzA.dTq0O2xYQ5m2K6h5C6w6y1XjZs4d2eG');