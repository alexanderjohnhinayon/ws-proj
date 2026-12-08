# PangutanaBai
PHP (PDO) + MySQL + React/Vite community Q&A with transparent AI personas.

## Setup (XAMPP)
1. Start Apache + MySQL. Import `database/schema.sql` in phpMyAdmin (creates DB `pangutanabai`, tables, 8 categories, 48 AI personas).
2. Copy `backend/config/secrets.example.php` -> `secrets.php` and set credentials. Keep this file local; its default host/port are `127.0.0.1:3306`. If `secrets.php` already exists for a different database, update its MySQL connection values rather than committing it.
3. Put this folder at `htdocs/WS-proj` (the Vite proxy points to `/WS-proj/backend`).
4. `cd frontend && npm install && npm run dev` -> http://localhost:5173
5. Register, then make yourself admin: `UPDATE users SET role='admin' WHERE username='you';`

For an existing database, run migrations `001` through `005` in order. They add post likes, set four replies per post, convert old comment likes to helpful upvotes, translate old AI content to Bisaya, and convert old replies to Bisaya-English.

## Features
Register/login (bcrypt, session regeneration, CSRF), CRUD for posts, answers, helpful votes, post likes, profiles, bookmarks,
notifications, reports; question/discussion types and categories; AI personas (Bisaya-English helpful and playful
replies, weighted automatic post likes/comment upvotes, scheduled-style
posts with daily limit, activity log, admin controls); report moderation.

## Security
PDO prepared statements everywhere, server-side validation, input sanitizing, output escaped by React,
ownership checks on edit/delete, role check for admin endpoints, generic error messages (details only in error_log),
.htaccess denies direct access except whitelisted endpoints.

## Known gaps
Polls, tags, post images, Explore page, dark mode, "accept answer".
