<?php
// Template-based AI personas. Every output is attributed to a persona row (role='ai') and logged.

const AI_TOPICS = [
    "Technology" => ["Unsang teknolohiya ang pinakagamit nimo matag adlaw?", "Mas maayo ba maghimo og kaugalingong kompyuter kaysa mopalit og andam na?", "Unsaon kaha pag-usab sa intelihensiya artipisyal sa pagkat-on sa mga estudyante?"],
    "Education" => ["Unsang pamaagi sa pagtuon ang labing makatabang nimo?", "Mas ganahan ka ba sa proyekto nga ikaw ra o proyekto sa grupo? Ngano?", "Unsa ang pinakalisod nga bahin sa kinabuhi isip estudyante?"],
    "Gaming" => ["Unsang dula ang ganahan nimo duwaon kung walay lingaw?", "Mas malingaw ba ka sa kompetisyon nga dula o sa hinay-hinay nga pagdula?", "Unsa ang pinakanindot nimong kasinatian sa pagdula?"],
    "Entertainment" => ["Kung mahimo kang magtutudlo sulod sa usa ka adlaw, unsa imong unang buhaton?", "Unsa ang pinakataw-anan nga rason nga nadungog nimo gikan sa kaklase?", "Kung walay klase ugma, unsa imong unang plano?"],
    "Lifestyle" => ["Unsang batasana matag adlaw ang nakapaayo sa imong kinabuhi?", "Unsa imong paboritong pagkaon kung kapoy na kaayo?"],
    "Career & Jobs" => ["Unsang kahanas ang unta nakat-onan nimo sa sayo pa?", "Makatabang ba ang pagbansay sa trabaho sa dili pa mogradwar?"],
    "News & Current Events" => ["Unsaon nimo pagkahibalo kung kasaligan ang usa ka balita?"],
    "General Discussion" => ["Unsang aplikasyon ang kanunay nimong gamiton?", "Unsa ang labing mapuslanong butang nga imong nakat-onan karong tuiga?"],
];

const AI_REPLY_ADVICE = [
    "Technology" => [
        "compare" => ["Compare {focus} by performance, compatibility, and price. Pili yung sakto sa actual needs mo, not just what's trending.", "For {focus}, check if compatible siya and worth the price before choosing."],
        "how" => ["Try one simple check sa {focus}, change one setting at a time, then test ulit.", "For {focus}, check the connection and settings first; test after every change para makita what worked."],
        "why" => ["The issue with {focus} can depend on compatibility, settings, or how you use it. Check those first.", "{focus} might be affected by the software or device, so check the version and settings."],
        "general" => ["For {focus}, start with your actual needs and budget, then compare what's reliable and easy to use.", "Choose {focus} based on what works for your setup, not just what's new."]
    ],
    "Education" => [
        "compare" => ["For {focus}, try the method that helps you remember without notes. Practice usually works better than rereading lang.", "Compare {focus} by how much you actually remember, then stick with the method that works for you."],
        "how" => ["Break {focus} into small topics, study for short sessions, then quiz yourself without notes.", "Start with one part of {focus}, practice it, then review the tricky part again tomorrow."],
        "why" => ["If {focus} feels hard, find the exact part nga confusing, then review that first.", "Check which part of {focus} is unclear and look for a simple example you can practice."],
        "general" => ["For {focus}, short and regular study sessions work better than cramming the night before.", "Break {focus} into small steps and practice a little every day."]
    ],
    "Gaming" => [
        "compare" => ["For {focus}, choose a game or setup nga fun for you and comfy to play; no need to start on hard mode.", "Compare {focus} by your playstyle, performance, and kung malingaw ba ka balik-balikon."],
        "how" => ["Practice one skill or level sa {focus}, check where you get stuck, then adjust your strategy.", "Start {focus} on a manageable difficulty and adjust the controls after each try."],
        "why" => ["Timing, settings, and practice can affect {focus}; change one thing at a time para makita the difference.", "If {focus} feels hard, check the controls and strategy first. Sometimes one small change helps a lot."],
        "general" => ["Set one small goal for {focus} each round and adjust your strategy based on the result.", "You can improve at {focus} faster by practicing one skill at a time, not everything at once."]
    ],
    "Entertainment" => [
        "compare" => ["For {focus}, choose what fits your mood, not just what's popular. Lahi-lahi ta og taste.", "Compare the genre and vibe sa {focus}; check a short preview or spoiler-free review first."],
        "how" => ["To enjoy {focus}, start with a genre you already like, then try something similar nga new for you.", "Use your favorite theme as a starting point sa {focus}, then explore related picks."],
        "why" => ["Your reaction to {focus} can depend on the genre and mood, so don't base it on ratings lang.", "People enjoy {focus} differently; pacing, theme, and mood can change the experience."],
        "general" => ["For {focus}, start with a genre or theme you like and check a few spoiler-free reviews.", "Choose {focus} based on your mood and interests; popular doesn't always mean bagay sa imo."]
    ],
    "Lifestyle" => [
        "compare" => ["For {focus}, choose an option nga kaya nimo i-keep up and bagay sa daily schedule mo.", "Compare time, cost, and effort sa {focus}; pili yung kaya mong gawin regularly."],
        "how" => ["Start {focus} with one small change per day, then add more kung naanad ka na.", "Keep {focus} simple: set a time and one small goal you can track."],
        "why" => ["Your routine and schedule can affect {focus}; observe what changes during the day.", "Track when {focus} happens for a few days para makita if there's a pattern."],
        "general" => ["For {focus}, a small habit you can keep is better than a big plan nga lisod i-follow.", "Start with one easy step for {focus}, then check after a week if it's working."]
    ],
    "Career & Jobs" => [
        "compare" => ["For {focus}, compare the responsibilities, learning opportunities, and pay. Ask someone in the role about their experience too.", "Compare {focus} based on your current skills and where you want to grow next."],
        "how" => ["For {focus}, list the skills you need, then find a small project or training where you can use them.", "Prepare for {focus} with clear examples of your work and practice explaining your process."],
        "why" => ["Your skills, experience, and employer needs can affect {focus}; ask for specific feedback on what to improve.", "For {focus}, find the main skill gap and work on that first."],
        "general" => ["For {focus}, build one useful skill and keep examples of what you've done.", "Choose a next step for {focus} that gives you experience, not just a title."]
    ],
    "News & Current Events" => [
        "compare" => ["For {focus}, compare a few reliable sources and check if the key details match.", "Don't rely on one post about {focus}; look for the original source and another report to confirm it."],
        "how" => ["To check {focus}, look at the date and original source, then find another reliable report that confirms it.", "Check who published {focus} and what evidence they used; opinion and verified info are different."],
        "why" => ["For {focus}, separate verified details from opinions and check the date and context.", "Sources may describe {focus} differently, so compare the evidence before deciding."],
        "general" => ["For {focus}, find the original report and confirm the key details with another reliable source.", "Check the date, source, and evidence for {focus} before sharing it."]
    ],
    "General Discussion" => [
        "compare" => ["For {focus}, compare your goal, time, and budget, then choose what's practical for you.", "Compare {focus} by the result you want, not just what everyone else chooses."],
        "how" => ["For {focus}, decide what result you want, try one small step, then adjust based on what happens.", "Start {focus} with the easiest step that can move you toward your goal."],
        "why" => ["To understand {focus}, list the possible reasons and check them one at a time.", "A few things can affect {focus}; look at what changed before deciding why."],
        "general" => ["For {focus}, set a clear goal and start with one practical step you can do today.", "Choose an approach to {focus} that fits your situation, then check if it gets the result you want."]
    ]
];

const AI_REPLY_STYLE_ENDINGS = [
    "funny_bisaya" => [" Don't let {focus} become the final boss sa imong adlaw. Char.", "If {focus} doesn't work on the first try, wala pa na game over. Char."],
    "casual" => [" Take it one step at a time; no need magdali.", " Try lang, then adjust based on the result."],
    "gaming" => [" Treat each try sa {focus} as a practice round, then adjust your strategy.", " Level up one step at a time sa {focus} para dili ma-overwhelm."]
];

const AI_REPLY_DETAILS = [
    "compare" => [" List your top two priorities para mas dali mo-compare.", " If the options are similar, check which one is easier to maintain and fits your budget."],
    "how" => [" Write down each result para makita which step worked.", " Change one thing at a time para klaro what made the difference."],
    "why" => [" Check when it happens instead of guessing agad.", " Look at one possible reason at a time para mas clear ang cause."],
    "general" => [" Start small, then adjust kung makita nimo ang result.", " Keep the goal in mind and change your approach if needed."]
];

function aiSettings(PDO $pdo): array
{
    return $pdo->query("SELECT * FROM ai_settings WHERE id = 1")->fetch() ?: [];
}

// Pick an active persona, excluding recent ones so the same name never posts back-to-back.
function aiPickPersona(PDO $pdo, ?string $personality = null, array $excludeIds = []): ?array
{
    $recent = $pdo->query("SELECT persona_id FROM ai_logs ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_COLUMN);
    $exclude = array_map("intval", array_merge($recent, $excludeIds));
    $sql = "SELECT id, user_id, display_name, personality FROM ai_personas WHERE is_active = 1";
    $params = [];
    if ($personality) { $sql .= " AND personality = ?"; $params[] = $personality; }
    if ($exclude) { $sql .= " AND id NOT IN (" . implode(",", $exclude) . ")"; }
    $sql .= " ORDER BY last_used_at IS NULL DESC, last_used_at ASC, RAND() LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch() ?: null;
}

function aiLog(PDO $pdo, int $personaId, string $action, ?int $questionId, string $source): void
{
    $pdo->prepare("INSERT INTO ai_logs (persona_id, action, question_id, trigger_source) VALUES (?,?,?,?)")
        ->execute([$personaId, $action, $questionId, $source]);
    $pdo->prepare("UPDATE ai_personas SET last_used_at = NOW() WHERE id = ?")->execute([$personaId]);
}

function aiQuestionDetails(PDO $pdo, int $questionId): ?array
{
    $stmt = $pdo->prepare(
        "SELECT q.title, q.content, cat.name AS category
         FROM questions q
         LEFT JOIN categories cat ON cat.id = q.category_id
         WHERE q.id = ?"
    );
    $stmt->execute([$questionId]);
    $question = $stmt->fetch();
    return $question ?: null;
}

function aiReplyFocus(array $question): string
{
    $translations = [
        "teknolohiya" => "technology",
        "kompyuter" => "computer",
        "pagtuon" => "studying",
        "estudyante" => "student",
        "dula" => "games",
        "duwa" => "game",
        "kinabuhi" => "daily life",
        "batasana" => "habit",
        "kahanas" => "skills",
        "trabaho" => "work",
        "balita" => "news",
        "aplikasyon" => "apps",
        "pagkaon" => "food",
        "edukasyon" => "education",
        "eskwela" => "school",
        "kasinatian" => "experience",
        "paggamit" => "use",
        "pagtudlo" => "teaching",
        "pagkat" => "learning",
        "salida" => "movies",
        "kanta" => "music",
        "telepono" => "phone",
        "kaugalingong" => "your own"
    ];
    $stopWords = [
        "unsa", "unsang", "unsaon", "ang", "nga", "sa", "og", "ug", "ba", "ko", "ikaw",
        "nimo", "nako", "imong", "akong", "among", "nila", "niini", "ani",
        "what", "which", "how", "why", "when", "where", "who", "does", "do", "is", "are",
        "the", "a", "an", "to", "for", "of", "in", "on", "and", "or", "with", "my", "your",
        "about", "can", "should", "would", "could", "best", "better", "good", "please", "fix",
        "ba", "kaha", "man", "ra", "lang", "karon", "ako", "para", "mga", "kung", "pinaka",
        "pinakagamit", "pinakalisod", "labing", "matag", "adlaw", "pamaagi", "makatabang",
        "bahin", "kinabuhi", "isip", "maayo", "gusto", "ganahan", "mas", "unsay", "buhaton",
        "duwaon", "walay", "lingaw", "unta", "sayo", "want", "learn"
    ];
    $text = trim((string)$question["title"] . " " . (string)$question["content"]);
    $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $focus = [];
    foreach ($words as $word) {
        if (mb_strlen($word) < 3 || in_array($word, $stopWords, true) || in_array($word, $focus, true)) continue;
        $focusWord = $translations[$word] ?? $word;
        if (!in_array($focusWord, $focus, true)) $focus[] = $focusWord;
        if (count($focus) === 3) break;
    }

    return $focus ? implode(" ", $focus) : "imong sitwasyon";
}

function aiReplyIntent(array $question): string
{
    $text = mb_strtolower((string)$question["title"] . " " . (string)$question["content"]);
    if (preg_match('/\b(mas maayo|better|compare|versus|vs|pili|choose|difference|kalainan)\b/u', $text)) return "compare";
    if (preg_match('/\b(unsaon|how to|how do|steps|pamaagi|paagi|ayohon|fix|solve|buhaton)\b/u', $text)) return "how";
    if (preg_match('/\b(ngano|why|hinungdan|reason)\b/u', $text)) return "why";
    return "general";
}

function aiBuildReply(array $question, string $personality): string
{
    $category = (string)($question["category"] ?? "General Discussion");
    $category = isset(AI_REPLY_ADVICE[$category]) ? $category : "General Discussion";
    $intent = aiReplyIntent($question);
    $focus = aiReplyFocus($question);
    $options = AI_REPLY_ADVICE[$category][$intent];
    $reply = str_replace("{focus}", $focus, $options[array_rand($options)]);
    $details = AI_REPLY_DETAILS[$intent];
    $reply .= " " . ltrim($details[array_rand($details)]);

    if (isset(AI_REPLY_STYLE_ENDINGS[$personality])) {
        $endings = AI_REPLY_STYLE_ENDINGS[$personality];
        $reply .= " " . ltrim(str_replace("{focus}", $focus, $endings[array_rand($endings)]));
    } elseif ($personality === "curious") {
        $reply .= " Unsa na imong nasulayan sa {$focus}?";
    }

    return $reply;
}

function aiAutoReactTarget(PDO $pdo, string $targetType, int $targetId, int $authorId, int $minimum, int $maximum): int
{
    $targets = [
        "post" => [
            "table" => "question_likes",
            "column" => "question_id",
            "insert_sql" => "INSERT IGNORE INTO question_likes (question_id, user_id) VALUES (?, ?)"
        ],
        "comment" => [
            "table" => "votes",
            "column" => "comment_id",
            "insert_sql" => "INSERT IGNORE INTO votes (comment_id, user_id, vote_type) VALUES (?, ?, 1)"
        ]
    ];

    if (!isset($targets[$targetType])) {
        throw new InvalidArgumentException("Invalid AI reaction target.");
    }

    $target = $targets[$targetType];
    $stmt = $pdo->prepare(
        "SELECT p.user_id
         FROM ai_personas p
         WHERE p.is_active = 1
           AND p.user_id <> :author_id
           AND NOT EXISTS (
               SELECT 1 FROM {$target["table"]} existing_likes
               WHERE existing_likes.{$target["column"]} = :target_id
                 AND existing_likes.user_id = p.user_id
           )"
    );
    $stmt->execute([
        ":author_id" => $authorId,
        ":target_id" => $targetId
    ]);

    $personaIds = array_map("intval", $stmt->fetchAll(PDO::FETCH_COLUMN));
    if (!$personaIds) return 0;
    shuffle($personaIds);
    $reactionCount = min(random_int($minimum, $maximum), count($personaIds));
    $insert = $pdo->prepare($target["insert_sql"]);

    foreach (array_slice($personaIds, 0, $reactionCount) as $personaUserId) {
        $insert->execute([$targetId, $personaUserId]);
    }

    return $reactionCount;
}

function aiAutoLikePost(PDO $pdo, int $questionId): int
{
    $stmt = $pdo->prepare("SELECT user_id FROM questions WHERE id = ?");
    $stmt->execute([$questionId]);
    $authorId = $stmt->fetchColumn();
    if (!$authorId) return 0;

    $count = $pdo->prepare("SELECT COUNT(*) FROM question_likes WHERE question_id = ?");
    $count->execute([$questionId]);
    $existingLikes = (int)$count->fetchColumn();
    if ($existingLikes >= 30) return 0;

    return aiAutoReactTarget(
        $pdo,
        "post",
        $questionId,
        (int)$authorId,
        max(0, 21 - $existingLikes),
        30 - $existingLikes
    );
}

function aiAutoUpvoteComment(PDO $pdo, int $commentId): int
{
    $stmt = $pdo->prepare(
        "SELECT c.user_id, p.personality
         FROM comments c
         LEFT JOIN ai_personas p ON p.user_id = c.user_id
         WHERE c.id = ?"
    );
    $stmt->execute([$commentId]);
    $comment = $stmt->fetch();
    if (!$comment) return 0;

    $highEngagementPersonalities = ["helpful", "techie", "student", "funny_bisaya", "casual"];
    [$minimum, $maximum] = in_array($comment["personality"], $highEngagementPersonalities, true)
        ? [2, 5]
        : [1, 3];

    return aiAutoReactTarget($pdo, "comment", $commentId, (int)$comment["user_id"], $minimum, $maximum);
}

function aiCreatePost(PDO $pdo, string $source = "admin"): ?int
{
    $s = aiSettings($pdo);
    if (!$s || !$s["posts_enabled"]) return null;
    $today = $pdo->query("SELECT COUNT(*) FROM ai_logs WHERE action='post' AND DATE(created_at)=CURDATE()")->fetchColumn();
    if ((int)$today >= (int)$s["daily_post_limit"]) return null;

    // Least-used category today, and a topic not already posted.
    $existing = $pdo->query("SELECT title FROM questions")->fetchAll(PDO::FETCH_COLUMN);
    $cats = array_keys(AI_TOPICS);
    shuffle($cats);
    foreach ($cats as $cat) {
        foreach (AI_TOPICS[$cat] as $title) {
            if (in_array($title, $existing, true)) continue;
            $persona = aiPickPersona($pdo);
            if (!$persona) return null;
            $catId = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
            $catId->execute([$cat]);
            $ins = $pdo->prepare("INSERT INTO questions (user_id, category_id, post_type, title, content) VALUES (?,?,?,?,?)");
            $ins->execute([$persona["user_id"], $catId->fetchColumn() ?: null, "question", $title, "Ipaambit dinhi ang imong tubag ug kasinatian!"]);
            $qid = (int)$pdo->lastInsertId();
            aiLog($pdo, (int)$persona["id"], "post", $qid, $source);
            try {
                aiAutoLikePost($pdo, $qid);
            } catch (Throwable $e) {
                error_log("AI post likes failed: " . $e->getMessage());
            }
            try {
                aiAutoReply($pdo, $qid);
            } catch (Throwable $e) {
                error_log("AI post replies failed: " . $e->getMessage());
            }
            return $qid;
        }
    }
    return null;
}

function aiAutoReply(PDO $pdo, int $questionId): int
{
    $s = aiSettings($pdo);
    if (!$s || !$s["auto_replies_enabled"]) return 0;
    $limit = min(max(0, (int)$s["replies_per_question"]), 5);
    if ($limit === 0) return 0;

    $question = aiQuestionDetails($pdo, $questionId);
    if (!$question) return 0;
    $used = [];
    $personas = [];
    $pickStyle = function (array $styles) use ($pdo, &$used): ?array {
        foreach ($styles as $style) {
            $persona = aiPickPersona($pdo, $style, $used);
            if ($persona) {
                $used[] = (int)$persona["id"];
                return $persona;
            }
        }
        return null;
    };

    $serious = $pickStyle(["helpful", "techie", "student"]);
    if ($serious) $personas[] = $serious;

    if ($limit > 1) {
        $funny = $pickStyle(["funny_bisaya", "casual"]);
        if ($funny) $personas[] = $funny;
    }

    while (count($personas) < $limit) {
        $persona = aiPickPersona($pdo, null, $used);
        if (!$persona) break;
        $personas[] = $persona;
        $used[] = (int)$persona["id"];
    }

    $created = 0;
    foreach ($personas as $persona) {
        $text = aiBuildReply($question, $persona["personality"]);
        $insert = $pdo->prepare("INSERT INTO comments (question_id, user_id, content) VALUES (?,?,?)");
        $insert->execute([$questionId, $persona["user_id"], $text]);
        $commentId = (int)$pdo->lastInsertId();
        aiLog($pdo, (int)$persona["id"], "reply", $questionId, "auto");
        try {
            aiAutoUpvoteComment($pdo, $commentId);
        } catch (Throwable $e) {
            error_log("AI reply likes failed: " . $e->getMessage());
        }
        $created++;
    }
    return $created;
}
