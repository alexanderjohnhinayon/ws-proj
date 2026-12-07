USE pangutanabai;

UPDATE ai_settings
SET replies_per_question = 4
WHERE id = 1 AND replies_per_question BETWEEN 1 AND 3;
