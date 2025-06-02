<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>General Reports</title>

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
                /* padding-left: 2cm;
                padding-right: 2cm; */
            }

            .content {
                margin: 0 auto;
                padding: 0 20mm;
            }

            h3 {
                margin: 0px;
            }
        </style>
    </head>
    <body>
        <div id="page-one">
            <div style="float: right">
                <img src="smarti-logo-invoice.png" alt="SMARTI logo" style="width: 120px; height: 50px" />
            </div>

            <div class="margin-custom">
                <h3 style="text-align: center; padding-bottom: 20px; padding-top: 60px">
                    Laporan {{ $general_reports_data[0]->test_name }}
                </h3>

                <div class="flex flex-col gap-4" id="first-container" style="margin-bottom: 20px">
                    <div style="padding-bottom: 20px">
                        <h3 style="padding-left: 2px">Identitas</h3>
                        <table>
                            <tr>
                                <td>Nama</td>
                                <td>:</td>
                                <td>{{ $general_reports_data[0]->participant_name }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Lahir</td>
                                <td>:</td>
                                <td>{{ $general_reports_data[0]->participant_birthdate }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Tes</td>
                                <td>:</td>
                                <td>{{ $general_reports_data[0]->actual_date }}</td>
                            </tr>
                            <tr>
                                <td>Usia</td>
                                <td>:</td>
                                <td>{{ $general_reports_data[0]->participant_age }} Tahun</td>
                            </tr>
                            <tr>
                                <td>Jenis Kelamin</td>
                                <td>:</td>
                                <td>{{ $general_reports_data[0]->participant_gender }}</td>
                            </tr>
                            <tr>
                                <td>Pendidikan</td>
                                <td>:</td>
                                <td>{{ $general_reports_data[0]->participant_education }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div id="test-results">
                <h3>Hasil Tes {{ $general_reports_data[0]->test_name }}</h3>

                <div style="padding-top: 20px">
                    <table style="border: 1px solid black; width: 100%; border-collapse: collapse">
                        <tr>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: bold;
                                    background-color: #d9d9d9;
                                    padding: 10px;
                                    text-align: left;
                                "
                            >
                                Rincian Tes
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: bold;
                                    background-color: #d9d9d9;
                                    padding: 10px;
                                    text-align: left;
                                "
                            >
                                Nilai
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: bold;
                                    background-color: #d9d9d9;
                                    padding: 10px;
                                    text-align: left;
                                "
                            >
                                Kategori
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    font-weight: bold;
                                    background-color: #d9d9d9;
                                    padding: 10px;
                                    text-align: left;
                                "
                            >
                                Interpretasi nilai (jika ada)
                            </th>
                        </tr>
                        @foreach ($general_reports_data[0]->subtests as $subtest)
                            <tr>
                                <td style="border: 1px solid black; padding: 10px">{{ $subtest->name }}</td>
                                <td style="border: 1px solid black; padding: 10px">
                                    @if (is_array($subtest->total_score) && str_contains($subtest->name, 'PERMA'))
                                        <p>Happiness:{{ $subtest->total_score['happiness'] }}</p>
                                        <p>Loneliness:{{ $subtest->total_score['loneliness'] }}</p>
                                    @else
                                        {{ $subtest->total_score }}
                                    @endif
                                </td>
                                <td style="border: 1px solid black; padding: 10px">
                                    @if (is_array($subtest->category) && str_contains($subtest->name, 'PERMA'))
                                        <p>
                                            Happiness:{{ $subtest->category['happiness'] === '' ? '-' : $subtest->category['happiness'] }}
                                        </p>
                                        <p>
                                            Loneliness:{{ $subtest->category['loneliness'] === '' ? '-' : $subtest->category['loneliness'] }}
                                        </p>
                                    @else
                                        {{ $subtest->category === '' ? '-' : $subtest->category }}
                                    @endif
                                </td>
                                <td style="border: 1px solid black; padding: 10px">
                                    @if (is_array($subtest->interpretation) && str_contains($subtest->name, 'PERMA'))
                                        <p>
                                            Happiness:{{ $subtest->interpretation['happiness'] === '' ? '-' : $subtest->interpretation['happiness'] }}
                                        </p>
                                        <p>
                                            Loneliness:{{ $subtest->interpretation['loneliness'] === '' ? '-' : $subtest->interpretation['loneliness'] }}
                                        </p>
                                    @else
                                        {{ $subtest->interpretation === '' ? '-' : $subtest->interpretation }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>
