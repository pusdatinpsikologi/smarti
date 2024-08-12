<?php

namespace App\Services\Questions;

class QuestionServices
{
    private array $questions;

    public function __construct()
    {
    }

    public function createQuestions(
        QuestionRequest $questionRequest
    ): QuestionResponse {
        $item = new QuestionResponse();
        $item->id = '1';
        $item->question = $questionRequest->question;
        $item->answer = $questionRequest->answer;
        $item->options = $questionRequest->options;
        $item->type = $questionRequest->type;

        $this->questions[] = $item;

        return $item;
    }

    public function getQuestions(string $id): QuestionResponse
    {
        $question = collect($this->questions)->first(function ($item) use (
            $id
        ) {
            return $item->id == $id;
        });

        return $question;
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
                        'description' =>
                            '1. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'x0nns3vutzznqtt156azusqy',
                                'text' =>
                                    'a. Teknologi haris diiringi dengan pemahaman moral untuk dapat menunjang pendidikan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'cyz8vigt0fuiwnuhxhtyg6no',
                                'text' =>
                                    'b.	Peran penting teknologi dalam menunjang proses pendidikan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'iom42wj23tx4gt9b8djpdmz8',
                                'text' =>
                                    'c.	Perkembangan teknologi menjadikan metode pembelajaran menjadi bervariatif.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'iom42wj23tx4gt9b8djpdmz8',
                                'text' =>
                                    'd.	Peran teknologi saat ini paling penting dibandingkan kualitas pengajar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'd1ysgafka36bi627vzee4x1o',
                                'text' =>
                                    'e.	Kemajuan teknologi meningkatkan kemampuan berpikir kritis pada siswa.',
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
                                'text' =>
                                    'c.	Pekermbangan teknologi dan informasi meningkatkan minat belajar siswa.',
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
                                'text' =>
                                    'e.	Perkembangan teknologi dapat meningkatkan pembelajaran siswa aktif.',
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
                        'description' =>
                            '4. Berdasarkan bacaan di atas, manakah pernyataan berikut yang PASTI SALAH?',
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
                                'text' =>
                                    'd.	Ada dampak negatif dari kemajuan teknologi dalam proses pembelajaran.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'ijaaxvkm8egc9ixzezeo842n',
                                'text' =>
                                    'e.	Kemaujuan teknologi menguntungkan baik bagi para pengajar maupun pelajar.',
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
                        'description' =>
                            '5. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'g5c2ojahu86x74y1er14smvb',
                                'text' =>
                                    'a.	Air laut di pesisir yang sudah tercemar polusi limbah dapat membahayakan masyarakat yang berenang ataupun berselancar.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'sce40o5ocsnkpk4xpagfv4jz',
                                'text' =>
                                    'b.	Polusi pada air laut di pesisir tidak boleh diremehkan.',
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
                                'text' =>
                                    'b.	Sudah dilakukan penelitian mengenai pencemaran air laut di pesisir.',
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
                        'description' =>
                            '9. Manakah pernyataan berikut yang merupakan ide pokok dari bacaan di atas?',
                        'choices' => [
                            (object) [
                                'id' => 'xnirsmn156o1w130ok3zwb7n',
                                'text' =>
                                    'a.	Kualitas udara yang buruk memberika dampak kesehatan yang serius.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'zvw03qyl22hgvedcqqzpz3l6',
                                'text' =>
                                    'b.	Polusi udara berhubungan dengan berbagai permasalahan kesehatan.',
                                'image_url' => null,
                            ],
                            (object) [
                                'id' => 'y82fojry6lpr5orcj3lj6fuy',
                                'text' =>
                                    'c.	Polusi udara di Indonesia sudah berada di tahap yang memprihatinkan.',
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
                                'text' =>
                                    'c.	Polusi udara dapat menyebabkan munculnya berbagai masalah pencernaan. ',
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
                    'Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti dengan angka. Urutan tersebut mengikuti urutan kemunculan angka dan huruf pada layar. ',
                'detail' => [
                    (object) [
                        'id' => 'rgzmhbzmvtgrs4k97p3k3afg',
                        'order' => 1,
                        'description' => 'C - 8- L - 3',
                        'answer' => 'C - L - 8 - 3',
                    ],
                    (object) [
                        'id' => 'g9l8txwshgwvh035ic00y902',
                        'order' => 2,
                        'description' => 'G - 6 - S - 1',
                        'answer' => 'G - S - 6 - 1',
                    ],
                    (object) [
                        'id' => 'vr7lj3f2achuyl141inxc4cf',
                        'order' => 3,
                        'description' => 'F - 9 - W - 7',
                        'answer' => 'F - W - 9 - 7',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 2',
                'level' => 'medium',
                'instructions' =>
                    'Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti dengan angka. Urutan tersebut mengikuti urutan kemunculan angka dan huruf pada layar.',
                'detail' => [
                    (object) [
                        'id' => 'rbshg5ic4m51179r75ief5bb',
                        'order' => 4,
                        'description' => '2 - R - 1 - T - 6 - K',
                        'answer' => ' R - T - K - 2 - 1 - 6',
                    ],
                    (object) [
                        'id' => 'htc77fcjn27ht20y9hrtrv92',
                        'order' => 5,
                        'description' => '5 - L - 2 - S - 7 - K',
                        'answer' => 'L - S - K - 5 - 2 - 7',
                    ],
                    (object) [
                        'id' => 'eoqcrpe2vb2nu3meuuks7d1a',
                        'order' => 6,
                        'description' => 'N - 1 - Q - 5 - W - 7',
                        'answer' => 'N - Q - W - 1 - 5 - 7 ',
                    ],
                    (object) [
                        'id' => 'qqtgapk1nk69i777tapq11ks',
                        'order' => 7,
                        'description' => 'K - 3 - M - 7 - P - 2',
                        'answer' => 'K - M - P - 3 - 7 - 2',
                    ],
                    (object) [
                        'id' => 'kcwb7zfs0adp15j87lpfmfic',
                        'order' => 8,
                        'description' => '8 - N - 5 - K - 4 - S',
                        'answer' => 'N - K - S - 8 - 5 - 4',
                    ],
                    (object) [
                        'id' => 'sfwhsbjpa4tw47y44uid8fqs',
                        'order' => 9,
                        'description' => '9 - R - 5 - M - 1 - K',
                        'answer' => 'R - M - K - 9 - 5 - 1',
                    ],
                    (object) [
                        'id' => 'klbbhkd97m1aee5ola2ciwhy',
                        'order' => 10,
                        'description' => 'P - 7 - S - 2 - K - 4 - R',
                        'answer' => 'P - S - K - R - 7 - 2 - 4',
                    ],
                    (object) [
                        'id' => 'veprkaptampkj4s4vo29fr6w',
                        'order' => 11,
                        'description' => '8 - K - 0 - J - 2 -  S - 5',
                        'answer' => 'K - J - S - 8 - 0 - 2 - 5',
                    ],
                    (object) [
                        'id' => 'csf6xd1jngmdplylxio3wx7h',
                        'order' => 12,
                        'description' => '7 - S - 2 - L - 5 - P - 35',
                        'answer' => 'S - L - P - 7 - 2 - 5 - 3',
                    ],
                ],
            ],
            (object) [
                'name' => 'Bagian 3',
                'level' => 'hard',
                'instructions' =>
                    'Anda akan disajikan sederet angka dan huruf secara bergiliran. Tugas Anda adalah mengingat dan menuliskan kembali urutan angka dan huruf tersebut dengan menuliskan huruf terlebih dahulu kemudian diikuti dengan angka. Urutan tersebut berkebalikan dari urutan munculnya angka dan huruf pada layar.',
                'detail' => [
                    (object) [
                        'id' => 's5jc6gm8e26xs7g742ek5spt',
                        'order' => 13,
                        'description' => 'D - 6 - L - 1 - E - 7 - R - 3 - B',
                        'answer' => 'B - R - E - L - D - 3 - 7 - 1 - 6',
                    ],
                    (object) [
                        'id' => 'cbsmmiqx3k50xjrm4dcveq2x',
                        'order' => 14,
                        'description' => 'F - 8 - U - 3 - J - 2 - T - 5 - D',
                        'answer' => 'D - T - J - F - 5 - 2 - 3 - 8',
                    ],
                    (object) [
                        'id' => 'thz0hjkhexbf37hd8m48ixbw',
                        'order' => 15,
                        'description' => '1 - J - 0 - X - 4 - A - 6 - S - 9',
                        'answer' => 'S - A - X - J - 9 - 6 - 4 - 0 - 1 ',
                    ],
                ],
            ],
        ]);

        return $questions->all();
    }
}
