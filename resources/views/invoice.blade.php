<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Invoice</title>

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
                padding-left: 1cm;
                padding-right: 1cm;
            }

            h3 {
                margin: 0px;
            }

            #first-section {
                padding-bottom: 50px;
            }

            #second-section {
                padding-bottom: 50px;
            }

            #third-section-table,
            #third-section-table th,
            #third-section-table td {
                border-top: 1px solid #cdcdcd;
            }

            #third-section-table,
            #third-section-table th,
            #third-section-table td {
                border-bottom: 1px solid #cdcdcd;
                padding: 5px;
                font-weight: normal;
            }
        </style>
    </head>
    <body class="margin-custom">
        <img src="smarti-logo.png" alt="SMARTI logo" style="width: 180px; height: 70px" />
        <div id="first-section">
            <div style="float: right">
                <span>Nomor Tagihan:INV/180001/12/24</span>
            </div>
        </div>

        <div id="second-section">
            <h3 style="padding-left: 2px">PEMBELI</h3>
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Perusahaan</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tanggal Transaksi</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Nomor Transaksi</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td>:</td>
                    <td></td>
                </tr>
            </table>
        </div>

        <div id="third-section">
            <table width="100%" style="border-collapse: collapse" id="third-section-table">
                <thead>
                    <tr>
                        <th style="width: 30%; text-align: left">Tes</th>
                        <th style="width: 10%; text-align: left">Jumlah</th>
                        <th style="width: 20%; text-align: left">Harga</th>
                        <th style="width: 20%; text-align: left">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>test</td>
                        <td>test</td>
                        <td>test</td>
                        <td>test</td>
                    </tr>
                    <tr>
                        <td>test</td>
                        <td>test</td>
                        <td>test</td>
                        <td>test</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <p style="margin: 0">PPN</p>
                            <p style="margin: 0">Biaya Admin</p>
                        </td>
                        <td>
                            <p style="margin: 0">@currency(4000)</p>
                            <p style="margin: 0">@currency(3000)</p>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <p style="margin: 0; font-weight: bold; font-size: 18px">Total Harga</p>
                        </td>
                        <td>
                            <p style="margin: 0; font-weight: bold; font-size: 18px">@currency(4000)</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </body>
</html>
