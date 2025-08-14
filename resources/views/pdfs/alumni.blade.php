<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Alumni Magazine</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 40px;
        }

        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
            color: #333;
        }

        .cover-page {
            text-align: center;
            padding-top: 200px;
            page-break-after: always;
        }

        .cover-page h1 {
            font-size: 36px;
            color: #222;
            margin-bottom: 10px;
        }

        .cover-page h3 {
            font-size: 20px;
            color: #555;
        }

        .cover-page p {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }

        .heading {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: bold;
            color: #005087;
            page-break-after: avoid;
        }

        /* === Minimal layout additions (keeps your original card css) === */
        .page-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            /* spacing before page break */
        }

        .page-table td {
            width: 50%;
            vertical-align: top;
            padding-right: 16px;
            /* gutter between columns */
            box-sizing: border-box;
        }

        .alumni-card {
            background: #ffffff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
            page-break-inside: avoid;
            /* don't split a card across pages */
            box-sizing: border-box;
            /* ensure padding doesn't overflow */
            width: auto;
            /* keep flexible */
        }

        .alumni-card h3 {
            font-size: 16px;
            color: #0073aa;
            margin-bottom: 8px;
        }

        .alumni-card p {
            margin: 4px 0;
            line-height: 1.4;
        }

        .employment {
            margin-top: 10px;
            padding: 8px;
            background-color: #f0f0f0;
            border-left: 4px solid #0073aa;
        }

        .social {
            font-style: italic;
            color: #666;
        }

        .page-break {
            page-break-after: always;
        }

        /* Optional: avoid extra bottom gap on the last page */
        .no-page-break {
            page-break-after: auto;
        }
    </style>
</head>

<body>

    <!-- Cover Page -->
    <div class="cover-page">
        <h1>Alumni Magazine</h1>
        <h3>Faculty of Computing and Informatics</h3>
        <p>Published: {{ now()->format('F Y') }}</p>
    </div>

    <!-- Heading -->
    <div class="heading">Alumni Profiles</div>

    <!-- Render pages, 4 cards per page (2 columns × 2 rows) -->
    @foreach ($alumni->chunk(4) as $pageIndex => $pageAlumni)
        <table class="page-table" cellpadding="0" cellspacing="0">
            <tr>
                <td>
                    @if ($pageAlumni->has(0))
                        @php
                            $alum = $pageAlumni->get(0);
                            $num = $pageIndex * 4 + 1;
                        @endphp
                        <div class="alumni-card">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 130px; vertical-align: top; padding-right: 10px;">
                                        @if ($alum->image && file_exists(public_path($alum->image)))
                                            <img src="{{ public_path($alum->image) }}" alt="Alumni Photo"
                                                style="width: 120px; height: auto; border-radius: 6px; border: 1px solid #ccc;">
                                        @else
                                            <div
                                                style="width: 120px; height: 150px; background: #eee; border: 1px solid #ccc; border-radius: 6px; text-align: center; line-height: 150px; font-size: 12px; color: #999;">
                                                No Photo
                                            </div>
                                        @endif
                                    </td>
                                    <td style="vertical-align: top;">
                                        <h3>{{ $num }}. {{ $alum->name }}</h3>
                                        <p><strong>Email:</strong> {{ $alum->personal_email }}</p>
                                        <p><strong>Phone:</strong> {{ $alum->phone }}</p>
                                        <p><strong>Degree:</strong> {{ $alum->degree }}</p>
                                        <p><strong>Intake Year:</strong> {{ $alum->intake_year }}</p>

                                        <div class="employment">
                                            <strong>{{ $alum->current_employed_pose }}</strong> at
                                            <strong>{{ $alum->current_company }}</strong><br>
                                            <small>Location: {{ $alum->company_location }}</small>
                                        </div>

                                        <p><strong>Job Description:</strong> {{ $alum->job_description }}</p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </td>

                <td>
                    @if ($pageAlumni->has(1))
                        @php
                            $alum = $pageAlumni->get(1);
                            $num = $pageIndex * 4 + 2;
                        @endphp
                        <div class="alumni-card">
                            <!-- same card markup as above -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 130px; vertical-align: top; padding-right: 10px;">
                                        @if ($alum->image && file_exists(public_path($alum->image)))
                                            <img src="{{ public_path($alum->image) }}" alt="Alumni Photo"
                                                style="width: 120px; height: auto; border-radius: 6px; border: 1px solid #ccc;">
                                        @else
                                            <div
                                                style="width: 120px; height: 150px; background: #eee; border: 1px solid #ccc; border-radius: 6px; text-align: center; line-height: 150px; font-size: 12px; color: #999;">
                                                No Photo
                                            </div>
                                        @endif
                                    </td>
                                    <td style="vertical-align: top;">
                                        <h3>{{ $alum->name }}</h3>
                                        <p><strong>Email:</strong> {{ $alum->personal_email }}</p>
                                        <p><strong>Phone:</strong> {{ $alum->phone }}</p>
                                        <p><strong>Degree:</strong> {{ $alum->degree }}</p>
                                        <p><strong>Intake Year:</strong> {{ $alum->intake_year }}</p>

                                        <div class="employment">
                                            <strong>{{ $alum->current_employed_pose }}</strong> at
                                            <strong>{{ $alum->current_company }}</strong><br>
                                            <small>Location: {{ $alum->company_location }}</small>
                                        </div>

                                        <p><strong>Job Description:</strong> {{ $alum->job_description }}</p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </td>
            </tr>

            <tr>
                <td>
                    @if ($pageAlumni->has(2))
                        @php
                            $alum = $pageAlumni->get(2);
                            $num = $pageIndex * 4 + 3;
                        @endphp
                        <div class="alumni-card">
                            <!-- card markup -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 130px; vertical-align: top; padding-right: 10px;">
                                        @if ($alum->image && file_exists(public_path($alum->image)))
                                            <img src="{{ public_path($alum->image) }}" alt="Alumni Photo"
                                                style="width: 120px; height: auto; border-radius: 6px; border: 1px solid #ccc;">
                                        @else
                                            <div
                                                style="width: 120px; height: 150px; background: #eee; border: 1px solid #ccc; border-radius: 6px; text-align: center; line-height: 150px; font-size: 12px; color: #999;">
                                                No Photo
                                            </div>
                                        @endif
                                    </td>
                                    <td style="vertical-align: top;">
                                        <h3>{{ $num }}. {{ $alum->name }}</h3>
                                        <p><strong>Email:</strong> {{ $alum->personal_email }}</p>
                                        <p><strong>Phone:</strong> {{ $alum->phone }}</p>
                                        <p><strong>Degree:</strong> {{ $alum->degree }}</p>
                                        <p><strong>Intake Year:</strong> {{ $alum->intake_year }}</p>

                                        <div class="employment">
                                            <strong>{{ $alum->current_employed_pose }}</strong> at
                                            <strong>{{ $alum->current_company }}</strong><br>
                                            <small>Location: {{ $alum->company_location }}</small>
                                        </div>

                                        <p><strong>Job Description:</strong> {{ $alum->job_description }}</p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </td>

                <td>
                    @if ($pageAlumni->has(3))
                        @php
                            $alum = $pageAlumni->get(3);
                            $num = $pageIndex * 4 + 4;
                        @endphp
                        <div class="alumni-card">
                            <!-- card markup -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width: 130px; vertical-align: top; padding-right: 10px;">
                                        @if ($alum->image && file_exists(public_path($alum->image)))
                                            <img src="{{ public_path($alum->image) }}" alt="Alumni Photo"
                                                style="width: 120px; height: auto; border-radius: 6px; border: 1px solid #ccc;">
                                        @else
                                            <div
                                                style="width: 120px; height: 150px; background: #eee; border: 1px solid #ccc; border-radius: 6px; text-align: center; line-height: 150px; font-size: 12px; color: #999;">
                                                No Photo
                                            </div>
                                        @endif
                                    </td>
                                    <td style="vertical-align: top;">
                                        <h3>{{ $num }}. {{ $alum->name }}</h3>
                                        <p><strong>Email:</strong> {{ $alum->personal_email }}</p>
                                        <p><strong>Phone:</strong> {{ $alum->phone }}</p>
                                        <p><strong>Degree:</strong> {{ $alum->degree }}</p>
                                        <p><strong>Intake Year:</strong> {{ $alum->intake_year }}</p>

                                        <div class="employment">
                                            <strong>{{ $alum->current_employed_pose }}</strong> at
                                            <strong>{{ $alum->current_company }}</strong><br>
                                            <small>Location: {{ $alum->company_location }}</small>
                                        </div>

                                        <p><strong>Job Description:</strong> {{ $alum->job_description }}</p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        {{-- page break after each page chunk --}}
        @if (!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>

</html>
