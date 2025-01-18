<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>IQ Reports</title>

        <style>
            @page {
                size: A4;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 12pt;
                line-height: 1.6;
                box-sizing: border-box;
            }

            .margin-custom {
                padding-left: 2cm;
                padding-right: 2cm;
            }

            .content {
                margin: 0 auto;
                padding: 0 20mm;
            }

            #first-container {
                font-size: 14px;
            }

            #page-two {
                page-break-after: always;
            }
        </style>
    </head>
    <body>
        <div id="page-one">
            <h3 style="text-align: center">Laporan Intelegensi</h3>

            <div class="flex flex-col gap-4" id="first-container">
                <div class="margin-custom">
                    <h3>Identitas</h3>
                    <table>
                        <tr>
                            <td>Nama</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Tanggal Lahir</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Tanggal Tes</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Usia</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Pendidikan</td>
                            <td>:</td>
                        </tr>
                    </table>
                </div>

                <div id="test-result-container" class="margin-custom">
                    <h3>Hasil Tes Intelegensi</h3>
                    <p>
                        Individu memiliki skor IQ ...... yang termasuk dalam klasifikasi ..... Adapun perolehan hasil
                        tes intelegensi individu, apabila dituangkan dalam sebuah bagan sebagai berikut :
                    </p>
                </div>

                <div id="test-result-in-number-container">
                    <table style="border: 1px solid black; width: 100%; border-collapse: collapse">
                        <tr>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #d9d9d9;
                                    font-size: 13px;
                                "
                            >
                                Subtes
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #d9d9d9;
                                    font-size: 13px;
                                "
                            >
                                Scales Score
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #d9d9d9;
                                    font-size: 13px;
                                "
                            >
                                Standard Error
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #f4cccb;
                                    font-size: 13px;
                                "
                            >
                                Very Low
                                <p style="font-family: 'DejaVu Sans', sans-serif">(&le; 69)</p>
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #fce5cc;
                                    font-size: 13px;
                                "
                            >
                                Border Line
                                <p>(70-79)</p>
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #fff2cc;
                                    font-size: 13px;
                                "
                            >
                                Low Average
                                <p>(80-89)</p>
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #d9ead3;
                                    font-size: 13px;
                                "
                            >
                                Average
                                <p>(90-110)</p>
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #c9daf8;
                                    font-size: 13px;
                                "
                            >
                                High Average
                                <p>(111-120)</p>
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #d8d2e7;
                                    font-size: 13px;
                                "
                            >
                                Superior
                                <p>(121-130)</p>
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: normal;
                                    background-color: #ead1dd;
                                    font-size: 13px;
                                "
                            >
                                Very Superior
                                <p style="font-family: 'DejaVu Sans', sans-serif">(&ge;131)</p>
                            </th>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">RC</td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">IC</td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                        </tr>

                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">WM</td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                        </tr>

                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">QT</td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                        </tr>

                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">VZ</td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                        </tr>

                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">PS</td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                            <td style="border: 1px solid black"></td>
                        </tr>
                    </table>
                </div>

                <div id="subtest-legend" style="margin-top: 20px">
                    <table style="border: 1px solid black; width: 100%; border-collapse: collapse">
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">RC</td>
                            <td style="border: 1px solid black; padding-left: 5px">Reading Comprehension</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">IC</td>
                            <td style="border: 1px solid black; padding-left: 5px">Induction</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">WM</td>
                            <td style="border: 1px solid black; padding-left: 5px">Working Memory</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">QT</td>
                            <td style="border: 1px solid black; padding-left: 5px">Quantitative</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">VZ</td>
                            <td style="border: 1px solid black; padding-left: 5px">Visualization</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black; padding-left: 5px">PS</td>
                            <td style="border: 1px solid black; padding-left: 5px">Perceptual Speed</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div id="page-two"></div>

        <p style="text-align: justify; font-size: 14px" class="margin-custom">
            Berdasarkan bagan tersebut, maka dapat diketahui bahwa subjek memiliki skor tertinggi pada subtes ... dan
            memiliki skor terendah pada subtes ... Interpretasi Berdasarkan hasil tes intelegensi, individu memperoleh
            skor IQ sebesar ....... Berdasarkan klasifikasi umum, skor ini menempatkan individu dalam kategori
            kecerdasan .......... Kategori ini menunjukkan bahwa individu memiliki kemampuan ............ Analisis lebih
            lanjut dari hasil subtes menunjukkan variasi dalam performa individu. Skor tertinggi diperoleh pada subtes
            .........., sedangkan skor terendah dicapai pada subtes .......... Penilaian ini dibandingkan dengan
            rata-rata anak seusia individu, memberikan gambaran yang lebih jelas mengenai kekuatan dan kelemahan
            individu. Pada subtes .........., di mana individu meraih skor tertinggi, hasil ini mengindikasikan bahwa
            individu memiliki kemampuan yang sangat baik dalam .......... Kemampuan ini penting karena ...........
            Sebaliknya, pada subtes .........., di mana individu memperoleh skor terendah, hasil ini menunjukkan bahwa
            individu mungkin menghadapi tantangan dalam .......... Hal ini penting untuk diperhatikan karena ..........
            Secara keseluruhan, hasil tes ini memberikan wawasan yang mendalam tentang profil intelegensi individu, yang
            dapat digunakan untuk pengembangan strategi pendidikan dan intervensi yang sesuai guna memaksimalkan potensi
            individu.
        </p>
    </body>
</html>
