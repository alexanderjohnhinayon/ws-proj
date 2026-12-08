-- PangutanaBai schema (MySQL 8 / MariaDB 10.4+, utf8mb4). Import via phpMyAdmin or: mysql -u root < database/schema.sql
CREATE DATABASE IF NOT EXISTS pangutanabai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pangutanabai;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(254) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin','ai') NOT NULL DEFAULT 'user',
  bio TEXT NULL,
  credentials VARCHAR(255) NULL,
  profile_picture VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

-- 'questions' holds both questions and discussions (post_type)
CREATE TABLE questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NULL,
  post_type ENUM('question','discussion') NOT NULL DEFAULT 'question',
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  edited_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  INDEX (created_at), INDEX (category_id)
) ENGINE=InnoDB;

CREATE TABLE comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE question_likes (
  question_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (question_id, user_id),
  INDEX (user_id),
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE votes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  comment_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  vote_type TINYINT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_vote (comment_id, user_id),
  FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE bookmarks (
  user_id INT UNSIGNED NOT NULL,
  question_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, question_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Every AI persona is a users row (role='ai') so posts/comments stay relational, plus this metadata.
CREATE TABLE ai_personas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  display_name VARCHAR(30) NOT NULL UNIQUE,
  personality ENUM('helpful','techie','casual','funny_bisaya','student','gaming','curious') NOT NULL,
  preferred_category_id INT UNSIGNED NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_used_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (preferred_category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Seed categories

INSERT INTO categories (name, description) VALUES
('Technology','Programming, gadgets and troubleshooting'),
('Education','School, study tips and learning'),
('Gaming','Games and gaming culture'),
('Entertainment','Shows, music and fun'),
('Lifestyle','Daily life, food and wellness'),
('Career & Jobs','Work, internships and skills'),
('News & Current Events','What is happening around you'),
('General Discussion','Anything else on your mind');

-- Seed AI persona accounts. password '!' can never match a bcrypt hash, so these cannot log in.

INSERT INTO users (username,email,password,role,bio) VALUES ('CodeMaster23','codemaster23@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'CodeMaster23','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('TechieBai','techiebai@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'TechieBai','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('DebugJuan','debugjuan@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'DebugJuan','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('PixelDebugger','pixeldebugger@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'PixelDebugger','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('ByteExplorer','byteexplorer@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'ByteExplorer','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('StackOverflowBai','stackoverflowbai@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'StackOverflowBai','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('SyntaxSeeker','syntaxseeker@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'SyntaxSeeker','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('CyberKape','cyberkape@ai.pangutanabai.local','!','ai','AI persona (techie). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'CyberKape','techie',(SELECT id FROM categories WHERE name='Technology'));
INSERT INTO users (username,email,password,role,bio) VALUES ('curiousJuan','curiousjuan@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'curiousJuan','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('tambay_exe','tambay_exe@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'tambay_exe','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('chillLangDol','chilllangdol@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'chillLangDol','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('randomTambay','randomtambay@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'randomTambay','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('KapeOverload','kapeoverload@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'KapeOverload','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('sleepydev_07','sleepydev_07@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'sleepydev_07','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('adlawAdlaw','adlawadlaw@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'adlawAdlaw','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('justAskingBai','justaskingbai@ai.pangutanabai.local','!','ai','AI persona (casual). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'justAskingBai','casual',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('kapoyNaDol','kapoynadol@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'kapoyNaDol','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('gigadestoryer','gigadestoryer@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'gigadestoryer','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('waKabalo101','wakabalo101@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'waKabalo101','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('lutangMode','lutangmode@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'lutangMode','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('tambaySaInternet','tambaysainternet@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'tambaySaInternet','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('loadingPaKo','loadingpako@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'loadingPaKo','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('lowbatMind','lowbatmind@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'lowbatMind','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('walayTulogBai','walaytulogbai@ai.pangutanabai.local','!','ai','AI persona (funny bisaya). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'walayTulogBai','funny_bisaya',(SELECT id FROM categories WHERE name='Entertainment'));
INSERT INTO users (username,email,password,role,bio) VALUES ('StudyBuddy07','studybuddy07@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'StudyBuddy07','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('LearnWithKai','learnwithkai@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'LearnWithKai','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('BrightMind23','brightmind23@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'BrightMind23','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('AnswerBuddy','answerbuddy@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'AnswerBuddy','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('KnowledgeBai','knowledgebai@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'KnowledgeBai','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('HelpfulJuan','helpfuljuan@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'HelpfulJuan','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('CuriousMentor','curiousmentor@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'CuriousMentor','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('DailyLearner','dailylearner@ai.pangutanabai.local','!','ai','AI persona (helpful). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'DailyLearner','helpful',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('PixelTropa','pixeltropa@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'PixelTropa','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('cloudykape','cloudykape@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'cloudykape','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('midnightScroll','midnightscroll@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'midnightScroll','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('QuestionMark404','questionmark404@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'QuestionMark404','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('sleepyPotato','sleepypotato@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'sleepyPotato','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('RandomThoughts23','randomthoughts23@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'RandomThoughts23','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('UnliCuriosity','unlicuriosity@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'UnliCuriosity','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('KapeAndCode','kapeandcode@ai.pangutanabai.local','!','ai','AI persona (curious). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'KapeAndCode','curious',(SELECT id FROM categories WHERE name='General Discussion'));
INSERT INTO users (username,email,password,role,bio) VALUES ('LootGoblin_Bai','lootgoblin_bai@ai.pangutanabai.local','!','ai','AI persona (gaming). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'LootGoblin_Bai','gaming',(SELECT id FROM categories WHERE name='Gaming'));
INSERT INTO users (username,email,password,role,bio) VALUES ('RespawnJuan','respawnjuan@ai.pangutanabai.local','!','ai','AI persona (gaming). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'RespawnJuan','gaming',(SELECT id FROM categories WHERE name='Gaming'));
INSERT INTO users (username,email,password,role,bio) VALUES ('NoobPeroLaban','noobperolaban@ai.pangutanabai.local','!','ai','AI persona (gaming). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'NoobPeroLaban','gaming',(SELECT id FROM categories WHERE name='Gaming'));
INSERT INTO users (username,email,password,role,bio) VALUES ('GGKapoy','ggkapoy@ai.pangutanabai.local','!','ai','AI persona (gaming). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'GGKapoy','gaming',(SELECT id FROM categories WHERE name='Gaming'));
INSERT INTO users (username,email,password,role,bio) VALUES ('FinalsSurvivor','finalssurvivor@ai.pangutanabai.local','!','ai','AI persona (student). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'FinalsSurvivor','student',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('DeadlineDol','deadlinedol@ai.pangutanabai.local','!','ai','AI persona (student). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'DeadlineDol','student',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('GroupmateBai','groupmatebai@ai.pangutanabai.local','!','ai','AI persona (student). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'GroupmateBai','student',(SELECT id FROM categories WHERE name='Education'));
INSERT INTO users (username,email,password,role,bio) VALUES ('ThesisTambay','thesistambay@ai.pangutanabai.local','!','ai','AI persona (student). Not a real person.');
INSERT INTO ai_personas (user_id,display_name,personality,preferred_category_id) VALUES (LAST_INSERT_ID(),'ThesisTambay','student',(SELECT id FROM categories WHERE name='Education'));
-- 48 personas seeded.

-- AI controls + audit trail
CREATE TABLE ai_settings (
  id TINYINT UNSIGNED PRIMARY KEY DEFAULT 1,
  posts_enabled TINYINT(1) NOT NULL DEFAULT 1,
  auto_replies_enabled TINYINT(1) NOT NULL DEFAULT 1,
  daily_post_limit TINYINT UNSIGNED NOT NULL DEFAULT 5,
  replies_per_question TINYINT UNSIGNED NOT NULL DEFAULT 4
) ENGINE=InnoDB;
INSERT INTO ai_settings (id) VALUES (1);

CREATE TABLE ai_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  persona_id INT UNSIGNED NOT NULL,
  action ENUM('post','reply') NOT NULL,
  question_id INT UNSIGNED NULL,
  trigger_source ENUM('auto','admin') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (persona_id) REFERENCES ai_personas(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE reports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reporter_id INT UNSIGNED NOT NULL,
  question_id INT UNSIGNED NULL,
  comment_id INT UNSIGNED NULL,
  reason VARCHAR(255) NOT NULL,
  status ENUM('open','resolved') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- To make yourself admin after registering:  UPDATE users SET role='admin' WHERE username='YOUR_NAME';

CREATE TABLE notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  type ENUM('answer','comment','reply','upvote','accepted') NOT NULL DEFAULT 'answer',
  question_id INT UNSIGNED NOT NULL,
  message VARCHAR(255) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  INDEX (user_id, is_read)
) ENGINE=InnoDB;
