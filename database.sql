-- SchoolLife database
CREATE DATABASE IF NOT EXISTS school_activities_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_activities_db;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  category_id INT NOT NULL,
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (name, description) VALUES
('School News', 'Announcements and important news from our school.'),
('Sports', 'Matches, trainings and sports day results.'),
('Trips & Clubs', 'School trips and student club activities.');

INSERT INTO posts (title, content, category_id, status) VALUES
('New Library Opens', 'Our school library opened today with over 500 new books. Students can borrow two books every week. The librarian invites everyone to visit.', 1, 'published'),
('Sports Day Winners', 'Grade 3 won the relay race on Sports Day. Everyone cheered loudly for the runners. Medals were given in the school yard.', 2, 'published'),
('Zoo Trip Next Week', 'Grade 3 will visit the city zoo next Tuesday. Students must bring lunch and a water bottle. Please return the permission slip on time.', 3, 'published'),
('Science Club Starts', 'The Science Club will meet every Thursday after school. Students will do fun experiments with water and magnets. New members are welcome.', 3, 'published'),
('Football Team Practice', 'The school football team practices on Monday and Wednesday. Players should wear sports shoes. The first match is next month.', 2, 'draft'),
('Parents Meeting', 'A parents meeting will be held on Friday at 5 PM. Teachers will talk about student progress. Tea will be served in the hall.', 1, 'published');
