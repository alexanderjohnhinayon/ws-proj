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

const AI_REPLY_COMPLAINT = [
    "Kasabot ko nga makalagot ang {focus}. Ilaraw unsay nahitabo ug pangayo og klarong solusyon sa tawo nga makatabang.",
    "Valid ra nga ma-frustrate ka sa {focus}. Kung init pa ang ulo, pahuway sa; unya isulti ang problema ug unsay gusto nimong mausab."
];

const AI_REPLY_STYLE_ENDINGS = [
    "funny_bisaya" => [" Don't let {focus} become the final boss sa imong adlaw. Char.", "If {focus} doesn't work on the first try, wala pa na game over. Char."],
    "casual" => [" Take it one step at a time; no need magdali.", " Try lang, then adjust based on the result."],
    "gaming" => [" Treat each try sa {focus} as a practice round, then adjust your strategy.", " Level up one step at a time sa {focus} para dili ma-overwhelm."]
];

const AI_REPLY_LEADS = [
    "compare" => [
        "Sa {focus}, klaroha una unsay resulta nga gusto nimo.",
        "Ayaw pilia ang {focus} tungod lang kay sikat; tan-awa unsay bagay sa imong sitwasyon.",
        "Kung mahimo, testingi usa ang mga option sa {focus} aron naa kay actual basis.",
        "Pangayo og kasinatian sa tawo nga nakasuway na sa {focus}, unya ikumpara sa imong needs.",
        "Pili og duha ka priority para sa {focus}, unya timbang-timbanga matag option."
    ],
    "how" => [
        "Sa {focus}, sugdi sa pinakasayon nga lakang ug testingi una kung mo-work.",
        "Bahina ang {focus} sa gagmay nga steps aron sayon makita asa ka na-stuck.",
        "Ayaw usba daghang butang sa {focus} dungan; usa-usa lang aron mahibaw-an unsay ni-epekto.",
        "Tan-awa una unsay naa na nimo para sa {focus}, dayon pilia ang sunod nga praktikal nga lakang.",
        "Kung naa kay specific nga parte sa {focus} nga libog, sugdi didto imbis sulbaron tanan dungan."
    ],
    "why" => [
        "Aron masabtan ang {focus}, hinumdumi unsay nausab sa wala pa nagsugod ang problema.",
        "Ayaw sa pagtagna sa hinungdan sa {focus}; susiha ang mga posibilidad tagsa-tagsa.",
        "Ikumpara ang {focus} sa panahon nga okay pa kini aron makita unsay kalainan.",
        "Pangitaa ang ebidensya bahin sa {focus} ug ilahi ang nahibaw-an sa imong mga duda.",
        "Kung kanunay mahitabo ang {focus}, timan-i kanus-a kini magsugod aron makit-an ang pattern."
    ],
    "difficulty" => [
        "Para sa {focus}, ilahi una ang imong nasabtan sa part nga makalibog.",
        "Kung na-stuck ka sa {focus}, pagpili og usa ka gamay nga problema nga masulbad karon.",
        "Ayaw pugsa nga mahuman dayon ang {focus}; pahuway gamay ug balik sa usa ka step matag higayon.",
        "Mas sayon atubangon ang {focus} kung masayran ang eksaktong part nga naglisod.",
        "Kung i-share nimo unsang parte sa {focus} ang lisod, mas mahatagan ka og specific nga sunod nga lakang."
    ],
    "complaint" => [
        "Kasabot ko nga makalagot ang {focus}; importante nga klaro unsay nahitabo ug unsay solusyon nga imong gipangayo.",
        "Valid ra nga ma-frustrate ka sa {focus}; isulti ang detalye sa tawo o provider nga makatabang.",
        "Kung init pa imong ulo tungod sa {focus}, pahuway sa kadiyot una mo-atubang sa problema.",
        "Ilista unsay nahitabo sa {focus} ug unsay gusto nimong mausab aron klaro ang sunod nga lakang.",
        "Kung naa kay dugang detalye sa {focus}, mas makatabang ta pagpangita og tukmang solusyon."
    ],
    "general" => [
        "Sa {focus}, sugdi pinaagi sa pag-ila unsay pinaka-importante para nimo.",
        "Hunahunaa unsay gusto nimong makab-ot sa {focus} sa dili pa mopili og paagi.",
        "Usahay makatabang ang pagpaminaw sa laing kasinatian bahin sa {focus}, unya tan-awa kung angay ba sa imo.",
        "Pilia ang paagi sa {focus} nga mahimo nimo sa imong oras ug kahimtang karon.",
        "Kung makahatag ka og gamay pang detalye bahin sa {focus}, mas tukma ang ikatambag."
    ]
];

const AI_REPLY_DIFFICULTY = [
    "Technology" => [
        "Kung naay problema sa {focus}, i-check una ang connection ug settings. I-restart ang router o device, dayon testi usa-usa aron mahibaw-an asa gikan.",
        "Kung hinay o dili mo-work ang {focus}, siguroa ang connection ug sulayi og restart. Usba usa lang ka setting matag higayon para makita ang hinungdan."
    ],
    "Education" => [
        "Normal ra maglisod sa {focus}. Pangitaa ang exact nga lesson nga libog, pangutana sa teacher o classmate, unya sulayi og practice questions.",
        "Ayaw pugsa nga mahuman tanan sa usa ka gabii. Bahina ang {focus} sa gagmay nga study blocks ug sugdi sa pinakalisod nga topic."
    ],
    "Gaming" => [
        "Kung lisod ang {focus}, sugdi sa usa ka skill o level ug praktisi kana una; i-adjust ang controls kung kinahanglan.",
        "Normal ra mapildi sa {focus} samtang nagkat-on. Sulayi ang usa ka strategy matag round imbis usbon tanan dayon."
    ],
    "Entertainment" => [
        "Kung dili ka malingaw sa {focus}, basin dili lang bagay sa imong mood o genre. Sulayi og laing style nga ganahan nimo.",
        "Ayaw pugsa ang {focus} kung dili gyud para sa imo. Pangitaa ang genre o tema nga mas makalingaw nimo."
    ],
    "Lifestyle" => [
        "Kung lisod i-keep ang {focus}, sugdi sa gamay nga kausaban nga masulod sa imong adlaw-adlaw nga routine.",
        "Kasabot ko nga kapoy usahay ang {focus}. Pahulay gamay ug pili og usa ka manageable nga lakang nga mahimo nimo karon."
    ],
    "Career & Jobs" => [
        "Kung lisod ang {focus}, ilista ang skill o requirement nga nakapugong nimo ug pangitaa ang usa ka gamay nga paagi sa pag-practice niini.",
        "Ayaw hunahunaa nga kinahanglan kabalo na ka sa tanan bahin sa {focus}. Sugdi sa usa ka skill ug pangayo og klarong feedback."
    ],
    "News & Current Events" => [
        "Kung libog ang {focus}, i-check una ang orihinal nga tinubdan ug laing kasaligan nga report aron mabulag ang facts sa opinyon.",
        "Ayaw pagdali og conclude bahin sa {focus}. Tan-awa ang petsa, tinubdan, ug ebidensya usa-usa."
    ],
    "General Discussion" => [
        "Kasabot ko nga lisod ang {focus}. Unsa nga parte ang pinakabug-at? Sugdi sa usa ka gamay nga lakang samtang pangitaon nato ang mas klarong solusyon.",
        "Kung kapoy na ang {focus}, pahuway sa kadali ug pilia ang usa ka butang nga kaya nimong sulbaron una."
    ]
];

const AI_REPLY_FUNNY_ENDINGS = [
    "complaint" => [
        "Didto reklamo sa porpis, dol.",
        "Fakyo nemo.",
        "Didto reklamo sa porpis dol fekyo nemo hahah."
    ],
    "difficulty" => [
        "Reklamo lang sa, dol, pero mangita gihapon tag solusyon—dili ta kutob sa rant. Char.",
        "Ayaw kabalaka, dili ni final boss nga walay checkpoint. Pahuway sa, unya balik ta. Char."
    ],
    "compare" => [
        "Ayaw lang pagpa-coin toss, dol; basaha usa ang pros ug cons. Char.",
        "Kung parehas gihapon, bato-bato-pik? Joke ra—balika ang imong priorities."
    ],
    "how" => [
        "Usa-usa lang, dol, dili ni speedrun nga naay kalaban sa timer. Char.",
        "Kung dili mo-work ang first try, dili pasabot ikaw ang problema—basin tutorial pa ni. Char."
    ],
    "why" => [
        "Imbestigador sa ta, dol; ayaw sa i-blame ang multo sa Wi-Fi. Char.",
        "Pangitaa ang clue usa-usa, ayaw dayon pag-conclude nga gi-curse na. Char."
    ],
    "general" => [
        "Reklamo lang sa, dol, pero mangita gihapon tag solusyon—dili ta kutob sa rant. Char.",
        "Hinay-hinay lang, dol; dili ni kinahanglan ma-solve before mahurot ang kape. Char."
    ]
];

function aiSettings(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM ai_settings WHERE id = 1");
    $settings = $stmt->fetch();
    $stmt->closeCursor();
    return $settings ?: [];
}

// Pick an active persona, excluding recent ones so the same name never posts back-to-back.
function aiPickPersona(PDO $pdo, ?string $personality = null, array $excludeIds = []): ?array
{
    $exclude = array_values(array_unique(array_filter(array_map("intval", $excludeIds), static function ($id) {
        return $id > 0;
    })));
    $sql = "SELECT id, user_id, display_name, personality
            FROM ai_personas
            WHERE is_active = 1
              AND id NOT IN (SELECT persona_id FROM ai_logs ORDER BY id DESC LIMIT 5)";
    $params = [];
    if ($personality) { $sql .= " AND personality = ?"; $params[] = $personality; }
    if ($exclude) { $sql .= " AND id NOT IN (" . implode(",", $exclude) . ")"; }
    $sql .= " ORDER BY last_used_at IS NULL DESC, last_used_at ASC, RANDOM() LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $persona = $stmt->fetch();
    $stmt->closeCursor();
    return $persona ?: null;
}

function aiLog(PDO $pdo, int $personaId, string $action, ?int $questionId, string $source): void
{
    $stmt = $pdo->prepare(
        "WITH logged AS (
            INSERT INTO ai_logs (persona_id, action, question_id, trigger_source)
            VALUES (?, ?, ?, ?)
            RETURNING persona_id
         )
         UPDATE ai_personas SET last_used_at = NOW()
         WHERE id = (SELECT persona_id FROM logged)"
    );
    $stmt->execute([$personaId, $action, $questionId, $source]);
    $stmt->closeCursor();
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
    $stmt->closeCursor();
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
        "duwaon", "walay", "lingaw", "unta", "sayo",                                 "want", "learn", "choose", "chosen", "choosing", "compare", "versus", "lisud", "lisod", "kapoy", "reklamo", "problema", "naglisod",
        "mag", "jud", "gyud", "kaayo", "dili", "di", "wala", "naay", "naa", "ni",
        "gana", "working", "work", "not", "hinay", "slow", "guba", "error", "issue",
        "yawa", "lagot", "sapot", "badtrip", "fakyo", "fekyo", "kuha", "nag", "saakong",
        "shout", "out", "kawatan", "kawatana", "nangawat", "gikawat", "nakawat"
    ];
    $text = trim((string)$question["title"] . " " . (string)$question["content"]);
    if (preg_match('/\b(mag\s+it|it course|information technology)\b/u', mb_strtolower($text))) return "IT";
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

function aiReplyCategory(array $question): string
{
    $category = trim((string)($question["category"] ?? ""));
    if ($category !== "" && $category !== "General Discussion" && isset(AI_REPLY_ADVICE[$category])) return $category;

    $text = mb_strtolower((string)$question["title"] . " " . (string)$question["content"]);
    $keywords = [
        "Technology" => '/\b(it course|mag it|information technology|programming|coding|computer|kompyuter|laptop|wifi|internet|software|technology|teknolohiya|phone|telepono|app|aplikasyon)\b/u',
        "Education" => '/\b(school|eskwela|skwela|study|pagtuon|magtuon|tuon|subject|math|mathematics|klase|class|exam|quiz|assignment|homework|teacher|estudyante|student|college|university)\b/u',
        "Gaming" => '/\b(gaming|game|dula|duwa|level|controller|console|steam|minecraft|valorant|mlbb)\b/u',
        "Entertainment" => '/\b(movie|movies|film|salida|anime|series|show|music|kanta|song|singer|concert)\b/u',
        "Lifestyle" => '/\b(food|pagkaon|sleep|tulog|exercise|workout|health|routine|lifestyle|kaon)\b/u',
        "Career & Jobs" => '/\b(career|trabaho|job|work|hiring|resume|interview|salary|sweldo|internship)\b/u',
        "News & Current Events" => '/\b(news|balita|election|politics|government|current events)\b/u'
    ];
    foreach ($keywords as $name => $pattern) {
        if (preg_match($pattern, $text)) return $name;
    }

    return "General Discussion";
}

function aiReplyIntent(array $question): string
{
    $text = mb_strtolower((string)$question["title"] . " " . (string)$question["content"]);
    if (preg_match('/\b(reklamo|yawa|lagot|sapot|badtrip|fakyo|fekyo|kawat\p{L}*|gikawat|nakawat|nag\s+kuha|gi\s+kuha|stolen|angry|frustrated)\b/u', $text)) return "complaint";
    if (preg_match('/\b(mas maayo|better|compare|versus|vs|pili|choose|difference|kalainan)\b/u', $text)) return "compare";
    if (preg_match('/\b(unsaon|how to|how do|steps|pamaagi|paagi|ayohon|fix|solve|buhaton)\b/u', $text)) return "how";
    if (preg_match('/\b(ngano|why|hinungdan|reason)\b/u', $text)) return "why";
    if (preg_match('/\b(lisud|lisod|kapoy|reklamo|problema|naglisod|struggle|hard|difficult|stuck|frustrated|frustrating|hirap|error|bug|lag|slow|hinay|guba|not working|dili mo gana|di mo gana|dili mo andar|di mo andar)\b/u', $text)) return "difficulty";
    return "general";
}

function aiBuildReply(array $question, string $personality, int $variation = 0, bool $includeFunnyComplaint = false): string
{
    $category = aiReplyCategory($question);
    $intent = aiReplyIntent($question);
    $focus = aiReplyFocus($question);
    if ($intent === "complaint" && $includeFunnyComplaint) {
        $endings = AI_REPLY_FUNNY_ENDINGS["complaint"];
        return $endings[array_rand($endings)];
    }

    $variation = max(0, $variation) % count(AI_REPLY_LEADS[$intent]);
    $text = mb_strtolower((string)$question["title"] . " " . (string)$question["content"]);
    if ($intent === "complaint") {
        $options = AI_REPLY_COMPLAINT;
    } elseif ($intent === "difficulty") {
        $options = AI_REPLY_DIFFICULTY[$category];
        if ($category === "Technology" && preg_match('/\b(it|programming|coding|computer science)\b/u', $text)) {
            $options = [
                "Normal ra malisdan sa IT/programming sa sugod. Sugdi sa usa ka language ug fundamentals, unya praktisi gagmay nga exercises kada adlaw.",
                "Dili kinahanglan kabalo na dayon tanan sa IT, dol. Pilia usa ka topic—logic, coding, o databases—unya practice gamay kada adlaw."
            ];
        }
    } else {
        $options = AI_REPLY_ADVICE[$category][$intent];
    }
    $replyOptions = array_merge($options, AI_REPLY_LEADS[$intent]);
    $reply = str_replace("{focus}", $focus, $replyOptions[$variation % count($replyOptions)]);

    if ($personality === "funny_bisaya" && $intent === "complaint") {
        $endings = AI_REPLY_STYLE_ENDINGS[$personality];
        $reply .= " " . ltrim(str_replace("{focus}", $focus, $endings[array_rand($endings)]));
    } elseif ($personality === "funny_bisaya") {
        $endings = AI_REPLY_FUNNY_ENDINGS[$intent];
        $reply .= " " . $endings[array_rand($endings)];
    } elseif (isset(AI_REPLY_STYLE_ENDINGS[$personality])) {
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
            "insert_columns" => "question_id, user_id",
            "insert_values" => "(?, ?)",
            "conflict_columns" => "question_id, user_id"
        ],
        "comment" => [
            "table" => "votes",
            "column" => "comment_id",
            "insert_columns" => "comment_id, user_id, vote_type",
            "insert_values" => "(?, ?, 1)",
            "conflict_columns" => "comment_id, user_id"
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
    $stmt->closeCursor();
    if (!$personaIds) return 0;
    shuffle($personaIds);
    $selectedIds = array_slice($personaIds, 0, min(random_int($minimum, $maximum), count($personaIds)));
    $values = array_fill(0, count($selectedIds), $target["insert_values"]);
    $parameters = [];
    foreach ($selectedIds as $personaUserId) {
        $parameters[] = $targetId;
        $parameters[] = $personaUserId;
    }

    $insert = $pdo->prepare(
        "INSERT INTO {$target["table"]} ({$target["insert_columns"]})
         VALUES " . implode(", ", $values) . "
         ON CONFLICT ({$target["conflict_columns"]}) DO NOTHING"
    );
    $insert->execute($parameters);
    $insertedCount = $insert->rowCount();
    $insert->closeCursor();

    return $insertedCount;
}

function aiAutoLikePost(PDO $pdo, int $questionId): int
{
    $stmt = $pdo->prepare("SELECT user_id FROM questions WHERE id = ?");
    $stmt->execute([$questionId]);
    $authorId = $stmt->fetchColumn();
    $stmt->closeCursor();
    if (!$authorId) return 0;

    $count = $pdo->prepare("SELECT COUNT(*) FROM question_likes WHERE question_id = ?");
    $count->execute([$questionId]);
    $existingLikes = (int)$count->fetchColumn();
    $count->closeCursor();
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
    $stmt->closeCursor();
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
    if ((int)$s["replies_per_question"] === 0) return 0;
    $limit = random_int(2, 5);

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

    $complaintJokeIndex = null;
    if (aiReplyIntent($question) === "complaint" && $personas) {
        $complaintJokeIndex = count($personas) > 1 ? 1 : 0;
        foreach ($personas as $index => $persona) {
            if ($persona["personality"] === "funny_bisaya") {
                $complaintJokeIndex = $index;
                break;
            }
        }
    }

    $created = 0;
    foreach ($personas as $index => $persona) {
        $text = aiBuildReply(
            $question,
            $persona["personality"],
            $index,
            $index === $complaintJokeIndex
        );
        $insert = $pdo->prepare("INSERT INTO comments (question_id, user_id, content) VALUES (?,?,?) RETURNING id");
        $insert->execute([$questionId, $persona["user_id"], $text]);
        $commentId = (int)$insert->fetchColumn();
        $insert->closeCursor();
        aiLog($pdo, (int)$persona["id"], "reply", $questionId, "auto");
        try {
            aiAutoUpvoteComment($pdo, $commentId);
        } catch (Throwable $e) {
            error_log("AI reply likes failed: " . $e->getMessage());
        }
        try {
            $notification = $pdo->prepare(
                "INSERT INTO notifications (user_id, type, question_id, message)
                 SELECT q.user_id, 'answer', q.id, actor.username || ' answered your question.'
                 FROM questions q
                 JOIN users actor ON actor.id = :actor_id
                 WHERE q.id = :question_id AND q.user_id <> actor.id"
            );
            $notification->execute([
                ":actor_id" => $persona["user_id"],
                ":question_id" => $questionId
            ]);
            $notification->closeCursor();
        } catch (PDOException $notificationError) {
            error_log("AI reply notification failed: " . $notificationError->getMessage());
        }
        $created++;
    }

    return $created;
}
