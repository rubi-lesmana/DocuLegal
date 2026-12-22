<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renewal Completed</title>
    <style>
        p,
        li {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.71;
            color: #001737;
        }
    </style>
</head>

<body>
    <div class="table-responsive mb-4">
        <table style="background:#f3f3f3; width:100%; height:100%;" cellpadding="0" cellspacing="0" border="0">
            <tr>
                <td style="padding: 50px;">
                    <table style="width: 550px; margin: 0 auto;" cellpadding="0" cellspacing="0" border="0">
                        <tbody>
                            <tr>
                                <td style="padding-top: 20px;">
                                    <h3 style="float:left; width: 200px; margin:17px; color: #001737;">RENEWAL COMPLETED
                                    </h3>
                                    <img style="float:right; width: 120px;" src="https://arbechem.com/logo.png"
                                        alt="Logo">
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="border-radius: 10px; background: #fff; padding: 30px 60px 20px 60px; margin-top: 10px; display: block;">
                                    <p>The renewal process for the document below has been completed.</p>

                                    <p>
                                        Document <b>{{ $renewal->oldPeriod->document->name }}</b>
                                        has been renewed. The new period is valid until
                                        <b>{{ $renewal->newPeriod->expiry_text }}</b>.
                                    </p>

                                    <p>
                                        Certificate No: <b>{{ $renewal->newPeriod->certificate_no }}</b><br>
                                        Publisher: <b>{{ $renewal->newPeriod->publisher?->name ?? '-' }}</b><br>
                                        Completed on: <b>{{ $renewal->completed_at?->format('d M Y') ?? '-' }}</b>
                                    </p>

                                    <p>
                                        Department:
                                        <b>{{ $renewal->oldPeriod->document->departement?->name ?? '-' }}</b>
                                    </p>

                                    <p>Thank you for your attention and collaboration.</p>

                                    <p
                                        style="font-family: Arial, sans-serif; font-size: 14px; font-weight: 500; line-height: 2.5; color: #001737; margin-bottom: 0px;">
                                        Legal Team
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table style="margin: 20px auto 10px auto;" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td style="font-family: Arial, sans-serif; font-size: 14px; color: #001737;">
                                Copyright © 2026 PT. ARBE CHEMINDO. All rights reserved.
                            </td>
                        </tr>
                        <tr>
                            <td
                                style="font-family: Arial, sans-serif; font-size: 14px; color: #bbb; text-align: center; padding-top: 15px;">
                                This message is sent automatically by the system.
                            </td>
                        </tr>
                        <tr>
                            <td
                                style="font-family: Arial, sans-serif; font-size: 14px; color: #001737; text-align: center; padding-top: 15px;">
                                Application Access:
                                <a style="color:#0B2D72;" href="https://legal.arbechem.com" target="_blank">
                                    legal.arbechem.com
                                </a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
