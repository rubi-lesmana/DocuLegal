<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Reminder</title>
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
                                    <h3 style="float:left; width: 200px; margin:17px; color: #001737;">
                                        {{ $title }}</h3>
                                    <img style="float:right; width: 120px;" src="https://arbechem.com/logo.png"
                                        alt="Logo">
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="border-radius: 10px; background: #fff; padding: 30px 60px 20px 60px; margin-top: 10px; display: block;">
                                    <p>
                                        Department: <b>{{ $departement->name }}</b>
                                    </p>

                                    @if ($reminders->isNotEmpty())
                                        <p>The documents below are approaching their expiry date. Please start the
                                            renewal process.</p>

                                        <table style="width: 100%; border-collapse: collapse;" cellpadding="0"
                                            cellspacing="0" border="0">
                                            <tr>
                                                <th
                                                    style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; text-align: left; padding: 6px 8px; border-bottom: 2px solid #ddd;">
                                                    Document</th>
                                                <th
                                                    style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; text-align: left; padding: 6px 8px; border-bottom: 2px solid #ddd;">
                                                    Expiry Date</th>
                                                <th
                                                    style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; text-align: left; padding: 6px 8px; border-bottom: 2px solid #ddd;">
                                                    Remaining</th>
                                            </tr>
                                            @foreach ($reminders as $document)
                                                <tr>
                                                    <td
                                                        style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; padding: 6px 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                                        <b>{{ $document->name }}</b><br>
                                                        <span
                                                            style="color: #888;">{{ $document->currentPeriod->certificate_no }}</span>
                                                    </td>
                                                    <td
                                                        style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; padding: 6px 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                                        {{ $document->currentPeriod->expiry_date->format('d M Y') }}
                                                    </td>
                                                    <td
                                                        style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; padding: 6px 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                                        {{ $document->currentPeriod->days_left_text }}</td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif

                                    @if ($pendings->isNotEmpty())
                                        <p>The renewal process for the documents below is still in progress and the
                                            documents will expire soon. Please complete it immediately.</p>

                                        <table style="width: 100%; border-collapse: collapse;" cellpadding="0"
                                            cellspacing="0" border="0">
                                            <tr>
                                                <th
                                                    style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; text-align: left; padding: 6px 8px; border-bottom: 2px solid #ddd;">
                                                    Document</th>
                                                <th
                                                    style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; text-align: left; padding: 6px 8px; border-bottom: 2px solid #ddd;">
                                                    Expiry Date</th>
                                                <th
                                                    style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; text-align: left; padding: 6px 8px; border-bottom: 2px solid #ddd;">
                                                    Remaining</th>
                                            </tr>
                                            @foreach ($pendings as $document)
                                                <tr>
                                                    <td
                                                        style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; padding: 6px 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                                        <b>{{ $document->name }}</b><br>
                                                        <span
                                                            style="color: #888;">{{ $document->currentPeriod->certificate_no }}</span>
                                                    </td>
                                                    <td
                                                        style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; padding: 6px 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                                        {{ $document->currentPeriod->expiry_date->format('d M Y') }}
                                                    </td>
                                                    <td
                                                        style="font-family: Arial, sans-serif; font-size: 13px; color: #001737; padding: 6px 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                                                        {{ $document->currentPeriod->days_left_text }}</td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif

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
