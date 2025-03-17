<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Career and Interest Reports</title>

        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 12pt;
                line-height: 1.6;
                box-sizing: border-box;
                padding-left: 4cm;
                padding-right: 4cm;
            }

            p {
                margin: 0px;
            }

            h3 {
                margin-bottom: 0px;
            }

            h4 {
                margin-bottom: 0px;
            }

            .border-double-line {
                border-top: 2px solid black;
                border-bottom: 2px solid black;
                height: 1px;
            }

            .normative-table {
                width: 100%;
                margin-top: 5px;
                border-collapse: collapse;
            }

            .normative-table,
            th,
            td {
                font-weight: normal;
                border-collapse: collapse;
                position: relative;
            }

            .simple-bar {
                height: 5px;
                background-color: #497ecf;
            }

            #page-two {
                page-break-after: always;
            }

            .container {
                width: 100px;
                height: 20px;
                padding: 2px;
                background-color: #ccc;
                overflow: hidden;
            }

            .bar {
                width: 32%;
                height: 100%;
                float: left;
                margin-right: 2%;
            }

            .bar:last-child {
                margin-right: 0;
            }

            .red {
                background-color: #bf0000;
            }

            .yellow {
                background-color: #e1dc00;
            }

            .green {
                background-color: #009a1b;
            }

            .orange {
                background-color: #f79745;
            }

            .white {
                background-color: #fff;
            }

            .bright-yellow {
                background-color: #ffeb00;
            }

            .answer-consistency-container {
                width: 140px;
                height: 20px;
                background-color: #fff;
                border: 1px solid #999;
                overflow: hidden;
            }

            .segment {
                width: 20px;
                height: 100%;
                float: left;
                border-right: 1px solid #999;
                box-sizing: border-box;
            }

            .segment:last-child {
                border-right: none;
            }
        </style>
    </head>

    <body>
        <div>
            <h3 style="background-color: #06aff1; text-align: center">LAPORAN TES MINAT</h3>
            <div>
                <p style="font-size: 14px; font-weight: bold">Identitas Peserta:</p>
                <table style="width: 100%">
                    <tr>
                        <td style="width: 5%; font-size: 14px; font-weight: bold">Nama</td>
                        <td style="width: 10%; font-size: 14px; font-weight: bold">
                            : {{ $career_interest_reports_data[0]->participant_name }}
                        </td>
                        <td style="width: 5%; font-size: 14px; font-weight: bold">Jenis Kelamin</td>
                        <td style="width: 10%; font-size: 14px; font-weight: bold">
                            : {{ $career_interest_reports_data[0]->participant_gender }}
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px; font-weight: bold">Usia</td>
                        <td style="font-size: 14px; font-weight: bold">
                            : {{ $career_interest_reports_data[0]->participant_age }}
                        </td>
                        <td style="font-size: 14px; font-weight: bold">Pendidikan</td>
                        <td style="font-size: 14px; font-weight: bold">
                            : {{ $career_interest_reports_data[0]->participant_education }}
                        </td>
                    </tr>
                </table>
            </div>
            <h4 style="margin-top: 10px">Ringkasan Profil Minat</h4>
            <div class="border-double-line"></div>

            <div id="normative-section">
                <table class="normative-table" style="position: relative">
                    <thead>
                        <tr>
                            <th style="width: 30%">
                                <h4 style="margin-top: 5px; background: #baedff; width: 95%; text-align: left">
                                    A. Profil Normatif
                                </h4>
                            </th>
                            <th></th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%">
                                <div style="position: absolute; top: -8px; right: -6px; font-size: 10px">35</div>
                                Rendah
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%">
                                <div style="position: absolute; top: -8px; right: -6px; font-size: 10px">68</div>
                                Sedang
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%">Tinggi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px; padding-top: 10px">
                                <p style="font-weight: bold; font-family: Arial, Helvetica, sans-serif">
                                    1. Social Facilitating
                                </p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    menyediakan, mengakomodasi, dan menjual informasi/produk/jasa pada orang yang
                                    memerlukannya. Pekerjaan terkait minat ini beberapa di antaranya adalah pramugari,
                                    marketing, penyiar radio, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%; padding-top: 10px">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>

                                @if ($career_interest_reports_data[0]->normative_profile['SF']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>

                                @if ($career_interest_reports_data[0]->normative_profile['SF']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>

                            <td style="font-size: 12px; width: 100%; padding: 0; padding-top: 10px" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SF']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SF']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SF']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SF']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SF']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SF']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SF']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SF']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SF']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SF']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['SF']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">2. Managing</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    perencanaan, pengelolaan bisnis/organisasi serta mengoordinasikan, dan mengawasi
                                    orang lain. Pekerjaan terkait minat ini beberapa di antaranya adalah wirausaha,
                                    project manager, personalia (HRD), dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>

                                @if ($career_interest_reports_data[0]->normative_profile['MN']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>

                                @if ($career_interest_reports_data[0]->normative_profile['MN']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>

                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MN']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MN']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MN']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MN']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MN']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MN']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MN']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MN']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MN']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MN']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['MN']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">3. Business Detail</p>
                                <p style="padding-left: 12px">
                                    Individu memiliki minat yang rendah pada pekerjaan yang melibatkan
                                    kegiatan/aktivitas terkait tugas klerikal rutin yang meliputi pengelolaan,
                                    perhitungan, dan pengestimasian data finansial secara mendetail dalam suatu
                                    bisnis/organisasi. Pekerjaan terkait minat ini beberapa di antaranya adalah notaris,
                                    auditor, akuntan, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>

                                @if ($career_interest_reports_data[0]->normative_profile['BD']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>

                                @if ($career_interest_reports_data[0]->normative_profile['BD']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BD']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BD']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BD']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BD']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BD']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BD']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BD']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BD']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BD']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BD']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['BD']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">4. Data Processing</p>
                                <p style="padding-left: 12px">
                                    Individu memiliki minat yang rendah pada pekerjaan yang melibatkan
                                    kegiatan/aktivitas terkait pemecahan masalah teknis dengan menggunakan
                                    instrumen/sistem/operasi matematis secara akurat dan terperinci. Pekerjaan terkait
                                    minat ini beberapa di antaranya adalah analis data, aktuaris, administrator data,
                                    dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['DP']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['DP']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['DP']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['DP']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['DP']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['DP']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['DP']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['DP']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['DP']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['DP']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['DP']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['DP']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['DP']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">5. Mechanical</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    penerapan prinsip sains dan pemahaman terhadap mesin dan alat-alat terkait untuk
                                    merancang, merakit, dan merawat mesin. Pekerjaan terkait minat ini beberapa di
                                    antaranya adalah ahli teknik mesin, teknisi pesawat, ahli meteorologi, dan
                                    lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['MC']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['MC']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MC']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MC']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MC']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MC']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MC']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MC']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MC']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MC']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MC']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MC']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['MC']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">6. Nature/Outdoor</p>
                                <p style="padding-left: 12px">
                                    Individu memiliki minat yang tinggi pada pekerjaan yang melibatkan
                                    kegiatan/aktivitas terkait kegiatan di luar ruangan yang mencakup penerapan ilmu
                                    hayati pada lingkungan, hewan, dan tumbuhan. Pekerjaan terkait minat ini beberapa di
                                    antaranya adalah arkeolog, pilot, ahli konservasi, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['NO']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['NO']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['NO']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['NO']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['NO']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['NO']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['NO']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['NO']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['NO']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['NO']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['NO']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['NO']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['NO']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">7. Artistic</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    apresiasi dan ekspresi kreatif-imajinatif dalam seni visual, pertunjukan, atau
                                    kesusastraan. Pekerjaan terkait minat ini beberapa di antaranya adalah musisi,
                                    content creator, seniman, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['AR']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['AR']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['AR']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['AR']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['AR']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['AR']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['AR']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['AR']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['AR']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['AR']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['AR']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['AR']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['AR']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">8. Helping</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    kesejahteraan orang lain melalui pemberian dukungan, bantuan, pertolongan, saran,
                                    dan edukasi kepada mereka yang membutuhkan. Pekerjaan terkait minat ini beberapa di
                                    antaranya adalah bidan, konselor, pekerja sosial, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['HL']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['HL']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['HL']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['HL']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['HL']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['HL']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['HL']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['HL']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['HL']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['HL']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['HL']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['HL']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['HL']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">9. Social Sciences</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    penggunaan ilmu pengetahuan untuk meningkatkan kesejahteraan orang lain, baik secara
                                    fisik maupun psikologis dengan pendekatan individual atau kelompok. Pekerjaan
                                    terkait minat ini beberapa di antaranya adalah dokter, psikolog, apoteker, dan
                                    lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['SS']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['SS']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SS']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SS']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SS']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SS']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SS']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SS']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SS']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SS']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SS']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SS']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['SS']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">10. Influence</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    memimpin, memengaruhi, dan mengarahkan orang lain melalui persuasi dalam bidang
                                    politik, bisnis, dan sains. Pekerjaan terkait minat ini beberapa di antaranya adalah
                                    pengacara, hakim, diplomat, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['IF']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['IF']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['IF']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['IF']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['IF']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['IF']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['IF']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['IF']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['IF']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['IF']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['IF']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['IF']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['IF']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">11. Business Systems</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    penerapan pengetahuan terkait desain program dan sistem teknologi informasi ke dalam
                                    konteks bisnis dan keuangan. Pekerjaan terkait minat ini beberapa di antaranya
                                    adalah pengembang web dan aplikasi, programmer, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['BY']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['BY']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BY']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BY']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BY']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BY']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BY']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BY']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BY']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BY']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BY']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BY']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['BY']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">12. Financial Analysis</p>
                                <p style="padding-left: 12px">
                                    Individu memiliki minat yang rendah pada pekerjaan yang melibatkan
                                    kegiatan/aktivitas terkait penerapan pengetahuan terkait keuangan untuk membantu
                                    orang lain dalam memecahkan masalah keuangan dalam tingkatan individual atau bisnis.
                                    Pekerjaan terkait minat ini beberapa di antaranya adalah perencana keuangan, manajer
                                    investasi, konsultan pajak, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>

                                @if ($career_interest_reports_data[0]->normative_profile['FA']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; top: 50px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['FA']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; top: 70px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['FA']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['FA']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['FA']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['FA']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['FA']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['FA']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['FA']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['FA']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['FA']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['FA']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['FA']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px; padding-bottom: 10px">
                                <p style="font-weight: bold">13. Sciences</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    penelitian dan pengembangan pengetahuan secara sistematis dalam bidang ilmu alam dan
                                    sosial. Pekerjaan terkait minat ini beberapa di antaranya adalah dosen, peneliti,
                                    kriminolog dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%; padding-bottom: 10px">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['SC']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['SC']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%; padding-bottom: 10px" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SC']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SC']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SC']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SC']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SC']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SC']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SC']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SC']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['SC']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['SC']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['SC']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <th style="width: 30%"></th>
                            <th></th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%; padding-bottom: 10px">
                                <div style="position: absolute; top: 15px; right: -6px; font-size: 10px">35</div>
                                Rendah
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%; padding-bottom: 10px">
                                <div
                                    style="
                                        position: absolute;
                                        top: 15px;
                                        right: -6px;
                                        font-size: 10px;
                                        padding-bottom: 10px;
                                    "
                                >
                                    68
                                </div>
                                Sedang
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%; padding-bottom: 10px">Tinggi</th>
                        </tr>
                    </tbody>
                    <div
                        style="
                            position: absolute;
                            top: 5px;
                            bottom: 0;
                            left: 71.4%;
                            border-left: 1px dashed #b7b7b7;
                            pointer-events: none;
                            height: 95%;
                        "
                    ></div>
                    <div
                        style="
                            position: absolute;
                            top: 5px;
                            bottom: 0;
                            right: 14.2%;
                            border-left: 1px dashed #b7b7b7;
                            pointer-events: none;
                            height: 95%;
                        "
                    ></div>
                </table>
                <div class="border-double-line"></div>
            </div>

            <div id="page-two"></div>

            <h4 style="margin-top: 10px">Ringkasan Profil Minat</h4>

            <div class="border-double-line"></div>

            <div id="normative-section">
                <table class="normative-table" style="position: relative">
                    <thead>
                        <tr>
                            <th style="width: 30%">
                                <h4 style="margin-top: 5px; background: #baedff; width: 95%; text-align: left">
                                    A. Profil Normatif
                                </h4>
                            </th>
                            <th></th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%">
                                <div style="position: absolute; top: -8px; right: -6px; font-size: 10px">35</div>
                                Rendah
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%">
                                <div style="position: absolute; top: -8px; right: -6px; font-size: 10px">68</div>
                                Sedang
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%">Tinggi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px; padding-top: 10px">
                                <p style="font-weight: bold; font-family: Arial, Helvetica, sans-serif">
                                    14. Quality Control
                                </p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    pemantauan dan pemeliharaan kualitas produk/layanan melalui pemeriksaan mendetail.
                                    Pekerjaan terkait minat ini beberapa di antaranya adalah penyunting tulisan, juru
                                    arsip, pengawas laboratorium, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%; padding-top: 10px">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['QC']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['QC']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%; padding: 0; padding-top: 10px" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['QC']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['QC']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['QC']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['QC']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['QC']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['QC']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['QC']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['QC']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['QC']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['QC']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['QC']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">15. Manual Work</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang melibatkan kegiatan/aktivitas terkait
                                    penggunaan tenaga fisik/tangan, pengoperasian kendaraan dan mesin sederhana yang
                                    membutuhkan pelatihan minimal. Pekerjaan terkait minat ini beberapa di antaranya
                                    adalah petani, operator mesin, barista, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>

                                @if ($career_interest_reports_data[0]->normative_profile['MW']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['MW']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>

                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MW']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MW']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MW']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MW']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MW']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MW']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MW']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MW']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['MW']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['MW']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['MW']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">16. Personal Services</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang berorientasi pada kebutuhan orang lain
                                    melalui penyediaan bantuan/jasa dengan fokus untuk memberi kenyamanan dalam
                                    aktivitas sehari-hari. Pekerjaan terkait minat ini beberapa di antaranya adalah
                                    pemandu wisata, telemarkerter, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>

                                @if ($career_interest_reports_data[0]->normative_profile['PS']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['PS']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['PS']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['PS']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['PS']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['PS']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['PS']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['PS']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['PS']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['PS']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['PS']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['PS']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['PS']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">17. Construction/Repair</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang berorientasi pada kegiatan di luar
                                    ruangan yang mencakup penggunaan tangan dan mesin untuk membangun dan memperbaiki
                                    struktur bangunan/mesin. Pekerjaan terkait minat ini beberapa di antaranya adalah
                                    montir, juru las, teknisi listrik, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['CR']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['CR']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['CR']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['CR']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['CR']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['CR']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['CR']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['CR']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['CR']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['CR']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['CR']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['CR']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['CR']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <td style="width: 30%; font-size: 12px; padding-right: 40px">
                                <p style="font-weight: bold">18. Basic Services</p>
                                <p style="padding-left: 12px">
                                    Individu cukup berminat pada pekerjaan yang berorientasi pada kebutuhan orang lain
                                    melalui penjualan barang/jasa untuk orang yang membutuhkan. Pekerjaan terkait minat
                                    ini beberapa di antaranya adalah koki, asisten pribadi, dan lain-lain.
                                </p>
                            </td>
                            <td style="font-size: 12px; width: 10%">
                                <p>Norma Jenis Kelamin</p>
                                <p>Norma umum</p>
                                @if ($career_interest_reports_data[0]->normative_profile['BV']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Minat pada aktivitas terkait</p>
                                @if ($career_interest_reports_data[0]->normative_profile['BV']->deviation_score > 10)
                                    <div style="position: absolute; left: -10px; color: red">**</div>
                                @endif

                                <p>Keyakinan kompetensi diri</p>
                                <p>Minat pada pekerjaan terkait</p>
                            </td>
                            <td style="font-size: 12px; width: 100%" colspan="3">
                                <table style="width: 100%; border-collapse: collapse">
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BV']->gender_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BV']->gender_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BV']->general_norms_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BV']->general_norms_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BV']->activity_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BV']->activity_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BV']->perceived_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BV']->perceived_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                            {{ $career_interest_reports_data[0]->normative_profile['BV']->occupation_score }}
                                        </td>
                                        <td style="padding: 0">
                                            <div
                                                style="
                                                    background-color: #4d82bc;
                                                    height: 12px;
                                                    width: {{ $career_interest_reports_data[0]->normative_profile['BV']->occupation_score }}%;
                                                "
                                            ></div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-bottom: 15px"></td>
                            @if ($career_interest_reports_data[0]->normative_profile['BV']->deviation_score > 10)
                                <td style="padding-bottom: 15px; font-size: 11px; color: #ff1537" colspan="3">
                                    **Diskrepansi minat dan kompetensi untuk bisa melaksanakan aktivitas terkait
                                </td>
                            @endif
                        </tr>

                        <tr>
                            <th style="width: 30%"></th>
                            <th></th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%; padding-bottom: 10px">
                                <div style="position: absolute; top: 15px; right: -6px; font-size: 10px">35</div>
                                Rendah
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%; padding-bottom: 10px">
                                <div
                                    style="
                                        position: absolute;
                                        top: 15px;
                                        right: -6px;
                                        font-size: 10px;
                                        padding-bottom: 10px;
                                    "
                                >
                                    68
                                </div>
                                Sedang
                            </th>
                            <th style="font-size: 12px; color: #b7b7b7; width: 10%; padding-bottom: 10px">Tinggi</th>
                        </tr>
                    </tbody>
                    <div
                        style="
                            position: absolute;
                            top: 5px;
                            bottom: 0;
                            left: 71.4%;
                            border-left: 1px dashed #b7b7b7;
                            pointer-events: none;
                            height: 34%;
                        "
                    ></div>
                    <div
                        style="
                            position: absolute;
                            top: 5px;
                            bottom: 0;
                            right: 14.2%;
                            border-left: 1px dashed #b7b7b7;
                            pointer-events: none;
                            height: 34%;
                        "
                    ></div>
                </table>
                <div class="border-double-line"></div>
            </div>

            <div id="ipsative-section">
                <table style="width: 100%">
                    <tr>
                        <th style="width: 42%">
                            <h4 style="margin-top: 5px; background: #baedff; width: 42%; text-align: left">
                                B. Profil Ipsatif
                            </h4>
                        </th>
                    </tr>
                </table>
                <div style="padding: 0 90px">
                    <table style="width: 90%">
                        <tr>
                            <th style="width: 10%"></th>
                            <th style="width: 10%"></th>
                            <th style="width: 10%"></th>
                            <th style="color: #b5b5b5; font-weight: semibold; font-size: 12px; width: 20%">
                                Paling Tidak Disukai
                            </th>
                            <th style="color: #b5b5b5; font-weight: semibold; font-size: 12px; width: 20%">
                                Paling Disukai
                            </th>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">1</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Social Facilitating
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['SF']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['SF']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['SF']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['SF']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['SF']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">2</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">Managing</td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['MN']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['MN']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['MN']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['MN']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['MN']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">3</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Business Detail
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['BD']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['BD']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['BD']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['BD']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['BD']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">4</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Data Processing
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['DP']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['DP']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['DP']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['DP']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['DP']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">5</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Mechanical
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['MC']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['MC']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['MC']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['MC']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['MC']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">6</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Nature/Outdoor
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['NO']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['NO']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['NO']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['NO']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['NO']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">7</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">Artistic</td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['AR']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['AR']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['AR']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px">
                                @if ($career_interest_reports_data[0]->ipsative_profile['AR']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['AR']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">8</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">Helping</td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['HL']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['HL']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['HL']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['HL']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['HL']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">9</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Social Sciences
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['SS']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['SS']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['SS']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['SS']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['SS']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">10</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">Influence</td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['IF']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['IF']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['IF']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['IF']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['IF']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">11</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Business Systems
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['BY']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['BY']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['BY']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['BY']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['BY']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">12</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Financial Analysis
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['FA']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['FA']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['FA']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['FA']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['FA']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">13</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">Science</td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['SC']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['SC']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['SC']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['SC']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['SC']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">14</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Quality Control
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['QC']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['QC']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['QC']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['QC']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['QC']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">15</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Manual Work
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['MW']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['MW']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['MW']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['MW']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['MW']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">16</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Personal Services
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['PS']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['PS']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['PS']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['PS']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['PS']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">17</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Construction/Repair
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['CR']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['CR']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['CR']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['CR']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['CR']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 12px; width: 1%; font-weight: bold">18</td>
                            <td style="text-align: right; font-size: 12px; width: 30%; font-weight: bold">
                                Basic Services
                            </td>
                            <td style="text-align: right; font-size: 12px">
                                {{ $career_interest_reports_data[0]->ipsative_profile['BV']->score }}
                            </td>
                            <td
                                style="
                                    text-align: right;
                                    font-size: 12px;
                                    border-right: 2px solid black;
                                    border-right-style: dashed;
                                    width: 20%;
                                "
                            >
                                @if ($career_interest_reports_data[0]->ipsative_profile['BV']->score < 0)
                                    <div
                                        style="
                                            background-color: #ff0003;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['BV']->percentage }}%;
                                            text-align: left;
                                            margin-left: auto;
                                        "
                                    ></div>
                                @endif
                            </td>
                            <td style="text-align: right; font-size: 12px; padding: 0px; width: 20%">
                                @if ($career_interest_reports_data[0]->ipsative_profile['BV']->score > 0)
                                    <div
                                        style="
                                            background-color: #4d82bc;
                                            height: 10px;
                                            width: {{ $career_interest_reports_data[0]->ipsative_profile['BV']->percentage }}%;
                                        "
                                    ></div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="border-double-line" style="margin-top: 10px"></div>

            <div id="dimension-profile-section">
                <table style="width: 100%">
                    <tr>
                        <th style="width: 42%">
                            <h4 style="margin-top: 5px; background: #baedff; width: 42%; text-align: left">
                                C. Profil Dimensi
                            </h4>
                        </th>
                    </tr>
                </table>
                <table style="width: 100%">
                    <tr>
                        <td style="width: 50%; font-size: 12px; padding-bottom: 20px">
                            <p style="font-weight: bold">1. People</p>
                            <p style="padding-right: 30px; padding-left: 12px">
                                Ketertarikan pada pekerjaan yang berkaitan dengan Orang, yaitu melibatkan interaksi
                                langsung dengan orang lain (membantu, melayani, memotivasi, menghibur orang lain).
                            </p>
                        </td>
                        <td style="width: 50%; padding-bottom: 20px">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px">
                                <tr>
                                    <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                        {{ $career_interest_reports_data[0]->dimension_profile[0]->score }}
                                    </td>
                                    <td style="padding: 0">
                                        <div
                                            style="
                                                background-color: #4d82bc;
                                                height: 40px;
                                                width: {{ $career_interest_reports_data[0]->dimension_profile[0]->score }}%;
                                            "
                                        ></div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%; font-size: 12px; padding-bottom: 20px">
                            <p style="font-weight: bold">2. Things</p>
                            <p style="padding-right: 30px; padding-left: 12px">
                                Ketertarikan pada pekerjaan yang berkaitan dengan Benda, yaitu melibatkan mesin,
                                material, alat, maupun proses fisik dan biologis (menciptakan, memperbaiki suatu benda).
                            </p>
                        </td>
                        <td style="width: 50%; padding-bottom: 20px">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px">
                                <tr>
                                    <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                        {{ $career_interest_reports_data[0]->dimension_profile[1]->score }}
                                    </td>
                                    <td style="padding: 0">
                                        <div
                                            style="
                                                background-color: #4d82bc;
                                                height: 40px;
                                                width: {{ $career_interest_reports_data[0]->dimension_profile[1]->score }}%;
                                            "
                                        ></div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%; font-size: 12px; padding-bottom: 20px">
                            <p style="font-weight: bold">3. Ideas</p>
                            <p style="padding-right: 30px; padding-left: 12px">
                                Ketertarikan pada pekerjaan yang berkaitan dengan Ide/gagasan, yaitu bekerja dengan
                                ide/gagasan, mendalami teori, pengetahuan, dan mengeksplorasi berbagai cara baru untuk
                                mengekspresikan diri melalui kata-kata, musik, dan lain-lain.
                            </p>
                        </td>
                        <td style="width: 50%; padding-bottom: 20px">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px">
                                <tr>
                                    <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                        {{ $career_interest_reports_data[0]->dimension_profile[2]->score }}
                                    </td>
                                    <td style="padding: 0">
                                        <div
                                            style="
                                                background-color: #4d82bc;
                                                height: 40px;
                                                width: {{ $career_interest_reports_data[0]->dimension_profile[2]->score }}%;
                                            "
                                        ></div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%; font-size: 12px; padding-bottom: 20px">
                            <p style="font-weight: bold">4. Data</p>
                            <p style="padding-right: 30px; padding-left: 12px">
                                Ketertarikan pada pekerjaan yang berkaitan dengan Data, yaitu melibatkan data, angka,
                                dan fakta (mencatat, memverifikasi, menganalisis, merapikan data).
                            </p>
                        </td>
                        <td style="width: 50%; padding-bottom: 20px">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px">
                                <tr>
                                    <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                        {{ $career_interest_reports_data[0]->dimension_profile[3]->score }}
                                    </td>
                                    <td style="padding: 0">
                                        <div
                                            style="
                                                background-color: #4d82bc;
                                                height: 40px;
                                                width: {{ $career_interest_reports_data[0]->dimension_profile[3]->score }}%;
                                            "
                                        ></div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%; font-size: 12px; padding-bottom: 20px">
                            <p style="font-weight: bold">5. High Prestige</p>
                            <p style="padding-right: 30px; padding-left: 12px">
                                Keterarikan pada pekerjaan yang dianggap Bergengsi tinggi karena berdampak besar bagi
                                masyarakat dan membutuhkan tingkat pendidikan yang tinggi.
                            </p>
                        </td>
                        <td style="width: 50%; padding-bottom: 20px">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px">
                                <tr>
                                    <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                        {{ $career_interest_reports_data[0]->dimension_profile[4]->score }}
                                    </td>
                                    <td style="padding: 0">
                                        <div
                                            style="
                                                background-color: #4d82bc;
                                                height: 40px;
                                                width: {{ $career_interest_reports_data[0]->dimension_profile[4]->score }}%;
                                            "
                                        ></div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%; font-size: 12px; padding-bottom: 20px">
                            <p style="font-weight: bold">6. Low Prestige</p>
                            <p style="padding-right: 30px; padding-left: 12px">
                                Ketertarikan untuk bekerja pada bidang yang dipersepsi memiliki tanggung jawab dan
                                tingkat kesulitan yang rendah serta hanya membutuhkan pelatihan dan pendidikan yang
                                minimal.
                            </p>
                        </td>
                        <td style="width: 50%; padding-bottom: 20px">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px">
                                <tr>
                                    <td style="width: 3%; text-align: left; vertical-align: middle; padding: 0">
                                        {{ $career_interest_reports_data[0]->dimension_profile[5]->score }}
                                    </td>
                                    <td style="padding: 0">
                                        <div
                                            style="
                                                background-color: #4d82bc;
                                                height: 40px;
                                                width: {{ $career_interest_reports_data[0]->dimension_profile[5]->score }}%;
                                            "
                                        ></div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>

            <div id="answer-validity-section">
                <table style="width: 100%; border-collapse: collapse">
                    <tr>
                        <th style="width: 20%">
                            <h4 style="margin-top: 5px; background: #baedff; width: 100%; text-align: left">
                                D. Validitas Jawaban
                            </h4>
                        </th>
                        <th style="width: 5%; font-size: 14px">
                            @if (str_contains($career_interest_reports_data[0]->validity_of_answer['Hasil'], 'Peserta mengerjakan tes dengan sungguh-sungguh dan memahami instruksi dengan tepat.'))
                                <span>Tinggi</span>
                            @endif

                            @if (str_contains($career_interest_reports_data[0]->validity_of_answer['Hasil'], 'Peserta cukup sungguh-sungguh mengerjakan tes. Masih terdapat kekeliruan dalam memahami instruksi pengerjaan.'))
                                <span>Sedang</span>
                            @endif

                            @if (str_contains($career_interest_reports_data[0]->validity_of_answer['Hasil'], 'Peserta tidak secara sungguh-sungguh mengerjakan tes.'))
                                <span>Rendah</span>
                            @endif
                        </th>
                        <th>
                            <div class="container">
                                @if ($career_interest_reports_data[0]->validity_of_answer['Hasil'] === 'Peserta mengerjakan tes dengan sungguh-sungguh dan memahami instruksi dengan tepat.')
                                    <div class="bar red"></div>
                                    <div class="bar yellow"></div>
                                    <div class="bar green"></div>
                                @endif

                                @if ($career_interest_reports_data[0]->validity_of_answer['Hasil'] === 'Peserta cukup sungguh-sungguh mengerjakan tes. Masih terdapat kekeliruan dalam memahami instruksi pengerjaan.')
                                    <div class="bar red"></div>
                                    <div class="bar yellow"></div>
                                    <div class="bar white"></div>
                                @endif

                                @if ($career_interest_reports_data[0]->validity_of_answer['Hasil'] === 'Peserta tidak secara sungguh-sungguh mengerjakan tes.')
                                    <div class="bar red"></div>
                                    <div class="bar white"></div>
                                    <div class="bar white"></div>
                                @endif
                            </div>
                        </th>
                    </tr>
                </table>
                <p style="font-size: 14px; padding-left: 20px">
                    {{ $career_interest_reports_data[0]->validity_of_answer['Hasil'] }}
                </p>
            </div>

            <div id="answer-consistency-section" style="padding-top: 20px">
                <table style="width: 100%; border-collapse: collapse">
                    <tr>
                        <th style="width: 20%">
                            <h4 style="margin-top: 5px; background: #baedff; width: 100%; text-align: left">
                                E. Konsistensi Jawaban
                            </h4>
                        </th>
                        <th style="width: 5%; font-size: 14px">
                            {{ $career_interest_reports_data[0]->answer_consistency['Hasil'] }}
                        </th>
                        <th>
                            <div class="answer-consistency-container">
                                @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Sangat Rendah')
                                    <div class="segment red"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                @endif

                                @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Rendah')
                                    <div class="segment red"></div>
                                    <div class="segment orange"></div>
                                    <div class="segment yellow"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                @endif

                                @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Sedang')
                                    <div class="segment red"></div>
                                    <div class="segment orange"></div>
                                    <div class="segment yellow"></div>
                                    <div class="segment bright-yellow"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                    <div class="segment white"></div>
                                @endif

                                @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Tinggi')
                                    <div class="segment red"></div>
                                    <div class="segment orange"></div>
                                    <div class="segment yellow"></div>
                                    <div class="segment bright-yellow"></div>
                                    <div class="segment green"></div>
                                    <div class="segment green"></div>
                                    <div class="segment green"></div>
                                @endif
                            </div>
                        </th>
                    </tr>
                </table>
                <p style="font-size: 14px; padding-left: 20px">
                    @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Sangat Rendah')
                        Peserta tidak konsisten dalam menjawab pernyataan-pernyataan pada kuesioner, sehingga kesimpulan yang dapat diinterpretasikan dari laporan ini menjadi sangat terbatas.
                    @endif

                    @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Rendah')
                        Respon peserta terhadap pernyataan-pernyataan pada kuesioner menunjukkan pola konsistensi yang rendah, sehingga interpretasi hasil tes perlu dilakukan dengan hati-hati.
                    @endif

                    @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Sedang')
                        Peserta cukup konsisten dalam memberikan respon terhadap pernyataan-pernyataan pada kuesioner, sehingga hasil tes pun cukup dapat dipercaya.
                    @endif

                    @if ($career_interest_reports_data[0]->answer_consistency['Hasil'] === 'Tinggi')
                        Peserta sangat konsisten dalam menjawab pernyataan-pernyataan pada kuesioner, sehingga hasil tes ini dapat dipercaya.
                    @endif
                </p>
            </div>
        </div>
    </body>
</html>
