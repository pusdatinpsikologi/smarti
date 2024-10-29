<?php

namespace App\Services;

use App\DTO\Questions\CreateEssay;
use App\DTO\Questions\CreateMultipleChoice;
use App\DTO\Questions\CreateQuestion;
use App\Enums\QuestionLevel;
use App\Services\RandomizeService;
use App\Models\Question;

class QuestionServices
{
    private $randomizeService;

    public function __construct(RandomizeService $randomizeService)
    {
        $this->randomizeService = $randomizeService;
    }

    public function getAllQuestions($page, $offset, $query_params = null)
    {
        $list_of_question_query = Question::with('questionCategories')
            ->when($query_params, function ($query) use ($query_params) {
                return $query
                    ->whereLike('code', '%' . $query_params . '%')
                    ->orWhereLike('description', '%' . $query_params . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);

        $question_metadata = collect($list_of_question_query->items())
            ->transform(
                fn($question) => (object) [
                    'id' => $question->app_id,
                    'code' => $question->code,
                    'description' => $question->description,
                    'type' => $question->questionCategories->type ?? null,
                    'level' => $question->level,
                ]
            )
            ->all();

        $list_of_question = (object) [
            'questions' => $question_metadata,
            'item_per_page' => $list_of_question_query->perPage(),
            'current_page' => $list_of_question_query->currentPage(),
            'last_page' => $list_of_question_query->lastPage(),
            'total_question' => $list_of_question_query->total(),
            'previous_page_url' => $list_of_question_query->previousPageUrl(),
            'next_page_url' => $list_of_question_query->nextPageUrl(),
        ];

        return $list_of_question;
    }

    public function getQuestionByCategory($type = null, $query_params = null)
    {
        $question_category_query = Question::with('questionCategories')
            ->whereHas('questionCategories', function ($query) use ($type, $query_params) {
                $query->where('type', $type);

                if ($query_params) {
                    $query->whereLike('code', '%' . $query_params . '%');
                }
            })
            ->get();

        $list_of_question = $question_category_query
            ->transform(
                fn($question) => (object) [
                    'id' => $question->app_id,
                    'code' => $question->code,
                    'level' => $question->level,
                    'description' => $question->description,
                    'choices' => $question->choices,
                    'isSelected' => false,
                ]
            )
            ->all();

        return $list_of_question;
    }

    public function generateQuestionCode($questionType)
    {
        $prefix = null;
        switch ($questionType) {
            case 'Pilihan Ganda':
                $prefix = 'MI';
                break;
            case 'Pilihan Ganda Bacaan':
                $prefix = 'MC';
                break;
            case 'Essay':
                $prefix = 'ES';
                break;
            case 'Most-Least':
                $prefix = 'ML';
                break;
            case 'Skala Likert':
                $prefix = 'LS';
                break;
            default:
                $prefix = 'MI';
                break;
        }

        $latest_code = Question::query()
            ->whereLike('code', '%' . $prefix . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 2);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }

        return $prefix . $incremental_number;
    }

    public function getQuestionLevel($level)
    {
        if ($level === 'Mudah') {
            return QuestionLevel::EASY;
        }
        if ($level === 'Menengah') {
            return QuestionLevel::MEDIUM;
        }
        if ($level === 'Susah') {
            return QuestionLevel::HARD;
        }
    }

    public function createMultipleChoiceQuestion(CreateMultipleChoice $formData)
    {
        $mapped_choices = array_map(function ($item) use ($formData) {
            return (object) [
                'id' => $this->randomizeService->setCuid2(15),
                'text' => $formData->choiceType === 'Gambar' ? null : $item->text,
                'image_url' => $formData->choiceType === 'Teks' ? null : $item->text,
                'checked' => $item->checked,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => $mapped_choices,
            'answer' => implode(
                ', ',
                array_reduce(
                    $mapped_choices,
                    function ($carry, $item) {
                        if ($item->checked) {
                            $carry[] = $item->text;
                        }
                        return $carry;
                    },
                    []
                )
            ),
        ];

        $new_multiple_choice_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'level' => $this->getQuestionLevel($formData->questionLevel),
            'description' => $formData->description,
            'choices' => $choices,
            'section' => '',
        ]);

        return $new_multiple_choice_question;
    }

    public function createEssayQuestion(CreateEssay $formData)
    {
        $number_of_key_answers = count($formData->choices);

        $single_answer = $formData->choices[0]->text;

        $multiple_key_answer = array_map(function ($item) {
            return (object) [
                "$item->text" => $item->text,
            ];
        }, $formData->choices);

        $choices = (object) [
            'items' => null,
            'answer' => $number_of_key_answers === 1 ? $single_answer : $multiple_key_answer,
        ];

        $new_essay_question = Question::query()->create([
            'code' => $this->generateQuestionCode($formData->questionType),
            'level' => $this->getQuestionLevel($formData->questionLevel),
            'description' => $formData->description,
            'choices' => $choices,
            'section' => '',
        ]);

        return $new_essay_question;
    }

    public function getQuestionById($id)
    {
        $question_query = Question::whereCuid($id)->first();

        $question = (object) [
            'id' => $question_query->app_id,
            'code' => $question_query->code,
            'level' => $question_query->level,
            'type' => $question_query->questionCategories->type->value ?? '',
            'description' => $question_query->description,
            'choices' => $question_query->choices,
            'attachment' => $question_query->attachment,
            'updated_at' => $question_query->updated_at,
        ];

        return $question;
    }

    public function initializeQuestion()
    {
        $question = new CreateQuestion(
            'ndd7adlj5kft6qk0547vkcnj',
            '1. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
            'b.	Peran penting teknologi dalam menunjang proses pendidikan.',
            'multiple choice'
        );

        return $question;
    }

    public function create(CreateQuestion $questionRequest)
    {
        $question = collect([
            'id' => $questionRequest->id,
            'question' => $questionRequest->question,
            'answer' => $questionRequest->answer,
            'type' => $questionRequest->type,
        ]);

        return $question->all();
    }

    public function getQuestions(string $id)
    {
        $listOfQuestion = collect([$this->initializeQuestion()]);
        $question = $listOfQuestion->filter(function ($item) use ($id) {
            return $item->id === $id;
        });

        return $question->all();
    }

    public function getReadingComprehensionQuestions(): array
    {
        $questions = collect([
            (object) [
                'name' => 'section 1',
                'main_paragraph' => 'Tidak dapat dipungkiri jika kemajuan teknologi berperan penting dalam menunjang proses pendidikan. Dengan adanya teknologi, maka proses penyampaian dan penyebaran informasi berjalan dengan lebih cepat dan mudah. Informasi tersebut dapat digunakan sebagai media pembelajaran yang memberikan dampak positif bagi pelajar. Dengan kemudahan penyebaran informasi, baik pengajar dan pelajar bisa menambah dan mendapat informasi dengan cepat. Kemudahan ini tentunya merupakan pengaruh dari perkembangan teknologi yang memungkinkan untuk mengakses banyak situs serta materi yang berhubungan dengan pembelajaran. Dengan kemudahan bagi para pengajar  dan pelajar dalam mengakses banyak informasi melalui berbagai media dan platform, maka proses belajar dan juga mengajar akan lebih bervariasi dan menarik.
Perkembangan teknologi juga mempengaruhi dan mempermudah proses belajar mengajar. Sebagai contoh, pada waktu situasi pandemi yang lalu, pelajar tetap dapat melaksanakan proses belajar secara daring. Dengan bantuan teknologi dalam dunia pendidikan, maka proses belajar mengajar dapat dilakukan kapan saja dan di mana saja. Dengan berkembangnya teknologi maka proses pembelajaran juga berkembang menjadi lebih bervariatif dan menarik. Para pengajar dapat memanfaatkan berbagai macam media untuk mengajar, misalnya video edukasi yang dikreasikan dengan menarik untuk dipelajari para siswanya. Hal tersebut diharapkan juga dapat membuat siswa lebih bersemangat dan tidak akan jenuh dalam melakukan proses belajar.
Tidak hanya media pembelajaran yang menjadi bervariatif akibat perkembangan teknologi, metode pembelajaran pun menjadi berkembang selaras dengan kemajuan teknologi dan informasi. Dengan berbagai macam metode pembelajaran yang dapat dilakukan melalui teknologi saat ini, maka minat belajar siswa pun akan meningkat karena proses pembelajaran mereka tidak monoton dengan satu metode saja. Beragamnya metode pembelajaran pun berdampak pada meningkatnya pembelajaran siswa aktif.
Naskah disarikan dari https://www.kompasiana.com/17_niluhputularasjayanti7799/61d9800206310e5878185d02/peran-teknologi-dalam-perkembangan-dunia-pendidikan?page=2&page_images=1',
                'detail' => [
                    (object) [
                        'id' => 'ue4w50s8woz2maz699sj7o2e',
                        'order' => 1,
                        'description' => '1. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'x0nns3vutzznqtt156azusqy',
                                'text' =>
                                    'a. Teknologi haris diiringi dengan pemahaman moral untuk dapat menunjang pendidikan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'cyz8vigt0fuiwnuhxhtyg6no',
                                'text' => 'b.	Peran penting teknologi dalam menunjang proses pendidikan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'in16xuhb6c3b0ueo63qyuc51',
                                'text' =>
                                    'c.	Perkembangan teknologi menjadikan metode pembelajaran menjadi bervariatif.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'iom42wj23tx4gt9b8djpdmz8',
                                'text' => 'd.	Peran teknologi saat ini paling penting dibandingkan kualitas pengajar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'd1ysgafka36bi627vzee4x1o',
                                'text' => 'e.	Kemajuan teknologi meningkatkan kemampuan berpikir kritis pada siswa.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'b',
                    ],
                    (object) [
                        'id' => 'mccdu5d3dhsznjyzjk8bps2x',
                        'order' => 2,
                        'description' =>
                            '2. Manakah pernyataan berikut yang merupakan ide pokok dari paragraf ketiga di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'uv7pb5cjk6vmti9ap2010l7z',
                                'text' =>
                                    'a.	Pembelajaran siswa aktif merupakan metode pembelajaran yang paling baik dibandingkan metode belajar lainnya.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'zynxjdrl6bbblwbeixp06vuo',
                                'text' =>
                                    'b.	Perkembangan teknologi membuat guru lebih kreatif dalam mengelola media pembelajaran.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'amdi8o7zzrcd73pexhdshzn9',
                                'text' => 'c.	Pekermbangan teknologi dan informasi meningkatkan minat belajar siswa.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'tlk7qrmx1xc1o427gxdx6ml8',
                                'text' =>
                                    'd.	Peran teknologi dalam proses pembelajaran perlu didukung oleh metode pembelajaran yang sesuai. ',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'c9zuqjzxhznurc5ur3zwzqtx',
                                'text' => 'e.	Perkembangan teknologi dapat meningkatkan pembelajaran siswa aktif.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'e',
                    ],
                    (object) [
                        'id' => 'e6h438m084hkxqmmcqfrucwv',
                        'order' => 3,
                        'description' =>
                            '3. Manakah pernyataan berikut yang merupakan hubungan antara paragraf satu dan paragraf dua?',
                        'choices' => [
                            (object) [
                                'id' => 'uj4hpw1ok2pdmg03igvelitd',
                                'text' =>
                                    'a.	Paragraf kedua menjelaskan lebih lanjut mengenai kemudahan penyebaran informasi akibat kemajuan teknologi.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'whmcvy8cgdzxcgez8cnxkp9g',
                                'text' =>
                                    'b.	Kedua paragraf menjelaskan mengapa kemajuan teknologi mempengaruhi interaksi yang terjadi antara pengajar dan pelajar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'nool9pvnehkk446pqdvruftr',
                                'text' =>
                                    'c.	Paragraf kedua menjelaskan bagaimana peran penting teknologi dalam pengembangan media dan metode pembelajaran.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'd8te3lng3uye19ql6u04wr0v',
                                'text' =>
                                    'd.	Paragraf kedua menjelaskan bagaimana peran penting perkembangan teknologi dalam proses pendidikan, yaitu mempermudah proses belajar mengajar',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ijaaxvkm8egc9ixzezeo842n',
                                'text' =>
                                    'e.	Kedua paragraf menjelaskan bagaimana kemajuan teknologi memudahkan proses belajar mengajar saat pandemi terjadi. ',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'd',
                    ],
                    (object) [
                        'id' => 'isaxfz53qhuxubr7yu66x9mt',
                        'order' => 4,
                        'description' => '4. Berdasarkan bacaan di atas, manakah pernyataan berikut yang PASTI SALAH?',
                        'choices' => [
                            (object) [
                                'id' => 'uj4hpw1ok2pdmg03igvelitd',
                                'text' =>
                                    'a.	Proses belajar mengajar dipengaruhi oleh perkembangan teknologi dan informasi.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'whmcvy8cgdzxcgez8cnxkp9g',
                                'text' =>
                                    'b.	Perkembangan teknologi memberikan dampak positif dalam proses belajar mengajar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'nool9pvnehkk446pqdvruftr',
                                'text' =>
                                    'c.	Tidak ada manfaat yang didapatkan dari kemajuan teknologi terhadap proses pendidikan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'd8te3lng3uye19ql6u04wr0v',
                                'text' => 'd.	Ada dampak negatif dari kemajuan teknologi dalam proses pembelajaran.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ijaaxvkm8egc9ixzezeo842n',
                                'text' => 'e.	Kemaujuan teknologi menguntungkan baik bagi para pengajar maupun pelajar.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'c',
                    ],
                ],
            ],
            (object) [
                'name' => 'section 2',
                'main_paragraph' => 'Polusi limbah yang ada pada air laut di pesisir tidak boleh diremehkan. Selain berdampak pada kesehatan biota laut, ternyata polusi air laut di pesisir bisa berdampak luas, bahkan berpindah ke atmosfer dalam bentuk aerosol. Jika air pesisir berpolusi dampaknya bisa mempengaruhi pernapasan tidak hanya pada pengunjung pantai, tetapi juga masyarakat luas di daratan.
Sayangnya, pencemaran air laut di pesisir selama ini hanya dianggap sebagai masalah yang ditularkan melalui air. Masyarakat khawatir saat berenang dan berselancar di air, namun tidak khawatir mengenai udara sekitar yang dihirup. Padahal, aerosol dapat menyebar dalam jarak jauh dan mencemari lebih banyak orang. Penelitian mengenai hal tersebut dilakukan oleh para peneliti di Scripps Institution of Oceanography di University of California (UC). Penelitian tersebut menunjukkan bahwa masyarakat pesisir terkena polusi air laut bahkan meskipun tidak memasuki perairan yang tercemar.
Dalam penelitiannya, Prather dan tim mengidentifikasi kandungan aerosol pesisir di pantai. Identifikasi dilakukan dengan pengurutan DNA dan spektrometri massa untuk menghubungkan bakteri dan senyawa kimia dalam aerosol pesisir. Selain bakteri dan senyawa kimia, para peneliti mencoba mendeteksi virus dan patogen lain yang dapat ditularkan melalui udara sebagai studi lanjutan. Penelitian tersebut mengungkapkan bahwa sebagian besar bakteri dan virus tersebut dapat masuk ke tubuh manusia.
Meskipun demikian, tingkat penularan, tingkat paparan, dan faktor lainnya akan menentukan risiko penyakit pada manusia, sehingga perlu penyelidikan lebih lanjut. Sebab, virus atau bakteri yang dapat menjadi penyakit, walau kini belum berbahaya, dapat bermutasi menjadi berbahaya di masa depan. Virus punya kemampuan untuk menduplikasi dirinya dengan mempelajari genetik inang. Dengan cara demikian, akan sangat mungkin virus dari polusi air pesisir menjadi penyakit berbahaya bagi manusia, khususnya masyarakat pesisir. Hasil penelitian ini menunjukkan bahwa pembersihan perairan pesisir perlu diprioritaskan.
Naskah disarikan dari: https://nationalgeographic.grid.id/read/133892297/polusi-limbah-air-pesisir-bisa-terangkat-ke-udara-dan-ancam-pernapasan?page=2',
                'detail' => [
                    (object) [
                        'id' => 'mesgc98h4b5v4d6xyeykxcl0',
                        'order' => 5,
                        'description' => '5. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'g5c2ojahu86x74y1er14smvb',
                                'text' =>
                                    'a.	Air laut di pesisir yang sudah tercemar polusi limbah dapat membahayakan masyarakat yang berenang ataupun berselancar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'sce40o5ocsnkpk4xpagfv4jz',
                                'text' => 'b.	Polusi pada air laut di pesisir tidak boleh diremehkan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'xg2vkpom8smeyvyxl118vyb7',
                                'text' =>
                                    'c.	Polusi pada air laut di pesisir dalam bentuk aerosol  memiliki dampak yang mengkhawatirkan pada manusia.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'fhuurwh0qxk2r65a7uz06mrm',
                                'text' =>
                                    'd.	Air laut di pesisir yang sudah tercemar polusi limbah mengandung virus dan bakteri yang dapat menyebabkan penyakit.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'z5q9ew2w8m2uocv5l6djo0e0',
                                'text' =>
                                    'e.	Penelitian mengenai dampak polusi limbah air laut di pesisir terhadap kesehatan masyarakat.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'a',
                    ],
                    (object) [
                        'id' => 'm3if8rlqbcy7xrxy1u74r1et',
                        'order' => 6,
                        'description' =>
                            '6. Manakah pernyataan berikut yang merupakan ide pokok dari paragraf kedua pada bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'pew4ggyipuo328x8d71sgzj6',
                                'text' =>
                                    'a.	Masyarakat perlu waspada terhadap pencemaran air laut di pesisir dalam bentuk aerosol.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'jcjy4d9c7x7xzmy3zyzmwm65',
                                'text' => 'b.	Sudah dilakukan penelitian mengenai pencemaran air laut di pesisir.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'l1uxd13xoa2inylcsrbt5sgt',
                                'text' =>
                                    'c.	Pencemaran air laut di pesisir dalam bentuk aerosol lebih berbahaya dibandingkan di pencemarannya di dalam air.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'xg8dz22kho00ymvsflgkca1m',
                                'text' =>
                                    'd.	Masyarakat tidak perlu khawatir saat berenang dan berselancar di pesisir yang air lautnya tercemar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'y9pnj7ya8rfkr3hlxk7o8psb',
                                'text' =>
                                    'e.	Penelitian dari Scripps Institution of Oceanography di University of California (UC) merupakan penelitian yang terpercaya. ',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'a',
                    ],
                    (object) [
                        'id' => 'heazi8mucbxvfolowst64l8t',
                        'order' => 7,
                        'description' =>
                            '7. Manakah pernyataan berikut yang merupakan ide pokok dari paragraf ketiga pada bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'a2bakdlinoiecfv1yewtnrjw',
                                'text' =>
                                    'a.	Hasil penelitian menunjukkan bahwa kandungan aerosol di pesisir sudah tercemar oleh bakteri dan virus.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'a1yvw1i0gd87vgjwxapzimha',
                                'text' =>
                                    'b.	Hasil penelitian membuktikan bahwa bakteri dan virus lebih banyak ditemukan pada kandungan aerosol di pesisir dibandingkan pada kandungan air laut. ',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'aarrorqn665mmdvttwtywfr5',
                                'text' =>
                                    'c.	Menurut penelitian, bakteri dan senyawa kimia dalam kandungan aerosol di pesisir sudah melebihi ambang batas.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'alr3mgu39twfq8i5b2d866ey',
                                'text' =>
                                    'd.	Diperlukan penelitian lebih lanjut mengenai bahaya virus dan patogen yang ditemukan pada aerosol hasil pencemaran air laut.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'pixcliryd829lf45ntjm5en6',
                                'text' =>
                                    'e.	Menurut penelitian, bakteri dan virus yang ditemukan pada aerosol hasil pencemaran air laut dapat membahayakan manusia.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'e',
                    ],
                    (object) [
                        'id' => 'kumwq1byds72luy274jq7kgq',
                        'order' => 8,
                        'description' =>
                            '8. Manakah pernyataan berikut yang merupakan hubungan antara paragraf satu dan paragraf dua?',
                        'choices' => [
                            (object) [
                                'id' => 'qjgti5vj64tyo0wgdnkzcnjr',
                                'text' =>
                                    'a.	Hasil penelitian menunjukkan bahwa kandungan aerosol di pesisir sudah tercemar oleh bakteri dan virus.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'yj0xyxtpq85xpb0zni193otp',
                                'text' =>
                                    'b.	Hasil penelitian membuktikan bahwa bakteri dan virus lebih banyak ditemukan pada kandungan aerosol di pesisir dibandingkan pada kandungan air laut. ',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'm1r4hzl4kostt9wnj1fior8m',
                                'text' =>
                                    'c.	Menurut penelitian, bakteri dan senyawa kimia dalam kandungan aerosol di pesisir sudah melebihi ambang batas.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'fal3lo29l2p4vwqk2vxutmd8',
                                'text' =>
                                    'd.	Diperlukan penelitian lebih lanjut mengenai bahaya virus dan patogen yang ditemukan pada aerosol hasil pencemaran air laut.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'fa557si56vzej8vduuiz503p',
                                'text' =>
                                    'e.	Menurut penelitian, bakteri dan virus yang ditemukan pada aerosol hasil pencemaran air laut dapat membahayakan manusia.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'e',
                    ],
                ],
            ],
            (object) [
                'name' => 'section 3',
                'main_paragraph' => 'Di Indonesia, polusi udara berada di tahap yang memprihatinkan dengan indeks kualitas udara yang masuk dalam kategori tidak sehat. Polusi udara memberikan dampak kesehatan serius, baik secara nasional dan secara global. Sejumlah penelitian menunjukkan bahwa kualitas udara yang buruk berhubungan dengan peningkatan rawat inap untuk berbagai penyakit, seperti jantung, stroke, diabetes, pneumonia, eksaserbasi penyakit paru obstruktif kronik, dan masalah kesehatan serius lainnya.
Sebuah studi di tahun 2021 mengamati model global tingkat polusi dan penilaian risiko populasi dunia selama 14 tahun. Hasilnya menunjukkan bahwa pembakaran bahan bakar fosil berkontribusi pada hampir sembilan juta kematian dini di seluruh dunia pada tahun 2018. Sebagian besar kematian ini disebabkan oleh serangan jantung dan stroke. Polusi udara juga dapat menyebabkan kerusakan jangka panjang pada syaraf, otak, ginjal, hati, dan organ manusia lainnya. Beberapa ilmuwan menduga polutan udara menyebabkan cacat lahir. Hampir 2,5 juta orang meninggal di seluruh dunia setiap tahun akibat efek polusi udara luar atau dalam ruangan.
Dalam jangka pendek, polusi udara bisa menyebabkan penyakit seperti pneumonia atau bronkitis. Ketidaknyamanan seperti iritasi pada hidung, tenggorokan, mata, atau kulit juga bisa muncul akibat polusi. Selain itu, seseorang yang terpapar polusi udara mungkin mengalami sakit kepala, pusing, dan mual.
Ada beberapa hal yang dapat dilakukan ketika kualitas udara semakin buruk. Pertama, pembatasan kegiatan di luar rumah serta hindari area jalan raya dengan lalu lintas padat. Bila memungkinkan, tetap berada di dalam ruangan, terutama bagi mereka yang berisiko seperti anak kecil dan lansia. Selain itu, untuk mencegah penambahan polusi, perlu dilakukan pembatasan penggunaan kendaraan bermotor. Masyarakat juga perlu menggunakan masker untuk mengurangi paparan polusi udara. Mengutip dari laman WHO, masker N95 mampu memfilter setidaknya 95 persen partikel yang melayang di udara. Masyarakat juga dapat menggunakan pembersih udara. Meskipun tidak menghilangkan semua polutan, namun dapat meningkatkan kualitas udara dalam ruangan.
Naskah disarikan dari:https://nationalgeographic.grid.id/read/133858310/polusi-udara-mengancam-kesehatan-manusia-apa-yang-harus-dilakukan',
                'detail' => [
                    (object) [
                        'id' => 'bxodj6p94lvp0714yy8szsry',
                        'order' => 9,
                        'description' => '9. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'xnirsmn156o1w130ok3zwb7n',
                                'text' => 'a.	Kualitas udara yang buruk memberika dampak kesehatan yang serius.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'zvw03qyl22hgvedcqqzpz3l6',
                                'text' => 'b.	Polusi udara berhubungan dengan berbagai permasalahan kesehatan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'y82fojry6lpr5orcj3lj6fuy',
                                'text' => 'c.	Polusi udara di Indonesia sudah berada di tahap yang memprihatinkan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ndbgfbnb8gg27akvv6xkoq6c',
                                'text' =>
                                    'd.	Kualitas udara dapat menyebabkan berbagai penyakit dalam jangka pendek dan jangka panjang.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ai58t5s9pqtj8n4mmt2zqu7v',
                                'text' =>
                                    'e.	Masyarakat perlu melakukan berbagai kegiatan yang dapat mengurangi dampak dari polusi udara.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'a',
                    ],
                    (object) [
                        'id' => 'pqr49i57ok0yrx0xm25yentq',
                        'order' => 10,
                        'description' =>
                            '10. Manakah pernyataan berikut yang MEMPERLEMAH hasil studi yang disampaikan pada bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'xnirsmn156o1w130ok3zwb7n',
                                'text' =>
                                    'a.	Bayi yang lahir dengan cacat dipengaruhi oleh kualitas udara sekitar yang dihirup ibunya selama hamil.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'zvw03qyl22hgvedcqqzpz3l6',
                                'text' =>
                                    'b.	Kerusakan pada syaraf dan otak merupakan penyakit yang umumnya disebabkan oleh faktor genetik. ',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'y82fojry6lpr5orcj3lj6fuy',
                                'text' => 'c.	Polusi udara dapat menyebabkan munculnya berbagai masalah pencernaan. ',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ndbgfbnb8gg27akvv6xkoq6c',
                                'text' =>
                                    'd.	Pembakaran bahan bakar fosil umumnya dilakukan di negara-negara berkembang. ',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ai58t5s9pqtj8n4mmt2zqu7v',
                                'text' =>
                                    'e.	Berbagai penyakit disebabkan oleh buruknya kualitas udara baik di dalam ataupun di luar ruangan. ',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'd',
                    ],
                    (object) [
                        'id' => 'j123ust891d0gmwr2y948961',
                        'order' => 11,
                        'description' => '11. Berdasarkan bacaan di atas, manakah pernyataan berikut yang PASTI SALAH?',
                        'choices' => [
                            (object) [
                                'id' => 'ln7685pc6v9uohrvlcjp60ln',
                                'text' => 'a.	Polusi udara tidak sepenuhnya berdampak pada permasalahan kesehatan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'b6wfl8mld6atpn2difhtosgv',
                                'text' => 'b.	Kualitas udara yang buruk mempengaruhi berbagai masalah kesehatan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'o7dq0rmepxxagmrgxowu07vk',
                                'text' =>
                                    'c.	Tidak semua daerah di Indonesia mengalami masalah kesehatan akibat polusi udara.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'mgcnoteb9zjm5y6q7vsvnkja',
                                'text' =>
                                    'd.	Bayi dan lansia lebih rentan terhadap masalah kesehatan yang disebabkan oleh polusi udara.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'nflouhe6q40olj3bqfwit95x',
                                'text' => 'e.	Permasalahan kesehatan tidak berkaitan dengan kualitas udara yang buruk.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'e',
                    ],
                    (object) [
                        'id' => 'wzp5n5r9ultqlorf5gbuexht',
                        'order' => 12,
                        'description' => '12. Berdasarkan bacaan di atas, manakah pernyataan berikut yang PASTI SALAH?',
                        'choices' => [
                            (object) [
                                'id' => 'frjh3r2ghh7se5i27ks3p70g',
                                'text' =>
                                    'a.	Di tahun 2030, jumlah pasien yang menderita penyakit pernapasan akan bertambah jika kualitas udara masih sama seperti saat ini.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'bmtbneuo205i4qr23knla46z',
                                'text' =>
                                    'b.	Pabrik-pabrik yang mengeluarkan asap di daerah perindustrian turut menyumbang polusi udara.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'a4pm5hqjg0ssvpz09g9fym7t',
                                'text' =>
                                    'c.	Indonesia merupakan salah satu negara penyumbang polusi udara tertinggi di dunia.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'i7fyfuhbqa5xrvoj9udcz689',
                                'text' =>
                                    'd.	Permasalahan kualitas udara yang buruk di Indonesia akan berkurang dengan sendirinya seiring berjalannya waktu.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'i3wt0gp24p9199sryr91zjg4',
                                'text' =>
                                    'e.	Dampak dari polusi udara dapat dikurangi jika masyarakat bekerja sama melestarikan lingkungan.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'd',
                    ],
                ],
            ],
            (object) [
                'name' => 'section 4',
                'main_paragraph' => 'Mengapa Gajah Takut pada Lebah?
Sengatan lebah tentu tak bisa menembus kulit gajah yang sangat tebal. Akan tetapi, jika lebah-lebah berkerumun, mereka bisa menyengat sang gergasi rimba itu di daerah paling sensitif—belalai, mulut, dan mata. Sengatan ratusan lebah itu akan membuat gajah kesakitan. Itulah yang membuat hewan bertelinga lebar ini sangat takut dengan ancaman lebah.
Penelitian awal dilakukan di Afrika. Para peneliti menemukan bahwa gajah Afrika sangat takut dengan lebah Afrika. Barangkali karena lebah Afrika yang terkenal sangat agresif. Para peneliti di Kruger National Park Afrika Selatan menemukan bahwa gajah semak Afrika (Loxodonta africana) menghindari lebah madu yang marah. Mereka berharap dapat menggunakan sifat itu sebagai strategi untuk menjauhkan gajah dari daerah berpenduduk manusia.
Lebah madu melepaskan zat kimia yang disebut feromon saat merasakan ancaman. Bagi lebah, sinyal alarm alami ini memberi tahu teman mereka untuk datang membantu dan bertindak defensif, yaitu menyengat, demikian menurut Nieh Lab di University of California San Diego. Manusia tampaknya kekurangan reseptor feromon, jadi kemungkinan besar mereka tidak dapat mendeteksi isyarat kimia semacam itu, tetapi gajah bisa. Para ilmuwan menyadari bahwa jika gajah dapat merasakan feromon alarm dari lebah madu, kemungkinan besar mereka akan menjaga jarak dari area tersebut. Para ilmuwan mengira gajah takut pada lebah karena mereka tidak suka disengat di jaringan lunak yang ada di dalam belalai dan di sekitar mata mereka.
Saat gajah berevolusi, para ilmuwan menduga makhluk besar itu belajar mengidentifikasi dan menghindari feromon alarm lebah madu sebagai cara untuk menghindari sengatan yang menyakitkan. Untuk menguji teori ini, para peneliti menempatkan kaus kaki berisi matriks pelepasan lambat yang berisi campuran feromon alarm lebah madu di dekat lubang air yang sering dikunjungi gajah. Mereka menyaksikan 25 dari 29 gajah mendekati kaus kaki dan memeriksanya sebentar dari kejauhan sebelum mundur ketakutan.
Namun, gajah bertindak lebih leluasa di sekitar kaus kaki kontrol yang bersih dari feromon. Bahkan, beberapa gajah benar-benar mengambilnya dan yang lain bahkan mencoba memakannya. Selain itu, dalam penelitian terbaru yang dipimpin oleh Lucy King, rekan penelitian Universitas Oxford menemukan hal yang sama pada gajah Asia. Tapi berbeda dengan gajah Afrika, gajah Asia terlihat sedikit lebih berani daripada sepupunya itu. Sayangnya, masih belum jelas mengapa gajah Asia bereaksi berbeda terhadap lebah Asia. Bisa jadi hal ini karena lebah Asia kurang agresif jika dibandingkan dengan lebah Afrika.',
                'detail' => [
                    (object) [
                        'id' => 'zhnu2764nolcp3z79cinv83y',
                        'order' => 13,
                        'description' =>
                            '13. Ide pikiran yang menjelaskan bahwa Gajah Afrika takut kepada Lebah Afrika, karena sifat lebah yang agresif, merupakan ide pikiran pada…',
                        'choices' => [
                            (object) [
                                'id' => 'd1d7s27yh1pw6fe2xy1itkso',
                                'text' => 'a. Paragraf 1',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'qhhf652ob18e0khgkurddlcy',
                                'text' => 'b. Paragraf 2',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'arugk9dtud1j4fukv78x8jpw',
                                'text' => 'c. Paragraf 3',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'lzqjpgabja865rf01hcqywcv',
                                'text' => 'd. Paragraf 4',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'dons0jaava9xnvhvsqgqljgn',
                                'text' => 'e. Paragraf 5',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'b',
                    ],
                    (object) [
                        'id' => 'j2osxradcgqctshbf4g383q8',
                        'order' => 14,
                        'description' => '14. Manakah pernyataan yang merupakan ide pokok dari bacaan diatas?',
                        'choices' => [
                            (object) [
                                'id' => 'lktd427s7jngknu9gvuaiusu',
                                'text' => 'a. Penelitian mengenai hubungan antara gajah dan lebah',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'kevldncw3a0uc3bifbo4ieaq',
                                'text' => 'b. Penelitian untuk mengatasi serbuan gajah ke daerah pemukiman penduduk',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 't7mw5bxl8i3ut1jslkeea3dk',
                                'text' => 'c. Penelitian untuk menjelaskan ketakutan gajah pada lebah',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ys6nq98z35z216tqmms5ri48',
                                'text' => 'd. Perbedaan perilaku antar gajah yang berbeda lingkungan kehidupannya',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'c',
                    ],
                    (object) [
                        'id' => 'cwo0f2ft2gho5tfi58azqy26',
                        'order' => 15,
                        'description' =>
                            '15. Pernyataan yang paling tepat dalam menggambarkan hubungan antara paragraf 2 dan 3 adalah…',
                        'choices' => [
                            (object) [
                                'id' => 'd1manz8r3ef8aw7hbzojx05a',
                                'text' =>
                                    'a.	Paragraf 2 menjelaskan mengenai penyebab gajah mengalami ketakutan pada lebah yang didukung oleh penelitian di paragraph 3',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'z4cd7y94pm71e58b0sx0mx6m',
                                'text' =>
                                    'b.	Paragraf 2 merupakan fenomena yang diteliti dan pada paragraph 3 dikemukakan penyebab terjadinya fenomena tersebut.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ov3aw05ibdmyqrrz5ym4nsyi',
                                'text' => 'c.	Paragraf 2 dan 3 memiliki ide yang berlawanan',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ws3zzoo99uyrtjqo1md4bort',
                                'text' => 'd.	Paragraf 2 mendukung yang dikemukakan di paragraph 3',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'gktvuwcclgl3hdkqvrz618ah',
                                'text' => 'e.	Tidak ada hubungan antara ide pada paragraf 2 dan 3',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'b',
                    ],
                    (object) [
                        'id' => 'j671mo27f5l489gintdupioy',
                        'order' => 16,
                        'description' => '16. Berdasarkan bacaan diatas, manakah pernyataan yang paling BENAR?',
                        'choices' => [
                            (object) [
                                'id' => 'zfcdvjwlh9c3m8t14bt2ko9t',
                                'text' => 'a.	Seluruh jenis gajah memiliki ketakutan pada lebah Afrika',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'jj3slkf2p2ffyvag72rcmgpc',
                                'text' =>
                                    'b.	Pada saat penelitian, seluruh gajah memilih menghindari kaos kaki yang berisi zat feromon lebah madu sejak awal.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ii9mj43m4btu2qxjgigaanjw',
                                'text' =>
                                    'c.	Gajah Asia lebih berani pada Lebah Afrika karena mereka sudah memahami perilaku Lebah Afrika, sehingga dapat mengantisipasi sengatannya.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'd065eyhgyijmr53cpyrguj56',
                                'text' => 'd.	Gajah Asia menampilkan perilaku lebih berani daripada Gajah Afrika.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'hxnoh2a4qvcmen3f05i29wev',
                                'text' =>
                                    'e.	Lebah Asia menghasilkan zat feromon yang lebih sedikit daripada Lebah Afrika',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'd',
                    ],
                    (object) [
                        'id' => 'lpmxp0ek3h1kvavtdflmhqms',
                        'order' => 17,
                        'description' =>
                            '17. Berdasarkan informasi pada bacaan diatas, maka jawaban yang SALAH adalah…',
                        'choices' => [
                            (object) [
                                'id' => 'svp075orw2077c0xt4205kfk',
                                'text' =>
                                    'a.	Sengatan lebah meskipun tidak dapat menembus kulit gajah namun akan sangat berbahaya ketika mereka menyengat di area paling sensitif gajah.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ya2bndxm46dqkduz67626tzi',
                                'text' =>
                                    'b.	Ketika menghadapi ancaman, maka secara langsung lebah akan mengeluaran zat feromon, yang dapat memanggil lebah lain untuk menyengat sumber ancaman',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ikjpadam2zzeno09yw6qf0m5',
                                'text' =>
                                    'c.	Penelitian mengenai Gajah Afrika ini dilakukan oleh peneliti dari Amerika Serikat',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'a7ubbk4fpl648fl80g2kzhil',
                                'text' =>
                                    'd.	Sensitifnya Gajah terhadap zat Feromon yang dikeluarkan oleh lebah mulai berkembang saat gajah berevolusi',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'y1vioxuqovc42v8glqxb8oax',
                                'text' =>
                                    'e.	Dalam penelitian ini, penelitian menempatkan sejumlah makanan yang dapat memancing kehadiran gajah dan lebah',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'e',
                    ],
                ],
            ],
            (object) [
                'name' => 'section 5',
                'main_paragraph' => 'Sisa-Sisa Mahakarya Canggih Kekaisaran Inca yang Nyaris Terlupakan
Kekaisaran Inca, sebagai peradaban maju yang membentang di pesisir barat Amerika Selatan, memiliki sisa peradaban yang masih bisa dijumpai di pesisir dataran rendah hingga yang terjal di Pegunungan Andes. Keterampilan masyarakat Kekaisaran Inca penuh dengan teka-teki karena arsitektur luar biasa yang terkadang sukar dinalar orang masa kini.
Salah satu peninggalan arsitektur dari Kekaisaran Inca adalah Machu Picchu. Reruntuhan Kekaisaran Inca tampak megah dengan benteng yang masih kokoh, menjadi tempat tinggal yang muat ribuan orang, dan tempat peribadatan. Saat ditemukan kembali tahun 1912, bangunan ini disebut sebagai "kota yang hilang". Machu Pichu berdiri di gunung setinggi 2.430 meter di atas permukaan laut, dan medannya sukar. Namun, masyarakat Kekaisaran Inca bisa membangunnya dan membuatnya mampu dihidupi penduduk. Ahli sejarah memperkirakan, pembangunanya melibatkan ribuan pekerja. Mereka mengangkat granit lokal ke tempat yang rumit ini. Ada berbagai teori bagaimana pembuatannya. Salah satunya seperti pendataran bagian puncak gunung, kemudian dilanjutkan dengan peletakan fondasi awal.
Selanjutnya, peninggalan yang penting dari Kerajaan Inca adalah Benteng Sacsayhuamán yang terletak di Cusco, Peru. Kota Cusco adalah bekas ibu kota Kekaisaran Inca yang harus difokuskan penjagaan militernya. Maka, Benteng Sacsayhuamán didirikan di sebuah kota yang menghadap kota."Situs ini diyakini dibangun oleh peradaban Inca pada abad ke-15, pada masa pemerintahan Sapa Inca Pachacuti, dan bergungsi sebagai benteng militer dan pusat keagamaan," terang Aleksa Vučković, pegiat sejarah di Ancient Origins. Pachahuti adalah kaisar terhebat di Inca, yang dikenal sebagai "Napoleon dari Andes" karena ia memperkuat militer Kekaisaran Inca dan memperluas pengaruhnya sampai ke Chili. Yang menarik dari Benteng Sacsayhuamán adalah dinding batunya yang besar. Temboknya tidak dapat ditembus karena balok batu besar dengan berat mencapai 200 ton, terpasang sangat rapat. Situs ini juga menampilkan sejumlah bangunan lain, termasuk kuil, istana, dan air mancur, yang semuanya menawan dengan kemegahannya.
Selain fenomena tembok yang tidak bisa ditembus, masyarakat Kekaisaran Inca juga punya sistem pertahanan bagi kotanya di Ollantaytambo. Situs ini berada di Peru Selatan, sekitar 70 km dari Cusco. Diyakini situs ini berfungsi sebagai pusat militer, agama, dan pertanian. Benteng di situs ini memiliki teras batu besar, dengan dinding setinggi 18 meter. "Dan sekali lagi, sains dibingungkan oleh keterampilan dan penguasaan yang digunakan untuk membangun tembok batu ini," ungkap Vučković. Hal ini disebabkan karena beberapa bagiannya sangat berat, tetapi diletakkan dengan presisi yang pas. Benteng ini diperlukan demi mempertahankan kota dari serangan musuh dari suku tetangga, bahkan saat melawan Spanyol. Ollantaytambo juga memiliki sejumlah kuil, istana, dan struktur bangunan lainnya. Sisa-sisa di situs ini seolah memamerkan kepandaian teknik masyarakat Kekaisaran Inca yang sangat luar biasa. Di sini, seperti di Machu Picchu, ada saluran air yang canggih dan irigasi.
Kita mungkin berpikir bahwa hanya orang Timur Tengah dan Romawi yang mengenal sistem jalan untuk transportasi darat. Namun, ribuan kilometer di benua lain, di belahan bumi selatan sana, Kekaisaran Inca juga mengenal sistem jalan. Kekaisaran Inca memanjang di pesisir Peru sampai Cili, sehingga memerlukan lalu lintas yang memadai demi distribusi berbagai barang dan akses informasi. Jaringan jalan mereka disebut Qhapaq yang membentang 32.000 kilometer di sepanjang Pegunungan Andes. Pembangunannya berlangsung selama beberapa abad, dimulai sekitar abad ke-15 M, dan dibangun terutama menggunakan batu dan kerikil.
Teras Moray bisa dibilang sebagai bukti bahwa teknik pertanian Kekaisaran Inca bukan main-main. Mereka menciptakan konsep pertanian di medan yang tidak ramah dan terjal. Agar bisa beradaptasi, sistem terasering dan irigasinya unik seperti yang ada pada Teras Moray. Moray adalah kota kuno Inca dan menjadi situs arkeologi yang terletak di Lembah Suci Peru. Teras Moray sendiri bentuknya melingkar bertingkat, yang digunakan oleh masyarakat Kekaisaran Inca untuk bereksperimen untuk pertanian mereka.
',
                'detail' => [
                    (object) [
                        'id' => 'tttdy1tk2ynah4le7axgkrnb',
                        'order' => 18,
                        'description' => '18. Kaisar yang membangun Benteng Sacsayhuamán adalah…',
                        'choices' => [
                            (object) [
                                'id' => 'les3vy40o77kck59ywc3lpra',
                                'text' => 'a. Manchu Picu',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'umjwedoeof8dpsr86wkq4z8h',
                                'text' => 'b. Moray',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'n4d1co0mxz6ylgcls1ara3dg',
                                'text' => 'c. Vučković',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'zr79hll0imezns8917th5tou',
                                'text' => 'd. Saka Inca Pachacuti',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'n3ib58cz9tlipg6alkixkkop',
                                'text' => 'e. Kaisar Cusco',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'c',
                    ],
                    (object) [
                        'id' => 'lm4012a2tly9dg2e01ygyyco',
                        'order' => 19,
                        'description' =>
                            '19. Bukti - bukti kemampuan bangsa Inca dalam membangun arsitektur yang megah, kokoh dan proses pembangunannya belum dapat dijelaskan oleh nalar manusia dijelaskan pada paragraf…',
                        'choices' => [
                            (object) [
                                'id' => 'jg1gbvkk6h0bb82boza3ookc',
                                'text' => 'a. Paragraf 1 dan 2',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'd4z32aonz4f2jxq3c4pw51zs',
                                'text' => 'b. Paragraf 1 dan 3',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ncgxmjj6cvzi2wnwwjxkbujc',
                                'text' => 'c. Paragraf 2 dan 3',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'n0ipy4ok91omb8p4if9v3y83',
                                'text' => 'd. Paragraf 1',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'n703gp6gruilidbz0uitajqi',
                                'text' => 'e. Paragraf 1 dan 4',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'b',
                    ],
                    (object) [
                        'id' => 'pn6b72njvyp32z65ylzvvqxn',
                        'order' => 20,
                        'description' => '20. Berdasarkan bacaan diatas, manakah jawaban yang pasti SALAH?',
                        'choices' => [
                            (object) [
                                'id' => 'f66k3nbwz2mwbcdb4qqfihnj',
                                'text' =>
                                    'a. Bentuk Teras Moray adalah bertingkat dan memanjang sesuai dengan bentuk area pertanian bangsa Inca',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'mndtlceu1t37ltt89xcxe2jo',
                                'text' =>
                                    'b. Salah satu ciri kemegahan Bangsa Inca adalah proses pembangunannya yang memakan waktu berabad – abad karena situasi pembangunan yang sulit.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'qb0oqi9lm2afwubjh49epl82',
                                'text' =>
                                    'c. Proses distribusi barang bagi bangsa Inca dapat berjalan dengan lancar dengan adanya 32.000 km jalan darat yang membentang di Pegunungan Andes',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'b11lkbr5ulby2m4c2n4o6i2y',
                                'text' => 'd. Manchu Picu adalah area tempat tinggal dan peribadatan bangsa Inca',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'aidxp4wpbkbh5tiq7wl9wb00',
                                'text' =>
                                    'e. Benteng Ollantaytambo adalah benteng yang dibangun untuk melindungi diri dari serangan bangsa Spanyol.',
                                'image_url' => null,
                            ],
                        ],
                        'answer' => 'a',
                    ],
                ],
            ],
        ]);

        return $questions->all();
    }

    public function getWorkingMemoryQuestions(): array
    {
        $questions = collect([
            (object) [
                'name' => 'Bagian 1',
                'level' => 'easy',
                'instructions' =>
                    'Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti dengan angka. Urutan tersebut mengikuti urutan kemunculan angka dan huruf pada layar.',
                'detail' => [
                    (object) [
                        'id' => 'rgzmhbzmvtgrs4k97p3k3afg',
                        'order' => 1,
                        'description' => 'C8L3',
                        'answer' => 'CL83',
                    ],
                    (object) [
                        'id' => 'g9l8txwshgwvh035ic00y902',
                        'order' => 2,
                        'description' => 'G6S1',
                        'answer' => 'GS61',
                    ],
                    (object) [
                        'id' => 'vr7lj3f2achuyl141inxc4cf',
                        'order' => 3,
                        'description' => 'F9W7',
                        'answer' => 'FW97',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian2',
                'level' => 'medium',
                'instructions' =>
                    'Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti dengan angka. Urutan tersebut mengikuti urutan kemunculan angka dan huruf pada layar.',
                'detail' => [
                    (object) [
                        'id' => 'rbshg5ic4m51179r75ief5bb',
                        'order' => 4,
                        'description' => '2R1T6K',
                        'answer' => 'RTK216',
                    ],
                    (object) [
                        'id' => 'htc77fcjn27ht20y9hrtrv92',
                        'order' => 5,
                        'description' => '5L2S7K',
                        'answer' => 'LSK527',
                    ],
                    (object) [
                        'id' => 'eoqcrpe2vb2nu3meuuks7d1a',
                        'order' => 6,
                        'description' => 'N1Q5W7',
                        'answer' => 'NQW157',
                    ],
                    (object) [
                        'id' => 'qqtgapk1nk69i777tapq11ks',
                        'order' => 7,
                        'description' => 'K3M7P2',
                        'answer' => 'KMP372',
                    ],
                    (object) [
                        'id' => 'kcwb7zfs0adp15j87lpfmfic',
                        'order' => 8,
                        'description' => '8N5K4S',
                        'answer' => 'NKS854',
                    ],
                    (object) [
                        'id' => 'sfwhsbjpa4tw47y44uid8fqs',
                        'order' => 9,
                        'description' => '9R5M1K',
                        'answer' => 'RMK951',
                    ],
                    (object) [
                        'id' => 'klbbhkd97m1aee5ola2ciwhy',
                        'order' => 10,
                        'description' => 'P7S2K4R',
                        'answer' => 'PSKR724',
                    ],
                    (object) [
                        'id' => 'veprkaptampkj4s4vo29fr6w',
                        'order' => 11,
                        'description' => '8K0J2S5',
                        'answer' => 'KJS8025',
                    ],
                    (object) [
                        'id' => 'csf6xd1jngmdplylxio3wx7h',
                        'order' => 12,
                        'description' => '7S2L5P35',
                        'answer' => 'SLP7253',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian3',
                'level' => 'hard',
                'instructions' =>
                    'Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti dengan angka. Urutan tersebut berkebalikan dari urutan munculnya angka dan huruf pada layar.',
                'detail' => [
                    (object) [
                        'id' => 's5jc6gm8e26xs7g742ek5spt',
                        'order' => 13,
                        'description' => 'D6L1E7R3B',
                        'answer' => 'BRELD3716',
                    ],
                    (object) [
                        'id' => 'cbsmmiqx3k50xjrm4dcveq2x',
                        'order' => 14,
                        'description' => 'F8U3J2T5D',
                        'answer' => 'DTJUF5238',
                    ],
                    (object) [
                        'id' => 'thz0hjkhexbf37hd8m48ixbw',
                        'order' => 15,
                        'description' => '1J0X4A6S9',
                        'answer' => 'SAXJ96401',
                    ],
                ],
            ],
        ]);

        return $questions->all();
    }

    public function getQuantitativeQuestions(): array
    {
        $question = collect([
            (object) [
                'name' => 'Bagian 1',
                'level' => 'easy',
                'instructions' =>
                    'Anda akan disajikan 18 soal. Setiap soal berisi suatu pola angka, dimana pola tersebut terdiri dari operasi aritmatika + / - / x / : . Tugas Anda adalah menemukan pola operasi aritmatika tersebut, sehingga Anda dapat mengisi angka yang hilang pada soal di sebelahnya. Berikan jawaban dengan menuliskan angka di tempat yang disediakan.',
                'detail' => [
                    (object) [
                        'id' => 'ggz3jo6g4r98g5egqnmcc04q',
                        'order' => 1,
                        'description' => '/images/quantitative/1.png',
                        'answer' => '7',
                    ],
                    (object) [
                        'id' => 'z4p52m4elxwqj2efxp9ytr6m',
                        'order' => 2,
                        'description' => '/images/quantitative/2.png',
                        'answer' => '14',
                    ],
                    (object) [
                        'id' => 'ic0i137xbtkyjauoo5jpti8w',
                        'order' => 3,
                        'description' => '/images/quantitative/3.png',
                        'answer' => '7',
                    ],
                    (object) [
                        'id' => 'g9a19vvcphmhjos5l4bqk2ot',
                        'order' => 4,
                        'description' => '/images/quantitative/4.png',
                        'answer' => '13',
                    ],
                    (object) [
                        'id' => 'dlqqv0qwgf13f18m1sl8lpre',
                        'order' => 5,
                        'description' => '/images/quantitative/5.png',
                        'answer' => '25',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 2',
                'level' => 'medium',
                'instructions' =>
                    'Anda akan disajikan 18 soal. Setiap soal berisi suatu pola angka, dimana pola tersebut terdiri dari operasi aritmatika + / - / x / : . Tugas Anda adalah menemukan pola operasi aritmatika tersebut, sehingga Anda dapat mengisi angka yang hilang pada soal di sebelahnya. Berikan jawaban dengan menuliskan angka di tempat yang disediakan.',
                'detail' => [
                    (object) [
                        'id' => 'v4lms3pwaxqdlm5i9k5g7cq2',
                        'order' => 6,
                        'description' => '/images/quantitative/6.png',
                        'answer' => '4',
                    ],
                    (object) [
                        'id' => 'zthulpspecb84zojabrj123j',
                        'order' => 7,
                        'description' => '/images/quantitative/7.png',
                        'answer' => '187',
                    ],
                    (object) [
                        'id' => 'dmvw0ohoksyu75v8ugfqnvmm',
                        'order' => 8,
                        'description' => '/images/quantitative/8.png',
                        'answer' => '22',
                    ],
                    (object) [
                        'id' => 'u7o8h8eankq2mwcvkc8qvayt',
                        'order' => 9,
                        'description' => '/images/quantitative/9.png',
                        'answer' => '6',
                    ],
                    (object) [
                        'id' => 'hewrmwjql2dyxlauz3nc860x',
                        'order' => 10,
                        'description' => '/images/quantitative/10.png',
                        'answer' => '110',
                    ],
                    (object) [
                        'id' => 'mqb2p9ip217thtw5esaa8rs2',
                        'order' => 11,
                        'description' => '/images/quantitative/11.png',
                        'answer' => '4',
                    ],
                    (object) [
                        'id' => 'glodhcv8fkrxrjr65uk4tqsk',
                        'order' => 12,
                        'description' => '/images/quantitative/12.png',
                        'answer' => '2',
                    ],
                    (object) [
                        'id' => 'v5dp8l6s4zy8sud76jhu2n48',
                        'order' => 13,
                        'description' => '/images/quantitative/13.png',
                        'answer' => '18',
                    ],
                    (object) [
                        'id' => 'f8n4p6tccmp3h29tj83ddu6e',
                        'order' => 14,
                        'description' => '/images/quantitative/14.png',
                        'answer' => '3',
                    ],
                    (object) [
                        'id' => 'dzk3lhghh902bpxbsdnch3w7',
                        'order' => 15,
                        'description' => '/images/quantitative/15.png',
                        'answer' => '8',
                    ],
                    (object) [
                        'id' => 'jxgxxqzh8cx2b0xidgkropif',
                        'order' => 16,
                        'description' => '/images/quantitative/16.png',
                        'answer' => '54',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 3',
                'level' => 'hard',
                'instructions' =>
                    'Anda akan disajikan 18 soal. Setiap soal berisi suatu pola angka, dimana pola tersebut terdiri dari operasi aritmatika + / - / x / : . Tugas Anda adalah menemukan pola operasi aritmatika tersebut, sehingga Anda dapat mengisi angka yang hilang pada soal di sebelahnya. Berikan jawaban dengan menuliskan angka di tempat yang disediakan.',
                'detail' => [
                    (object) [
                        'id' => 'zjoqkx4iqdchmqfak3t2zo81',
                        'order' => 17,
                        'description' => '/images/quantitative/17.png',
                        'answer' => (object) [
                            'a' => '9',
                            'b' => '16',
                        ],
                    ],
                    (object) [
                        'id' => 'ah73ci6tangtl8tym4ster4i',
                        'order' => 18,
                        'description' => '/images/quantitative/18.png',
                        'answer' => (object) [
                            'a' => '937',
                            'b' => '187',
                        ],
                    ],
                ],
            ],
        ]);

        return $question->all();
    }

    public function getInductionQuestions(): array
    {
        $question = collect([
            (object) [
                'name' => 'Bagian 1',
                'level' => 'easy',
                'instructions' =>
                    'Anda akan disajikan 20 soal berisi sederet gambar dengan suatu pola tertentu. Tugas Anda adalah menemukan pola tersebut sehingga dapat menentukan gambar yang berikutnya.',
                'detail' => [
                    (object) [
                        'id' => 'sq6guynu2dmbqgyz1t9bu7ko',
                        'order' => 1,
                        'description' => '/private/questions/inductions/1/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'jzn9js3hor94nihrix4rmk8w',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/1/a.png',
                            ],
                            (object) [
                                'id' => 'isskrrc84j477isujxngd7q3',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/1/b.png',
                            ],
                            (object) [
                                'id' => 'h47gw25hbm7ds8lk0ab4w081',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/1/c.png',
                            ],
                            (object) [
                                'id' => 'ypzy3tkg54v0zx9czuawj8n6',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/1/d.png',
                            ],
                            (object) [
                                'id' => 'hy517f0z5zdyimrhunubhzcw',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/1/e.png',
                            ],
                        ],
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'jbv78lircqe7melhzqr45zkc',
                        'order' => 2,
                        'description' => '/private/questions/inductions/2/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'vareg7olaaoykk3uatbleetz',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/2/a.png',
                            ],
                            (object) [
                                'id' => 'yuhp3qmhf5d4otyl2pza0guy',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/2/b.png',
                            ],
                            (object) [
                                'id' => 'b3uvb3hr4u9tcseytf385eio',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/2/c.png',
                            ],
                            (object) [
                                'id' => 'cyh04wzi876tv8ik3imo8fbs',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/2/d.png',
                            ],
                            (object) [
                                'id' => 'geqrhakzlrh6zk7wz6wqf333',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/2/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'xx7yfqdb4fvhuty1zjispj68',
                        'order' => 3,
                        'description' => '/private/questions/inductions/3/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'w8jwgsamhgt0ppaqoxt4f14x',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/3/a.png',
                            ],
                            (object) [
                                'id' => 'tv8b2e267gljyyz1a3tng2ox',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/3/b.png',
                            ],
                            (object) [
                                'id' => 'kqto0nbksyagg2x855tkqsib',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/3/c.png',
                            ],
                            (object) [
                                'id' => 'lhr8h1pdsrucdleyfwsukg9v',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/3/d.png',
                            ],
                            (object) [
                                'id' => 'cmjyei4pqkvs5ft4ybp90rmr',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/3/e.png',
                            ],
                        ],
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'x2nhzvu570unmj21hex3f6hj',
                        'order' => 4,
                        'description' => '/private/questions/inductions/4/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'mgymcr073m9e0eh13px5a4kf',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/4/a.png',
                            ],
                            (object) [
                                'id' => 'j0xr8jzd1fafvzwsdjexhk3v',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/4/b.png',
                            ],
                            (object) [
                                'id' => 's107u4k7fhfexf5t93wssctb',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/4/c.png',
                            ],
                            (object) [
                                'id' => 'vwf0vkeldh54sfqgjvs67ysa',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/4/d.png',
                            ],
                            (object) [
                                'id' => 'b661snhlggy65ejrrbt1zqj5',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/4/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'nh6qq113vo1pldlpicm71gku',
                        'order' => 5,
                        'description' => '/private/questions/inductions/5/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'siujdbkrhnb16my47gel5uby',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/5/a.png',
                            ],
                            (object) [
                                'id' => 'u5n2zlirm7ahqcip89687pji',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/5/b.png',
                            ],
                            (object) [
                                'id' => 'f1l2h3ivimg6ssdcedvv2hi7',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/5/c.png',
                            ],
                            (object) [
                                'id' => 'a79xqimbzkfaujjhduds9pkv',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/5/d.png',
                            ],
                            (object) [
                                'id' => 'tup1nsvkjw6u28d8914dum11',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/5/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'pyx6f3c1r5x6mmvks8sx3oj0',
                        'order' => 6,
                        'description' => '/private/questions/inductions/6/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'coqu4exi70ysxpct3yslkt4x',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/6/a.png',
                            ],
                            (object) [
                                'id' => 'cdnfey93xw279xiniu9bw0x8',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/6/b.png',
                            ],
                            (object) [
                                'id' => 'k0xq75x8vldvinspyqpidn9m',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/6/c.png',
                            ],
                            (object) [
                                'id' => 'naygdqu9vrwrhbdgueve49wf',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/6/d.png',
                            ],
                            (object) [
                                'id' => 'dey3aki5kzjqst97em8jxkl6',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/6/e.png',
                            ],
                        ],
                        'answer' => 'E',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 2',
                'level' => 'medium',
                'instructions' =>
                    'Anda akan disajikan 20 soal berisi sederet gambar dengan suatu pola tertentu. Tugas Anda adalah menemukan pola tersebut sehingga dapat menentukan gambar yang berikutnya.',
                'detail' => [
                    (object) [
                        'id' => 'nxoi4yi7l2rizsocgq6usn67',
                        'order' => 7,
                        'description' => '/private/questions/inductions/7/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 't62wfrbzm7j5ofo159ldnkdw',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/7/a.png',
                            ],
                            (object) [
                                'id' => 'op40ahw0198d2zvc3mvs1cpf',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/7/b.png',
                            ],
                            (object) [
                                'id' => 'v8ze1jpaiqb3di0ck96prhe0',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/7/c.png',
                            ],
                            (object) [
                                'id' => 'rx5jww7slgfbi84yv3fm8pwt',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/7/d.png',
                            ],
                            (object) [
                                'id' => 'lnyagi4vqfhs1nxlu3cs7hk6',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/7/e.png',
                            ],
                        ],
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'sonbg8fg9wrxe217bamacfq2',
                        'order' => 8,
                        'description' => '/private/questions/inductions/8/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'pbisxkuyx9v3whn1ndavz9zv',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/8/a.png',
                            ],
                            (object) [
                                'id' => 'metjka2dd5opfzdr6h1kgkpd',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/8/b.png',
                            ],
                            (object) [
                                'id' => 'ybv1ecxch6ljinqqtoysmxrs',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/8/c.png',
                            ],
                            (object) [
                                'id' => 'soz1qcuw0qknb56gpvh3icw2',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/8/d.png',
                            ],
                            (object) [
                                'id' => 'bptud8fi9p3ltlkd862izyzk',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/8/e.png',
                            ],
                        ],
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'amn182fdafuqtx7lqg8sa2ag',
                        'order' => 9,
                        'description' => '/private/questions/inductions/9/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'q5lu5g4tfuth4yejnf8eo5wv',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/9/a.png',
                            ],
                            (object) [
                                'id' => 'les9d46w0y8bkykumsmkrms5',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/9/b.png',
                            ],
                            (object) [
                                'id' => 'd564me5ms0t33pk8x9p6efbi',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/9/c.png',
                            ],
                            (object) [
                                'id' => 'tgqtmf7e1ut55g3vyqn8hl4t',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/9/d.png',
                            ],
                            (object) [
                                'id' => 'dk7gr3enkcc6qhp1m641ydxu',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/9/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 'cd5rtdaipnr9ic8oox9e4n92',
                        'order' => 10,
                        'description' => '/private/questions/inductions/10/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'aznu3qwm4lfnbkgk2nyzddcv',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/10/a.png',
                            ],
                            (object) [
                                'id' => 'ddgzrd70fsiu611795porysn',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/10/b.png',
                            ],
                            (object) [
                                'id' => 'gjyk9q4a8dhw6hh3z24tswo1',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/10/c.png',
                            ],
                            (object) [
                                'id' => 'kggn24wfceljdpiha3bpjnwr',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/10/d.png',
                            ],
                            (object) [
                                'id' => 'cq7uwc5gi3x30vgdoonflqp2',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/10/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'xjr6nrgitlq1mmxjt630al5i',
                        'order' => 11,
                        'description' => '/private/questions/inductions/11/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'aznu3qwm4lfnbkgk2nyzddcv',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/11/a.png',
                            ],
                            (object) [
                                'id' => 'ddgzrd70fsiu611795porysn',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/11/b.png',
                            ],
                            (object) [
                                'id' => 'gjyk9q4a8dhw6hh3z24tswo1',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/11/c.png',
                            ],
                            (object) [
                                'id' => 'kggn24wfceljdpiha3bpjnwr',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/11/d.png',
                            ],
                            (object) [
                                'id' => 'cq7uwc5gi3x30vgdoonflqp2',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/11/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'kpqrcqyb954cyunbtqvndu4c',
                        'order' => 12,
                        'description' => '/private/questions/inductions/12/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'x6unqop8wlwkjegrw3pb625j',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/12/a.png',
                            ],
                            (object) [
                                'id' => 'xdtfd6elmgizpucntx33jnt2',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/12/b.png',
                            ],
                            (object) [
                                'id' => 'b6ht98al67df23u54e22zdfp',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/12/c.png',
                            ],
                            (object) [
                                'id' => 'sw5iugfvd50fdaxafemjr98m',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/12/d.png',
                            ],
                            (object) [
                                'id' => 'gk8c15j202u7jo72b1dufs0k',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/12/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'sny0obtob8dzgiyx197jo3ef',
                        'order' => 13,
                        'description' => '/private/questions/inductions/13/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'jx1i7wo2a1vgya5g5nqcnitp',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/13/a.png',
                            ],
                            (object) [
                                'id' => 'aydyn6jvrw81jymltrwti1ji',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/13/b.png',
                            ],
                            (object) [
                                'id' => 'qdz70okvjyr115m5lu01bg9v',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/13/c.png',
                            ],
                            (object) [
                                'id' => 'hr52mg7q7p7c5pzmb5p32uqf',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/13/d.png',
                            ],
                            (object) [
                                'id' => 'omn9msmx268olej5pwbmuwl6',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/13/e.png',
                            ],
                        ],
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'jz4z3tywet59dazcn9923hvd',
                        'order' => 14,
                        'description' => '/private/questions/inductions/14/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'dg3r4dv1htrxgmqv8uzslffe',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/14/a.png',
                            ],
                            (object) [
                                'id' => 'woc4fzi51vkxs7fe5txcicki',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/14/b.png',
                            ],
                            (object) [
                                'id' => 'mhdr2t74p26wrg5ft934ne9m',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/14/c.png',
                            ],
                            (object) [
                                'id' => 'hnfjbxubrgvxe3b1i5yha63u',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/14/d.png',
                            ],
                            (object) [
                                'id' => 'i0088fv1nlnhg6jla9cfwu4u',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/14/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 3',
                'level' => 'hard',
                'instructions' =>
                    'Anda akan disajikan 20 soal berisi sederet gambar dengan suatu pola tertentu. Tugas Anda adalah menemukan pola tersebut sehingga dapat menentukan gambar yang berikutnya.',
                'detail' => [
                    (object) [
                        'id' => 'cy3qjaqzhd7le2vftjuen5oa',
                        'order' => 15,
                        'description' => '/private/questions/inductions/15/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'r8e428pri91xpqzivqp8yq00',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/15/a.png',
                            ],
                            (object) [
                                'id' => 'tn89kcqc428noxp108sdqtu9',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/15/b.png',
                            ],
                            (object) [
                                'id' => 'ug5uoe78n1b27bv4saeyhlnw',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/15/c.png',
                            ],
                            (object) [
                                'id' => 'i6g477ohy25lxb1wkvpnyxor',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/15/d.png',
                            ],
                            (object) [
                                'id' => 'pv3fvf1gz44cbbsy9o6kvmko',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/15/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'ou4nwtyjnoinqevbrevzmxuv',
                        'order' => 16,
                        'description' => '/private/questions/inductions/16/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'frtocr77l3tsnpzgz8ozn3r5',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/16/a.png',
                            ],
                            (object) [
                                'id' => 'qk9lv2n731ekoz7imxept1y9',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/16/b.png',
                            ],
                            (object) [
                                'id' => 'dhri9bwjh0jp8n7cy55jcu0k',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/16/c.png',
                            ],
                            (object) [
                                'id' => 'asvsf7x5hx316e9gm4bfone9',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/16/d.png',
                            ],
                            (object) [
                                'id' => 'sjm3r98wh3rfexpyx2q9ysml',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/16/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'gwynwvl7jo2cpjqjcmzqqnsu',
                        'order' => 17,
                        'description' => '/private/questions/inductions/17/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'n2lc6ufdbmquf0tawmemmqls',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/17/a.png',
                            ],
                            (object) [
                                'id' => 'b9rgey038kgrdv3lzzmg9eii',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/17/b.png',
                            ],
                            (object) [
                                'id' => 'ffohk7uxesuyzn70hsnwbmr0',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/17/c.png',
                            ],
                            (object) [
                                'id' => 'dl9q2xsdtbj11q1xetkox1nj',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/17/d.png',
                            ],
                            (object) [
                                'id' => 'hv4lki1s5tnwlxypl6asjkia',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/17/e.png',
                            ],
                        ],
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'okoanfdugiv43768pwh5d1yh',
                        'order' => 18,
                        'description' => '/private/questions/inductions/18/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'hrvz7ynfjskcpap7kt32tp7w',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/18/a.png',
                            ],
                            (object) [
                                'id' => 'q3p2opgbjqk31q91e0ay8y2v',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/18/b.png',
                            ],
                            (object) [
                                'id' => 'zdizvnhhjhm4dad75uleh9do',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/18/c.png',
                            ],
                            (object) [
                                'id' => 'xikz37b61fkc4m77amnjs6l1',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/18/d.png',
                            ],
                            (object) [
                                'id' => 'xpqoeps8d05ewe0w16pq3nnq',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/18/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 's7iigtz25ozmh713aoiqq7h6',
                        'order' => 19,
                        'description' => '/private/questions/inductions/19/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'fgjkj0mqw7c92ft9gf861voa',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/19/a.png',
                            ],
                            (object) [
                                'id' => 'n338kdhbycsfcyi3nog8phrt',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/19/b.png',
                            ],
                            (object) [
                                'id' => 'i97h1ouxbif3ykgswlwg9b4b',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/19/c.png',
                            ],
                            (object) [
                                'id' => 'qeuuzwzkr7fkrbqzg95ldsua',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/19/d.png',
                            ],
                            (object) [
                                'id' => 'vdb2xnys8vt2yflc0xai83zg',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/19/e.png',
                            ],
                        ],
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'zre7mj5thmn4949g9t8l8n8w',
                        'order' => 20,
                        'description' => '/private/questions/inductions/20/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'bn9spow2cjoralkrsmqnfbsv',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/20/a.png',
                            ],
                            (object) [
                                'id' => 'h07ipi2etunr8wmxyfn19zuh',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/20/b.png',
                            ],
                            (object) [
                                'id' => 's8jmj5rw1h238b1nibuze031',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/20/c.png',
                            ],
                            (object) [
                                'id' => 'nqykvv9761rfs57vuoad8id2',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/20/d.png',
                            ],
                            (object) [
                                'id' => 'y1p8dq8ho9o1d4zrfqeq9a1f',
                                'text' => null,
                                'image_url' => '/private/questions/inductions/20/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                ],
            ],
        ]);

        return $question->all();
    }

    public function getPerceptualSpeedQuestions(): array
    {
        $question = collect([
            (object) [
                'name' => 'Bagian A',
                'level' => 'easy',
                'instructions' =>
                    'Anda akan disajikan 6 set yang berisi beberapa pertanyaan di setiap setnya. Akan ada dua gambar bangun datar pada bagian atas layar. Tugas Anda adalah memilih salah satu bangun yang sama pada pilihan jawaban dengan mengklik nomor di bawah gambar.',
                'detail' => [
                    (object) [
                        'id' => 'br0dh3ahalnoi3zbxogwh6m7',
                        'order' => 1,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/1.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'ulkhyh8zi5gq2dxqv2g08s6b',
                        'order' => 2,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/2.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'p32hfo4q2h3wh6rrbe92z6dt',
                        'order' => 3,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/3.png',
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'ai758ifggd52qs66lfd3p1qn',
                        'order' => 4,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/4.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'iufw4x7177jj5b75vhr15u2n',
                        'order' => 5,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/5.png',
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'ydacfm97egqsyek5y3ramg48',
                        'order' => 6,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/6.png',
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'rwfsgwuzfhsk62mk3kv6dfqr',
                        'order' => 7,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/7.png',
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'if039qvnpiicqfmg04rsg48m',
                        'order' => 8,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/8.png',
                        'answer' => 'F',
                    ],
                    (object) [
                        'id' => 'v76ca9pismo2uj27hzp5qoxd',
                        'order' => 9,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/9.png',
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'bkkzl8t6feh0eqeynx42l3od',
                        'order' => 10,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/10.png',
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 'rndcfo1novgxke89jvq7fn4i',
                        'order' => 11,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/11.png',
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'npxk1aho085r95xygmoav55a',
                        'order' => 12,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/12.png',
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'oyhz5s7a7wjf1ln4mzzco88x',
                        'order' => 13,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/13.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'liw1l282j89m7lizzhsumjwk',
                        'order' => 14,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/14.png',
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'bfd0p1mbtfjj55tc66bk6vjp',
                        'order' => 15,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/15.png',
                        'answer' => 'F',
                    ],
                    (object) [
                        'id' => 'srtl0mghv5p6d4a2rey6x46t',
                        'order' => 16,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/16.png',
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'rn81ixzp4n4r5kvg9d4xgmna',
                        'order' => 17,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/17.png',
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 'eldb5ohggyeu1s8zgn011b6c',
                        'order' => 18,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/18.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'g1nlljdb5hc3oi0ldmxnyd3t',
                        'order' => 19,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/19.png',
                        'answer' => 'F',
                    ],
                    (object) [
                        'id' => 'lkfjecuf59c3vobz2ex1up4b',
                        'order' => 20,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/20.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'asd2ey71y7akua8xkj53vvwi',
                        'order' => 21,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/21.png',
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'hp712g2x8a63jactnjyfroft',
                        'order' => 22,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/22.png',
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'd3pkmkrrs4dl7qtgz2bk2pau',
                        'order' => 23,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/23.png',
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'ealf1tbddf0y8oh4hcw6l8g1',
                        'order' => 24,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/24.png',
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 's935kdpfwdmhd2ofye1dawe3',
                        'order' => 25,
                        'description' => '/private/perceptual-speed/A/soal.png',
                        'choices' => '/private/perceptual-speed/A/25.png',
                        'answer' => 'E',
                    ],
                ],
            ],
        ]);

        return $question->all();
    }

    public function getVisualizationQuestions(): array
    {
        $question = collect([
            (object) [
                'name' => 'Bagian 1',
                'level' => 'easy',
                'instructions' =>
                    'Anda akan disajikan 20 soal. Pada setiap soal, terdapat satu bangunan tiga dimensi (3D) yang dapat dirotasikan ke segala arah (sumbu X, Y, dan Z). Tugas Anda adalah menemukan bangunan yang sesuai apabila dilakukan rotasi terhadap sumbu X sesuai dengan petunjuk pada soal.',
                'detail' => [
                    (object) [
                        'id' => 'zfsdsqwqkjbvbodsps97p46r',
                        'order' => 1,
                        'description' => '/private/visualizations/1/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'b3h08n0duqpgx934ibcf6ec7',
                                'text' => null,
                                'image_url' => '/private/visualizations/1/a.png',
                            ],
                            (object) [
                                'id' => 'e4qlm5uulrdmvoycbbjxlnsc',
                                'text' => null,
                                'image_url' => '/private/visualizations/1/b.png',
                            ],
                            (object) [
                                'id' => 'h1a9wuqpeevgi1wi7sgnoxov',
                                'text' => null,
                                'image_url' => '/private/visualizations/1/c.png',
                            ],
                            (object) [
                                'id' => 'mj62khm8rqell4ozfw7ec9ch',
                                'text' => null,
                                'image_url' => '/private/visualizations/1/d.png',
                            ],
                            (object) [
                                'id' => 'b3hdlbjm6zh3eoi2tpefygbv',
                                'text' => null,
                                'image_url' => '/private/visualizations/1/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'turkli21qfc0g1lltmkzgrsg',
                        'order' => 2,
                        'description' => '/private/visualizations/2/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'vny1afkbbj3odmawpqym3wgo',
                                'text' => null,
                                'image_url' => '/private/visualizations/2/a.png',
                            ],
                            (object) [
                                'id' => 't4klg2wwusuwssvioxcsdsvl',
                                'text' => null,
                                'image_url' => '/private/visualizations/2/b.png',
                            ],
                            (object) [
                                'id' => 'qa8cp2evjo7afdmuxuorkdww',
                                'text' => null,
                                'image_url' => '/private/visualizations/2/c.png',
                            ],
                            (object) [
                                'id' => 'uo1m0t4x9pzz97st9hx3a333',
                                'text' => null,
                                'image_url' => '/private/visualizations/2/d.png',
                            ],
                            (object) [
                                'id' => 'bndk1dmept0qmsckfd3q7sw4',
                                'text' => null,
                                'image_url' => '/private/visualizations/2/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 'fl3sxw9r1hm3zpk75ho55ua5',
                        'order' => 3,
                        'description' => '/private/visualizations/3/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'u4myjnlgh7yums21ouv4nzh3',
                                'text' => null,
                                'image_url' => '/private/visualizations/3/a.png',
                            ],
                            (object) [
                                'id' => 'u6m8j4jgvrxohdttzjcu3of5',
                                'text' => null,
                                'image_url' => '/private/visualizations/3/b.png',
                            ],
                            (object) [
                                'id' => 'jywpg133d0jag0pwdx9gberj',
                                'text' => null,
                                'image_url' => '/private/visualizations/3/c.png',
                            ],
                            (object) [
                                'id' => 'nkp2gr9t1g1167wx49v16opv',
                                'text' => null,
                                'image_url' => '/private/visualizations/3/d.png',
                            ],
                            (object) [
                                'id' => 'rt4t43xww3eav3x2cc6jo8z9',
                                'text' => null,
                                'image_url' => '/private/visualizations/3/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'v77buritgjxmg9fhqhpnzhoi',
                        'order' => 4,
                        'description' => '/private/visualizations/4/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'mxwakdg3w0k5ja61p4zqwrsx',
                                'text' => null,
                                'image_url' => '/private/visualizations/4/a.png',
                            ],
                            (object) [
                                'id' => 'ihrpd9ol3fr3t9t3b28f2jts',
                                'text' => null,
                                'image_url' => '/private/visualizations/4/b.png',
                            ],
                            (object) [
                                'id' => 'ai46ahb1yf9k2o735bk1mp4m',
                                'text' => null,
                                'image_url' => '/private/visualizations/4/c.png',
                            ],
                            (object) [
                                'id' => 'i826oq4gl2fngttdlj8vuhpc',
                                'text' => null,
                                'image_url' => '/private/visualizations/4/d.png',
                            ],
                            (object) [
                                'id' => 'bj0tro5cdfc35b5pk36gpb94',
                                'text' => null,
                                'image_url' => '/private/visualizations/4/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 'bzq1l37d6iahxi7bxujw29v1',
                        'order' => 5,
                        'description' => '/private/visualizations/5/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'v4w2laadtnk1xn48t0tvlcer',
                                'text' => null,
                                'image_url' => '/private/visualizations/5/a.png',
                            ],
                            (object) [
                                'id' => 'opidx6rlyiphfn64ibl9ogsi',
                                'text' => null,
                                'image_url' => '/private/visualizations/5/b.png',
                            ],
                            (object) [
                                'id' => 'i4mxiginaq7y9o9c4xe59d92',
                                'text' => null,
                                'image_url' => '/private/visualizations/5/c.png',
                            ],
                            (object) [
                                'id' => 'ch7od42ctmjx6kzu76aqnhuc',
                                'text' => null,
                                'image_url' => '/private/visualizations/5/d.png',
                            ],
                            (object) [
                                'id' => 'yzxtpaex6g7zvqe2dzo408u7',
                                'text' => null,
                                'image_url' => '/private/visualizations/5/e.png',
                            ],
                        ],
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'me3wnbvzure482upplld6872',
                        'order' => 6,
                        'description' => '/private/visualizations/6/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'wp2wvk3p7ux1scik8q50yct8',
                                'text' => null,
                                'image_url' => '/private/visualizations/6/a.png',
                            ],
                            (object) [
                                'id' => 'ejhpufeqxielkt9eeeqqvbk9',
                                'text' => null,
                                'image_url' => '/private/visualizations/6/b.png',
                            ],
                            (object) [
                                'id' => 'x8bv7aaqkb0r6rmnrz47rxig',
                                'text' => null,
                                'image_url' => '/private/visualizations/6/c.png',
                            ],
                            (object) [
                                'id' => 't2kuadjpsyyodzixmwlrsrve',
                                'text' => null,
                                'image_url' => '/private/visualizations/6/d.png',
                            ],
                            (object) [
                                'id' => 'qmp68pmd1k6zqd5rlct0m7lv',
                                'text' => null,
                                'image_url' => '/private/visualizations/6/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'ytivxrau1yvhlblfsoaddvza',
                        'order' => 7,
                        'description' => '/private/visualizations/7/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'fi0sj6oskzsaccm7f41l5xux',
                                'text' => null,
                                'image_url' => '/private/visualizations/7/a.png',
                            ],
                            (object) [
                                'id' => 'm0qd449hfzunw21q0jnuqaq7',
                                'text' => null,
                                'image_url' => '/private/visualizations/7/b.png',
                            ],
                            (object) [
                                'id' => 'ke8blzty4lai78ue2x4ln6kw',
                                'text' => null,
                                'image_url' => '/private/visualizations/7/c.png',
                            ],
                            (object) [
                                'id' => 'kqysrkbdjj8y4lf089rzakke',
                                'text' => null,
                                'image_url' => '/private/visualizations/7/d.png',
                            ],
                            (object) [
                                'id' => 'hdxl6kgmjfp55g02au7ib5jn',
                                'text' => null,
                                'image_url' => '/private/visualizations/7/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 2',
                'level' => 'medium',
                'instructions' =>
                    'Anda akan disajikan 20 soal. Pada setiap soal, terdapat satu bangunan tiga dimensi (3D) yang dapat dirotasikan ke segala arah (sumbu X, Y, dan Z). Tugas Anda adalah menemukan bangunan yang sesuai apabila dilakukan rotasi terhadap sumbu X sesuai dengan petunjuk pada soal.',
                'detail' => [
                    (object) [
                        'id' => 'z2zbjj9qdc3928yw0w3sq7zr',
                        'order' => 8,
                        'description' => '/private/visualizations/8/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'uvhulfsf3oc0yttwiivmpw5r',
                                'text' => null,
                                'image_url' => '/private/visualizations/8/a.png',
                            ],
                            (object) [
                                'id' => 'ib1dvqglrfvz3yod2c4gu573',
                                'text' => null,
                                'image_url' => '/private/visualizations/8/b.png',
                            ],
                            (object) [
                                'id' => 'ue2emw0ohmq27qusr8chzh9g',
                                'text' => null,
                                'image_url' => '/private/visualizations/8/c.png',
                            ],
                            (object) [
                                'id' => 'x9lnkxuy1pymi5y77cb7j14a',
                                'text' => null,
                                'image_url' => '/private/visualizations/8/d.png',
                            ],
                            (object) [
                                'id' => 'mwvudp8i0k65fxkd55n25lu5',
                                'text' => null,
                                'image_url' => '/private/visualizations/8/e.png',
                            ],
                        ],
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'xeenpsnjr3p8aeoyt5us4i4j',
                        'order' => 9,
                        'description' => '/private/visualizations/9/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'mlqsplyvrdj3u5jcwvkrrer3',
                                'text' => null,
                                'image_url' => '/private/visualizations/9/a.png',
                            ],
                            (object) [
                                'id' => 'i630e23uusvf5hp7bdu0lt8t',
                                'text' => null,
                                'image_url' => '/private/visualizations/9/b.png',
                            ],
                            (object) [
                                'id' => 'lnhsbk0o6ogeitqq616jwy95',
                                'text' => null,
                                'image_url' => '/private/visualizations/9/c.png',
                            ],
                            (object) [
                                'id' => 'trh0l1ffzzi17qrna9p7n0a4',
                                'text' => null,
                                'image_url' => '/private/visualizations/9/d.png',
                            ],
                            (object) [
                                'id' => 'o8cyoau7qxrlqa4t7jqkpn5y',
                                'text' => null,
                                'image_url' => '/private/visualizations/9/e.png',
                            ],
                        ],
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'vbs18n0x4w41xb77azhkd5xx',
                        'order' => 10,
                        'description' => '/private/visualizations/10/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'j635v5jbb62shwjvbzrr7gat',
                                'text' => null,
                                'image_url' => '/private/visualizations/10/a.png',
                            ],
                            (object) [
                                'id' => 'sbdqkozj7vdz1i4u9373dvyn',
                                'text' => null,
                                'image_url' => '/private/visualizations/10/b.png',
                            ],
                            (object) [
                                'id' => 'g375yrrhugp1zcfiijvv2cb8',
                                'text' => null,
                                'image_url' => '/private/visualizations/10/c.png',
                            ],
                            (object) [
                                'id' => 'a9jvr3ivjozk5kr2j1h7t7qf',
                                'text' => null,
                                'image_url' => '/private/visualizations/10/d.png',
                            ],
                            (object) [
                                'id' => 'cpvplt4opsemihrd0q08rjg5',
                                'text' => null,
                                'image_url' => '/private/visualizations/10/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'di958gzu0hpqnnr791w9wks0',
                        'order' => 11,
                        'description' => '/private/visualizations/11/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'oecxippkc7omt2byiwxvttsp',
                                'text' => null,
                                'image_url' => '/private/visualizations/11/a.png',
                            ],
                            (object) [
                                'id' => 'jaqj4vnvtyeha23mn3brlui3',
                                'text' => null,
                                'image_url' => '/private/visualizations/11/b.png',
                            ],
                            (object) [
                                'id' => 'wrf0q238lms7hag76ndlktyl',
                                'text' => null,
                                'image_url' => '/private/visualizations/11/c.png',
                            ],
                            (object) [
                                'id' => 'yq0seqk6rlx8qwqiqsuzai19',
                                'text' => null,
                                'image_url' => '/private/visualizations/11/d.png',
                            ],
                            (object) [
                                'id' => 'ctc4l37iqqz57ruuw8fdwpso',
                                'text' => null,
                                'image_url' => '/private/visualizations/11/e.png',
                            ],
                        ],
                        'answer' => 'B',
                    ],
                    (object) [
                        'id' => 'r50tsjhidjc2a9q36rlx66o6',
                        'order' => 12,
                        'description' => '/private/visualizations/12/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 's1wss0f50erl7tvszhzkn5h9',
                                'text' => null,
                                'image_url' => '/private/visualizations/12/a.png',
                            ],
                            (object) [
                                'id' => 'bsgkfckg7u0knl5lbs8lfnmz',
                                'text' => null,
                                'image_url' => '/private/visualizations/12/b.png',
                            ],
                            (object) [
                                'id' => 'k5cag9060oeu5qfnm1pp6y2y',
                                'text' => null,
                                'image_url' => '/private/visualizations/12/c.png',
                            ],
                            (object) [
                                'id' => 'omsa4lx7psraz1zbewyi4uls',
                                'text' => null,
                                'image_url' => '/private/visualizations/12/d.png',
                            ],
                            (object) [
                                'id' => 'xsp0vs82vktggkrfk7inmxml',
                                'text' => null,
                                'image_url' => '/private/visualizations/12/e.png',
                            ],
                        ],
                        'answer' => 'D',
                    ],
                    (object) [
                        'id' => 'uddiy2oikog6awc3qyail3dn',
                        'order' => 13,
                        'description' => '/private/visualizations/13/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'ipep39g5kewbnhqlqdz3zof1',
                                'text' => null,
                                'image_url' => '/private/visualizations/13/a.png',
                            ],
                            (object) [
                                'id' => 'o1ryb5t60qt5a9x6bb4r7u92',
                                'text' => null,
                                'image_url' => '/private/visualizations/13/b.png',
                            ],
                            (object) [
                                'id' => 'szx96mclwc7z9dd2shzo4c2i',
                                'text' => null,
                                'image_url' => '/private/visualizations/13/c.png',
                            ],
                            (object) [
                                'id' => 'ehiv711qgwralrgfb0z5fiyl',
                                'text' => null,
                                'image_url' => '/private/visualizations/13/d.png',
                            ],
                            (object) [
                                'id' => 'rq3easprn9wdchewi3o68evs',
                                'text' => null,
                                'image_url' => '/private/visualizations/13/e.png',
                            ],
                        ],
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'wtmu4re916rst65ktehzi8hf',
                        'order' => 14,
                        'description' => '/private/visualizations/14/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'rt2kq8si7l0syaj98vnpvy24',
                                'text' => null,
                                'image_url' => '/private/visualizations/14/a.png',
                            ],
                            (object) [
                                'id' => 'e4n3cd579d7dj6swf94ja2i5',
                                'text' => null,
                                'image_url' => '/private/visualizations/14/b.png',
                            ],
                            (object) [
                                'id' => 'zamzueaec7twltdwyjnh3bpn',
                                'text' => null,
                                'image_url' => '/private/visualizations/14/c.png',
                            ],
                            (object) [
                                'id' => 'o7d61ja1bal0uwagdqk2v7po',
                                'text' => null,
                                'image_url' => '/private/visualizations/14/d.png',
                            ],
                            (object) [
                                'id' => 'ppea7k2p3taofp1i0cwxy88d',
                                'text' => null,
                                'image_url' => '/private/visualizations/14/e.png',
                            ],
                        ],
                        'answer' => 'E',
                    ],
                    (object) [
                        'id' => 'l5d9g55s6oxer03z4uz0ged4',
                        'order' => 15,
                        'description' => '/private/visualizations/15/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'maib71336p674f45o7e8y4q7',
                                'text' => null,
                                'image_url' => '/private/visualizations/15/a.png',
                            ],
                            (object) [
                                'id' => 'gc1wem0hv859s9mtqyjbqd2c',
                                'text' => null,
                                'image_url' => '/private/visualizations/15/b.png',
                            ],
                            (object) [
                                'id' => 'bft31e2j8ldf57qjlusj95l9',
                                'text' => null,
                                'image_url' => '/private/visualizations/15/c.png',
                            ],
                            (object) [
                                'id' => 'n8rvmin7mzmmsaa8uznidftc',
                                'text' => null,
                                'image_url' => '/private/visualizations/15/d.png',
                            ],
                            (object) [
                                'id' => 'sbc9hugg94qpflc5e0n5jaql',
                                'text' => null,
                                'image_url' => '/private/visualizations/15/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 3',
                'level' => 'hard',
                'instructions' =>
                    'Anda akan disajikan 20 soal. Pada setiap soal, terdapat satu bangunan tiga dimensi (3D) yang dapat dirotasikan ke segala arah (sumbu X, Y, dan Z). Tugas Anda adalah menemukan bangunan yang sesuai apabila dilakukan rotasi terhadap sumbu X sesuai dengan petunjuk pada soal.',
                'detail' => [
                    (object) [
                        'id' => 'y1q94e41vxym0ysvl45smy1y',
                        'order' => 16,
                        'description' => '/private/visualizations/16/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'jjvoo3u7acj4hxwb1t76zs64',
                                'text' => null,
                                'image_url' => '/private/visualizations/16/a.png',
                            ],
                            (object) [
                                'id' => 'rjyax1r3yx1pez8b2jt2ecew',
                                'text' => null,
                                'image_url' => '/private/visualizations/16/b.png',
                            ],
                            (object) [
                                'id' => 'xyyr1arflp8o8udxwzkxmoju',
                                'text' => null,
                                'image_url' => '/private/visualizations/16/c.png',
                            ],
                            (object) [
                                'id' => 'yv108er9cgcbco9thhzakipo',
                                'text' => null,
                                'image_url' => '/private/visualizations/16/d.png',
                            ],
                            (object) [
                                'id' => 'cc1phx9msc5551eqq2q07v8k',
                                'text' => null,
                                'image_url' => '/private/visualizations/16/e.png',
                            ],
                        ],
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'kl5vlxo9bph3nn4wsa40fjni',
                        'order' => 17,
                        'description' => '/private/visualizations/17/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'oa030eemrntcwze6cep10b60',
                                'text' => null,
                                'image_url' => '/private/visualizations/17/a.png',
                            ],
                            (object) [
                                'id' => 'hxn0fucxsmie08pg86h7pz5x',
                                'text' => null,
                                'image_url' => '/private/visualizations/17/b.png',
                            ],
                            (object) [
                                'id' => 'b7i5dldouvbz573f9xsbz5ca',
                                'text' => null,
                                'image_url' => '/private/visualizations/17/c.png',
                            ],
                            (object) [
                                'id' => 'w8i46cicaxfqpdkldi1s5ja8',
                                'text' => null,
                                'image_url' => '/private/visualizations/17/d.png',
                            ],
                            (object) [
                                'id' => 'eki01ilskxgvnfo7dlw2n3qu',
                                'text' => null,
                                'image_url' => '/private/visualizations/17/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                    (object) [
                        'id' => 'g5xgk6y0bp4gv2kpo8ic4w92',
                        'order' => 18,
                        'description' => '/private/visualizations/18/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'ypkz0kuzxn6qj8cdbi8xenz5',
                                'text' => null,
                                'image_url' => '/private/visualizations/18/a.png',
                            ],
                            (object) [
                                'id' => 'pse2fej3b1bynfp08ouixa6b',
                                'text' => null,
                                'image_url' => '/private/visualizations/18/b.png',
                            ],
                            (object) [
                                'id' => 'n6x2h13pwz40srjujvpicd8y',
                                'text' => null,
                                'image_url' => '/private/visualizations/18/c.png',
                            ],
                            (object) [
                                'id' => 'k44vqtiz8k9jk14ywp65gvyd',
                                'text' => null,
                                'image_url' => '/private/visualizations/18/d.png',
                            ],
                            (object) [
                                'id' => 'sib7064rqz0355hdrqeob4z6',
                                'text' => null,
                                'image_url' => '/private/visualizations/18/e.png',
                            ],
                        ],
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'ay8kpwhb59a3kyosq7x66he7',
                        'order' => 19,
                        'description' => '/private/visualizations/19/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'rxv5oj8p1t112hz17sj6vgbx',
                                'text' => null,
                                'image_url' => '/private/visualizations/19/a.png',
                            ],
                            (object) [
                                'id' => 'r04x1df8vipc9eeaf46idmn1',
                                'text' => null,
                                'image_url' => '/private/visualizations/19/b.png',
                            ],
                            (object) [
                                'id' => 'zq68qeg8d8mouhw4zet6jkt2',
                                'text' => null,
                                'image_url' => '/private/visualizations/19/c.png',
                            ],
                            (object) [
                                'id' => 'knrx15mv9pt1sxs1p1bfdjjk',
                                'text' => null,
                                'image_url' => '/private/visualizations/19/d.png',
                            ],
                            (object) [
                                'id' => 'kuqk1xmrrx0qv395ds0irv7f',
                                'text' => null,
                                'image_url' => '/private/visualizations/19/e.png',
                            ],
                        ],
                        'answer' => 'C',
                    ],
                    (object) [
                        'id' => 'mn9djz7a1qmjr3008vc4rzjw',
                        'order' => 20,
                        'description' => '/private/visualizations/20/soal.png',
                        'choices' => [
                            (object) [
                                'id' => 'echi7e5r4gk0rqc1fbnbqxt8',
                                'text' => null,
                                'image_url' => '/private/visualizations/20/a.png',
                            ],
                            (object) [
                                'id' => 'vvmld239ndc8fsiean77z6o3',
                                'text' => null,
                                'image_url' => '/private/visualizations/20/b.png',
                            ],
                            (object) [
                                'id' => 'qruh8dnypmy948x0gzvllweg',
                                'text' => null,
                                'image_url' => '/private/visualizations/20/c.png',
                            ],
                            (object) [
                                'id' => 'lrhn7ag6hf1drz5ft9wm0yr6',
                                'text' => null,
                                'image_url' => '/private/visualizations/20/d.png',
                            ],
                            (object) [
                                'id' => 'tgm571z50tcd0nrhlmuv8x8n',
                                'text' => null,
                                'image_url' => '/private/visualizations/20/e.png',
                            ],
                        ],
                        'answer' => 'A',
                    ],
                ],
            ],
        ]);

        return $question->all();
    }

    public function getInterestAndCarrersQuestions(): array
    {
        $questions = collect([
            (object) [
                'name' => 'Bagian 1',
                'level' => null,
                'instructions' => 'Berikut ini Anda diberikan 10 blok pernyataan. Tiap blok terdiri dari lima pernyataan yang menggambarkan aktivitas tertentu. Dari keempat aktivitas, Anda diminta untuk memilih dua aktivitas dengan ketentuan:
-	Satu aktivitas yang paling Anda sukai dengan mengklik pilihan di kolom “Paling disukai”
-	Satu aktivitas yang paling Anda tidak sukai dengan mengklik pilihan di kolom “Paling tidak disukai”
',
                'detail' => [
                    (object) [
                        'id' => 'da1ipps4sfyhom77cvlocy7p',
                        'order' => 1,
                        'choices' => [
                            (object) [
                                'id' => 'jxyjgs7w43nidqplc4ozp7px',
                                'item_code' => 'AM01_BV1',
                                'description' => 'Melayani dan menyajikan pesanan untuk tamu',
                            ],
                            (object) [
                                'id' => 'muefgnk8lslfow6ccork5xi2',
                                'item_code' => 'AM01_SS1',
                                'description' => 'Meracik obat sesuai resep medis dari dokter',
                            ],
                            (object) [
                                'id' => 'avm071axempkj8magubb73ih',
                                'item_code' => 'AM01_BD1',
                                'description' => 'Membuat akta hukum untuk proses jual beli',
                            ],
                            (object) [
                                'id' => 'xvbukx91fpbln9nd83ftp4go',
                                'item_code' => 'AM01_NO1',
                                'description' => 'Mengoperasikan dan menavigasikan kapal laut',
                            ],
                            (object) [
                                'id' => 'zzc37ajpgljo24in19fonz64',
                                'item_code' => 'AM01_MW1',
                                'description' => 'Mengelola dan menanam tanaman di lahan pertanian',
                            ],
                        ],
                    ],
                    (object) [
                        'id' => 'amtro0fhwrzshsmf9720us6m',
                        'order' => 2,
                        'choices' => [
                            (object) [
                                'id' => 'pzx15pyu2qp8t459zjmt8tgo',
                                'item_code' => 'AM02_SF1',
                                'description' => 'Menerjemahkan informasi dari satu bahasa ke bahasa lain',
                            ],
                            (object) [
                                'id' => 'qdgbqqkl49zludmkm16omn1f',
                                'item_code' => 'AM02_HL1',
                                'description' => 'Melakukan terapi fisik dan rehabilitasi untuk pasien',
                            ],
                            (object) [
                                'id' => 'cvhjuvhsnpw3g8rpbcz6z7mz',
                                'item_code' => 'AM02_DP1',
                                'description' => 'Menganalisis data keuangan untuk meminimalkan risiko',
                            ],
                            (object) [
                                'id' => 'idh758kjgd18036samx5zhuz',
                                'item_code' => 'AM02_CR1',
                                'description' => 'Merakit dan memperbaiki kendaraan yang rusak',
                            ],
                            (object) [
                                'id' => 'tbak3ghy0sncxvc735dwc371',
                                'item_code' => 'AM02_IF1',
                                'description' => 'Mengambil keputusan atas kasus hukum di persidangan',
                            ],
                        ],
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 2',
                'level' => null,
                'instructions' => 'Berikut ini Anda diberikan 10 blok pernyataan. Tiap blok terdiri dari lima pernyataan yang menggambarkan pekerjaan tertentu. Dari keempat pekerjaan, Anda diminta untuk memilih dua pekerjaan dengan ketentuan:
-	Satu pekerjaan yang paling Anda sukai dengan mengklik pilihan di kolom “Paling disukai”
-	Satu pekerjaan yang paling Anda tidak sukai dengan mengklik pilihan di kolom “Paling tidak disukai”
”
',
                'detail' => [
                    (object) [
                        'id' => 'f57ft7yqeakcyxfwqgjoa1l1',
                        'order' => 3,
                        'choices' => [
                            (object) [
                                'id' => 'gm9pq4zjsb7w6z1fu6d9l6vc',
                                'item_code' => 'PM01_BV1',
                                'description' => 'Pramusaji',
                            ],
                            (object) [
                                'id' => 's7prylfwrve5fvxhb64zx4ov',
                                'item_code' => 'PM01_SS1',
                                'description' => 'Apoteker',
                            ],
                            (object) [
                                'id' => 'bghxd2fw0hsm1uufqgar4p4k',
                                'item_code' => 'PM01_BD1',
                                'description' => 'Notaris',
                            ],
                            (object) [
                                'id' => 'wgxlhxw476mpdv5s6aw3oisy',
                                'item_code' => 'PM01_NO1',
                                'description' => 'Nakhoda',
                            ],
                            (object) [
                                'id' => 'k07sjlubdk4msdhj4dzff44q',
                                'item_code' => 'PM01_MW1',
                                'description' => 'Petani',
                            ],
                        ],
                    ],
                    (object) [
                        'id' => 's1odyrccuvnbur9adn4au1ib',
                        'order' => 4,
                        'choices' => [
                            (object) [
                                'id' => 'vq2tqgq370dufhahow0e3l6x',
                                'item_code' => 'PM02_SF1',
                                'description' => 'Penerjemah',
                            ],
                            (object) [
                                'id' => 'x3c3sv2rrl8rxpk2jt93lckn',
                                'item_code' => 'PM02_HL1',
                                'description' => 'Fisioterapis',
                            ],
                            (object) [
                                'id' => 'xntob2breyzicnc00uk3j9pd',
                                'item_code' => 'PM02_DP1',
                                'description' => 'Aktuaris',
                            ],
                            (object) [
                                'id' => 'pv8vky15vbrtodugsb7ocg3m',
                                'item_code' => 'PM02_CR1',
                                'description' => 'Montir',
                            ],
                            (object) [
                                'id' => 'c04he0vot2ukmzidvdbis3c7',
                                'item_code' => 'PM02_IF1',
                                'description' => 'Hakim',
                            ],
                        ],
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 3',
                'level' => null,
                'instructions' => 'Berikut ini terdapat 90 pernyataan mengenai berbagai jenis aktivitas. Pada setiap pernyataan, berikan penilaian 1-6 untuk menunjukkan:
-	Sejauh mana Anda menyukai aktivitas tersebut
1 = Sangat Tidak Suka
2 = Tidak Suka
3 = Agak Tidak Suka
4 = Agak Suka
5 = Suka
6 = Sangat Suka
Semakin tinggi angka yang Anda berikan, artinya semakin suka Anda dengan aktivitas tersebut.

-	Sejauh mana Anda meyakini bahwa Anda memiliki kemampuan atau bisa melaksanakan aktivitas tersebut.
1 = Sangat Tidak Yakin
2 = Tidak Yakin
3 = Agak Tidak Yakin
4 = Agak Yakin
5 = Yakin
6 = Sangat Yakin
Semakin tinggi angka yang Anda berikan, artinya semakin Anda mampu melaksanakan aktivitas tersebut.
”
”
',
                'detail' => [
                    (object) [
                        'id' => 'nvvk9k4llo96xrmvvsdlqt5j',
                        'order' => 5,
                        'choices' => [
                            (object) [
                                'id' => 'd7goad4bjb9bbnvb2r11u5ln',
                                'item_code' => 'A01_BV1_L',
                                'description' => 'Melayani dan menyajikan pesanan untuk tamu',
                            ],
                            (object) [
                                'id' => 'j5sm97hc7f9t7d3fjqzmifj4',
                                'item_code' => 'A01_SS1_L',
                                'description' => 'Meracik obat sesuai resep medis dari dokter',
                            ],
                            (object) [
                                'id' => 'k7225s8e8r2tuak554603x5l',
                                'item_code' => 'A01_BD1_L',
                                'description' => 'Membuat akta hukum untuk proses jual beli',
                            ],
                            (object) [
                                'id' => 'kv6f2ovhknoqz5dg5q9q2xer',
                                'item_code' => 'A01_NO1_L',
                                'description' => 'Mengoperasikan dan menavigasikan kapal laut',
                            ],
                            (object) [
                                'id' => 'h8a19kyd4ug37ajovon70ijv',
                                'item_code' => 'A01_MW1_L',
                                'description' => 'Mengelola dan menanam tanaman di lahan pertanian',
                            ],
                            (object) [
                                'id' => 'ulvei05rkuv90drhfwo59qsm',
                                'item_code' => 'A01_SF1_L',
                                'description' => 'Menerjemahkan informasi dari satu bahasa ke bahasa lain',
                            ],
                        ],
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 4',
                'level' => null,
                'instructions' => 'Berikut ini terdapat 90 pernyataan mengenai berbagai macam jenis pekerjaan. Pada setiap pernyataan, berikan penilaian 1-6 untuk menunjukkan sejauh mana Anda menyukai pekerjaan tersebut.
1 = Sangat Tidak Suka
2 = Tidak Suka
3 = Agak Tidak Suka
4 = Agak Suka
5 = Suka
6 = Sangat Suka
Semakin tinggi angka yang Anda berikan, semakin Anda menyukai pekerjaan tersebut.
',
                'detail' => [
                    (object) [
                        'id' => 'd3huna91k1om93e5dx8sy1os',
                        'order' => 6,
                        'choices' => [
                            (object) [
                                'id' => 'n5yxxilnvnk5409igf8ass69',
                                'item_code' => 'PL01_BV1',
                                'description' => 'Pramusaji',
                            ],
                            (object) [
                                'id' => 'z7uciefkq2var8523re93m4t',
                                'item_code' => 'PL01_SS1',
                                'description' => 'Apoteker',
                            ],
                            (object) [
                                'id' => 'jprif45jxkfst0nvkvf07n0h',
                                'item_code' => 'PL01_BD1',
                                'description' => 'Notaris',
                            ],
                            (object) [
                                'id' => 'yr7a4kj4yw47c4um8a5uq82u',
                                'item_code' => 'PL01_NO1',
                                'description' => 'Nakhoda',
                            ],
                            (object) [
                                'id' => 'f4z07shlygwl91ma4p7zfypv',
                                'item_code' => 'PL01_MW1',
                                'description' => 'Petani',
                            ],
                            (object) [
                                'id' => 'my4yihlnxvys5cpua5j3n97n',
                                'item_code' => 'PL01_SF1',
                                'description' => 'Penerjemah',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        return $questions->all();
    }
}
