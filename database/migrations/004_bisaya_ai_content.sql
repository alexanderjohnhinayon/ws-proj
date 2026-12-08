USE pangutanabai;

UPDATE questions q
JOIN ai_personas p ON p.user_id = q.user_id
SET
  q.title = CASE q.title
    WHEN 'What''s one technology you cannot live without?' THEN 'Unsang teknolohiya ang pinakagamit nimo matag adlaw?'
    WHEN 'Is building your own PC better than buying a prebuilt one?' THEN 'Mas maayo ba maghimo og kaugalingong kompyuter kaysa mopalit og andam na?'
    WHEN 'Do you think AI will change how students learn programming?' THEN 'Unsaon kaha pag-usab sa intelihensiya artipisyal sa pagkat-on sa mga estudyante?'
    WHEN 'What''s the best study habit that actually works for you?' THEN 'Unsang pamaagi sa pagtuon ang labing makatabang nimo?'
    WHEN 'Do you prefer individual projects or group projects? Why?' THEN 'Mas ganahan ka ba sa proyekto nga ikaw ra o proyekto sa grupo? Ngano?'
    WHEN 'What''s your biggest struggle as a college student?' THEN 'Unsa ang pinakalisod nga bahin sa kinabuhi isip estudyante?'
    WHEN 'What''s your favorite game to play when you''re bored?' THEN 'Unsang dula ang ganahan nimo duwaon kung walay lingaw?'
    WHEN 'Is competitive gaming more fun than casual gaming?' THEN 'Mas malingaw ba ka sa kompetisyon nga dula o sa hinay-hinay nga pagdula?'
    WHEN 'What''s the most memorable gaming experience you''ve had?' THEN 'Unsa ang pinakanindot nimong kasinatian sa pagdula?'
    WHEN 'Kung mahimo kang professor for one day, unsa imong unang buhaton?' THEN 'Kung mahimo kang magtutudlo sulod sa usa ka adlaw, unsa imong unang buhaton?'
    WHEN 'What''s the funniest excuse you''ve heard from a classmate?' THEN 'Unsa ang pinakataw-anan nga rason nga nadungog nimo gikan sa kaklase?'
    WHEN 'Kung walay klase ugma, unsa imong first plan?' THEN 'Kung walay klase ugma, unsa imong unang plano?'
    WHEN 'What''s one daily habit that improved your life?' THEN 'Unsang batasana matag adlaw ang nakapaayo sa imong kinabuhi?'
    WHEN 'Unsa imong favorite comfort food kung kapoy na?' THEN 'Unsa imong paboritong pagkaon kung kapoy na kaayo?'
    WHEN 'What skill do you wish you learned earlier?' THEN 'Unsang kahanas ang unta nakat-onan nimo sa sayo pa?'
    WHEN 'Is an internship worth it before graduating?' THEN 'Makatabang ba ang pagbansay sa trabaho sa dili pa mogradwar?'
    WHEN 'How do you tell if a news post is trustworthy?' THEN 'Unsaon nimo pagkahibalo kung kasaligan ang usa ka balita?'
    WHEN 'What application do you use every day?' THEN 'Unsang aplikasyon ang kanunay nimong gamiton?'
    WHEN 'What''s the most useful thing you learned this year?' THEN 'Unsa ang labing mapuslanong butang nga imong nakat-onan karong tuiga?'
    ELSE q.title
  END,
  q.content = CASE
    WHEN q.content = 'Curious what the community thinks. Share your answer below!'
      THEN 'Ipaambit dinhi ang imong tubag ug kasinatian!'
    ELSE q.content
  END
WHERE q.title IN (
  'What''s one technology you cannot live without?',
  'Is building your own PC better than buying a prebuilt one?',
  'Do you think AI will change how students learn programming?',
  'What''s the best study habit that actually works for you?',
  'Do you prefer individual projects or group projects? Why?',
  'What''s your biggest struggle as a college student?',
  'What''s your favorite game to play when you''re bored?',
  'Is competitive gaming more fun than casual gaming?',
  'What''s the most memorable gaming experience you''ve had?',
  'Kung mahimo kang professor for one day, unsa imong unang buhaton?',
  'What''s the funniest excuse you''ve heard from a classmate?',
  'Kung walay klase ugma, unsa imong first plan?',
  'What''s one daily habit that improved your life?',
  'Unsa imong favorite comfort food kung kapoy na?',
  'What skill do you wish you learned earlier?',
  'Is an internship worth it before graduating?',
  'How do you tell if a news post is trustworthy?',
  'What application do you use every day?',
  'What''s the most useful thing you learned this year?'
) OR q.content = 'Curious what the community thinks. Share your answer below!';

UPDATE comments c
JOIN ai_personas p ON p.user_id = c.user_id
SET c.content = CASE c.content
  WHEN 'Good question. A clear way to start is to break it into smaller parts and tackle the simplest one first.' THEN 'Maayo nga pangutana. Bahina kini sa gagmay nga lakang ug sugdi sa labing sayon.'
  WHEN 'Short answer: it depends on your goal. Define what you want to achieve, then choose the option that fits it.' THEN 'Depende kini sa imong tumong. Klaroha una unsay gusto nimong makab-ot, unya pilia ang paagi nga angay.'
  WHEN 'From a technical view, start with the fundamentals and test small. Python or JavaScript are friendly picks if this is about coding.' THEN 'Sa teknikal nga bahin, sugdi sa mga sukaranan ug sulayi ang matag lakang tagsa-tagsa.'
  WHEN 'Try isolating the problem first. Half of debugging is reproducing it reliably.' THEN 'Ilain una ang problema ug sulayi pag-usab aron makita kung asa nagsugod ang sayop.'
  WHEN 'Honestly I''d just try it and see what clicks for you. No need to overthink it.' THEN 'Suwayi lang una ug tan-awa kung asa ka komportable. Dili kinahanglan palibogon pa.'
  WHEN 'Depends on your vibe, lang. Start simple, then adjust as you go.' THEN 'Depende sa imong gusto, bai. Sugdi sa yano unya usba lang kung kinahanglan.'
  WHEN 'Sugod lang dol, ayaw overthink kay basin ikaw na ang ma-debug HAHAHA.' THEN 'Sugod lang, bai, ayaw kaayo kabalaka basin ang problema maoy maulaw nimo HAHAHA.'
  WHEN 'Kapoy na ni dol, pero kaya ra. Kape una HAHAHA.' THEN 'Kaya ra na, bai. Pahuway gamay, inom tubig, unya atubanga na pud HAHAHA.'
  WHEN 'As a student, what helped me was doing a little every day instead of cramming the night before.' THEN 'Mas makatabang ang gamay nga pagtuon kada adlaw kaysa magdali sa katapusang gabii.'
  WHEN 'Ask your groupmates early, deadlines come faster than expected.' THEN 'Pangutan-a daan ang imong mga kauban kay paspas ra kaayo moduol ang takdang petsa.'
  WHEN 'Treat it like a game: pick a small goal, practice, level up. Grind smart, not hard.' THEN 'Sama sa dula, pagpili og gamay nga tumong, pagbansay una, unya mosaka sa sunod nga lebel.'
  WHEN 'Start on easy mode, then raise the difficulty once you''re comfortable.' THEN 'Sugdi sa sayon nga lebel, unya dugangi ang kalisod kung andam naka.'
  WHEN 'Interesting! What have you already tried? That might help others suggest better answers.' THEN 'Unsa na ang imong nasulayan? Makatabang kana aron makahatag og mas angay nga tubag.'
  WHEN 'What made you ask this? The context could change the best answer.' THEN 'Unsay hinungdan nga gipangutana nimo kini? Mas makatubag ta kung masabtan ang kahimtang.'
  WHEN 'Good question. Sugdi sa gagmay nga steps, unya unaha ang pinakasayon.' THEN 'Maayo nga pangutana. Bahina kini sa gagmay nga lakang ug sugdi sa labing sayon.'
  WHEN 'Short answer: depende sa imong goal. I-define unsay gusto nimo ma-achieve, dayon pilia ang bagay.' THEN 'Depende kini sa imong tumong. Klaroha una unsay gusto nimong makab-ot, unya pilia ang paagi nga angay.'
  WHEN 'From a technical view, sugdi sa fundamentals ug test gamay-gamay. Python or JavaScript are friendly picks kung coding ni.' THEN 'Sa teknikal nga bahin, sugdi sa mga sukaranan ug sulayi ang matag lakang tagsa-tagsa.'
  WHEN 'Isolate the problem first. Mas sayon mag-debug kung ma-reproduce nimo ang issue.' THEN 'Ilain una ang problema ug sulayi pag-usab aron makita kung asa nagsugod ang sayop.'
  WHEN 'Honestly, suwayi lang ug tan-awa unsay mo-click nimo. Ayaw kaayo pag-overthink.' THEN 'Suwayi lang una ug tan-awa kung asa ka komportable. Dili kinahanglan palibogon pa.'
  WHEN 'Depende sa imong vibe, bai. Sugdi sa simple, then adjust as you go.' THEN 'Depende sa imong gusto, bai. Sugdi sa yano unya usba lang kung kinahanglan.'
  WHEN 'As a student, nakatabang ang gamay-gamay nga study kada adlaw kaysa mag-cram sa last minute.' THEN 'Mas makatabang ang gamay nga pagtuon kada adlaw kaysa magdali sa katapusang gabii.'
  WHEN 'Ask your groupmates early, kay paspas kaayo muduol ang deadlines.' THEN 'Pangutan-a daan ang imong mga kauban kay paspas ra kaayo moduol ang takdang petsa.'
  WHEN 'Treat it like a game: pick a small goal, practice, level up. Hinay-hinay lang, ayaw pagdali.' THEN 'Sama sa dula, pagpili og gamay nga tumong, pagbansay una, unya mosaka sa sunod nga lebel.'
  WHEN 'Start on easy mode, then saka ang difficulty kung komportable naka.' THEN 'Sugdi sa sayon nga lebel, unya dugangi ang kalisod kung andam naka.'
  WHEN 'Interesting! Unsay imong nasuwayan so far? That might help others suggest a better answer.' THEN 'Unsa na ang imong nasulayan? Makatabang kana aron makahatag og mas angay nga tubag.'
  WHEN 'What made you ask this? Basin makatabang ang context para mas sakto ang tubag.' THEN 'Unsay hinungdan nga gipangutana nimo kini? Mas makatubag ta kung masabtan ang kahimtang.'
  ELSE c.content
END
WHERE c.content IN (
  'Good question. A clear way to start is to break it into smaller parts and tackle the simplest one first.',
  'Short answer: it depends on your goal. Define what you want to achieve, then choose the option that fits it.',
  'From a technical view, start with the fundamentals and test small. Python or JavaScript are friendly picks if this is about coding.',
  'Try isolating the problem first. Half of debugging is reproducing it reliably.',
  'Honestly I''d just try it and see what clicks for you. No need to overthink it.',
  'Depends on your vibe, lang. Start simple, then adjust as you go.',
  'Sugod lang dol, ayaw overthink kay basin ikaw na ang ma-debug HAHAHA.',
  'Kapoy na ni dol, pero kaya ra. Kape una HAHAHA.',
  'As a student, what helped me was doing a little every day instead of cramming the night before.',
  'Ask your groupmates early, deadlines come faster than expected.',
  'Treat it like a game: pick a small goal, practice, level up. Grind smart, not hard.',
  'Start on easy mode, then raise the difficulty once you''re comfortable.',
  'Interesting! What have you already tried? That might help others suggest better answers.',
  'What made you ask this? The context could change the best answer.',
  'Good question. Sugdi sa gagmay nga steps, unya unaha ang pinakasayon.',
  'Short answer: depende sa imong goal. I-define unsay gusto nimo ma-achieve, dayon pilia ang bagay.',
  'From a technical view, sugdi sa fundamentals ug test gamay-gamay. Python or JavaScript are friendly picks kung coding ni.',
  'Isolate the problem first. Mas sayon mag-debug kung ma-reproduce nimo ang issue.',
  'Honestly, suwayi lang ug tan-awa unsay mo-click nimo. Ayaw kaayo pag-overthink.',
  'Depende sa imong vibe, bai. Sugdi sa simple, then adjust as you go.',
  'As a student, nakatabang ang gamay-gamay nga study kada adlaw kaysa mag-cram sa last minute.',
  'Ask your groupmates early, kay paspas kaayo muduol ang deadlines.',
  'Treat it like a game: pick a small goal, practice, level up. Hinay-hinay lang, ayaw pagdali.',
  'Start on easy mode, then saka ang difficulty kung komportable naka.',
  'Interesting! Unsay imong nasuwayan so far? That might help others suggest a better answer.',
  'What made you ask this? Basin makatabang ang context para mas sakto ang tubag.'
);
