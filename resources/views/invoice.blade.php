<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Invoice Single Test</title>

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

            h3,
            h4 {
                margin: 0px;
            }

            #first-section {
                padding-bottom: 50px;
            }

            #second-section {
                padding-bottom: 50px;
            }

            #third-section-table,
            #third-section-table th {
                border-top: 1px solid #cdcdcd;
            }

            #third-section-table,
            #third-section-table th {
                border-bottom: 1px solid #cdcdcd;
                padding: 5px;
                font-weight: normal;
            }
        </style>
    </head>
    <body class="margin-custom">
        <img src="smarti-logo-invoice.png" alt="SMARTI logo" style="width: 170px; height: 40px" />
        <div id="first-section">
            <div style="float: right">
                <span>Nomor Tagihan: {{ $invoice_data['transaction_number'] }}</span>
            </div>
        </div>

        <div id="second-section">
            <h4 style="padding-left: 2px">PEMBELI</h4>
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td>{{ $invoice_data['buyer_name'] }}</td>
                </tr>
                <tr>
                    <td>Perusahaan</td>
                    <td>:</td>
                    <td>{{ $invoice_data['company_name'] }}</td>
                </tr>
                <tr>
                    <td>Tanggal Transaksi</td>
                    <td>:</td>
                    <td>{{ $invoice_data['transaction_date'] }}</td>
                </tr>
                <tr>
                    <td>Nomor Transaksi</td>
                    <td>:</td>
                    <td>{{ $invoice_data['transaction_code'] }}</td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>:</td>
                    <td>{{ $invoice_data['payment_method'] }}</td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>:</td>
                    <td>{{ $invoice_data['payment_date'] }}</td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td>:</td>
                    <td>{{ $invoice_data['status'] }}</td>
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
                        <td>
                            <p style="margin: 0; font-weight: bold">
                                {{ $invoice_data['purchased_test_item'][0]->name }}
                            </p>
                            <p style="margin: 0; font-size: 12px">
                                {{ __('Kode Tes') }}: {{ $invoice_data['purchased_test_item'][0]->code }}
                            </p>
                        </td>
                        <td style="font-size: 14px">{{ $invoice_data['purchased_test_item'][0]->quantity }}</td>
                        <td style="font-size: 14px">@currency($invoice_data['purchased_test_item'][0]->price)</td>
                        <td style="font-size: 14px">
                            @currency($invoice_data['purchased_test_item'][0]->price * $invoice_data['purchased_test_item'][0]->quantity)
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div style="padding-top: 10px">
                                <p style="margin: 0; font-size: 12px">Jadwal</p>
                                <p style="margin: 0; font-size: 12px">
                                    {{ $invoice_data['purchased_test_item'][0]->start_test }}
                                </p>
                                <p style="font-size: 12px; margin: 0">
                                    {{ $invoice_data['purchased_test_item'][0]->scheduled_date }}
                                </p>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px"></td>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px"></td>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px">
                            <p style="margin: 0">PPN</p>
                            <p style="margin: 0">Diskon</p>
                            <p style="margin: 0">Biaya Admin</p>
                        </td>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px">
                            <p style="margin: 0; padding-bottom: 2px">@currency($invoice_data['ppn'])</p>
                            <p style="margin: 0; padding-bottom: 2px">@currency(0)</p>
                            <p style="margin: 0; padding-bottom: 2px">@currency($invoice_data['admin_fee'])</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px"></td>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px"></td>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px">
                            <p style="margin: 0; font-weight: bold; font-size: 18px; padding-bottom: 2px">
                                Total Harga
                            </p>
                        </td>
                        <td style="border-top: 1px solid #cdcdcd; padding-bottom: 2px">
                            <p style="margin: 0; font-weight: bold; font-size: 18px">
                                @currency($invoice_data['total_price'])
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </body>
</html>
