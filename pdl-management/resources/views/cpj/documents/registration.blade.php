<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="referrer" content="no-referrer">

    <title>Inmate's Profile Sheet - {{ $pdl->pdl_number }}</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            background: #e2e8f0;
            margin: 0;
            font-family: Arial, sans-serif;
            color: black;
            font-size: 11px;
        }

        .toolbar {
            background: #0f172a;
            color: white;
            padding: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .toolbar a,
        .toolbar button {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid white;
            background: #1e3a5f;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .paper {
            width: 8.5in;
            max-width: 100%;
            min-height: 14in;
            background: white;
            margin: 24px auto;
            padding: 10mm;
            box-shadow: 0 3px 15px #00000020;
        }

        .header {
            text-align: center;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .header p {
            margin: 0;
        }

        .institution {
            font-size: 15px;
            font-weight: bold;
        }

        .document-title {
            font-size: 19px;
            font-weight: bold;
            text-align: center;
            margin: 16px 0;
        }

        .draft {
            text-align: center;
            font-weight: bold;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 8px;
        }

        td, th {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .section {
            text-align: center;
            background: #eeeeee;
            font-weight: bold;
            font-size: 12px;
        }

        .label {
            font-size: 10px;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        .value {
            font-weight: bold;
            white-space: pre-wrap;
            min-height: 14px;
        }

        .center {
            text-align: center;
        }

        .signature-line {
            border-bottom: 1px solid black;
            min-height: 28px;
            margin-top: 12px;
        }

        .photo-box {
            height: 105px;
            border: 1px solid black;
            text-align: center;
            padding-top: 10px;
        }

        .certification {
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            margin: 12px 0;
        }

        .footer {
            border-top: 1px solid black;
            text-align: center;
            padding-top: 8px;
            margin-top: 12px;
            font-size: 10px;
        }

        .notice {
            max-width: 8.5in;
            margin: 15px auto;
            padding: 15px;
            background: #fff7ed;
            border: 1px solid #fdba74;
            font-size: 13px;
        }

        @page {
            size: legal portrait;
            margin: 10mm;
        }

        @media print {

            html, body {
                width: auto;
                background: white;
                margin: 0;
                padding: 0;
            }

            .toolbar,
            .notice {
                display: none !important;
            }

            .paper {
                width: 100%;
                max-width: none;
                min-height: 0;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            table {
                break-inside: auto;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .signature-block {
                break-inside: avoid;
            }

            .section {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

    </style>

</head>

<body>

<div class="toolbar">

    <a href="{{ route('cpj.documents.index') }}">
        Back to Document Generator
    </a>

    <a href="{{ route('cpj.pdls.show', $pdl) }}">
        View PDL Profile
    </a>

    <button type="button" onclick="window.print()">
        Print Registration Form / Save as PDF
    </button>

</div>

<div class="notice">
    Review all information before printing.
    Fields not yet recorded remain blank.
    Signatures, criminal information and certifications
    must be completed and verified by authorized personnel.
</div>

<div class="paper">

    <div class="header">

        <p>Republic of the Philippines</p>

        <p>PROVINCE OF CAGAYAN</p>

        <p>PROVINCIAL WARDENS OFFICE</p>

        <p class="institution">
            CAGAYAN PROVINCIAL JAIL
        </p>

        <p>Tuguegarao City, Cagayan</p>

    </div>

    <div class="document-title">
        Inmate's Profile Sheet
    </div>

    <div class="draft">
        DRAFT — FOR VERIFICATION
    </div>

    <table>

        <tr>
            <td colspan="2">
                <span class="label">Admission Date:</span>

                <div class="value">
                    {{ $pdl->admission_date?->format('F d, Y') }}
                </div>
            </td>

            <td>
                <span class="label">PDL Number:</span>

                <div class="value">
                    {{ $pdl->pdl_number }}
                </div>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <span class="label">Committing Court:</span>

                <div class="value">
                    {{ $pdl->committing_court }}
                </div>
            </td>

            <td>
                <span class="label">Case Number:</span>
                <div class="value"></div>
            </td>
        </tr>

    </table>

    <table>

        <tr>
            <th colspan="5" class="section">
                Personal Data Information
            </th>
        </tr>

        <tr>
            <td>
                <span class="label">Surname</span>
                <div class="value">{{ $pdl->surname }}</div>
            </td>

            <td>
                <span class="label">First Name</span>
                <div class="value">{{ $pdl->first_name }}</div>
            </td>

            <td>
                <span class="label">Middle Name</span>
                <div class="value">{{ $pdl->middle_name }}</div>
            </td>

            <td>
                <span class="label">Nickname</span>
                <div class="value">{{ $pdl->nickname }}</div>
            </td>

            <td>
                <span class="label">Ext. Name</span>
                <div class="value">{{ $pdl->extension_name }}</div>
            </td>
        </tr>

        <tr>

            <td>
                <span class="label">Age</span>
                <div class="value">{{ $pdl->age }}</div>
            </td>

            <td>
                <span class="label">Status</span>
                <div class="value">{{ $pdl->civil_status }}</div>
            </td>

            <td colspan="3">
                <span class="label">Birthday</span>

                <div class="value">
                    {{ $pdl->birth_date?->format('F d, Y') }}
                </div>
            </td>

        </tr>

        <tr>

            <td>
                <span class="label">Sex</span>
                <div class="value">{{ $pdl->sex }}</div>
            </td>

            <td>
                <span class="label">No. of Children</span>

                <div class="value">
                    {{ $pdl->number_of_children }}
                </div>
            </td>

            <td colspan="3">
                <span class="label">Birthplace</span>
                <div class="value">{{ $pdl->birthplace }}</div>
            </td>

        </tr>

    </table>

    <table>

        <tr>

            <td>
                <span class="label">Spouse Name</span>
                <div class="value">{{ $pdl->spouse_name }}</div>
            </td>

            <td>
                <span class="label">Father's Name</span>
                <div class="value">{{ $pdl->father_name }}</div>
            </td>

            <td>
                <span class="label">Mother's Maiden Name</span>

                <div class="value">
                    {{ $pdl->mother_maiden_name }}
                </div>
            </td>

        </tr>

        <tr>

            <td rowspan="2" colspan="2">

                <span class="label">Permanent Address</span>

                <div class="value">
                    {{ $pdl->permanent_address }}
                </div>

            </td>

            <td>
                <span class="label">Religion</span>
                <div class="value">{{ $pdl->religion }}</div>
            </td>

        </tr>

        <tr>

            <td>
                <span class="label">Citizenship</span>
                <div class="value">{{ $pdl->citizenship }}</div>
            </td>

        </tr>

        <tr>

            <td colspan="2">

                <span class="label">
                    Highest Educational Attainment
                </span>

                <div class="value">
                    {{ $pdl->educational_attainment }}
                </div>

            </td>

            <td>
                <span class="label">Occupation</span>
                <div class="value">{{ $pdl->occupation }}</div>
            </td>

        </tr>

        <tr>

            <td colspan="3">
                <span class="label">Skills</span>
                <div class="value">{{ $pdl->skills }}</div>
            </td>

        </tr>

    </table>

    <table>

        <tr>
            <th colspan="4" class="section">
                Contact Person In Case of Emergency
            </th>
        </tr>

        <tr>

            <td>
                <span class="label">Name</span>

                <div class="value">
                    {{ $pdl->emergency_contact_name }}
                </div>
            </td>

            <td>
                <span class="label">Relationship</span>

                <div class="value">
                    {{ $pdl->emergency_contact_relationship }}
                </div>
            </td>

            <td>
                <span class="label">Address</span>

                <div class="value">
                    {{ $pdl->emergency_contact_address }}
                </div>
            </td>

            <td>
                <span class="label">Contact Number</span>

                <div class="value">
                    {{ $pdl->emergency_contact_number }}
                </div>
            </td>

        </tr>

    </table>

    <table>

        <tr>

            <td>

                <div class="value" style="min-height:35px;">
                    {{ $pdl->distinguishing_features }}
                </div>

                <div class="center">
                    Prominent Distinguishing Facial Features
                </div>

            </td>

            <td>

                <div class="value" style="min-height:35px;">
                    {{ $pdl->medical_information }}
                </div>

                <div class="center">
                    Complain Illness / Medical Record
                </div>

            </td>

        </tr>

    </table>

    <table>

        <tr>
            <th colspan="3" class="section">
                Criminal Records / Visitors Allowed
            </th>
        </tr>

        <tr>

            <td>
                <span class="label">Charge / Offense</span>
                <div class="value"></div>
            </td>

            <td>
                <span class="label">Place of Arrest</span>
                <div class="value"></div>
            </td>

            <td>
                <span class="label">Committing Officer</span>
                <div class="value"></div>
            </td>

        </tr>

        <tr>

            <td colspan="2">
                <span class="label">
                    Circumstances Surrounding Arrest
                </span>

                <div class="value"></div>
            </td>

            <td>
                <span class="label">Date and Time Arrest</span>
                <div class="value"></div>
            </td>

        </tr>

        <tr>

            <td>
                <span class="label">Previous Record</span>
                <div class="value"></div>
            </td>

            <td>
                <span class="label">Other Pending Case</span>
                <div class="value"></div>
            </td>

            <td>
                <span class="label">Visitors Allowed</span>
                <div class="value"></div>
            </td>

        </tr>

    </table>

    <div class="signature-block">

        <p class="certification">
            I CERTIFY THAT ALL INFORMATION GIVEN BY ME
            ARE TRUE AND CORRECT
        </p>

        <table>

            <tr>

                <td>
                    <div class="photo-box">
                        Thumb Mark
                    </div>
                </td>

                <td>
                    <div class="photo-box">
                        Picture
                    </div>
                </td>

                <td class="center">

                    <div class="signature-line"></div>

                    Signature of Accused

                    <div class="signature-line"></div>

                    Receiving Officer

                </td>

            </tr>

        </table>

        <table>

            <tr>

                <td>

                    Prepared / Interviewed by:

                    <div class="signature-line"></div>

                    <p class="center">
                        {{ $pdl->creator?->name }}
                    </p>

                </td>

                <td>

                    Verified / Reviewed by:

                    <div class="signature-line"></div>

                    <p class="center">
                        Authorized Reviewing Officer
                    </p>

                </td>

            </tr>

        </table>

        <div class="center">

            Certified Correct:

            <div style="width:220px;margin:auto;">

                <div class="signature-line"></div>

                Provincial Warden

            </div>

        </div>

    </div>

    <div class="footer">

        OFFICE OF THE PROVINCIAL WARDEN

        <br>

        Tuguegarao City

        <br>

        cpj@cagayan.gov.ph

    </div>

</div>

</body>

</html>
