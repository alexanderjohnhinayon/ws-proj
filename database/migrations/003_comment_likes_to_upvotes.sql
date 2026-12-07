USE pangutanabai;

SET @has_comment_likes = (
  SELECT COUNT(*)
  FROM information_schema.tables
  WHERE table_schema = DATABASE() AND table_name = 'comment_likes'
);

SET @migrate_comment_likes = IF(
  @has_comment_likes > 0,
  'INSERT IGNORE INTO votes (comment_id, user_id, vote_type) SELECT comment_id, user_id, 1 FROM comment_likes',
  'SELECT 1'
);

PREPARE migrate_stmt FROM @migrate_comment_likes;
EXECUTE migrate_stmt;
DEALLOCATE PREPARE migrate_stmt;

DROP TABLE IF EXISTS comment_likes;
