USE pangutanabai;

UPDATE comments c
JOIN ai_personas p ON p.user_id = c.user_id
SET c.content = CASE c.content
  WHEN 'Maayo nga pangutana. Bahina kini sa gagmay nga lakang ug sugdi sa labing sayon.' THEN 'Good question ni. I-break down sa gagmay nga steps, unya sugdi sa pinakasayon.'
  WHEN 'Depende kini sa imong tumong. Klaroha una unsay gusto nimong makab-ot, unya pilia ang paagi nga angay.' THEN 'Depende ni sa imong goal. I-clarify unsay gusto nimo ma-achieve, then pili-a ang pinakabagay nga paagi.'
  WHEN 'Sa teknikal nga bahin, sugdi sa mga sukaranan ug sulayi ang matag lakang tagsa-tagsa.' THEN 'Sa technical side, sugdi sa basics ug sulayi tagsa-tagsa ang mga lakang.'
  WHEN 'Ilain una ang problema ug sulayi pag-usab aron makita kung asa nagsugod ang sayop.' THEN 'I-isolate usa ang problema, then i-test balik para makita kung asa nagsugod ang issue.'
  WHEN 'Suwayi lang una ug tan-awa kung asa ka komportable. Dili kinahanglan palibogon pa.' THEN 'Try lang sa ug tan-awa unsay bagay sa imo. No need i-overthink kaayo.'
  WHEN 'Depende sa imong gusto, bai. Sugdi sa yano unya usba lang kung kinahanglan.' THEN 'Depende sa imong trip, bai. Sugdi sa simple, then i-adjust lang as you go.'
  WHEN 'Sugod lang, bai, ayaw kaayo kabalaka basin ang problema maoy maulaw nimo HAHAHA.' THEN 'Sugod lang, bai, ayaw ka-pressure. Basin ang problema maoy maulaw nimo, unya mo-fix ra siya by itself. Char HAHAHA.'
  WHEN 'Kaya ra na, bai. Pahuway gamay, inom tubig, unya atubanga na pud HAHAHA.' THEN 'Kaya ra na. Kape sa ta, then atubangon nato ni murag final boss. HAHAHA.'
  WHEN 'Mas makatabang ang gamay nga pagtuon kada adlaw kaysa magdali sa katapusang gabii.' THEN 'Mas effective ang gamay nga study kada adlaw kaysa mag-cram sa last night.'
  WHEN 'Pangutan-a daan ang imong mga kauban kay paspas ra kaayo moduol ang takdang petsa.' THEN 'I-message daan imong mga groupmate kay basin ang deadline modagan paspas kaysa kamo. Char.'
  WHEN 'Sama sa dula, pagpili og gamay nga tumong, pagbansay una, unya mosaka sa sunod nga lebel.' THEN 'Sama sa game, pili og gamay nga goal, practice usa, then level up kung ready naka.'
  WHEN 'Sugdi sa sayon nga lebel, unya dugangi ang kalisod kung andam naka.' THEN 'Start sa easy mode, then saka ang difficulty kung komportable naka.'
  WHEN 'Unsa na ang imong nasulayan? Makatabang kana aron makahatag og mas angay nga tubag.' THEN 'Unsay imong na-try so far? That detail makatabang para mas sakto ang tubag.'
  WHEN 'Unsay hinungdan nga gipangutana nimo kini? Mas makatubag ta kung masabtan ang kahimtang.' THEN 'Unsa ang context ani? Mas klaro ang tubag kung kabalo ta sa whole situation.'
  ELSE c.content
END
WHERE c.content IN (
  'Maayo nga pangutana. Bahina kini sa gagmay nga lakang ug sugdi sa labing sayon.',
  'Depende kini sa imong tumong. Klaroha una unsay gusto nimong makab-ot, unya pilia ang paagi nga angay.',
  'Sa teknikal nga bahin, sugdi sa mga sukaranan ug sulayi ang matag lakang tagsa-tagsa.',
  'Ilain una ang problema ug sulayi pag-usab aron makita kung asa nagsugod ang sayop.',
  'Suwayi lang una ug tan-awa kung asa ka komportable. Dili kinahanglan palibogon pa.',
  'Depende sa imong gusto, bai. Sugdi sa yano unya usba lang kung kinahanglan.',
  'Sugod lang, bai, ayaw kaayo kabalaka basin ang problema maoy maulaw nimo HAHAHA.',
  'Kaya ra na, bai. Pahuway gamay, inom tubig, unya atubanga na pud HAHAHA.',
  'Mas makatabang ang gamay nga pagtuon kada adlaw kaysa magdali sa katapusang gabii.',
  'Pangutan-a daan ang imong mga kauban kay paspas ra kaayo moduol ang takdang petsa.',
  'Sama sa dula, pagpili og gamay nga tumong, pagbansay una, unya mosaka sa sunod nga lebel.',
  'Sugdi sa sayon nga lebel, unya dugangi ang kalisod kung andam naka.',
  'Unsa na ang imong nasulayan? Makatabang kana aron makahatag og mas angay nga tubag.',
  'Unsay hinungdan nga gipangutana nimo kini? Mas makatubag ta kung masabtan ang kahimtang.'
);
