<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\LessonAssignment;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StructuredLearningUpgradeSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAssignments();
        $this->enrichLessonContent();
        $this->ensureFinalExamQuestions();
    }

    private function createAssignments(): void
    {
        Lesson::whereNotNull('course_module_id')->where('status', 'published')->get()->each(function (Lesson $lesson) {
            $instruction = match ($lesson->category) {
                'Vocabulary' => "Choose at least five words from this lesson. Write an original Japanese sentence for each word. Then write one short paragraph that uses at least three of the words naturally.",
                'Kanji' => "Choose five kanji from this lesson. For each kanji, write the meaning, one reading, one compound word, and one original sentence using that compound.",
                'Grammar' => "Explain the main grammar point in your own words. Then write three original Japanese sentences: one affirmative sentence, one negative or contrasting sentence, and one sentence connected to your daily life.",
                'Reading' => "Write a short summary of the reading in your own words. List five useful words or expressions from the text and answer: Who/what is the text about? What is the main point? What detail was most important?",
                'Listening' => "After studying the dialogue/script, write the situation, the speakers' main intention, and three key expressions you heard. Then write one response you could naturally say in the same situation.",
                default => "Write a short summary of what you learned and create three original examples that show you can use the lesson content.",
            };

            LessonAssignment::updateOrCreate(
                ['lesson_id' => $lesson->id],
                ['instructions' => $instruction, 'minimum_characters' => 30]
            );
        });
    }

    private function enrichLessonContent(): void
    {
        Lesson::with('module.section.course')
            ->whereNotNull('course_module_id')
            ->where('status', 'published')
            ->get()
            ->each(function (Lesson $lesson) {
                $content = trim((string) $lesson->content);
                $placeholder = Str::contains($content, ['still being written', 'starter content', 'Replace it from the admin panel']);

                if (in_array($lesson->category, ['Reading', 'Listening'], true)) {
                    $base = $placeholder ? '' : $content;
                    if ($placeholder || mb_strlen($content) < 1000) {
                        $lesson->update([
                            'title' => str_replace(' (Coming Soon)', '', $lesson->title),
                            'content' => trim($base."\n\n".$this->comprehensionPack($lesson)),
                            'estimated_minutes' => max((int) $lesson->estimated_minutes, 20),
                            'xp_reward' => max((int) $lesson->xp_reward, 20),
                        ]);
                    }
                    return;
                }

                if ($lesson->category === 'Grammar' && mb_strlen($content) < 1100 && ! Str::contains($content, 'Extended Study Guide')) {
                    $lesson->update([
                        'content' => $content."\n\n".$this->grammarStudyGuide($lesson),
                        'estimated_minutes' => max((int) $lesson->estimated_minutes, 18),
                    ]);
                }
            });
    }

    private function comprehensionPack(Lesson $lesson): string
    {
        $level = $lesson->level;
        $title = str_replace(' (Coming Soon)', '', $lesson->title);
        $topic = $lesson->module?->title ?: $lesson->category;

        if ($lesson->category === 'Reading') {
            $sample = match ($level) {
                'N5' => "今日[きょう]は土曜日[どようび]です。朝[あさ]、私は駅[えき]の近[ちか]くのカフェへ行[い]きました。コーヒーを飲[の]みながら、日本語[にほんご]の本[ほん]を読[よ]みました。昼[ひる]から友達[ともだち]と買[か]い物[もの]をしました。とても楽[たの]しい一日[いちにち]でした。",
                'N4' => "来月[らいげつ]、学校[がっこう]で国際交流[こくさいこうりゅう]イベントがあります。参加[さんか]したい学生[がくせい]は金曜日[きんようび]までに申込書[もうしこみしょ]を出[だ]してください。当日[とうじつ]は自分[じぶん]の国[くに]の食[た]べ物[もの]や文化[ぶんか]について紹介[しょうかい]します。準備[じゅんび]が必要[ひつよう]ですが、いろいろな人[ひと]と話[はな]せる良[よ]い機会[きかい]です。",
                'N3' => "最近[さいきん]、働[はたら]き方[かた]について考[かんが]える人[ひと]が増[ふ]えている。通勤[つうきん]時間[じかん]を減[へ]らすために在宅勤務[ざいたくきんむ]を選[えら]ぶ人もいれば、同僚[どうりょう]との交流[こうりゅう]を大切[たいせつ]にして出社[しゅっしゃ]する人もいる。大切なのは、一つの方法[ほうほう]を全員[ぜんいん]に当[あ]てはめるのではなく、仕事[しごと]の内容[ないよう]や生活[せいかつ]に合[あ]わせて選択[せんたく]できることだ。",
                'N2' => "新[あたら]しい技術[ぎじゅつ]が社会[しゃかい]に広[ひろ]がると、便利[べんり]さだけでなく、それをどのように使[つか]うべきかという議論[ぎろん]も生[う]まれる。特[とく]に情報[じょうほう]を扱[あつか]うサービスでは、利用者[りようしゃ]が仕組[しく]みを理解[りかい]し、自分[じぶん]の情報[じょうほう]がどのように利用[りよう]されるかを確認[かくにん]できることが重要[じゅうよう]だ。技術[ぎじゅつ]の発展[はってん]と信頼[しんらい]を両立[りょうりつ]させるためには、提供者[ていきょうしゃ]と利用者[りようしゃ]の双方[そうほう]が責任[せきにん]を持[も]つ必要[ひつよう]がある。",
                default => "社会[しゃかい]の変化[へんか]を理解[りかい]する際[さい]には、目[め]の前[まえ]の出来事[できごと]だけに注目[ちゅうもく]するのではなく、その背景[はいけい]にある制度[せいど]、価値観[かちかん]、歴史的[れきしてき]な経緯[けいい]まで考慮[こうりょ]する必要[ひつよう]がある。ある対策[たいさく]が短期的[たんきてき]には効果的[こうかてき]に見[み]えても、長期的[ちょうきてき]には別[べつ]の問題[もんだい]を生[う]む可能性[かのうせい]もある。そのため、複数[ふくすう]の立場[たちば]から根拠[こんきょ]を比較[ひかく]し、何[なに]が変[か]わり、何が変わっていないのかを慎重[しんちょう]に見極[みきわ]める姿勢[しせい]が求[もと]められる。",
            };

            return "Study Guide — {$title}\n\nLearning goals\nRead for the main idea first, then read again for details. Notice vocabulary, particles, connectors, and the writer's purpose. Do not translate every word before you understand the overall situation.\n\nMain reading\n{$sample}\n\nHow to study this text\n1. Read once without a dictionary and write the topic in one sentence.\n2. Read again and underline five words that carry the meaning of the text.\n3. Identify one sentence that explains a reason, contrast, sequence, or conclusion.\n4. Read the text aloud twice. On the second reading, focus on natural pauses rather than reading one word at a time.\n\nComprehension check\n・What is the text mainly about?\n・Who is involved, and what situation are they in?\n・Which detail changes or develops the situation?\n・What can you infer even if it is not stated directly?\n\nLanguage notebook\nChoose five expressions from this lesson. For each one, record the reading, meaning, one phrase from the text, and one new sentence of your own.\n\nReview\nClose the text and explain the main idea from memory. Then reopen it and check what you missed. This retrieval step is more useful than simply rereading the same paragraph many times.";
        }

        $dialogue = match ($level) {
            'N5' => "A: すみません、駅[えき]はどこですか。\nB: この道[みち]をまっすぐ行[い]って、二[ふた]つ目[め]の角[かど]を右[みぎ]に曲[ま]がってください。\nA: ここから遠[とお]いですか。\nB: いいえ、歩[ある]いて五分[ごふん]ぐらいです。\nA: ありがとうございます。",
            'N4' => "A: 明日[あした]の会議[かいぎ]、何時[なんじ]からでしたか。\nB: 十時[じゅうじ]からですが、資料[しりょう]の準備[じゅんび]があるので九時半[くじはん]までに来[き]てください。\nA: 分[わ]かりました。印刷[いんさつ]は私[わたし]がしておきます。\nB: 助[たす]かります。よろしくお願いします。",
            'N3' => "A: 最近[さいきん]、電車[でんしゃ]がよく遅[おく]れますね。\nB: そうですね。私は少[すこ]し早[はや]めに家[いえ]を出[で]るようにしています。\nA: 私もそうしたほうがよさそうです。昨日[きのう]は会議[かいぎ]に間[ま]に合[あ]わないところでした。\nB: 朝[あさ]は特[とく]に余裕[よゆう]を持[も]ったほうがいいですね。",
            'N2' => "A: 新[あたら]しいシステムの導入[どうにゅう]について、利用者[りようしゃ]から意見[いけん]が出[で]ています。\nB: 操作[そうさ]が難[むずか]しいという声[こえ]ですか。\nA: それもありますが、変更[へんこう]の目的[もくてき]が十分[じゅうぶん]に共有[きょうゆう]されていないようです。\nB: なるほど。説明会[せつめいかい]だけでなく、短[みじか]い動画[どうが]やFAQも用意[ようい]したほうがよさそうですね。",
            default => "A: 今回[こんかい]の提案[ていあん]は合理的[ごうりてき]に見[み]えますが、現場[げんば]への影響[えいきょう]をもう少[すこ]し検討[けんとう]する必要[ひつよう]があるのではないでしょうか。\nB: おっしゃる通[とお]りです。短期的[たんきてき]な効率[こうりつ]だけを基準[きじゅん]にすると、長期的[ちょうきてき]な負担[ふたん]を見落[みお]とす可能性[かのうせい]があります。\nA: では、条件[じょうけん]を変[か]えた場合[ばあい]の影響[えいきょう]も比較[ひかく]してから最終判断[さいしゅうはんだん]にしましょう。",
        };

        return "Listening Study Guide — {$title}\n\nLearning goals\nListen for the situation, relationship between the speakers, purpose, and final decision. In real conversations you do not need to understand every word to understand what is happening.\n\nDialogue / listening script\n{$dialogue}\n\nFirst listen\nCover the script if you can. Focus only on: Where are the speakers? What do they want? What action will happen next?\n\nSecond listen\nListen again and note numbers, time expressions, negative forms, reasons, requests, and words that show agreement or contrast.\n\nShadowing practice\nRead each line immediately after the speaker. Copy the rhythm and pauses. Repeat difficult lines three times, then say the whole dialogue without looking at the translation.\n\nComprehension check\n・What is the main purpose of the conversation?\n・What problem, request, or decision appears?\n・Which expression shows the speaker's attitude?\n・What will probably happen after the conversation?\n\nProduction practice\nChange one detail in the dialogue — the time, place, request, problem, or opinion — and perform the conversation again using your own words.\n\nReview\nWrite three expressions you want to remember and one situation in your own life where you could use each expression.";
    }

    private function grammarStudyGuide(Lesson $lesson): string
    {
        return "Extended Study Guide\n\nHow to master this pattern\nRead the explanation once for meaning, then return to every example and identify the part of the sentence that changes. Japanese grammar becomes easier when you learn a pattern together with the form that comes before it, its nuance, and a natural situation where it is used.\n\nActive practice\n1. Copy one model sentence from the lesson.\n2. Replace the subject, time, place, or verb to make a new sentence.\n3. Make a second sentence about your own life.\n4. Say both sentences aloud without reading them.\n\nCommon mistake check\nDo not choose a grammar form only because its English translation looks similar. Check politeness, tense, particles, verb form, and whether the pattern expresses fact, intention, possibility, reason, contrast, or the speaker's judgment.\n\nMini challenge\nWrite a two- or three-sentence mini conversation that uses the lesson pattern naturally. Then rewrite one sentence in a different tense or level of politeness and notice what changes.\n\nReview checklist\nBefore completing the lesson, make sure you can explain the pattern simply, recognize it in a new sentence, create your own example, and understand the most common mistake connected to it.";
    }

    private function ensureFinalExamQuestions(): void
    {
        $questions = [
            // N3 additions
            ['level'=>'N3','question'=>'「雨が降る＿＿＿、試合は行われます。」の意味が「even if it rains」になるものは？','a'=>'としても','b'=>'ばかり','c'=>'ところで','d'=>'ながら','correct'=>'A','explanation'=>'～としても expresses “even if / even assuming”.'],
            ['level'=>'N3','question'=>'「日本に来て＿＿＿、毎日日本語を使っています。」','a'=>'以来','b'=>'ほど','c'=>'しか','d'=>'こそ','correct'=>'A','explanation'=>'～て以来 means “since doing…”.'],
            ['level'=>'N3','question'=>'「この店は安い＿＿＿、サービスもいい。」','a'=>'うえに','b'=>'ほどに','c'=>'だけに','d'=>'ところに','correct'=>'A','explanation'=>'～うえに adds another positive/negative point: “in addition to”.'],
            ['level'=>'N3','question'=>'「彼は忙しい＿＿＿、手伝ってくれました。」','a'=>'にもかかわらず','b'=>'につれて','c'=>'について','d'=>'に対して','correct'=>'A','explanation'=>'～にもかかわらず means “despite / although”.'],
            ['level'=>'N3','question'=>'「予定を変更することになりました」の意味は？','a'=>'I personally decided to change it','b'=>'It has been decided that the plan will change','c'=>'I do not want to change it','d'=>'It might have changed yesterday','correct'=>'B','explanation'=>'～ことになる indicates a decision/result determined by circumstances or others.'],
            ['level'=>'N3','question'=>'「忘れないように、メモしておきます」の「ように」は？','a'=>'目的','b'=>'比較','c'=>'引用','d'=>'禁止','correct'=>'A','explanation'=>'～ように can express purpose, especially with non-volitional/negative forms.'],

            // N2
            ['level'=>'N2','question'=>'「結果は努力＿＿＿決まるとは限らない。」','a'=>'だけで','b'=>'に限って','c'=>'に応じて','d'=>'をめぐって','correct'=>'A','explanation'=>'だけで = only/by just; ～とは限らない = not necessarily.'],
            ['level'=>'N2','question'=>'「この制度は来年度から実施される＿＿＿です。」自然な表現は？','a'=>'ことになっています','b'=>'ものがあります','c'=>'わけがありません','d'=>'しかありません','correct'=>'A','explanation'=>'～ことになっている describes an established plan/rule.'],
            ['level'=>'N2','question'=>'「年齢に＿＿＿、必要な睡眠時間は異なる。」','a'=>'応じて','b'=>'反して','c'=>'際して','d'=>'加えて','correct'=>'A','explanation'=>'～に応じて means according to / in response to.'],
            ['level'=>'N2','question'=>'「彼の説明は分かりやすい＿＿＿、説得力もある。」','a'=>'ばかりか','b'=>'どころか','c'=>'ものの','d'=>'にしては','correct'=>'A','explanation'=>'～ばかりか means not only ... but also.'],
            ['level'=>'N2','question'=>'「忙しいとはいう＿＿＿、食事をする時間くらいはある。」','a'=>'ものの','b'=>'うえで','c'=>'末に','d'=>'わりに','correct'=>'A','explanation'=>'～ものの introduces contrast: although / even though.'],
            ['level'=>'N2','question'=>'「事故の原因を＿＿＿調査が続いている。」','a'=>'めぐって','b'=>'もとに','c'=>'こめて','d'=>'抜きで','correct'=>'A','explanation'=>'～をめぐって means concerning / surrounding an issue.'],
            ['level'=>'N2','question'=>'「この仕事は経験がある人＿＿＿簡単ではない。」','a'=>'でさえ','b'=>'こそ','c'=>'ほど','d'=>'ばかり','correct'=>'A','explanation'=>'～でさえ means even (for someone/something).'],
            ['level'=>'N2','question'=>'「何度注意した＿＿＿、同じ間違いをする。」','a'=>'ことか','b'=>'にもかかわらず','c'=>'ところを','d'=>'にすぎず','correct'=>'B','explanation'=>'にもかかわらず = despite the fact that.'],
            ['level'=>'N2','question'=>'「データに基づいて判断する」の意味は？','a'=>'Judge while ignoring data','b'=>'Judge based on data','c'=>'Collect data after judging','d'=>'Avoid making a judgment','correct'=>'B','explanation'=>'～に基づいて means based on.'],
            ['level'=>'N2','question'=>'「この製品は便利な反面、価格が高い。」の「反面」は？','a'=>'one the other hand / while','b'=>'because of','c'=>'as soon as','d'=>'instead of','correct'=>'A','explanation'=>'～反面 presents an opposite aspect.'],

            // N1
            ['level'=>'N1','question'=>'「彼の発言は、誤解を招き＿＿＿表現だった。」','a'=>'かねない','b'=>'ようがない','c'=>'にたえない','d'=>'ずにはおかない','correct'=>'A','explanation'=>'～かねない means there is a risk that something undesirable may happen.'],
            ['level'=>'N1','question'=>'「事情を知らなかったとはいえ、謝罪せずには＿＿＿。」','a'=>'すまない','b'=>'あたらない','c'=>'おかない','d'=>'たえない','correct'=>'A','explanation'=>'～ずにはすまない means cannot avoid doing / must do due to circumstances.'],
            ['level'=>'N1','question'=>'「この問題は個人の努力だけで解決できる＿＿＿。」','a'=>'ものではない','b'=>'にほかならない','c'=>'きらいがある','d'=>'までのことだ','correct'=>'A','explanation'=>'～ものではない can reject the idea that something is reasonably possible/appropriate.'],
            ['level'=>'N1','question'=>'「長年の研究の＿＿＿、新しい治療法が開発された。」','a'=>'末に','b'=>'そばから','c'=>'なり','d'=>'ごとく','correct'=>'A','explanation'=>'～末に means after a long process, finally.'],
            ['level'=>'N1','question'=>'「彼は責任者＿＿＿、問題から逃げることはできない。」','a'=>'たるもの','b'=>'ならでは','c'=>'とあって','d'=>'ともなると','correct'=>'A','explanation'=>'～たるもの expresses what is expected of someone in a position/status.'],
            ['level'=>'N1','question'=>'「説明を聞く＿＿＿、疑問が増えていった。」','a'=>'につれて','b'=>'そばから','c'=>'が早いか','d'=>'なり','correct'=>'A','explanation'=>'～につれて = as one thing changes, another changes.'],
            ['level'=>'N1','question'=>'「彼の能力をもってすれば、この仕事は難しくない。」の意味は？','a'=>'Given his ability, he can handle it','b'=>'His ability makes the work impossible','c'=>'He has no ability for the work','d'=>'Only someone else can do it','correct'=>'A','explanation'=>'～をもってすれば means if one has / with the power of.'],
            ['level'=>'N1','question'=>'「そんな無責任な態度は、社会人としてある＿＿＿ことだ。」','a'=>'まじき','b'=>'べからず','c'=>'ごとき','d'=>'めく','correct'=>'A','explanation'=>'～まじき means unworthy/unbecoming of a person in that position.'],
            ['level'=>'N1','question'=>'「最新技術だからといって、問題がない＿＿＿。」','a'=>'とは限らない','b'=>'に決まっている','c'=>'に相違ない','d'=>'に越したことはない','correct'=>'A','explanation'=>'～とは限らない = it is not necessarily the case.'],
            ['level'=>'N1','question'=>'「議論を重ねた結果、この案を採用するに＿＿＿。」','a'=>'至った','b'=>'及んだ','c'=>'即した','d'=>'先立った','correct'=>'A','explanation'=>'～に至る means to finally reach a result/state after a process.'],
        ];

        foreach ($questions as $q) {
            QuizQuestion::updateOrCreate(
                ['question' => $q['question'], 'level' => $q['level']],
                [
                    'choice_a' => $q['a'], 'choice_b' => $q['b'], 'choice_c' => $q['c'], 'choice_d' => $q['d'],
                    'correct_choice' => $q['correct'], 'explanation' => $q['explanation'],
                    'category' => 'Final Exam', 'status' => 'published',
                ]
            );
        }
    }
}
