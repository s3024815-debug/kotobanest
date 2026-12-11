<?php

namespace Database\Seeders;
use App\Models\Kanji;
use App\Models\Lesson;
use App\Models\Vocabulary;
use Illuminate\Database\Seeder;
class N3N2N1CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $kanji = [
            ['character'=>'況','meaning'=>'situation','onyomi'=>'キョウ','kunyomi'=>'','stroke_count'=>8,'radical'=>'氵','level'=>'N3','examples'=>'状況 (じょうきょう) - situation','status'=>'published'],
            ['character'=>'態','meaning'=>'state / condition','onyomi'=>'タイ','kunyomi'=>'','stroke_count'=>14,'radical'=>'心','level'=>'N3','examples'=>'状態 (じょうたい) - condition','status'=>'published'],
            ['character'=>'的','meaning'=>'-like / target','onyomi'=>'テキ','kunyomi'=>'まと','stroke_count'=>8,'radical'=>'白','level'=>'N3','examples'=>'目的 (もくてき) - purpose','status'=>'published'],
            ['character'=>'性','meaning'=>'nature / gender','onyomi'=>'セイ、ショウ','kunyomi'=>'','stroke_count'=>8,'radical'=>'心','level'=>'N3','examples'=>'性格 (せいかく) - personality','status'=>'published'],
            ['character'=>'的','meaning'=>'target','onyomi'=>'テキ','kunyomi'=>'まと','stroke_count'=>8,'radical'=>'白','level'=>'N3','examples'=>'的を得る - to hit the mark','status'=>'published'],
            ['character'=>'観','meaning'=>'view / outlook','onyomi'=>'カン','kunyomi'=>'','stroke_count'=>18,'radical'=>'見','level'=>'N3','examples'=>'価値観 (かちかん) - values','status'=>'published'],
            ['character'=>'念','meaning'=>'thought / sense','onyomi'=>'ネン','kunyomi'=>'','stroke_count'=>8,'radical'=>'心','level'=>'N3','examples'=>'記念 (きねん) - commemoration','status'=>'published'],
            ['character'=>'識','meaning'=>'knowledge / consciousness','onyomi'=>'シキ','kunyomi'=>'','stroke_count'=>19,'radical'=>'言','level'=>'N3','examples'=>'意識 (いしき) - consciousness','status'=>'published'],
            ['character'=>'象','meaning'=>'phenomenon / elephant','onyomi'=>'ショウ、ゾウ','kunyomi'=>'','stroke_count'=>12,'radical'=>'豕','level'=>'N3','examples'=>'印象 (いんしょう) - impression','status'=>'published'],
            ['character'=>'像','meaning'=>'image / statue','onyomi'=>'ゾウ','kunyomi'=>'','stroke_count'=>14,'radical'=>'人','level'=>'N3','examples'=>'想像 (そうぞう) - imagination','status'=>'published'],
            ['character'=>'印','meaning'=>'mark / seal','onyomi'=>'イン','kunyomi'=>'しるし','stroke_count'=>6,'radical'=>'卩','level'=>'N3','examples'=>'印象 (いんしょう) - impression','status'=>'published'],
            ['character'=>'象','meaning'=>'phenomenon','onyomi'=>'ショウ','kunyomi'=>'','stroke_count'=>12,'radical'=>'豕','level'=>'N3','examples'=>'現象 (げんしょう) - phenomenon','status'=>'published'],
            ['character'=>'現','meaning'=>'present / appear','onyomi'=>'ゲン','kunyomi'=>'あらわ(れる)','stroke_count'=>11,'radical'=>'玉','level'=>'N3','examples'=>'現在 (げんざい) - present time','status'=>'published'],
            ['character'=>'在','meaning'=>'exist','onyomi'=>'ザイ','kunyomi'=>'あ(る)','stroke_count'=>6,'radical'=>'土','level'=>'N3','examples'=>'存在 (そんざい) - existence','status'=>'published'],
            ['character'=>'存','meaning'=>'exist / preserve','onyomi'=>'ソン、ゾン','kunyomi'=>'','stroke_count'=>6,'radical'=>'子','level'=>'N3','examples'=>'存在 (そんざい) - existence','status'=>'published'],
            ['character'=>'態','meaning'=>'condition','onyomi'=>'タイ','kunyomi'=>'','stroke_count'=>14,'radical'=>'心','level'=>'N3','examples'=>'態度 (たいど) - attitude','status'=>'published'],
            ['character'=>'度','meaning'=>'degree / time(s)','onyomi'=>'ド、タク','kunyomi'=>'たび','stroke_count'=>9,'radical'=>'广','level'=>'N3','examples'=>'態度 (たいど) - attitude','status'=>'published'],
            ['character'=>'応','meaning'=>'respond','onyomi'=>'オウ','kunyomi'=>'こた(える)','stroke_count'=>7,'radical'=>'心','level'=>'N3','examples'=>'対応 (たいおう) - correspondence/dealing with','status'=>'published'],
            ['character'=>'答','meaning'=>'answer','onyomi'=>'トウ','kunyomi'=>'こた(える)','stroke_count'=>12,'radical'=>'竹','level'=>'N3','examples'=>'返答 (へんとう) - reply','status'=>'published'],
            ['character'=>'非','meaning'=>'non- / wrong','onyomi'=>'ヒ','kunyomi'=>'','stroke_count'=>8,'radical'=>'非','level'=>'N3','examples'=>'非常に (ひじょうに) - very','status'=>'published'],
            ['character'=>'常','meaning'=>'usual / normal','onyomi'=>'ジョウ','kunyomi'=>'つね','stroke_count'=>11,'radical'=>'巾','level'=>'N3','examples'=>'日常 (にちじょう) - daily life','status'=>'published'],
            ['character'=>'普','meaning'=>'universal / general','onyomi'=>'フ','kunyomi'=>'','stroke_count'=>12,'radical'=>'日','level'=>'N3','examples'=>'普通 (ふつう) - normal/usual','status'=>'published'],
            ['character'=>'段','meaning'=>'step / level','onyomi'=>'ダン','kunyomi'=>'','stroke_count'=>9,'radical'=>'殳','level'=>'N3','examples'=>'値段 (ねだん) - price','status'=>'published'],
            ['character'=>'階','meaning'=>'floor / level / step','onyomi'=>'カイ','kunyomi'=>'','stroke_count'=>12,'radical'=>'阜','level'=>'N3','examples'=>'段階 (だんかい) - stage/step','status'=>'published'],
            ['character'=>'率','meaning'=>'rate / lead','onyomi'=>'リツ、ソツ','kunyomi'=>'ひき(いる)','stroke_count'=>11,'radical'=>'玄','level'=>'N3','examples'=>'効率 (こうりつ) - efficiency','status'=>'published'],
            ['character'=>'効','meaning'=>'effect','onyomi'=>'コウ','kunyomi'=>'き(く)','stroke_count'=>8,'radical'=>'力','level'=>'N3','examples'=>'効果 (こうか) - effect','status'=>'published'],
            ['character'=>'果','meaning'=>'result / fruit','onyomi'=>'カ','kunyomi'=>'は(たす)','stroke_count'=>8,'radical'=>'木','level'=>'N3','examples'=>'結果 (けっか) - result','status'=>'published'],
            ['character'=>'結','meaning'=>'tie / conclude','onyomi'=>'ケツ','kunyomi'=>'むす(ぶ)','stroke_count'=>12,'radical'=>'糸','level'=>'N3','examples'=>'結果 (けっか) - result','status'=>'published'],
            ['character'=>'局','meaning'=>'bureau / situation','onyomi'=>'キョク','kunyomi'=>'','stroke_count'=>7,'radical'=>'尸','level'=>'N3','examples'=>'結局 (けっきょく) - after all/in the end','status'=>'published'],
            ['character'=>'況','meaning'=>'situation','onyomi'=>'キョウ','kunyomi'=>'','stroke_count'=>8,'radical'=>'氵','level'=>'N3','examples'=>'状況 (じょうきょう) - situation/circumstances','status'=>'published'],
            ['character'=>'状','meaning'=>'condition / shape','onyomi'=>'ジョウ','kunyomi'=>'','stroke_count'=>7,'radical'=>'犬','level'=>'N3','examples'=>'状況 (じょうきょう) - circumstances','status'=>'published'],
            ['character'=>'態','meaning'=>'condition','onyomi'=>'タイ','kunyomi'=>'','stroke_count'=>14,'radical'=>'心','level'=>'N3','examples'=>'事態 (じたい) - situation/state of affairs','status'=>'published'],
            ['character'=>'背','meaning'=>'back (body) / defy','onyomi'=>'ハイ','kunyomi'=>'せ、そむ(く)','stroke_count'=>9,'radical'=>'肉','level'=>'N3','examples'=>'背景 (はいけい) - background','status'=>'published'],
            ['character'=>'景','meaning'=>'scenery / view','onyomi'=>'ケイ','kunyomi'=>'','stroke_count'=>12,'radical'=>'日','level'=>'N3','examples'=>'景色 (けしき) - scenery','status'=>'published'],
            ['character'=>'環','meaning'=>'ring / surround','onyomi'=>'カン','kunyomi'=>'','stroke_count'=>17,'radical'=>'玉','level'=>'N3','examples'=>'環境 (かんきょう) - environment','status'=>'published'],
            ['character'=>'境','meaning'=>'boundary / border','onyomi'=>'キョウ、ケイ','kunyomi'=>'さかい','stroke_count'=>14,'radical'=>'土','level'=>'N3','examples'=>'環境 (かんきょう) - environment','status'=>'published'],
            ['character'=>'維','meaning'=>'fiber / preserve','onyomi'=>'イ','kunyomi'=>'','stroke_count'=>14,'radical'=>'糸','level'=>'N3','examples'=>'維持 (いじ) - maintenance','status'=>'published'],
            ['character'=>'持','meaning'=>'hold / maintain','onyomi'=>'ジ','kunyomi'=>'も(つ)','stroke_count'=>9,'radical'=>'手','level'=>'N3','examples'=>'維持 (いじ) - maintaining','status'=>'published'],
            ['character'=>'修','meaning'=>'study / master','onyomi'=>'シュウ、シュ','kunyomi'=>'おさ(める)','stroke_count'=>10,'radical'=>'人','level'=>'N3','examples'=>'修理 (しゅうり) - repair','status'=>'published'],
            ['character'=>'復','meaning'=>'return / restore','onyomi'=>'フク','kunyomi'=>'','stroke_count'=>12,'radical'=>'彳','level'=>'N3','examples'=>'回復 (かいふく) - recovery','status'=>'published'],
            ['character'=>'複','meaning'=>'complex / duplicate','onyomi'=>'フク','kunyomi'=>'','stroke_count'=>14,'radical'=>'衣','level'=>'N3','examples'=>'複雑 (ふくざつ) - complicated','status'=>'published'],
            ['character'=>'雑','meaning'=>'miscellaneous / rough','onyomi'=>'ザツ、ゾウ','kunyomi'=>'','stroke_count'=>14,'radical'=>'隹','level'=>'N3','examples'=>'複雑 (ふくざつ) - complicated','status'=>'published'],
            ['character'=>'純','meaning'=>'pure','onyomi'=>'ジュン','kunyomi'=>'','stroke_count'=>10,'radical'=>'糸','level'=>'N3','examples'=>'単純 (たんじゅん) - simple','status'=>'published'],
            ['character'=>'純','meaning'=>'pure','onyomi'=>'ジュン','kunyomi'=>'','stroke_count'=>10,'radical'=>'糸','level'=>'N3','examples'=>'純粋 (じゅんすい) - pure/genuine','status'=>'published'],
            ['character'=>'粋','meaning'=>'pure / essence','onyomi'=>'スイ','kunyomi'=>'','stroke_count'=>10,'radical'=>'米','level'=>'N3','examples'=>'純粋 (じゅんすい) - genuine','status'=>'published'],
            ['character'=>'盾','meaning'=>'shield','onyomi'=>'ジュン','kunyomi'=>'たて','stroke_count'=>9,'radical'=>'目','level'=>'N2','examples'=>'矛盾 (むじゅん) - contradiction','status'=>'published'],
            ['character'=>'矛','meaning'=>'spear','onyomi'=>'ム','kunyomi'=>'ほこ','stroke_count'=>5,'radical'=>'矛','level'=>'N2','examples'=>'矛盾 (むじゅん) - contradiction','status'=>'published'],
            ['character'=>'却','meaning'=>'reject / retreat','onyomi'=>'キャク','kunyomi'=>'','stroke_count'=>7,'radical'=>'卩','level'=>'N2','examples'=>'冷却 (れいきゃく) - cooling','status'=>'published'],
            ['character'=>'拒','meaning'=>'refuse','onyomi'=>'キョ','kunyomi'=>'こば(む)','stroke_count'=>8,'radical'=>'手','level'=>'N2','examples'=>'拒否 (きょひ) - refusal','status'=>'published'],
            ['character'=>'否','meaning'=>'no / deny','onyomi'=>'ヒ','kunyomi'=>'いな','stroke_count'=>7,'radical'=>'口','level'=>'N2','examples'=>'拒否 (きょひ) - refusal','status'=>'published'],
            ['character'=>'肯','meaning'=>'affirm','onyomi'=>'コウ','kunyomi'=>'','stroke_count'=>8,'radical'=>'月','level'=>'N2','examples'=>'肯定 (こうてい) - affirmation','status'=>'published'],
            ['character'=>'提','meaning'=>'present / offer','onyomi'=>'テイ','kunyomi'=>'さ(げる)','stroke_count'=>12,'radical'=>'手','level'=>'N2','examples'=>'提案 (ていあん) - proposal','status'=>'published'],
            ['character'=>'案','meaning'=>'plan / proposal','onyomi'=>'アン','kunyomi'=>'','stroke_count'=>10,'radical'=>'木','level'=>'N2','examples'=>'提案 (ていあん) - proposal','status'=>'published'],
            ['character'=>'枠','meaning'=>'frame / framework','onyomi'=>'','kunyomi'=>'わく','stroke_count'=>8,'radical'=>'木','level'=>'N2','examples'=>'枠組み (わくぐみ) - framework','status'=>'published'],
            ['character'=>'組','meaning'=>'group / assemble','onyomi'=>'ソ','kunyomi'=>'く(む)','stroke_count'=>11,'radical'=>'糸','level'=>'N2','examples'=>'組織 (そしき) - organization','status'=>'published'],
            ['character'=>'織','meaning'=>'weave / organize','onyomi'=>'シキ、ショク','kunyomi'=>'お(る)','stroke_count'=>18,'radical'=>'糸','level'=>'N2','examples'=>'組織 (そしき) - organization','status'=>'published'],
            ['character'=>'透','meaning'=>'transparent','onyomi'=>'トウ','kunyomi'=>'す(く)','stroke_count'=>10,'radical'=>'辵','level'=>'N2','examples'=>'透明 (とうめい) - transparent','status'=>'published'],
            ['character'=>'明','meaning'=>'bright / clear','onyomi'=>'メイ','kunyomi'=>'あか(るい)','stroke_count'=>8,'radical'=>'日','level'=>'N2','examples'=>'透明 (とうめい) - transparent','status'=>'published'],
            ['character'=>'含','meaning'=>'contain / include','onyomi'=>'ガン','kunyomi'=>'ふく(む)','stroke_count'=>7,'radical'=>'口','level'=>'N2','examples'=>'含む (ふくむ) - to contain','status'=>'published'],
            ['character'=>'即','meaning'=>'immediate','onyomi'=>'ソク','kunyomi'=>'','stroke_count'=>7,'radical'=>'卩','level'=>'N2','examples'=>'即座に (そくざに) - instantly','status'=>'published'],
            ['character'=>'座','meaning'=>'seat / sit','onyomi'=>'ザ','kunyomi'=>'すわ(る)','stroke_count'=>10,'radical'=>'广','level'=>'N2','examples'=>'座席 (ざせき) - seat','status'=>'published'],
            ['character'=>'既','meaning'=>'already','onyomi'=>'キ','kunyomi'=>'すで(に)','stroke_count'=>11,'radical'=>'无','level'=>'N2','examples'=>'既に (すでに) - already','status'=>'published'],
            ['character'=>'尽','meaning'=>'exhaust','onyomi'=>'ジン','kunyomi'=>'つ(くす)','stroke_count'=>6,'radical'=>'尸','level'=>'N2','examples'=>'尽きる (つきる) - to run out','status'=>'published'],
            ['character'=>'免','meaning'=>'exempt / avoid','onyomi'=>'メン','kunyomi'=>'まぬが(れる)','stroke_count'=>8,'radical'=>'儿','level'=>'N2','examples'=>'免除 (めんじょ) - exemption','status'=>'published'],
            ['character'=>'除','meaning'=>'remove / except','onyomi'=>'ジョ','kunyomi'=>'のぞ(く)','stroke_count'=>10,'radical'=>'阜','level'=>'N2','examples'=>'除く (のぞく) - to exclude','status'=>'published'],
            ['character'=>'該','meaning'=>'the said / relevant','onyomi'=>'ガイ','kunyomi'=>'','stroke_count'=>13,'radical'=>'言','level'=>'N2','examples'=>'該当 (がいとう) - applicable','status'=>'published'],
            ['character'=>'当','meaning'=>'hit / applicable','onyomi'=>'トウ','kunyomi'=>'あ(たる)','stroke_count'=>6,'radical'=>'小','level'=>'N2','examples'=>'該当 (がいとう) - applicable','status'=>'published'],
            ['character'=>'催','meaning'=>'hold (an event) / urge','onyomi'=>'サイ','kunyomi'=>'もよお(す)','stroke_count'=>13,'radical'=>'人','level'=>'N2','examples'=>'開催 (かいさい) - holding an event','status'=>'published'],
            ['character'=>'催','meaning'=>'urge','onyomi'=>'サイ','kunyomi'=>'もよお(す)','stroke_count'=>13,'radical'=>'人','level'=>'N2','examples'=>'催促 (さいそく) - demand/pressing','status'=>'published'],
            ['character'=>'促','meaning'=>'urge / prompt','onyomi'=>'ソク','kunyomi'=>'うなが(す)','stroke_count'=>9,'radical'=>'人','level'=>'N2','examples'=>'促進 (そくしん) - promotion','status'=>'published'],
            ['character'=>'進','meaning'=>'advance','onyomi'=>'シン','kunyomi'=>'すす(む)','stroke_count'=>11,'radical'=>'辵','level'=>'N2','examples'=>'促進 (そくしん) - promotion','status'=>'published'],
            ['character'=>'抑','meaning'=>'suppress','onyomi'=>'ヨク','kunyomi'=>'おさ(える)','stroke_count'=>7,'radical'=>'手','level'=>'N2','examples'=>'抑制 (よくせい) - suppression','status'=>'published'],
            ['character'=>'制','meaning'=>'system / control','onyomi'=>'セイ','kunyomi'=>'','stroke_count'=>8,'radical'=>'刀','level'=>'N2','examples'=>'制度 (せいど) - system','status'=>'published'],
            ['character'=>'覆','meaning'=>'overturn / cover','onyomi'=>'フク','kunyomi'=>'おお(う)','stroke_count'=>18,'radical'=>'西','level'=>'N2','examples'=>'覆う (おおう) - to cover','status'=>'published'],
            ['character'=>'崩','meaning'=>'collapse','onyomi'=>'ホウ','kunyomi'=>'くず(れる)','stroke_count'=>11,'radical'=>'山','level'=>'N2','examples'=>'崩壊 (ほうかい) - collapse','status'=>'published'],
            ['character'=>'壊','meaning'=>'destroy / break','onyomi'=>'カイ','kunyomi'=>'こわ(す)','stroke_count'=>16,'radical'=>'土','level'=>'N2','examples'=>'破壊 (はかい) - destruction','status'=>'published'],
            ['character'=>'破','meaning'=>'break / tear','onyomi'=>'ハ','kunyomi'=>'やぶ(る)','stroke_count'=>10,'radical'=>'石','level'=>'N2','examples'=>'破壊 (はかい) - destruction','status'=>'published'],
            ['character'=>'削','meaning'=>'cut / shave','onyomi'=>'サク','kunyomi'=>'けず(る)','stroke_count'=>9,'radical'=>'刀','level'=>'N2','examples'=>'削除 (さくじょ) - deletion','status'=>'published'],
            ['character'=>'縮','meaning'=>'shrink','onyomi'=>'シュク','kunyomi'=>'ちぢ(む)','stroke_count'=>17,'radical'=>'糸','level'=>'N2','examples'=>'縮小 (しゅくしょう) - reduction','status'=>'published'],
            ['character'=>'拡','meaning'=>'expand','onyomi'=>'カク','kunyomi'=>'','stroke_count'=>8,'radical'=>'手','level'=>'N2','examples'=>'拡大 (かくだい) - expansion','status'=>'published'],
            ['character'=>'普','meaning'=>'universal','onyomi'=>'フ','kunyomi'=>'','stroke_count'=>12,'radical'=>'日','level'=>'N2','examples'=>'普及 (ふきゅう) - dissemination','status'=>'published'],
            ['character'=>'及','meaning'=>'reach / and','onyomi'=>'キュウ','kunyomi'=>'およ(ぶ)','stroke_count'=>3,'radical'=>'又','level'=>'N2','examples'=>'普及 (ふきゅう) - spread','status'=>'published'],
            ['character'=>'隔','meaning'=>'separate / interval','onyomi'=>'カク','kunyomi'=>'へだ(てる)','stroke_count'=>13,'radical'=>'阜','level'=>'N2','examples'=>'隔離 (かくり) - isolation','status'=>'published'],
            ['character'=>'離','meaning'=>'separate / leave','onyomi'=>'リ','kunyomi'=>'はな(れる)','stroke_count'=>18,'radical'=>'隹','level'=>'N2','examples'=>'隔離 (かくり) - isolation','status'=>'published'],
            ['character'=>'互','meaning'=>'mutual','onyomi'=>'ゴ','kunyomi'=>'たが(い)','stroke_count'=>4,'radical'=>'二','level'=>'N2','examples'=>'相互 (そうご) - mutual','status'=>'published'],
            ['character'=>'相','meaning'=>'mutual / phase','onyomi'=>'ソウ、ショウ','kunyomi'=>'あい','stroke_count'=>9,'radical'=>'目','level'=>'N2','examples'=>'相互 (そうご) - mutual','status'=>'published'],
            ['character'=>'循','meaning'=>'follow (a pattern)','onyomi'=>'ジュン','kunyomi'=>'','stroke_count'=>12,'radical'=>'彳','level'=>'N2','examples'=>'循環 (じゅんかん) - circulation','status'=>'published'],
            ['character'=>'環','meaning'=>'ring / cycle','onyomi'=>'カン','kunyomi'=>'','stroke_count'=>17,'radical'=>'玉','level'=>'N2','examples'=>'循環 (じゅんかん) - circulation','status'=>'published'],
            ['character'=>'該','meaning'=>'relevant','onyomi'=>'ガイ','kunyomi'=>'','stroke_count'=>13,'radical'=>'言','level'=>'N2','examples'=>'該当者 (がいとうしゃ) - applicable person','status'=>'published'],
            ['character'=>'欠','meaning'=>'lack / defect','onyomi'=>'ケツ','kunyomi'=>'か(ける)','stroke_count'=>4,'radical'=>'欠','level'=>'N2','examples'=>'欠席 (けっせき) - absence','status'=>'published'],
            ['character'=>'陥','meaning'=>'fall into / defect','onyomi'=>'カン','kunyomi'=>'おちい(る)','stroke_count'=>10,'radical'=>'阜','level'=>'N2','examples'=>'欠陥 (けっかん) - defect','status'=>'published'],
            ['character'=>'剰','meaning'=>'surplus / excess','onyomi'=>'ジョウ','kunyomi'=>'','stroke_count'=>11,'radical'=>'刀','level'=>'N1','examples'=>'過剰 (かじょう) - excess','status'=>'published'],
            ['character'=>'併','meaning'=>'combine / annex','onyomi'=>'ヘイ','kunyomi'=>'あわ(せる)','stroke_count'=>8,'radical'=>'人','level'=>'N1','examples'=>'併合 (へいごう) - annexation/merger','status'=>'published'],
            ['character'=>'併','meaning'=>'combine','onyomi'=>'ヘイ','kunyomi'=>'あわ(せる)','stroke_count'=>8,'radical'=>'人','level'=>'N1','examples'=>'合併 (がっぺい) - merger','status'=>'published'],
            ['character'=>'併','meaning'=>'annex','onyomi'=>'ヘイ','kunyomi'=>'','stroke_count'=>8,'radical'=>'人','level'=>'N1','examples'=>'併用 (へいよう) - combined use','status'=>'published'],
            ['character'=>'陳','meaning'=>'state / display','onyomi'=>'チン','kunyomi'=>'','stroke_count'=>11,'radical'=>'阜','level'=>'N1','examples'=>'陳列 (ちんれつ) - display','status'=>'published'],
            ['character'=>'列','meaning'=>'row / line','onyomi'=>'レツ','kunyomi'=>'','stroke_count'=>6,'radical'=>'刀','level'=>'N1','examples'=>'陳列 (ちんれつ) - display','status'=>'published'],
            ['character'=>'循','meaning'=>'circulate','onyomi'=>'ジュン','kunyomi'=>'','stroke_count'=>12,'radical'=>'彳','level'=>'N1','examples'=>'循環 (じゅんかん) - circulation','status'=>'published'],
            ['character'=>'殊','meaning'=>'special / especially','onyomi'=>'シュ','kunyomi'=>'こと','stroke_count'=>10,'radical'=>'歹','level'=>'N1','examples'=>'特殊 (とくしゅ) - special','status'=>'published'],
            ['character'=>'殊','meaning'=>'especially','onyomi'=>'シュ','kunyomi'=>'','stroke_count'=>10,'radical'=>'歹','level'=>'N1','examples'=>'殊に (ことに) - especially','status'=>'published'],
            ['character'=>'却','meaning'=>'reject / drop off','onyomi'=>'キャク','kunyomi'=>'','stroke_count'=>7,'radical'=>'卩','level'=>'N1','examples'=>'却下 (きゃっか) - rejection','status'=>'published'],
            ['character'=>'凝','meaning'=>'congeal / concentrate','onyomi'=>'ギョウ','kunyomi'=>'こ(る)','stroke_count'=>16,'radical'=>'冫','level'=>'N1','examples'=>'凝縮 (ぎょうしゅく) - condensation','status'=>'published'],
            ['character'=>'塊','meaning'=>'lump / mass','onyomi'=>'カイ','kunyomi'=>'かたまり','stroke_count'=>13,'radical'=>'土','level'=>'N1','examples'=>'金の塊 (きんのかたまり) - lump of gold','status'=>'published'],
            ['character'=>'砕','meaning'=>'break / smash','onyomi'=>'サイ','kunyomi'=>'くだ(く)','stroke_count'=>9,'radical'=>'石','level'=>'N1','examples'=>'粉砕 (ふんさい) - crushing','status'=>'published'],
            ['character'=>'粉','meaning'=>'powder / flour','onyomi'=>'フン','kunyomi'=>'こな','stroke_count'=>10,'radical'=>'米','level'=>'N1','examples'=>'粉砕 (ふんさい) - crushing','status'=>'published'],
            ['character'=>'繕','meaning'=>'mend / patch up','onyomi'=>'ゼン','kunyomi'=>'つくろ(う)','stroke_count'=>18,'radical'=>'糸','level'=>'N1','examples'=>'修繕 (しゅうぜん) - repair','status'=>'published'],
            ['character'=>'累','meaning'=>'accumulate','onyomi'=>'ルイ','kunyomi'=>'','stroke_count'=>11,'radical'=>'糸','level'=>'N1','examples'=>'累積 (るいせき) - accumulation','status'=>'published'],
            ['character'=>'積','meaning'=>'accumulate / pile','onyomi'=>'セキ','kunyomi'=>'つ(む)','stroke_count'=>16,'radical'=>'禾','level'=>'N1','examples'=>'累積 (るいせき) - accumulation','status'=>'published'],
            ['character'=>'枯','meaning'=>'wither','onyomi'=>'コ','kunyomi'=>'か(れる)','stroke_count'=>9,'radical'=>'木','level'=>'N1','examples'=>'枯れる (かれる) - to wither','status'=>'published'],
            ['character'=>'渇','meaning'=>'thirst / dry up','onyomi'=>'カツ','kunyomi'=>'かわ(く)','stroke_count'=>11,'radical'=>'氵','level'=>'N1','examples'=>'渇望 (かつぼう) - craving','status'=>'published'],
            ['character'=>'湧','meaning'=>'gush / spring up','onyomi'=>'ユウ','kunyomi'=>'わ(く)','stroke_count'=>12,'radical'=>'氵','level'=>'N1','examples'=>'湧く (わく) - to gush/well up','status'=>'published'],
            ['character'=>'漂','meaning'=>'drift / float','onyomi'=>'ヒョウ','kunyomi'=>'ただよ(う)','stroke_count'=>14,'radical'=>'氵','level'=>'N1','examples'=>'漂流 (ひょうりゅう) - drifting','status'=>'published'],
            ['character'=>'赴','meaning'=>'proceed to / go to','onyomi'=>'フ','kunyomi'=>'おもむ(く)','stroke_count'=>9,'radical'=>'走','level'=>'N1','examples'=>'赴任 (ふにん) - taking up a post','status'=>'published'],
            ['character'=>'赴','meaning'=>'go towards','onyomi'=>'フ','kunyomi'=>'','stroke_count'=>9,'radical'=>'走','level'=>'N1','examples'=>'赴く (おもむく) - to head towards','status'=>'published'],
            ['character'=>'携','meaning'=>'carry / take along','onyomi'=>'ケイ','kunyomi'=>'たずさ(わる)','stroke_count'=>13,'radical'=>'手','level'=>'N1','examples'=>'携帯 (けいたい) - carrying/mobile','status'=>'published'],
            ['character'=>'繁','meaning'=>'flourish / frequent','onyomi'=>'ハン','kunyomi'=>'','stroke_count'=>16,'radical'=>'糸','level'=>'N1','examples'=>'繁栄 (はんえい) - prosperity','status'=>'published'],
            ['character'=>'栄','meaning'=>'glory / flourish','onyomi'=>'エイ','kunyomi'=>'さか(える)','stroke_count'=>9,'radical'=>'木','level'=>'N1','examples'=>'繁栄 (はんえい) - prosperity','status'=>'published'],
            ['character'=>'衰','meaning'=>'decline / weaken','onyomi'=>'スイ','kunyomi'=>'おとろ(える)','stroke_count'=>10,'radical'=>'衣','level'=>'N1','examples'=>'衰退 (すいたい) - decline','status'=>'published'],
            ['character'=>'退','meaning'=>'retreat / decline','onyomi'=>'タイ','kunyomi'=>'しりぞ(く)','stroke_count'=>9,'radical'=>'辵','level'=>'N1','examples'=>'衰退 (すいたい) - decline','status'=>'published'],
            ['character'=>'隆','meaning'=>'prosperous / rising','onyomi'=>'リュウ','kunyomi'=>'','stroke_count'=>11,'radical'=>'阜','level'=>'N1','examples'=>'隆盛 (りゅうせい) - prosperity','status'=>'published'],
            ['character'=>'盛','meaning'=>'thrive / heap','onyomi'=>'セイ、ジョウ','kunyomi'=>'さか(ん)','stroke_count'=>11,'radical'=>'皿','level'=>'N1','examples'=>'隆盛 (りゅうせい) - prosperity','status'=>'published'],
            ['character'=>'礎','meaning'=>'foundation stone','onyomi'=>'ソ','kunyomi'=>'いしずえ','stroke_count'=>18,'radical'=>'石','level'=>'N1','examples'=>'基礎 (きそ) - foundation','status'=>'published'],
            ['character'=>'礎','meaning'=>'cornerstone','onyomi'=>'ソ','kunyomi'=>'','stroke_count'=>18,'radical'=>'石','level'=>'N1','examples'=>'礎を築く (いしずえをきずく) - to lay a foundation','status'=>'published'],
            ['character'=>'崇','meaning'=>'revere / lofty','onyomi'=>'スウ','kunyomi'=>'','stroke_count'=>11,'radical'=>'山','level'=>'N1','examples'=>'崇拝 (すうはい) - worship','status'=>'published'],
            ['character'=>'拝','meaning'=>'worship / humbly do','onyomi'=>'ハイ','kunyomi'=>'おが(む)','stroke_count'=>8,'radical'=>'手','level'=>'N1','examples'=>'崇拝 (すうはい) - worship','status'=>'published'],
            ['character'=>'偏','meaning'=>'biased / lean','onyomi'=>'ヘン','kunyomi'=>'かたよ(る)','stroke_count'=>11,'radical'=>'人','level'=>'N1','examples'=>'偏見 (へんけん) - prejudice','status'=>'published'],
            ['character'=>'執','meaning'=>'execute / hold firmly','onyomi'=>'シツ、シュウ','kunyomi'=>'と(る)','stroke_count'=>11,'radical'=>'土','level'=>'N1','examples'=>'執着 (しゅうちゃく) - attachment','status'=>'published'],
            ['character'=>'擁','meaning'=>'embrace / possess','onyomi'=>'ヨウ','kunyomi'=>'','stroke_count'=>16,'radical'=>'手','level'=>'N1','examples'=>'擁護 (ようご) - advocacy/protection','status'=>'published'],
            ['character'=>'護','meaning'=>'protect','onyomi'=>'ゴ','kunyomi'=>'','stroke_count'=>20,'radical'=>'言','level'=>'N1','examples'=>'擁護 (ようご) - protection','status'=>'published'],
            ['character'=>'覇','meaning'=>'supremacy / hegemony','onyomi'=>'ハ','kunyomi'=>'','stroke_count'=>19,'radical'=>'西','level'=>'N1','examples'=>'覇権 (はけん) - hegemony','status'=>'published'],
            ['character'=>'紛','meaning'=>'confuse / dispute','onyomi'=>'フン','kunyomi'=>'まぎ(れる)','stroke_count'=>10,'radical'=>'糸','level'=>'N1','examples'=>'紛争 (ふんそう) - conflict/dispute','status'=>'published'],
            ['character'=>'紛','meaning'=>'get mixed up','onyomi'=>'フン','kunyomi'=>'','stroke_count'=>10,'radical'=>'糸','level'=>'N1','examples'=>'紛らわしい (まぎらわしい) - confusing','status'=>'published'],
            ['character'=>'錯','meaning'=>'mistake / mix','onyomi'=>'サク','kunyomi'=>'','stroke_count'=>16,'radical'=>'金','level'=>'N1','examples'=>'錯覚 (さっかく) - illusion','status'=>'published'],
            ['character'=>'覚','meaning'=>'perceive / remember','onyomi'=>'カク','kunyomi'=>'おぼ(える)','stroke_count'=>12,'radical'=>'見','level'=>'N1','examples'=>'錯覚 (さっかく) - illusion','status'=>'published'],
            ['character'=>'暁','meaning'=>'dawn','onyomi'=>'ギョウ','kunyomi'=>'あかつき','stroke_count'=>12,'radical'=>'日','level'=>'N1','examples'=>'暁に (あかつきに) - at the dawn of','status'=>'published'],
        ];
        foreach ($kanji as $row) {
            Kanji::firstOrCreate(['character'=>$row['character'],'level'=>$row['level']], $row);
        }

        $vocabulary = [
            ['word'=>'状況','furigana'=>'じょうきょう','meaning_en'=>'situation / circumstances','meaning_bn'=>'','example'=>'今の状況を説明します。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'状態','furigana'=>'じょうたい','meaning_en'=>'state / condition','meaning_bn'=>'','example'=>'健康な状態です。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'価値観','furigana'=>'かちかん','meaning_en'=>'values / sense of values','meaning_bn'=>'','example'=>'価値観が違います。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'意識','furigana'=>'いしき','meaning_en'=>'consciousness / awareness','meaning_bn'=>'','example'=>'意識を失いました。','level'=>'N3','category'=>'Body','status'=>'published'],
            ['word'=>'印象','furigana'=>'いんしょう','meaning_en'=>'impression','meaning_bn'=>'','example'=>'いい印象を持ちました。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'想像','furigana'=>'そうぞう','meaning_en'=>'imagination','meaning_bn'=>'','example'=>'想像してみてください。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'現象','furigana'=>'げんしょう','meaning_en'=>'phenomenon','meaning_bn'=>'','example'=>'自然現象です。','level'=>'N3','category'=>'Nature','status'=>'published'],
            ['word'=>'現在','furigana'=>'げんざい','meaning_en'=>'present time / now','meaning_bn'=>'','example'=>'現在の状況です。','level'=>'N3','category'=>'Time','status'=>'published'],
            ['word'=>'存在','furigana'=>'そんざい','meaning_en'=>'existence','meaning_bn'=>'','example'=>'存在を確認します。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'態度','furigana'=>'たいど','meaning_en'=>'attitude','meaning_bn'=>'','example'=>'態度が悪いです。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'対応','furigana'=>'たいおう','meaning_en'=>'correspondence / dealing with','meaning_bn'=>'','example'=>'対応してください。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'非常に','furigana'=>'ひじょうに','meaning_en'=>'very / extremely','meaning_bn'=>'','example'=>'非常に大切です。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'日常','furigana'=>'にちじょう','meaning_en'=>'daily life','meaning_bn'=>'','example'=>'日常生活です。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'普通','furigana'=>'ふつう','meaning_en'=>'normal / usual','meaning_bn'=>'','example'=>'普通の日です。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'段階','furigana'=>'だんかい','meaning_en'=>'stage / step','meaning_bn'=>'','example'=>'次の段階に進みます。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'効率','furigana'=>'こうりつ','meaning_en'=>'efficiency','meaning_bn'=>'','example'=>'効率がいいです。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'効果','furigana'=>'こうか','meaning_en'=>'effect','meaning_bn'=>'','example'=>'効果があります。','level'=>'N3','category'=>'Health','status'=>'published'],
            ['word'=>'結果','furigana'=>'けっか','meaning_en'=>'result','meaning_bn'=>'','example'=>'結果を教えてください。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'結局','furigana'=>'けっきょく','meaning_en'=>'after all / in the end','meaning_bn'=>'','example'=>'結局行きませんでした。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'背景','furigana'=>'はいけい','meaning_en'=>'background','meaning_bn'=>'','example'=>'背景を説明します。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'景色','furigana'=>'けしき','meaning_en'=>'scenery','meaning_bn'=>'','example'=>'景色がきれいです。','level'=>'N3','category'=>'Nature','status'=>'published'],
            ['word'=>'環境','furigana'=>'かんきょう','meaning_en'=>'environment','meaning_bn'=>'','example'=>'環境を守ります。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'維持','furigana'=>'いじ','meaning_en'=>'maintenance','meaning_bn'=>'','example'=>'健康を維持します。','level'=>'N3','category'=>'Health','status'=>'published'],
            ['word'=>'修理','furigana'=>'しゅうり','meaning_en'=>'repair','meaning_bn'=>'','example'=>'車を修理します。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'回復','furigana'=>'かいふく','meaning_en'=>'recovery','meaning_bn'=>'','example'=>'体調が回復しました。','level'=>'N3','category'=>'Health','status'=>'published'],
            ['word'=>'複雑','furigana'=>'ふくざつ','meaning_en'=>'complicated','meaning_bn'=>'','example'=>'複雑な問題です。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'単純','furigana'=>'たんじゅん','meaning_en'=>'simple','meaning_bn'=>'','example'=>'単純な質問です。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'純粋','furigana'=>'じゅんすい','meaning_en'=>'pure / genuine','meaning_bn'=>'','example'=>'純粋な気持ちです。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'解決','furigana'=>'かいけつ','meaning_en'=>'solution / resolving','meaning_bn'=>'','example'=>'問題を解決します。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'提案','furigana'=>'ていあん','meaning_en'=>'proposal / suggestion','meaning_bn'=>'','example'=>'提案があります。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'検討','furigana'=>'けんとう','meaning_en'=>'consideration / examination','meaning_bn'=>'','example'=>'検討します。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'判断','furigana'=>'はんだん','meaning_en'=>'judgment / decision','meaning_bn'=>'','example'=>'判断が難しいです。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'実現','furigana'=>'じつげん','meaning_en'=>'realization / coming true','meaning_bn'=>'','example'=>'夢を実現します。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'影響','furigana'=>'えいきょう','meaning_en'=>'influence / effect','meaning_bn'=>'','example'=>'悪い影響があります。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'原因','furigana'=>'げんいん','meaning_en'=>'cause','meaning_bn'=>'','example'=>'原因を調べます。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'結論','furigana'=>'けつろん','meaning_en'=>'conclusion','meaning_bn'=>'','example'=>'結論を出します。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'矛盾','furigana'=>'むじゅん','meaning_en'=>'contradiction','meaning_bn'=>'','example'=>'矛盾しています。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'傾向','furigana'=>'けいこう','meaning_en'=>'tendency / trend','meaning_bn'=>'','example'=>'増える傾向にあります。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'要素','furigana'=>'ようそ','meaning_en'=>'factor / element','meaning_bn'=>'','example'=>'重要な要素です。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'要因','furigana'=>'よういん','meaning_en'=>'factor / cause','meaning_bn'=>'','example'=>'主な要因です。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'基準','furigana'=>'きじゅん','meaning_en'=>'standard / criteria','meaning_bn'=>'','example'=>'基準を決めます。','level'=>'N3','category'=>'Work','status'=>'published'],
            ['word'=>'基礎','furigana'=>'きそ','meaning_en'=>'foundation / basics','meaning_bn'=>'','example'=>'基礎を学びます。','level'=>'N3','category'=>'School','status'=>'published'],
            ['word'=>'従来','furigana'=>'じゅうらい','meaning_en'=>'conventional / traditional','meaning_bn'=>'','example'=>'従来の方法です。','level'=>'N3','category'=>'Society','status'=>'published'],
            ['word'=>'将来','furigana'=>'しょうらい','meaning_en'=>'future','meaning_bn'=>'','example'=>'将来の夢です。','level'=>'N3','category'=>'Time','status'=>'published'],
            ['word'=>'徐々に','furigana'=>'じょじょに','meaning_en'=>'gradually','meaning_bn'=>'','example'=>'徐々に良くなります。','level'=>'N3','category'=>'Time','status'=>'published'],
            ['word'=>'次第に','furigana'=>'しだいに','meaning_en'=>'gradually','meaning_bn'=>'','example'=>'次第に慣れます。','level'=>'N3','category'=>'Time','status'=>'published'],
            ['word'=>'相変わらず','furigana'=>'あいかわらず','meaning_en'=>'as usual / still','meaning_bn'=>'','example'=>'相変わらず忙しいです。','level'=>'N3','category'=>'Time','status'=>'published'],
            ['word'=>'いずれ','furigana'=>'いずれ','meaning_en'=>'eventually / sooner or later','meaning_bn'=>'','example'=>'いずれ分かります。','level'=>'N3','category'=>'Time','status'=>'published'],
            ['word'=>'むしろ','furigana'=>'むしろ','meaning_en'=>'rather','meaning_bn'=>'','example'=>'むしろ嬉しいです。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'かえって','furigana'=>'かえって','meaning_en'=>'on the contrary','meaning_bn'=>'','example'=>'かえって疲れました。','level'=>'N3','category'=>'Adjectives','status'=>'published'],
            ['word'=>'せっかく','furigana'=>'せっかく','meaning_en'=>'with effort / bothering to','meaning_bn'=>'','example'=>'せっかく来たのに。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'なんとか','furigana'=>'なんとか','meaning_en'=>'somehow','meaning_bn'=>'','example'=>'なんとか間に合いました。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'できるだけ','furigana'=>'できるだけ','meaning_en'=>'as much as possible','meaning_bn'=>'','example'=>'できるだけ早く。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'わざわざ','furigana'=>'わざわざ','meaning_en'=>'go out of one\'s way','meaning_bn'=>'','example'=>'わざわざ来てくれました。','level'=>'N3','category'=>'Daily Life','status'=>'published'],
            ['word'=>'思わず','furigana'=>'おもわず','meaning_en'=>'unintentionally / instinctively','meaning_bn'=>'','example'=>'思わず笑いました。','level'=>'N3','category'=>'Verbs','status'=>'published'],
            ['word'=>'見かける','furigana'=>'みかける','meaning_en'=>'to happen to see','meaning_bn'=>'','example'=>'よく見かけます。','level'=>'N3','category'=>'Verbs','status'=>'published'],
            ['word'=>'見つかる','furigana'=>'みつかる','meaning_en'=>'to be found','meaning_bn'=>'','example'=>'鍵が見つかりました。','level'=>'N3','category'=>'Verbs','status'=>'published'],
            ['word'=>'気づく','furigana'=>'きづく','meaning_en'=>'to notice / realize','meaning_bn'=>'','example'=>'間違いに気づきました。','level'=>'N3','category'=>'Verbs','status'=>'published'],
            ['word'=>'生じる','furigana'=>'しょうじる','meaning_en'=>'to arise / occur','meaning_bn'=>'','example'=>'問題が生じました。','level'=>'N3','category'=>'Verbs','status'=>'published'],
            ['word'=>'矛盾','furigana'=>'むじゅん','meaning_en'=>'contradiction','meaning_bn'=>'','example'=>'矛盾しています。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'拒否','furigana'=>'きょひ','meaning_en'=>'refusal','meaning_bn'=>'','example'=>'申し出を拒否しました。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'肯定','furigana'=>'こうてい','meaning_en'=>'affirmation','meaning_bn'=>'','example'=>'肯定的な意見です。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'前提','furigana'=>'ぜんてい','meaning_en'=>'premise / assumption','meaning_bn'=>'','example'=>'その前提が間違っています。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'提案','furigana'=>'ていあん','meaning_en'=>'proposal','meaning_bn'=>'','example'=>'新しい提案をします。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'枠組み','furigana'=>'わくぐみ','meaning_en'=>'framework','meaning_bn'=>'','example'=>'計画の枠組みです。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'組織','furigana'=>'そしき','meaning_en'=>'organization','meaning_bn'=>'','example'=>'大きな組織です。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'透明','furigana'=>'とうめい','meaning_en'=>'transparent','meaning_bn'=>'','example'=>'透明なガラスです。','level'=>'N2','category'=>'Daily Life','status'=>'published'],
            ['word'=>'含む','furigana'=>'ふくむ','meaning_en'=>'to contain / include','meaning_bn'=>'','example'=>'税金を含みます。','level'=>'N2','category'=>'Verbs','status'=>'published'],
            ['word'=>'即座に','furigana'=>'そくざに','meaning_en'=>'instantly','meaning_bn'=>'','example'=>'即座に答えました。','level'=>'N2','category'=>'Time','status'=>'published'],
            ['word'=>'座席','furigana'=>'ざせき','meaning_en'=>'seat','meaning_bn'=>'','example'=>'座席を予約します。','level'=>'N2','category'=>'Places','status'=>'published'],
            ['word'=>'既に','furigana'=>'すでに','meaning_en'=>'already','meaning_bn'=>'','example'=>'既に終わりました。','level'=>'N2','category'=>'Time','status'=>'published'],
            ['word'=>'尽きる','furigana'=>'つきる','meaning_en'=>'to run out / be exhausted','meaning_bn'=>'','example'=>'時間が尽きました。','level'=>'N2','category'=>'Verbs','status'=>'published'],
            ['word'=>'免除','furigana'=>'めんじょ','meaning_en'=>'exemption','meaning_bn'=>'','example'=>'税金が免除されます。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'除く','furigana'=>'のぞく','meaning_en'=>'to exclude / remove','meaning_bn'=>'','example'=>'例外を除きます。','level'=>'N2','category'=>'Verbs','status'=>'published'],
            ['word'=>'該当','furigana'=>'がいとう','meaning_en'=>'applicable / corresponding','meaning_bn'=>'','example'=>'該当する項目です。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'開催','furigana'=>'かいさい','meaning_en'=>'holding (an event)','meaning_bn'=>'','example'=>'会議を開催します。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'催促','furigana'=>'さいそく','meaning_en'=>'demand / pressing for','meaning_bn'=>'','example'=>'返事を催促します。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'促進','furigana'=>'そくしん','meaning_en'=>'promotion / acceleration','meaning_bn'=>'','example'=>'経済を促進します。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'抑制','furigana'=>'よくせい','meaning_en'=>'suppression / control','meaning_bn'=>'','example'=>'感情を抑制します。','level'=>'N2','category'=>'Body','status'=>'published'],
            ['word'=>'制度','furigana'=>'せいど','meaning_en'=>'system / institution','meaning_bn'=>'','example'=>'新しい制度です。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'覆う','furigana'=>'おおう','meaning_en'=>'to cover','meaning_bn'=>'','example'=>'雲が空を覆います。','level'=>'N2','category'=>'Verbs','status'=>'published'],
            ['word'=>'崩壊','furigana'=>'ほうかい','meaning_en'=>'collapse','meaning_bn'=>'','example'=>'建物が崩壊しました。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'破壊','furigana'=>'はかい','meaning_en'=>'destruction','meaning_bn'=>'','example'=>'環境を破壊します。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'削除','furigana'=>'さくじょ','meaning_en'=>'deletion','meaning_bn'=>'','example'=>'ファイルを削除します。','level'=>'N2','category'=>'Daily Life','status'=>'published'],
            ['word'=>'縮小','furigana'=>'しゅくしょう','meaning_en'=>'reduction','meaning_bn'=>'','example'=>'規模を縮小します。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'拡大','furigana'=>'かくだい','meaning_en'=>'expansion','meaning_bn'=>'','example'=>'事業を拡大します。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'普及','furigana'=>'ふきゅう','meaning_en'=>'dissemination / spread','meaning_bn'=>'','example'=>'スマホが普及しました。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'隔離','furigana'=>'かくり','meaning_en'=>'isolation','meaning_bn'=>'','example'=>'患者を隔離します。','level'=>'N2','category'=>'Health','status'=>'published'],
            ['word'=>'相互','furigana'=>'そうご','meaning_en'=>'mutual','meaning_bn'=>'','example'=>'相互理解が大切です。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'循環','furigana'=>'じゅんかん','meaning_en'=>'circulation','meaning_bn'=>'','example'=>'血液の循環です。','level'=>'N2','category'=>'Body','status'=>'published'],
            ['word'=>'欠席','furigana'=>'けっせき','meaning_en'=>'absence','meaning_bn'=>'','example'=>'授業を欠席します。','level'=>'N2','category'=>'School','status'=>'published'],
            ['word'=>'欠陥','furigana'=>'けっかん','meaning_en'=>'defect / flaw','meaning_bn'=>'','example'=>'製品の欠陥です。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'観点','furigana'=>'かんてん','meaning_en'=>'viewpoint / perspective','meaning_bn'=>'','example'=>'別の観点から見ます。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'見地','furigana'=>'けんち','meaning_en'=>'standpoint','meaning_bn'=>'','example'=>'経済的な見地から。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'概念','furigana'=>'がいねん','meaning_en'=>'concept','meaning_bn'=>'','example'=>'新しい概念です。','level'=>'N2','category'=>'School','status'=>'published'],
            ['word'=>'仮定','furigana'=>'かてい','meaning_en'=>'assumption / hypothesis','meaning_bn'=>'','example'=>'仮定の話です。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'前向き','furigana'=>'まえむき','meaning_en'=>'positive / forward-looking','meaning_bn'=>'','example'=>'前向きに考えます。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'後ろ向き','furigana'=>'うしろむき','meaning_en'=>'negative / backward-looking','meaning_bn'=>'','example'=>'後ろ向きな態度です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'見解','furigana'=>'けんかい','meaning_en'=>'view / opinion','meaning_bn'=>'','example'=>'専門家の見解です。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'主張','furigana'=>'しゅちょう','meaning_en'=>'assertion / claim','meaning_bn'=>'','example'=>'自分の意見を主張します。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'反論','furigana'=>'はんろん','meaning_en'=>'counterargument','meaning_bn'=>'','example'=>'反論があります。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'譲歩','furigana'=>'じょうほ','meaning_en'=>'concession','meaning_bn'=>'','example'=>'少し譲歩します。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'妥協','furigana'=>'だきょう','meaning_en'=>'compromise','meaning_bn'=>'','example'=>'妥協点を探します。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'躊躇','furigana'=>'ちゅうちょ','meaning_en'=>'hesitation','meaning_bn'=>'','example'=>'躊躇せずに決めます。','level'=>'N2','category'=>'Verbs','status'=>'published'],
            ['word'=>'葛藤','furigana'=>'かっとう','meaning_en'=>'conflict (internal)','meaning_bn'=>'','example'=>'心の葛藤があります。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'打開','furigana'=>'だかい','meaning_en'=>'breakthrough / opening up','meaning_bn'=>'','example'=>'状況を打開します。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'模索','furigana'=>'もさく','meaning_en'=>'groping / searching for','meaning_bn'=>'','example'=>'解決策を模索します。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'試み','furigana'=>'こころみ','meaning_en'=>'attempt / trial','meaning_bn'=>'','example'=>'新しい試みです。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'成果','furigana'=>'せいか','meaning_en'=>'result / achievement','meaning_bn'=>'','example'=>'いい成果が出ました。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'見込み','furigana'=>'みこみ','meaning_en'=>'prospect / expectation','meaning_bn'=>'','example'=>'成功の見込みです。','level'=>'N2','category'=>'Work','status'=>'published'],
            ['word'=>'兆し','furigana'=>'きざし','meaning_en'=>'sign / omen','meaning_bn'=>'','example'=>'回復の兆しです。','level'=>'N2','category'=>'Society','status'=>'published'],
            ['word'=>'端的','furigana'=>'たんてき','meaning_en'=>'direct / concise','meaning_bn'=>'','example'=>'端的に言います。','level'=>'N2','category'=>'Daily Life','status'=>'published'],
            ['word'=>'率直','furigana'=>'そっちょく','meaning_en'=>'frank / candid','meaning_bn'=>'','example'=>'率直な意見です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'的確','furigana'=>'てきかく','meaning_en'=>'accurate / precise','meaning_bn'=>'','example'=>'的確な判断です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'妥当','furigana'=>'だとう','meaning_en'=>'valid / appropriate','meaning_bn'=>'','example'=>'妥当な判断です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'曖昧','furigana'=>'あいまい','meaning_en'=>'ambiguous / vague','meaning_bn'=>'','example'=>'曖昧な返事です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'明白','furigana'=>'めいはく','meaning_en'=>'obvious / clear','meaning_bn'=>'','example'=>'明白な事実です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'顕著','furigana'=>'けんちょ','meaning_en'=>'remarkable / notable','meaning_bn'=>'','example'=>'顕著な変化です。','level'=>'N2','category'=>'Adjectives','status'=>'published'],
            ['word'=>'過剰','furigana'=>'かじょう','meaning_en'=>'excess','meaning_bn'=>'','example'=>'過剰な期待です。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'併用','furigana'=>'へいよう','meaning_en'=>'combined use','meaning_bn'=>'','example'=>'二つの薬を併用します。','level'=>'N1','category'=>'Health','status'=>'published'],
            ['word'=>'合併','furigana'=>'がっぺい','meaning_en'=>'merger','meaning_bn'=>'','example'=>'会社が合併しました。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'陳列','furigana'=>'ちんれつ','meaning_en'=>'display','meaning_bn'=>'','example'=>'商品を陳列します。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'特殊','furigana'=>'とくしゅ','meaning_en'=>'special / peculiar','meaning_bn'=>'','example'=>'特殊な状況です。','level'=>'N1','category'=>'Adjectives','status'=>'published'],
            ['word'=>'却下','furigana'=>'きゃっか','meaning_en'=>'rejection','meaning_bn'=>'','example'=>'提案が却下されました。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'凝縮','furigana'=>'ぎょうしゅく','meaning_en'=>'condensation','meaning_bn'=>'','example'=>'経験が凝縮されています。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'塊','furigana'=>'かたまり','meaning_en'=>'lump / mass','meaning_bn'=>'','example'=>'肉の塊です。','level'=>'N1','category'=>'Food','status'=>'published'],
            ['word'=>'粉砕','furigana'=>'ふんさい','meaning_en'=>'crushing / smashing','meaning_bn'=>'','example'=>'石を粉砕します。','level'=>'N1','category'=>'Daily Life','status'=>'published'],
            ['word'=>'修繕','furigana'=>'しゅうぜん','meaning_en'=>'repair / mending','meaning_bn'=>'','example'=>'屋根を修繕します。','level'=>'N1','category'=>'Daily Life','status'=>'published'],
            ['word'=>'累積','furigana'=>'るいせき','meaning_en'=>'accumulation','meaning_bn'=>'','example'=>'累積した疲労です。','level'=>'N1','category'=>'Body','status'=>'published'],
            ['word'=>'枯れる','furigana'=>'かれる','meaning_en'=>'to wither','meaning_bn'=>'','example'=>'花が枯れました。','level'=>'N1','category'=>'Nature','status'=>'published'],
            ['word'=>'渇望','furigana'=>'かつぼう','meaning_en'=>'craving / thirst for','meaning_bn'=>'','example'=>'自由を渇望します。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'湧く','furigana'=>'わく','meaning_en'=>'to gush / well up','meaning_bn'=>'','example'=>'勇気が湧きました。','level'=>'N1','category'=>'Body','status'=>'published'],
            ['word'=>'漂流','furigana'=>'ひょうりゅう','meaning_en'=>'drifting','meaning_bn'=>'','example'=>'船が漂流しました。','level'=>'N1','category'=>'Nature','status'=>'published'],
            ['word'=>'赴任','furigana'=>'ふにん','meaning_en'=>'taking up a post','meaning_bn'=>'','example'=>'海外に赴任します。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'携帯','furigana'=>'けいたい','meaning_en'=>'carrying / mobile','meaning_bn'=>'','example'=>'携帯電話です。','level'=>'N1','category'=>'Daily Life','status'=>'published'],
            ['word'=>'繁栄','furigana'=>'はんえい','meaning_en'=>'prosperity','meaning_bn'=>'','example'=>'国の繁栄です。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'衰退','furigana'=>'すいたい','meaning_en'=>'decline','meaning_bn'=>'','example'=>'産業が衰退します。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'隆盛','furigana'=>'りゅうせい','meaning_en'=>'prosperity / flourishing','meaning_bn'=>'','example'=>'文化の隆盛です。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'礎','furigana'=>'いしずえ','meaning_en'=>'foundation / cornerstone','meaning_bn'=>'','example'=>'成功の礎です。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'崇拝','furigana'=>'すうはい','meaning_en'=>'worship / adoration','meaning_bn'=>'','example'=>'彼を崇拝しています。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'偏見','furigana'=>'へんけん','meaning_en'=>'prejudice / bias','meaning_bn'=>'','example'=>'偏見を持たないでください。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'執着','furigana'=>'しゅうちゃく','meaning_en'=>'attachment / obsession','meaning_bn'=>'','example'=>'過去に執着します。','level'=>'N1','category'=>'Body','status'=>'published'],
            ['word'=>'擁護','furigana'=>'ようご','meaning_en'=>'advocacy / protection','meaning_bn'=>'','example'=>'人権を擁護します。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'覇権','furigana'=>'はけん','meaning_en'=>'hegemony / supremacy','meaning_bn'=>'','example'=>'覇権を争います。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'紛争','furigana'=>'ふんそう','meaning_en'=>'conflict / dispute','meaning_bn'=>'','example'=>'国際紛争です。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'錯覚','furigana'=>'さっかく','meaning_en'=>'illusion / misperception','meaning_bn'=>'','example'=>'錯覚を起こします。','level'=>'N1','category'=>'Body','status'=>'published'],
            ['word'=>'暁','furigana'=>'あかつき','meaning_en'=>'dawn / daybreak','meaning_bn'=>'','example'=>'暁に出発します。','level'=>'N1','category'=>'Time','status'=>'published'],
            ['word'=>'是正','furigana'=>'ぜせい','meaning_en'=>'correction / rectification','meaning_bn'=>'','example'=>'不正を是正します。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'排除','furigana'=>'はいじょ','meaning_en'=>'exclusion / elimination','meaning_bn'=>'','example'=>'不正を排除します。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'駆使','furigana'=>'くし','meaning_en'=>'making full use of','meaning_bn'=>'','example'=>'技術を駆使します。','level'=>'N1','category'=>'Work','status'=>'published'],
            ['word'=>'醸成','furigana'=>'じょうせい','meaning_en'=>'fostering / brewing (an atmosphere)','meaning_bn'=>'','example'=>'雰囲気を醸成します。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'培う','furigana'=>'つちかう','meaning_en'=>'to cultivate / foster','meaning_bn'=>'','example'=>'力を培います。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'育む','furigana'=>'はぐくむ','meaning_en'=>'to nurture','meaning_bn'=>'','example'=>'才能を育みます。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'諭す','furigana'=>'さとす','meaning_en'=>'to admonish / advise','meaning_bn'=>'','example'=>'子供を諭します。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'戒める','furigana'=>'いましめる','meaning_en'=>'to caution / admonish','meaning_bn'=>'','example'=>'自らを戒めます。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'見なす','furigana'=>'みなす','meaning_en'=>'to regard as / deem','meaning_bn'=>'','example'=>'賛成と見なします。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'辿る','furigana'=>'たどる','meaning_en'=>'to follow (a path/trail)','meaning_bn'=>'','example'=>'記憶を辿ります。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'遂げる','furigana'=>'とげる','meaning_en'=>'to accomplish','meaning_bn'=>'','example'=>'目的を遂げます。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'担う','furigana'=>'になう','meaning_en'=>'to bear / carry (responsibility)','meaning_bn'=>'','example'=>'責任を担います。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'賄う','furigana'=>'まかなう','meaning_en'=>'to cover (costs) / provide for','meaning_bn'=>'','example'=>'費用を賄います。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'見合わせる','furigana'=>'みあわせる','meaning_en'=>'to postpone / hold off','meaning_bn'=>'','example'=>'計画を見合わせます。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'踏まえる','furigana'=>'ふまえる','meaning_en'=>'to take into account','meaning_bn'=>'','example'=>'結果を踏まえます。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'兼ねる','furigana'=>'かねる','meaning_en'=>'to serve two purposes / find hard to','meaning_bn'=>'','example'=>'判断しかねます。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'免れる','furigana'=>'まぬかれる','meaning_en'=>'to escape / avoid','meaning_bn'=>'','example'=>'責任を免れません。','level'=>'N1','category'=>'Verbs','status'=>'published'],
            ['word'=>'巧み','furigana'=>'たくみ','meaning_en'=>'skillful / clever','meaning_bn'=>'','example'=>'巧みな技術です。','level'=>'N1','category'=>'Adjectives','status'=>'published'],
            ['word'=>'如実','furigana'=>'にょじつ','meaning_en'=>'vividly / realistically','meaning_bn'=>'','example'=>'如実に表れています。','level'=>'N1','category'=>'Adjectives','status'=>'published'],
            ['word'=>'顕在','furigana'=>'けんざい','meaning_en'=>'manifest / apparent','meaning_bn'=>'','example'=>'顕在化した問題です。','level'=>'N1','category'=>'Society','status'=>'published'],
            ['word'=>'潜在','furigana'=>'せんざい','meaning_en'=>'latent / potential','meaning_bn'=>'','example'=>'潜在能力があります。','level'=>'N1','category'=>'Society','status'=>'published'],
        ];
        foreach ($vocabulary as $row) {
            Vocabulary::firstOrCreate(['word'=>$row['word'],'level'=>$row['level']], $row);
        }

        $lessons = [
            ['title'=>'Causative Form — Making and Letting Someone Do Something','category'=>'Grammar','level'=>'N3','content'=>'The causative form (使役形, shieki-kei) expresses making or letting someone do something.

Group 1: change final u-sound to a-sound + せる
書く → 書かせる (kakaseru) - to make someone write
Group 2: drop る, add させる
食べる → 食べさせる (tabesaseru) - to make someone eat
Irregular: する → させる, 来る → 来させる (kosaseru)

母は子供に野菜を食べさせます。(Haha wa kodomo ni yasai o tabesasemasu.) - The mother makes her child eat vegetables.

With intransitive verbs of emotion, causative often means \'let\' rather than \'force\': 行かせてください (ikasete kudasai) - please let me go.','status'=>'published'],
            ['title'=>'Passive Form — A Fuller Look','category'=>'Grammar','level'=>'N3','content'=>'The passive form (受身形) marks the subject as receiving an action, similar to English \'was done to\'.

Group 1: change u-sound to a-sound + れる
読む → 読まれる (yomareru) - to be read
Group 2: drop る, add られる
見る → 見られる (mirareru) - to be seen
Irregular: する → される, 来る → 来られる

この本は多くの人に読まれています。(Kono hon wa ooku no hito ni yomarete imasu.) - This book is read by many people.

Japanese also has a \'suffering passive\', where the subject is negatively affected by someone else\'s action, even with intransitive verbs: 雨に降られました (ame ni furaremashita) - I got rained on (and was inconvenienced).','status'=>'published'],
            ['title'=>'～はずだ and ～に違いない — Expressing Strong Certainty','category'=>'Grammar','level'=>'N3','content'=>'～はずだ (hazu da) expresses a strong expectation based on reasoning or evidence — \'it should be the case that...\'

彼はもう着いたはずです。(Kare wa mou tsuita hazu desu.) - He should have already arrived (based on what I know).

～に違いない (ni chigainai) expresses near-certainty, stronger than でしょう — \'must be\'.

これは彼のかばんに違いない。(Kore wa kare no kaban ni chigainai.) - This must be his bag.

Both are judgments, not direct observations — they signal the speaker is reasoning from evidence, not stating a plain fact.','status'=>'published'],
            ['title'=>'Degrees of Certainty — かもしれない, だろう, に違いない','category'=>'Grammar','level'=>'N3','content'=>'Japanese has several ways to express how sure you are about something, ranging from unsure to very sure.

かもしれない (kamoshirenai) - \'might be\' - lowest certainty.
明日は雨かもしれません。- It might rain tomorrow.

だろう / でしょう (darou / deshou) - \'probably\' - medium certainty.
明日は雨でしょう。- It will probably rain tomorrow.

に違いない (ni chigainai) - \'must be\' - high certainty based on reasoning.
この空だと、雨に違いない。- With this sky, it must rain.

Choosing the right one signals exactly how confident you are — useful for sounding natural rather than overly blunt or vague.','status'=>'published'],
            ['title'=>'そうだ (Hearsay vs Appearance) and ようだ／みたいだ','category'=>'Grammar','level'=>'N3','content'=>'そうだ has two different meanings depending on what it attaches to.

Hearsay そうだ (attaches to plain form): \'I heard that...\'
天気予報によると、明日は雨だそうです。- According to the forecast, I heard it will rain tomorrow.

Appearance そうだ (attaches to stem of adjectives/verbs): \'looks like / seems\'
このケーキはおいしそうです。- This cake looks delicious.

ようだ／みたいだ (youda/mitaida) express an impression based on direct observation or comparison — みたいだ is more casual.
彼は忙しいようです。- He seems busy (based on what I can see).','status'=>'published'],
            ['title'=>'～ば～ほど and ～につれて／に伴って — Proportional Change','category'=>'Grammar','level'=>'N3','content'=>'～ば～ほど (ba...hodo) means \'the more... the more...\'

勉強すればするほど、上手になります。(Benkyou sureba suru hodo, jouzu ni narimasu.) - The more you study, the better you get.

～につれて and ～に伴って both mean \'as... (something else happens)\', describing two things changing together. に伴って is slightly more formal.

年を取るにつれて、体力が落ちます。- As one gets older, physical strength declines.','status'=>'published'],
            ['title'=>'～てほしい and ～てもらいたい — Wanting Someone to Do Something','category'=>'Grammar','level'=>'N3','content'=>'～てほしい (te hoshii) expresses wanting someone else to do something — literally \'I want [it] to be done\'.

もっと勉強してほしいです。(Motto benkyou shite hoshii desu.) - I want you to study more.

～てもらいたい (te moraitai) is a more polite/indirect equivalent, based on もらう (to receive a favor).

先生に説明してもらいたいです。(Sensei ni setsumei shite moraitai desu.) - I would like the teacher to explain.

Negative form: ～ないでほしい means \'I want you NOT to do something\': 行かないでほしい。- I don\'t want you to go.','status'=>'published'],
            ['title'=>'Review: ～ことになる／にする and ～わけだ／わけではない','category'=>'Grammar','level'=>'N3','content'=>'Quick review: ～ことになる means a decision was made (often by circumstances), while ～ことにする means the speaker actively decided.
引っ越すことになりました。- It has been decided that I\'ll move (circumstances).
引っ越すことにしました。- I decided to move (my choice).

～わけだ (wake da) expresses a natural conclusion — \'so that means...\' / \'no wonder...\'
彼は日本に10年住んでいた。だから日本語が上手なわけだ。- He lived in Japan for 10 years. That\'s why (no wonder) his Japanese is good.

～わけではない (wake dewa nai) softens a denial — \'it\'s not that...\' rather than a flat no.
嫌いなわけではありません。- It\'s not that I dislike it (just not my first choice).','status'=>'published'],
            ['title'=>'～ざるを得ない — Having No Choice But To','category'=>'Grammar','level'=>'N2','content'=>'～ざるを得ない (zaru o enai) means \'have no choice but to\' or \'cannot help but\' — attached to the negative stem of a verb (drop ない, add ざるを得ない).

行く → 行かざるを得ない (ikazaru o enai) - have no choice but to go.
する is irregular: せざるを得ない (sezaru o enai).

給料が安いので、転職せざるを得ません。(Kyuuryou ga yasui node, tenshoku sezaru o emasen.) - Since the pay is low, I have no choice but to change jobs.

This expresses reluctant necessity — the speaker doesn\'t want to, but circumstances force it.','status'=>'published'],
            ['title'=>'～わけにはいかない — Can\'t Afford To / Can\'t Just','category'=>'Grammar','level'=>'N2','content'=>'～わけにはいかない (wake ni wa ikanai) expresses that something is not socially, morally, or practically permissible, even if physically possible.

明日は試験があるので、遊ぶわけにはいかない。(Ashita wa shiken ga aru node, asobu wake ni wa ikanai.) - I have an exam tomorrow, so I can\'t just go play.

Compare with ～ざるを得ない: わけにはいかない focuses on why you CAN\'T do something (a restraint), while ざるを得ない focuses on being forced INTO an action.','status'=>'published'],
            ['title'=>'～ものの and ～とはいえ — Although / However','category'=>'Grammar','level'=>'N2','content'=>'～ものの (mono no) connects two clauses with a contrast, similar to \'although\' — often used in slightly formal writing.

約束したものの、行けませんでした。(Yakusoku shita mono no, ikemasen deshita.) - Although I promised, I couldn\'t go.

～とはいえ (to wa ie) means \'having said that\' / \'even though\' — acknowledges a fact while pointing out it doesn\'t change the outcome.

忙しいとはいえ、連絡ぐらいはできたはずです。(Isogashii to wa ie, renraku gurai wa dekita hazu desu.) - Even though you were busy, you could have at least contacted me.','status'=>'published'],
            ['title'=>'～あまり — To Such An Extent That','category'=>'Grammar','level'=>'N2','content'=>'～あまり (amari) means \'due to excessive...\' — connects an intense state or emotion to an unusual resulting action.

心配のあまり、眠れませんでした。(Shinpai no amari, nemuremasen deshita.) - Because I was so worried, I couldn\'t sleep.

Attaches to noun + の, or a verb in dictionary form + あまり(に): 考えすぎたあまり、頭が痛くなりました。- From thinking too much, I got a headache.','status'=>'published'],
            ['title'=>'～に伴って, ～につれて, and ～次第 — As Things Change','category'=>'Grammar','level'=>'N2','content'=>'Building on N3\'s ～につれて/に伴って: at N2 level you\'ll also see ～次第 (shidai), meaning \'as soon as\' or \'depending on\'.

\'As soon as\' meaning: 着き次第、連絡します。(Tsuki shidai, renraku shimasu.) - I\'ll contact you as soon as I arrive.

\'Depending on\' meaning: 天気次第で、中止になります。(Tenki shidai de, chuushi ni narimasu.) - Depending on the weather, it may be canceled.

Context tells you which meaning applies — right after a verb stem it usually means \'as soon as\'; after a noun + 次第で it usually means \'depending on\'.','status'=>'published'],
            ['title'=>'～てはじめて — Only After Doing X (Did I Realize...)','category'=>'Grammar','level'=>'N2','content'=>'～てはじめて (te hajimete) means \'only after doing X\' — often used to express that some realization or understanding only came after an experience.

自分で経験してはじめて、大変さが分かりました。(Jibun de keiken shite hajimete, taihensa ga wakarimashita.) - It was only after experiencing it myself that I understood how hard it was.

This pattern highlights that prior assumptions were incomplete until direct experience corrected them.','status'=>'published'],
            ['title'=>'～ばかりに — Precisely Because Of (Regrettable Cause)','category'=>'Grammar','level'=>'N2','content'=>'～ばかりに (bakari ni) means \'just because of\' or \'all because of\' — usually followed by a negative or unfortunate result, expressing regret.

遅れたばかりに、電車に乗れませんでした。(Okureta bakari ni, densha ni noremasen deshita.) - Just because I was late, I couldn\'t catch the train.

It\'s similar to ため (because of) but carries a stronger sense of blame or regret about the cause.','status'=>'published'],
            ['title'=>'～かのように — As If','category'=>'Grammar','level'=>'N2','content'=>'～かのように (ka no you ni) means \'as if\' — describing something that resembles a state without actually being that state.

彼はまるで何も知らないかのように振る舞いました。(Kare wa marude nani mo shiranai ka no you ni furumaimashita.) - He behaved as if he knew nothing.

Often paired with まるで (marude, \'as if/just like\') for emphasis, as in the example above.','status'=>'published'],
            ['title'=>'～ずにはおかない — Won\'t Let It Go Without','category'=>'Grammar','level'=>'N1','content'=>'～ずにはおかない (zu ni wa okanai) is a literary, emphatic expression meaning something will inevitably happen or provoke a strong reaction — \'is bound to\' or \'cannot help but result in\'.

この映画は観客を感動させずにはおかない。(Kono eiga wa kankyaku o kandou sasezu ni wa okanai.) - This movie is bound to move the audience.

It\'s built on the causative + negative + はおかない (\'won\'t leave it alone/undone\'), giving a sense that the outcome is unavoidable given the cause.','status'=>'published'],
            ['title'=>'～きらいがある — Has a Tendency To (Negative Nuance)','category'=>'Grammar','level'=>'N1','content'=>'～きらいがある (kirai ga aru) describes a tendency toward an undesirable habit or pattern — \'tends to\' with a critical undertone.

彼は物事を悲観的に見るきらいがある。(Kare wa monogoto o hikanteki ni miru kirai ga aru.) - He has a tendency to view things pessimistically.

Unlike neutral \'tend to\' phrases, きらいがある almost always signals the speaker views the tendency as a flaw.','status'=>'published'],
            ['title'=>'～てまで and ～てでも — Even to the Extent of','category'=>'Grammar','level'=>'N1','content'=>'～てまで (te made) expresses that an action goes to an extreme, often implying it\'s excessive or questionable — \'even to the point of doing X\'.

健康を犠牲にしてまで働く必要はない。(Kenkou o gisei ni shite made hataraku hitsuyou wa nai.) - There\'s no need to work to the point of sacrificing your health.

～てでも is similar but often used for a determined, positive resolve — \'even if it means doing X, I will...\'
借金してでも、留学したいです。- Even if it means going into debt, I want to study abroad.','status'=>'published'],
            ['title'=>'～べからず and ～べからざる — Formal Prohibition','category'=>'Grammar','level'=>'N1','content'=>'～べからず (bekarazu) is a very formal, literary way to say \'must not\' — often seen on signs or in formal writing, derived from classical Japanese.

芝生に入るべからず。(Shibafu ni hairu bekarazu.) - Do not step on the grass.

～べからざる (bekarazaru) is the attributive form, used before a noun: 許すべからざる行為 (yurusu bekarazaru koui) - an unforgivable act.','status'=>'published'],
            ['title'=>'～に至るまで and ～に至って — Up To / Reaching The Point Of','category'=>'Grammar','level'=>'N1','content'=>'～に至るまで (ni itaru made) means \'all the way up to / even including\' — emphasizing a wide, exhaustive range.

細かい部分に至るまで、確認しました。(Komakai bubun ni itaru made, kakunin shimashita.) - I checked everything, right down to the smallest details.

～に至って (ni itatte) means \'now that it has reached the point of...\' — often used when a situation has escalated to a serious stage.

この期に至って、今さら断れない。(Kono ki ni itatte, imasara kotowarenai.) - Now that things have come this far, I can\'t refuse at this point.','status'=>'published'],
            ['title'=>'～んばかりに — As If About To / Almost','category'=>'Grammar','level'=>'N1','content'=>'～んばかりに (n bakari ni) describes something on the verge of happening, or an exaggerated appearance as if it were about to happen — \'as if about to\' / \'practically\'.

泣かんばかりに頼んできました。(Nakan bakari ni tanonde kimashita.) - He asked me practically in tears (as if about to cry).

This is a literary, somewhat dramatic construction, commonly used to describe intense emotional expressions.','status'=>'published'],
            ['title'=>'～まみれ and ～ずくめ — Covered In / All ___','category'=>'Grammar','level'=>'N1','content'=>'～まみれ (mamire) means \'covered in / smeared with\' — usually for something dirty or unpleasant, attached directly to a noun.

泥まみれになって働きました。(Doro mamire ni natte hatarakimashita.) - I worked until I was covered in mud.

～ずくめ (zukume) means \'nothing but / all ___\', describing something entirely made up of one quality.

今年はいいことずくめでした。(Kotoshi wa ii koto zukume deshita.) - This year was nothing but good things.','status'=>'published'],
            ['title'=>'～てやまない and ～極まりない — Never-Ending / Extremely','category'=>'Grammar','level'=>'N1','content'=>'～てやまない (te yamanai) means \'never stops / unceasingly\' — usually attached to verbs of hoping, wishing, or respecting, in formal contexts.

皆様のご健康を願ってやみません。(Minasama no gokenkou o negatte yamimasen.) - I sincerely and continuously wish for everyone\'s health.

～極まりない (kiwamarinai) means \'extremely / to the utmost degree\', attached to na-adjectives, often describing something negative in the strongest terms.

彼の態度は失礼極まりない。(Kare no taido wa shitsurei kiwamarinai.) - His attitude is utterly rude.','status'=>'published'],
        ];
        foreach ($lessons as $row) {
            Lesson::firstOrCreate(['title'=>$row['title'],'level'=>$row['level']], $row);
        }
    }

    public static function n3GrammarLessons(): array
    {
        return [
            ['Causative Form — Making and Letting Someone Do Something', 'Grammar', 'N3', 'The causative form (使役形, shieki-kei) expresses making or letting someone do something.

Group 1: change final u-sound to a-sound + せる
書く → 書かせる (kakaseru) - to make someone write
Group 2: drop る, add させる
食べる → 食べさせる (tabesaseru) - to make someone eat
Irregular: する → させる, 来る → 来させる (kosaseru)

母は子供に野菜を食べさせます。(Haha wa kodomo ni yasai o tabesasemasu.) - The mother makes her child eat vegetables.

With intransitive verbs of emotion, causative often means \'let\' rather than \'force\': 行かせてください (ikasete kudasai) - please let me go.'],
            ['Passive Form — A Fuller Look', 'Grammar', 'N3', 'The passive form (受身形) marks the subject as receiving an action, similar to English \'was done to\'.

Group 1: change u-sound to a-sound + れる
読む → 読まれる (yomareru) - to be read
Group 2: drop る, add られる
見る → 見られる (mirareru) - to be seen
Irregular: する → される, 来る → 来られる

この本は多くの人に読まれています。(Kono hon wa ooku no hito ni yomarete imasu.) - This book is read by many people.

Japanese also has a \'suffering passive\', where the subject is negatively affected by someone else\'s action, even with intransitive verbs: 雨に降られました (ame ni furaremashita) - I got rained on (and was inconvenienced).'],
            ['～はずだ and ～に違いない — Expressing Strong Certainty', 'Grammar', 'N3', '～はずだ (hazu da) expresses a strong expectation based on reasoning or evidence — \'it should be the case that...\'

彼はもう着いたはずです。(Kare wa mou tsuita hazu desu.) - He should have already arrived (based on what I know).

～に違いない (ni chigainai) expresses near-certainty, stronger than でしょう — \'must be\'.

これは彼のかばんに違いない。(Kore wa kare no kaban ni chigainai.) - This must be his bag.

Both are judgments, not direct observations — they signal the speaker is reasoning from evidence, not stating a plain fact.'],
            ['Degrees of Certainty — かもしれない, だろう, に違いない', 'Grammar', 'N3', 'Japanese has several ways to express how sure you are about something, ranging from unsure to very sure.

かもしれない (kamoshirenai) - \'might be\' - lowest certainty.
明日は雨かもしれません。- It might rain tomorrow.

だろう / でしょう (darou / deshou) - \'probably\' - medium certainty.
明日は雨でしょう。- It will probably rain tomorrow.

に違いない (ni chigainai) - \'must be\' - high certainty based on reasoning.
この空だと、雨に違いない。- With this sky, it must rain.

Choosing the right one signals exactly how confident you are — useful for sounding natural rather than overly blunt or vague.'],
            ['そうだ (Hearsay vs Appearance) and ようだ／みたいだ', 'Grammar', 'N3', 'そうだ has two different meanings depending on what it attaches to.

Hearsay そうだ (attaches to plain form): \'I heard that...\'
天気予報によると、明日は雨だそうです。- According to the forecast, I heard it will rain tomorrow.

Appearance そうだ (attaches to stem of adjectives/verbs): \'looks like / seems\'
このケーキはおいしそうです。- This cake looks delicious.

ようだ／みたいだ (youda/mitaida) express an impression based on direct observation or comparison — みたいだ is more casual.
彼は忙しいようです。- He seems busy (based on what I can see).'],
            ['～ば～ほど and ～につれて／に伴って — Proportional Change', 'Grammar', 'N3', '～ば～ほど (ba...hodo) means \'the more... the more...\'

勉強すればするほど、上手になります。(Benkyou sureba suru hodo, jouzu ni narimasu.) - The more you study, the better you get.

～につれて and ～に伴って both mean \'as... (something else happens)\', describing two things changing together. に伴って is slightly more formal.

年を取るにつれて、体力が落ちます。- As one gets older, physical strength declines.'],
            ['～てほしい and ～てもらいたい — Wanting Someone to Do Something', 'Grammar', 'N3', '～てほしい (te hoshii) expresses wanting someone else to do something — literally \'I want [it] to be done\'.

もっと勉強してほしいです。(Motto benkyou shite hoshii desu.) - I want you to study more.

～てもらいたい (te moraitai) is a more polite/indirect equivalent, based on もらう (to receive a favor).

先生に説明してもらいたいです。(Sensei ni setsumei shite moraitai desu.) - I would like the teacher to explain.

Negative form: ～ないでほしい means \'I want you NOT to do something\': 行かないでほしい。- I don\'t want you to go.'],
            ['Review: ～ことになる／にする and ～わけだ／わけではない', 'Grammar', 'N3', 'Quick review: ～ことになる means a decision was made (often by circumstances), while ～ことにする means the speaker actively decided.
引っ越すことになりました。- It has been decided that I\'ll move (circumstances).
引っ越すことにしました。- I decided to move (my choice).

～わけだ (wake da) expresses a natural conclusion — \'so that means...\' / \'no wonder...\'
彼は日本に10年住んでいた。だから日本語が上手なわけだ。- He lived in Japan for 10 years. That\'s why (no wonder) his Japanese is good.

～わけではない (wake dewa nai) softens a denial — \'it\'s not that...\' rather than a flat no.
嫌いなわけではありません。- It\'s not that I dislike it (just not my first choice).'],
        ];
    }

    public static function n2GrammarLessons(): array
    {
        return [
            ['～ざるを得ない — Having No Choice But To', 'Grammar', 'N2', '～ざるを得ない (zaru o enai) means \'have no choice but to\' or \'cannot help but\' — attached to the negative stem of a verb (drop ない, add ざるを得ない).

行く → 行かざるを得ない (ikazaru o enai) - have no choice but to go.
する is irregular: せざるを得ない (sezaru o enai).

給料が安いので、転職せざるを得ません。(Kyuuryou ga yasui node, tenshoku sezaru o emasen.) - Since the pay is low, I have no choice but to change jobs.

This expresses reluctant necessity — the speaker doesn\'t want to, but circumstances force it.'],
            ['～わけにはいかない — Can\'t Afford To / Can\'t Just', 'Grammar', 'N2', '～わけにはいかない (wake ni wa ikanai) expresses that something is not socially, morally, or practically permissible, even if physically possible.

明日は試験があるので、遊ぶわけにはいかない。(Ashita wa shiken ga aru node, asobu wake ni wa ikanai.) - I have an exam tomorrow, so I can\'t just go play.

Compare with ～ざるを得ない: わけにはいかない focuses on why you CAN\'T do something (a restraint), while ざるを得ない focuses on being forced INTO an action.'],
            ['～ものの and ～とはいえ — Although / However', 'Grammar', 'N2', '～ものの (mono no) connects two clauses with a contrast, similar to \'although\' — often used in slightly formal writing.

約束したものの、行けませんでした。(Yakusoku shita mono no, ikemasen deshita.) - Although I promised, I couldn\'t go.

～とはいえ (to wa ie) means \'having said that\' / \'even though\' — acknowledges a fact while pointing out it doesn\'t change the outcome.

忙しいとはいえ、連絡ぐらいはできたはずです。(Isogashii to wa ie, renraku gurai wa dekita hazu desu.) - Even though you were busy, you could have at least contacted me.'],
            ['～あまり — To Such An Extent That', 'Grammar', 'N2', '～あまり (amari) means \'due to excessive...\' — connects an intense state or emotion to an unusual resulting action.

心配のあまり、眠れませんでした。(Shinpai no amari, nemuremasen deshita.) - Because I was so worried, I couldn\'t sleep.

Attaches to noun + の, or a verb in dictionary form + あまり(に): 考えすぎたあまり、頭が痛くなりました。- From thinking too much, I got a headache.'],
            ['～に伴って, ～につれて, and ～次第 — As Things Change', 'Grammar', 'N2', 'Building on N3\'s ～につれて/に伴って: at N2 level you\'ll also see ～次第 (shidai), meaning \'as soon as\' or \'depending on\'.

\'As soon as\' meaning: 着き次第、連絡します。(Tsuki shidai, renraku shimasu.) - I\'ll contact you as soon as I arrive.

\'Depending on\' meaning: 天気次第で、中止になります。(Tenki shidai de, chuushi ni narimasu.) - Depending on the weather, it may be canceled.

Context tells you which meaning applies — right after a verb stem it usually means \'as soon as\'; after a noun + 次第で it usually means \'depending on\'.'],
            ['～てはじめて — Only After Doing X (Did I Realize...)', 'Grammar', 'N2', '～てはじめて (te hajimete) means \'only after doing X\' — often used to express that some realization or understanding only came after an experience.

自分で経験してはじめて、大変さが分かりました。(Jibun de keiken shite hajimete, taihensa ga wakarimashita.) - It was only after experiencing it myself that I understood how hard it was.

This pattern highlights that prior assumptions were incomplete until direct experience corrected them.'],
            ['～ばかりに — Precisely Because Of (Regrettable Cause)', 'Grammar', 'N2', '～ばかりに (bakari ni) means \'just because of\' or \'all because of\' — usually followed by a negative or unfortunate result, expressing regret.

遅れたばかりに、電車に乗れませんでした。(Okureta bakari ni, densha ni noremasen deshita.) - Just because I was late, I couldn\'t catch the train.

It\'s similar to ため (because of) but carries a stronger sense of blame or regret about the cause.'],
            ['～かのように — As If', 'Grammar', 'N2', '～かのように (ka no you ni) means \'as if\' — describing something that resembles a state without actually being that state.

彼はまるで何も知らないかのように振る舞いました。(Kare wa marude nani mo shiranai ka no you ni furumaimashita.) - He behaved as if he knew nothing.

Often paired with まるで (marude, \'as if/just like\') for emphasis, as in the example above.'],
        ];
    }

    public static function n1GrammarLessons(): array
    {
        return [
            ['～ずにはおかない — Won\'t Let It Go Without', 'Grammar', 'N1', '～ずにはおかない (zu ni wa okanai) is a literary, emphatic expression meaning something will inevitably happen or provoke a strong reaction — \'is bound to\' or \'cannot help but result in\'.

この映画は観客を感動させずにはおかない。(Kono eiga wa kankyaku o kandou sasezu ni wa okanai.) - This movie is bound to move the audience.

It\'s built on the causative + negative + はおかない (\'won\'t leave it alone/undone\'), giving a sense that the outcome is unavoidable given the cause.'],
            ['～きらいがある — Has a Tendency To (Negative Nuance)', 'Grammar', 'N1', '～きらいがある (kirai ga aru) describes a tendency toward an undesirable habit or pattern — \'tends to\' with a critical undertone.

彼は物事を悲観的に見るきらいがある。(Kare wa monogoto o hikanteki ni miru kirai ga aru.) - He has a tendency to view things pessimistically.

Unlike neutral \'tend to\' phrases, きらいがある almost always signals the speaker views the tendency as a flaw.'],
            ['～てまで and ～てでも — Even to the Extent of', 'Grammar', 'N1', '～てまで (te made) expresses that an action goes to an extreme, often implying it\'s excessive or questionable — \'even to the point of doing X\'.

健康を犠牲にしてまで働く必要はない。(Kenkou o gisei ni shite made hataraku hitsuyou wa nai.) - There\'s no need to work to the point of sacrificing your health.

～てでも is similar but often used for a determined, positive resolve — \'even if it means doing X, I will...\'
借金してでも、留学したいです。- Even if it means going into debt, I want to study abroad.'],
            ['～べからず and ～べからざる — Formal Prohibition', 'Grammar', 'N1', '～べからず (bekarazu) is a very formal, literary way to say \'must not\' — often seen on signs or in formal writing, derived from classical Japanese.

芝生に入るべからず。(Shibafu ni hairu bekarazu.) - Do not step on the grass.

～べからざる (bekarazaru) is the attributive form, used before a noun: 許すべからざる行為 (yurusu bekarazaru koui) - an unforgivable act.'],
            ['～に至るまで and ～に至って — Up To / Reaching The Point Of', 'Grammar', 'N1', '～に至るまで (ni itaru made) means \'all the way up to / even including\' — emphasizing a wide, exhaustive range.

細かい部分に至るまで、確認しました。(Komakai bubun ni itaru made, kakunin shimashita.) - I checked everything, right down to the smallest details.

～に至って (ni itatte) means \'now that it has reached the point of...\' — often used when a situation has escalated to a serious stage.

この期に至って、今さら断れない。(Kono ki ni itatte, imasara kotowarenai.) - Now that things have come this far, I can\'t refuse at this point.'],
            ['～んばかりに — As If About To / Almost', 'Grammar', 'N1', '～んばかりに (n bakari ni) describes something on the verge of happening, or an exaggerated appearance as if it were about to happen — \'as if about to\' / \'practically\'.

泣かんばかりに頼んできました。(Nakan bakari ni tanonde kimashita.) - He asked me practically in tears (as if about to cry).

This is a literary, somewhat dramatic construction, commonly used to describe intense emotional expressions.'],
            ['～まみれ and ～ずくめ — Covered In / All ___', 'Grammar', 'N1', '～まみれ (mamire) means \'covered in / smeared with\' — usually for something dirty or unpleasant, attached directly to a noun.

泥まみれになって働きました。(Doro mamire ni natte hatarakimashita.) - I worked until I was covered in mud.

～ずくめ (zukume) means \'nothing but / all ___\', describing something entirely made up of one quality.

今年はいいことずくめでした。(Kotoshi wa ii koto zukume deshita.) - This year was nothing but good things.'],
            ['～てやまない and ～極まりない — Never-Ending / Extremely', 'Grammar', 'N1', '～てやまない (te yamanai) means \'never stops / unceasingly\' — usually attached to verbs of hoping, wishing, or respecting, in formal contexts.

皆様のご健康を願ってやみません。(Minasama no gokenkou o negatte yamimasen.) - I sincerely and continuously wish for everyone\'s health.

～極まりない (kiwamarinai) means \'extremely / to the utmost degree\', attached to na-adjectives, often describing something negative in the strongest terms.

彼の態度は失礼極まりない。(Kare no taido wa shitsurei kiwamarinai.) - His attitude is utterly rude.'],
        ];
    }
}
