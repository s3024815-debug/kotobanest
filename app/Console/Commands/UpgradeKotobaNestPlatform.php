<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\CourseSection;
use App\Models\Kanji;
use App\Models\Lesson;
use App\Models\PlacementQuestion;
use App\Models\QuizQuestion;
use App\Models\Vocabulary;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class UpgradeKotobaNestPlatform extends Command
{
    protected $signature = 'kotobanest:upgrade {--force-content : Append structured practice even to longer lessons}';
    protected $description = 'Organize N5-N1 courses, enrich lessons, link vocabulary/kanji, seed lesson exams and randomized placement questions.';

    public function handle(): int
    {
        $prices=['N5'=>4900,'N4'=>6900,'N3'=>8900,'N2'=>10900,'N1'=>12900];
        foreach(array_keys($prices) as $position=>$level){
            $course=Course::where('level',$level)->first();
            if(!$course){$course=Course::create(['title'=>"JLPT {$level} Complete Course",'slug'=>'jlpt-'.strtolower($level).'-complete','level'=>$level,'description'=>"A structured {$level} Japanese course covering vocabulary, kanji, grammar, reading, listening, practice and exams.",'position'=>$position+1,'is_published'=>true]);}
            $course->update(['short_description'=>"Complete {$level} pathway with integrated vocabulary, kanji, grammar, reading, listening and lesson exams.",'price_jpy'=>$prices[$level],'is_premium'=>true,'certificate_enabled'=>true,'final_exam_pass_percent'=>70,'position'=>$position+1,'is_published'=>true]);
            $this->organizeLessons($course,$level);
            $this->linkStudyContent($course,$level);
            $this->seedLessonExams($course,$level);
            $this->info("{$level}: curriculum organized");
        }
        $this->seedPlacementQuestions();
        $this->info('KotobaNest platform upgrade complete.');
        return self::SUCCESS;
    }

    private function organizeLessons(Course $course,string $level): void
    {
        $section=CourseSection::firstOrCreate(['course_id'=>$course->id,'slug'=>'integrated-path'],['name'=>'Integrated Learning Path','icon'=>'📚','position'=>1]);
        $lessons=Lesson::where('level',$level)->where('status','published')->orderBy('id')->get();
        if($lessons->isEmpty()) return;
        $moduleCache=[];
        foreach($lessons as $i=>$lesson){
            if(!$lesson->course_module_id){
                $block=intdiv($i,10)+1;
                if(!isset($moduleCache[$block]))$moduleCache[$block]=CourseModule::firstOrCreate(['course_section_id'=>$section->id,'title'=>"Stage {$block}"],['description'=>"Integrated {$level} lessons: vocabulary, kanji, grammar, reading and listening.",'position'=>$block]);
                $lesson->course_module_id=$moduleCache[$block]->id;$lesson->position=($i%10)+1;
            }
            if (str_contains($lesson->title, '(Coming Soon)') || str_contains((string) $lesson->content, 'still being written')) {
                $lesson->title = trim(str_replace('(Coming Soon)', '', $lesson->title));
                $lesson->content = $this->replacementContent($lesson);
            }
            $lesson->learning_objectives ?: $lesson->learning_objectives=$this->objectives($lesson);
            $lesson->lesson_summary ?: $lesson->lesson_summary="Review the key language from “{$lesson->title}”, recall it without looking, then use it in your own Japanese before taking the lesson exam.";
            $lesson->assignment_prompt ?: $lesson->assignment_prompt="Create 5 original Japanese examples related to this lesson. Include at least 3 new words or forms, then read them aloud twice and self-correct any particles, readings, or word order.";
            $plain=trim(strip_tags((string)$lesson->content));
            if($this->option('force-content') || mb_strlen($plain)<700){$lesson->content=rtrim((string)$lesson->content)."\n\n".$this->studyGuide($lesson);}
            $lesson->estimated_minutes=max((int)$lesson->estimated_minutes,25);$lesson->pass_percent=70;$lesson->requires_exam=true;$lesson->save();
        }
    }

    private function linkStudyContent(Course $course,string $level): void
    {
        $lessons=\App\Services\LearningAccess::orderedLessons($course); if($lessons->isEmpty())return;
        $vocab=Vocabulary::where('level',$level)->orderBy('id')->get();
        foreach($vocab as $i=>$v){$v->course_id=$course->id;if(!$v->lesson_id)$v->lesson_id=$lessons[$i%$lessons->count()]->id;$v->save();}
        $kanji=Kanji::where('level',$level)->orderBy('id')->get();
        foreach($kanji as $i=>$k){$k->course_id=$course->id;if(!$k->lesson_id)$k->lesson_id=$lessons[$i%$lessons->count()]->id;$k->save();}
    }

    private function seedLessonExams(Course $course,string $level): void
    {
        $lessons=\App\Services\LearningAccess::orderedLessons($course);$levelVocab=Vocabulary::where('level',$level)->where('status','published')->get();
        foreach($lessons as $lesson){
            if(QuizQuestion::where('lesson_id',$lesson->id)->where('type','lesson')->exists())continue;
            $pool=Vocabulary::where('lesson_id',$lesson->id)->where('status','published')->get();if($pool->count()<4)$pool=$levelVocab;
            if($pool->count()<4)continue;
            foreach($pool->shuffle()->take(8) as $word){
                $distractors=$pool->where('id','!=',$word->id)->pluck('meaning_en')->filter()->unique()->shuffle()->take(3)->values();if($distractors->count()<3)continue;
                $options=$distractors->push($word->meaning_en)->shuffle()->values();$correctIndex=$options->search($word->meaning_en);$letters=['A','B','C','D'];
                QuizQuestion::create(['course_id'=>$course->id,'lesson_id'=>$lesson->id,'type'=>'lesson','question'=>"What is the best meaning of 「{$word->word}」?",'choice_a'=>$options[0],'choice_b'=>$options[1],'choice_c'=>$options[2],'choice_d'=>$options[3],'correct_choice'=>$letters[$correctIndex],'explanation'=>$word->example?:"{$word->word} = {$word->meaning_en}",'level'=>$level,'category'=>'Vocabulary','status'=>'published','points'=>1,'difficulty'=>1]);
            }
        }
    }

    private function replacementContent(Lesson $lesson): string
    {
        $i = $lesson->id % 3;
        if (str_contains(strtolower((string) $lesson->category), 'listening')) {
            $sets = [
                'N5' => [
                    "A: すみません。駅はどこですか。\nB: この道をまっすぐ行って、右に曲がってください。\nA: ありがとうございます。\n\nListening tasks:\n1. Where does A want to go?\n2. Which direction should A turn?\n3. Shadow the dialogue twice and replace 駅 with スーパー or 学校.",
                    "A: 何時に学校へ行きますか。\nB: 八時半に行きます。\nA: 朝ご飯を食べますか。\nB: はい、七時に食べます。\n\nListening tasks:\n1. What time does B go to school?\n2. What happens at seven?\n3. Say your own morning schedule aloud.",
                    "店員: いらっしゃいませ。\n客: このりんごを三つください。\n店員: はい。六百円です。\n客: じゃ、これでお願いします。\n\nListening tasks:\n1. How many apples?\n2. How much is the total?\n3. Role-play the exchange with another item.",
                ],
                'N4' => [
                    "A: 来週の旅行、ホテルはもう予約しましたか。\nB: はい。でも、天気が悪ければ予定を変えるかもしれません。\nA: そうですね。出発する前にもう一度確認しましょう。\n\nListening tasks:\nIdentify the plan, the condition that may change it, and what they will do before departure. Then summarize the conversation in Japanese.",
                    "店長: 明日のシフト、少し早く来られますか。\n学生: 十時なら行けますが、九時はちょっと難しいです。\n店長: では、十時からお願いします。\n\nListening tasks:\nWhat does the manager request? What time is possible? Practice a polite alternative response.",
                    "A: 最近、日本語のニュースを読むようになりました。\nB: 難しくないですか。\nA: 最初は大変でしたが、毎日少しずつ読むと慣れてきました。\n\nListening tasks:\nWhat new habit did A start? How did the difficulty change over time?",
                ],
                'N3' => [
                    "司会: 今回のイベントは雨の場合でも行われますか。\n担当者: 強い雨でない限り、予定どおり行うことになっています。ただし、当日の朝に公式サイトを確認してください。\n\nListening tasks:\nState the event policy, the exception, and the action listeners should take. Retell it without looking at the script.",
                    "同僚A: 新しいシステム、使いやすくなったと思いませんか。\n同僚B: そうですね。ただ、便利になった一方で、覚える機能も増えました。\n\nListening tasks:\nWhat two contrasting points are mentioned? Give your own opinion using 一方で.",
                    "先生: レポートは来週までですが、早めに資料を集めておいたほうがいいですよ。\n学生: 分かりました。テーマを決めたばかりなので、今日から調べ始めます。\n\nListening tasks:\nWhat advice is given, and what has the student just done?",
                ],
                'N2' => [
                    "上司: この計画は費用の面では魅力的ですが、安全性を考えると、そのまま採用するわけにはいきません。\n部下: では、条件を見直した上で、もう一度提案します。\n\nListening tasks:\nExplain why the plan cannot be accepted as-is and what the next action will be. Notice the nuance of わけにはいかない.",
                    "ニュース: 利用者の増加に伴って、駅周辺の混雑が問題になっています。市は対策としてバスの本数を増やす方針です。\n\nListening tasks:\nIdentify the cause, problem, and proposed countermeasure. Rewrite the content as a short news summary.",
                    "A: 彼が急に辞めるとは思いませんでした。\nB: 事情を聞く限り、そうせざるを得なかったようです。\n\nListening tasks:\nWhat surprised A? What does B imply about the decision?",
                ],
                'N1' => [
                    "講演者: 技術の進歩は効率化をもたらす一方、それによって生じる新たな責任も無視できません。導入の可否だけでなく、誰がどのように運用するのかに至るまで検討する必要があります。\n\nListening tasks:\nSummarize the speaker's central claim and identify the scope expressed by に至るまで.",
                    "討論者A: 制度を変えさえすれば問題が解決するというものではありません。\n討論者B: 同感です。現場の状況を踏まえた支援が伴ってこそ、改革の効果が出るのではないでしょうか。\n\nListening tasks:\nCompare the two speakers' positions and explain the condition B considers necessary.",
                    "アナウンス: 本企画は東京を皮切りに全国十都市で開催されます。各地域の特色を生かした内容となっており、年齢を問わず参加できます。\n\nListening tasks:\nWhere does the project begin, how widely will it expand, and who can participate?",
                ],
            ];
            return $sets[$lesson->level][$i] ?? $sets['N5'][$i];
        }

        if (str_contains(strtolower((string) $lesson->category), 'reading')) {
            $sets = [
                'N5' => [
                    "私の一日\n\n私は毎朝七時に起きます。七時半に朝ご飯を食べて、八時に家を出ます。学校へは電車で行きます。授業は九時からです。昼は友達と食堂でご飯を食べます。午後の授業が終わったあと、図書館で日本語を勉強します。夜は家で音楽を聞いたり、動画を見たりします。十一時ごろ寝ます。\n\nComprehension:\n1. How does the writer go to school?\n2. Where does the writer study after class?\n3. Write three sentences about your own day.",
                    "週末の買い物\n\n土曜日に姉と買い物に行きました。駅の近くの店でシャツを見ました。青いシャツは三千円でしたが、少し大きかったです。白いシャツは二千五百円で、サイズもちょうどよかったので買いました。そのあと、カフェでコーヒーを飲みました。\n\nComprehension:\nWhich shirt was bought and why? How much did it cost?",
                    "新しい友達\n\n先月、大学で新しい友達ができました。名前はマリアさんです。マリアさんはスペインから来ました。日本の映画が好きで、日本語を勉強しています。私たちは火曜日と木曜日に一緒に昼ご飯を食べます。今度の日曜日に映画を見に行く予定です。\n\nComprehension:\nWhere is Maria from? What do they plan to do on Sunday?",
                ],
                'N4' => [
                    "アルバイトを始めてから\n\n三か月前からレストランでアルバイトをしています。最初は注文を聞くのが難しくて、よく先輩に助けてもらいました。しかし、毎日使う表現をメモして練習するようにしたら、少しずつ自信がついてきました。忙しい日は大変ですが、お客さんに「ありがとう」と言われると、続けてよかったと思います。\n\nComprehension:\nWhat was difficult at first? What study habit helped? Why does the writer feel the job is worthwhile?",
                    "旅行の予定変更\n\n友達と山へ行く予定でしたが、前の日に天気予報を見ると大雨になる可能性があると言っていました。危ないかもしれないので、山へ行くのをやめて、市内の博物館へ行くことにしました。予定は変わりましたが、特別な展示を見ることができて楽しかったです。\n\nComprehension:\nWhy was the plan changed? What did they do instead?",
                    "日本語の勉強方法\n\n私は以前、単語を一つずつ暗記していましたが、すぐ忘れてしまいました。最近は短い文の中で覚えるようにしています。また、覚えた言葉をその日のうちに会話で使ってみます。この方法に変えてから、言葉を思い出しやすくなりました。\n\nComprehension:\nHow did the study method change? What result did the writer notice?",
                ],
                'N3' => [
                    "地域イベントのお知らせ\n\n来月、駅前広場で国際交流イベントが開かれることになりました。地域に住む外国人と日本人が互いの文化を紹介し、交流を深めることが目的です。当日は各国の料理を紹介するコーナーのほか、子ども向けのゲームや日本語学習相談も行われます。参加は無料ですが、料理体験だけは事前の申し込みが必要です。\n\nComprehension:\nWhat is the main purpose? Which activity requires registration? Explain the event in two Japanese sentences.",
                    "働き方の変化\n\n在宅勤務が広がったことで、通勤時間が減った人がいる一方、仕事と私生活を分けにくくなったと感じる人もいます。便利な制度であっても、全員に同じ方法が合うわけではありません。会社には、仕事の内容や社員の状況に応じて選べる仕組みを作ることが求められています。\n\nComprehension:\nIdentify one advantage and one disadvantage. What does the writer think companies should do?",
                    "失敗から学ぶ\n\n新しいことに挑戦すると、失敗することがあります。失敗そのものを避けることより、なぜうまくいかなかったのかを考えるほうが大切です。原因が分かれば、次の方法を変えることができます。つまり、失敗は終わりではなく、改善するための情報だと考えることもできるのです。\n\nComprehension:\nWhat is more important than avoiding failure? How does the writer redefine failure?",
                ],
                'N2' => [
                    "情報が多い時代の判断\n\nインターネットでは必要な情報を短時間で集められるようになった。その一方で、検索結果の上位にある情報が必ずしも正確だとは限らない。特に重要な判断をする際には、複数の情報源を比較し、誰がどのような根拠で発信しているのかを確認する必要がある。情報を得る能力だけでなく、その信頼性を評価する力もますます重要になっている。\n\nComprehension:\nWhy is convenient access insufficient? What additional skill does the writer emphasize?",
                    "都市と公共交通\n\n人口が増えるにつれて、都市では交通渋滞や混雑が深刻になる場合がある。道路を増やすだけでは問題を解決できないことから、鉄道やバス、自転車など複数の移動手段を組み合わせる政策が注目されている。利用者の利便性だけでなく、環境への影響も考慮した長期的な計画が求められる。\n\nComprehension:\nWhy is building more roads not enough? What two perspectives should long-term planning include?",
                    "学び直しの必要性\n\n技術が急速に変化する社会では、一度身につけた知識だけで長期間働き続けることが難しくなっている。だからといって、常に専門分野を変える必要があるわけではない。自分の経験を基礎にしながら、新しい知識を継続的に加えていく姿勢が重要なのである。\n\nComprehension:\nWhat problem is described? What balanced approach does the writer recommend?",
                ],
                'N1' => [
                    "効率と余白\n\n効率化は、限られた時間や資源を有効に使う上で欠かせない。しかし、あらゆる行動から一見無駄に見える時間を排除すればよいというものでもない。目的の定まっていない対話や試行錯誤の中から、当初は想定していなかった発想が生まれることがあるからだ。効率を追求する際には、測定しやすい成果だけを価値の基準にしない視点も必要だろう。\n\nComprehension:\nWhat limitation of efficiency is argued? What kind of activity may create unexpected ideas? Summarize the author's position in one sentence.",
                    "制度と運用\n\n新しい制度を導入すれば現場の問題が直ちに解決する、と考えるのは早計である。制度は行動の枠組みを示すにすぎず、その目的が理解されなければ、形式的な手続きだけが増える可能性すらある。制度設計と同時に、利用者が判断できる情報、相談できる環境、運用を見直す仕組みに至るまで整えることが重要である。\n\nComprehension:\nWhy can a new system fail to solve a problem? What must accompany system design?",
                    "専門知と社会\n\n専門家の判断は高度な知識に支えられている一方、その判断が社会に影響を及ぼす以上、専門家だけで議論を完結させることはできない。とはいえ、すべての判断を多数決に委ねればよいわけでもない。専門知を分かりやすく共有し、異なる立場の人が前提や価値判断を確認できる過程を設けることが、信頼形成につながる。\n\nComprehension:\nWhat two extremes does the passage reject? What process is proposed for building trust?",
                ],
            ];
            return $sets[$lesson->level][$i] ?? $sets['N5'][$i];
        }

        return "Study the explanation and examples in this lesson carefully. Identify the target language, write five original examples, read them aloud, and prepare for the lesson exam. Focus on meaning, form, pronunciation, and the situation where the expression is natural.";
    }

    private function objectives(Lesson $lesson): string
    {
        return "• Understand the core idea of {$lesson->title}.\n• Recognize the target language in context.\n• Use the target language in an original sentence or response.\n• Recall the main points without notes.\n• Reach at least 70% on the lesson exam.";
    }

    private function studyGuide(Lesson $lesson): string
    {
        $category=strtolower((string)$lesson->category);
        $specific=str_contains($category,'listening')?"Listen once for the situation, a second time for key words, and a third time to shadow the speaker. Write what you heard before checking any transcript.":(str_contains($category,'reading')?"Preview the title and key words first. Read once for the overall message, then again to locate evidence for each detail. Retell the passage in two or three sentences without translating line by line.":(str_contains($category,'kanji')?"For each target kanji, notice its components, write it slowly with correct stroke direction, say the reading aloud, and connect it to at least two useful words. Practice recall from meaning to kanji and kanji to reading.":(str_contains($category,'vocab')?"Group new words by situation instead of memorizing an isolated list. Say every word aloud, create a short sentence, then test yourself in both directions: Japanese to meaning and meaning to Japanese.":"Identify the form, meaning, register, and situation in which the target expression is natural. Compare positive, negative, present, and past forms where relevant, then produce examples about your own life.")));
        return "Deep Practice: {$lesson->title}\n\n"
            ."1. Notice and understand\n{$specific}\n\n"
            ."2. Active recall\nClose the explanation and write down everything you remember: key words, readings, grammar clues, example phrases, and the situation where the language is used. Reopen the lesson, compare your notes, and mark what you missed. Repeat until you can recall the main points without looking.\n\n"
            ."3. Controlled practice\nCreate five short examples connected to daily life, study, work, travel, or conversations in Japan. Change the subject, time, politeness level, or vocabulary so that you are not simply copying the model. Read each example aloud and check whether the particles, word order, and endings still match the intended meaning.\n\n"
            ."4. Real communication\nImagine a short exchange with another learner or a teacher. Ask one question that naturally uses this lesson and answer it in two different ways. If the lesson is receptive, such as reading or listening, summarize the message and state one detail that supports your interpretation.\n\n"
            ."5. Final self-check\nBefore opening the exam, explain the lesson in your own words, recall at least three useful items from memory, and complete the assignment. A passing exam score unlocks the next lesson, so use mistakes as feedback and review the exact item that caused the error before retrying.";
    }

    private function seedPlacementQuestions(): void
    {
        $bank=$this->placementBank();
        foreach($bank as $q){PlacementQuestion::updateOrCreate(['level'=>$q[0],'question'=>$q[2]],['category'=>$q[1],'choice_a'=>$q[3][0],'choice_b'=>$q[3][1],'choice_c'=>$q[3][2],'choice_d'=>$q[3][3],'correct_choice'=>$q[4],'weight'=>$q[5],'is_active'=>true]);}
    }

    private function placementBank(): array
    {
        return [
            ['N5','Vocabulary','「水」 means:',['water','fire','tree','book'],'A',1],
            ['N5','Grammar','私は学生＿＿。',['です','ます','でしたか','ませんか'],'A',1],
            ['N5','Particle','毎朝、七時＿＿起きます。',['を','に','で','へ'],'B',1],
            ['N5','Vocabulary','Opposite of 大きい is:',['新しい','小さい','高い','長い'],'B',1],
            ['N5','Grammar','Choose “I eat bread.”',['パンを食べます。','パンが飲みます。','パンに行きます。','パンで見ます。'],'A',1],
            ['N5','Reading','「昨日」 is read:',['きょう','きのう','あした','まいにち'],'B',1],
            ['N5','Particle','学校＿＿行きます。',['へ','を','が','とを'],'A',1],
            ['N5','Vocabulary','「友達」 means:',['teacher','family','friend','company'],'C',1],
            ['N4','Grammar','Potential form of 話す is:',['話せる','話した','話そう','話して'],'A',2],
            ['N4','Grammar','音楽を聞き＿＿勉強します。',['ながら','まで','しか','ので'],'A',2],
            ['N4','Grammar','宿題を忘れて＿＿。',['しまいました','みました','あります','おきます'],'A',2],
            ['N4','Vocabulary','「経験」 means:',['experience','explanation','environment','economy'],'A',2],
            ['N4','Grammar','雨が降り＿＿です。 (It looks like rain.)',['そう','たい','ながら','しか'],'A',2],
            ['N4','Grammar','安ければ、買います。 means:',['If it is cheap, I will buy it.','I bought it cheaply.','I cannot buy it.','It was cheap but I did not buy it.'],'A',2],
            ['N4','Reading','「必要」 is closest to:',['necessary','dangerous','famous','free'],'A',2],
            ['N4','Grammar','日本へ行ったことが＿＿。',['あります','います','します','なります'],'A',2],
            ['N3','Grammar','行くことにしました。 means:',['I decided to go.','Someone made me go.','I am forbidden to go.','I happened to go.'],'A',3],
            ['N3','Grammar','電車が遅れた＿＿、遅刻しました。',['ために','ように','ばかり','ほど'],'A',3],
            ['N3','Grammar','日本語が話せる＿＿毎日練習しています。',['ように','ばかり','ほど','わけ'],'A',3],
            ['N3','Grammar','食べたばかりです。 means:',['I just ate.','I am about to eat.','I never eat.','I must eat.'],'A',3],
            ['N3','Grammar','忙しい＿＿、手伝ってくれました。',['のに','ので','なら','ため'],'A',3],
            ['N3','Vocabulary','「影響」 means:',['influence','impression','movement','decision'],'A',3],
            ['N3','Grammar','会議は来週行われること＿＿なりました。',['に','を','が','で'],'A',3],
            ['N3','Reading','「一方で」 often introduces:',['a contrasting/other side','a command','a quotation','a location'],'A',3],
            ['N2','Grammar','約束した以上、行かない＿＿。',['わけにはいかない','ことはない','にすぎない','どころではない'],'A',4],
            ['N2','Grammar','彼が犯人に＿＿。証拠が多すぎる。',['違いない','かねない','ほかない','すぎない'],'A',4],
            ['N2','Grammar','難しい＿＿、挑戦する価値はある。',['ものの','につれて','に際して','あまり'],'A',4],
            ['N2','Grammar','台風なので、旅行を中止せざるを＿＿。',['得ない','問わない','限らない','かねない'],'A',4],
            ['N2','Grammar','この経験を通して学んだ＿＿多い。',['ことが','ものを','ところへ','ばかりに'],'A',4],
            ['N2','Vocabulary','「傾向」 means:',['tendency','permission','responsibility','proof'],'A',4],
            ['N2','Grammar','人口が増える＿＿、問題も増えている。',['につれて','に限って','に反して','に先立ち'],'A',4],
            ['N2','Reading','「必ずしも〜ない」 means:',['not necessarily','never','without fail','as soon as'],'A',4],
            ['N1','Grammar','東京を＿＿、全国でイベントが行われた。',['皮切りに','ものともせず','余儀なく','禁じ得ず'],'A',5],
            ['N1','Grammar','子どもから大人に＿＿楽しめる作品だ。',['至るまで','ひきかえ','先立って','かこつけて'],'A',5],
            ['N1','Grammar','彼の話は聞く人を感動させずには＿＿。',['おかない','いられない','すまない','ならない'],'A',5],
            ['N1','Grammar','覚えた＿＿忘れてしまう。',['そばから','なり','が早いか','始末だ'],'A',5],
            ['N1','Grammar','説明する＿＿。見ればすぐ分かる。',['までもない','にたえない','べくもない','ではあるまいし'],'A',5],
            ['N1','Vocabulary','「概ね」 is closest to:',['generally/roughly','suddenly','strictly','rarely'],'A',5],
            ['N1','Grammar','結果のいかん＿＿、方針を見直す。',['によっては','にかかわらずにだけ','とはいえだけ','の極みだけ'],'A',5],
            ['N1','Reading','「〜にひきかえ」 is used mainly for:',['contrast','cause','purpose','sequence'],'A',5],
        ];
    }
}
