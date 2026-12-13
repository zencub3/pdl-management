<?php

namespace App\Services;

use App\Models\Pdl;
use setasign\Fpdi\Fpdi;

class PdlPdfService
{
    public function registration(Pdl $pdl): string
    {
        $path = storage_path(
            'app/private/templates/inmate-profile.pdf'
        );

        abort_unless(
            is_file($path),
            404,
            'Inmate profile template not found.'
        );

        $pdf = new Fpdi('P', 'mm', 'Legal');

        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false);
        $pdf->SetTitle("Inmate's Profile Sheet");

        $pdf->setSourceFile($path);

        $template = $pdf->importPage(1);
        $size = $pdf->getTemplateSize($template);

        $pdf->AddPage(
            $size['orientation'],
            [$size['width'], $size['height']]
        );

        $pdf->useTemplate(
            $template,
            0,
            0,
            $size['width'],
            $size['height']
        );

        abort_if(
            abs($size['width'] - 215.9) > 1 ||
            abs($size['height'] - 355.6) > 1,
            422,
            'The PDF template size does not match the field map.'
        );

        $pdf->SetTextColor(0, 0, 0);

        $admission = $pdl->admission_date;
        $birthday = $pdl->birth_date;

        /*
        |--------------------------------------------------------------------------
        | ADMISSION INFORMATION
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 64, 47.2, 24, 5.2, $admission?->format('F'));
        $this->field($pdf, 89.2, 47.2, 24, 5.2, $admission?->format('d'));
        $this->field($pdf, 114.5, 47.2, 23.5, 5.2, $admission?->format('Y'));

        $this->field($pdf, 64, 59, 74, 5.8, $pdl->committing_court);
        $this->field($pdf, 64, 65.5, 74, 4.2, $pdl->case_number);

        /*
        |--------------------------------------------------------------------------
        | PERSONAL DATA INFORMATION
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 10.5, 79.2, 34, 6.5, $pdl->surname);
        $this->field($pdf, 45.8, 79.2, 42, 6.5, $pdl->first_name);
        $this->field($pdf, 89, 79.2, 49, 6.5, $pdl->middle_name);
        $this->field($pdf, 139.5, 79.2, 34, 6.5, $pdl->nickname);
        $this->field($pdf, 174.6, 79.2, 29, 6.5, $pdl->extension_name);

        // Age and civil status

        $this->field($pdf, 45.8, 93, 17, 5.5, $pdl->age);
        $this->field($pdf, 89.1, 93, 24.5, 5.5, $pdl->civil_status);

        // Sex and number of children

        $this->field($pdf, 45.8, 99.5, 17, 5.5, $pdl->sex);
        $this->field($pdf, 45.8, 106, 17, 5.5, $pdl->number_of_children);

        // Birthday

        $this->field($pdf, 114.6, 99.5, 24, 5.5, $birthday?->format('F'));
        $this->field($pdf, 139.5, 99.5, 24, 5.5, $birthday?->format('d'));
        $this->field($pdf, 164.5, 99.5, 39, 5.5, $birthday?->format('Y'));

        // Birthplace

        $this->field($pdf, 114.6, 106, 89, 5.5, $pdl->birthplace);

        /*
        |--------------------------------------------------------------------------
        | FAMILY INFORMATION
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 10.5, 112.5, 52.5, 5.5, $pdl->spouse_name);
        $this->field($pdf, 64, 112.5, 74.5, 5.5, $pdl->father_name);
        $this->field($pdf, 139.5, 112.5, 64, 5.5, $pdl->mother_maiden_name);

        /*
        |--------------------------------------------------------------------------
        | BACKGROUND INFORMATION
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 46, 125.7, 92, 10.2, $pdl->permanent_address, 'L');

        $this->field($pdf, 164.5, 125.6, 39, 4.8, $pdl->religion);
        $this->field($pdf, 164.5, 131.2, 39, 4.8, $pdl->citizenship);

        $this->field($pdf, 46, 136.8, 92, 10, $pdl->educational_attainment);

        $this->field($pdf, 164.5, 136.8, 39, 10, $pdl->occupation);

        $this->field($pdf, 46, 147.9, 157, 4.5, $pdl->skills, 'L');

        /*
        |--------------------------------------------------------------------------
        | EMERGENCY CONTACT - FIRST ROW
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 46, 158.7, 42, 5, $pdl->emergency_contact_name);
        $this->field($pdf, 89, 158.7, 24.5, 5, $pdl->emergency_contact_relationship);
        $this->field($pdf, 114.6, 158.7, 49, 5, $pdl->emergency_contact_address);
        $this->field($pdf, 164.5, 158.7, 39, 5, $pdl->emergency_contact_number);

        /*
        |--------------------------------------------------------------------------
        | EMERGENCY CONTACT - SECOND ROW
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 46, 164.4, 42, 5, $pdl->emergency_contact_name_2);
        $this->field($pdf, 89, 164.4, 24.5, 5, $pdl->emergency_contact_relationship_2);
        $this->field($pdf, 114.6, 164.4, 49, 5, $pdl->emergency_contact_address_2);
        $this->field($pdf, 164.5, 164.4, 39, 5, $pdl->emergency_contact_number_2);

        /*
        |--------------------------------------------------------------------------
        | IDENTIFICATION AND MEDICAL INFORMATION
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 10.5, 170.1, 77.5, 6.5, $pdl->distinguishing_features, 'L');
        $this->field($pdf, 89, 170.1, 114, 6.5, $pdl->medical_information, 'L');

        /*
        |--------------------------------------------------------------------------
        | CRIMINAL RECORDS
        |--------------------------------------------------------------------------
        */

        $this->field($pdf, 10.5, 190.8, 77.5, 9, $pdl->charge_offense);
        $this->field($pdf, 89, 190.8, 49.5, 9, $pdl->place_of_arrest);
        $this->field($pdf, 139.5, 190.8, 64, 9, $pdl->committing_officer);

        $this->field($pdf, 10.5, 205.5, 128, 7, $pdl->arrest_circumstances, 'L');

        $this->field(
            $pdf,
            139.5,
            205.5,
            64,
            7,
            $pdl->arrest_datetime?->format('M d, Y h:i A')
        );

        $this->field($pdf, 46, 218.5, 42, 5.7, $pdl->previous_record);
        $this->field($pdf, 139.5, 218.5, 64, 5.7, $pdl->other_pending_case);

                /*
        |--------------------------------------------------------------------------
        | OFFICER INFORMATION
        |--------------------------------------------------------------------------
        */

        // Receiving Officer
        $this->field(
            $pdf, 139.02, 250.5, 65.15, 6,
            $pdl->receiving_officer
        );

        // Prepared / Interviewed by - Asst. Paralegal
        $this->field(
            $pdf, 9.98, 280.5, 53.45, 6,
            $pdl->interviewing_officer
        );

        // Verified / Reviewed by - Records Officer
        $this->field(
            $pdf, 139.02, 280.5, 65.15, 6,
            $pdl->reviewing_officer
        );

        // Certified Correct - Provincial Warden
        $this->field(
            $pdf, 63.43, 312.8, 75.59, 6,
            $pdl->provincial_warden
        );

        /*
        |--------------------------------------------------------------------------
        | DRAFT VERIFICATION NOTICE
        |--------------------------------------------------------------------------
        */

        // Replace the existing blank-template notice only.
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect(55, 349, 106, 5.8, 'F');

        $pdf->SetFont('Helvetica', '', 7);
        $pdf->SetXY(10, 349);

        $pdf->Cell(
            195.9,
            5,
            'GENERATED DRAFT - SUBJECT TO OFFICER VERIFICATION',
            0,
            0,
            'C'
        );

        return $pdf->Output('S');
    }

    /*
    |--------------------------------------------------------------------------
    | REUSABLE FIELD POPULATION METHOD
    |--------------------------------------------------------------------------
    */


/*
|--------------------------------------------------------------------------
| LOAD ORIGINAL PDF TEMPLATE
|--------------------------------------------------------------------------
*/

private function loadTemplate(string $filename): Fpdi
{
    $path = storage_path(
        'app/private/templates/' . $filename
    );

    abort_unless(
        is_file($path),
        404,
        'Document template not found.'
    );

    $pdf = new Fpdi('P', 'mm', 'Legal');

    $pdf->SetMargins(0, 0, 0);
    $pdf->SetAutoPageBreak(false);
    $pdf->SetTextColor(0, 0, 0);

    $pages = $pdf->setSourceFile($path);

    abort_unless(
        $pages === 1,
        422,
        'Unexpected document page count.'
    );

    $template = $pdf->importPage(1);
    $size = $pdf->getTemplateSize($template);

    abort_if(
        abs($size['width'] - 215.9) > 1 ||
        abs($size['height'] - 355.6) > 1,
        422,
        'Document dimensions do not match the field mapping.'
    );

    $pdf->AddPage(
        $size['orientation'],
        [$size['width'], $size['height']]
    );

    $pdf->useTemplate(
        $template,
        0,
        0,
        $size['width'],
        $size['height']
    );

    return $pdf;
}

/*
|--------------------------------------------------------------------------
| DRAFT VERIFICATION NOTICE
|--------------------------------------------------------------------------
*/

private function markDraft(Fpdi $pdf): void
{
    $pdf->SetFillColor(255, 255, 255);

    $pdf->Rect(60, 350, 96, 4.5, 'F');

    $pdf->SetFont('Helvetica', '', 7);
    $pdf->SetTextColor(0, 0, 0);

    $pdf->SetXY(10, 350);

    $pdf->Cell(
        195.9,
        4,
        'DRAFT - NOT VALID WITHOUT OFFICIAL VERIFICATION',
        0,
        0,
        'C'
    );
}

/*
|--------------------------------------------------------------------------
| PRISONER'S IMPRESSION SHEET
|--------------------------------------------------------------------------
*/

public function prisonersImpression(Pdl $pdl): string
{
    $pdf = $this->loadTemplate(
        'prisoners-impression.pdf'
    );

    $pdf->SetTitle("Prisoner's Impression Sheet");

    // Name of accused
    $this->field(
        $pdf, 18, 76, 73, 6,
        $pdl->full_name
    );

    // Criminal case number
    $this->field(
        $pdf, 153, 65, 28, 6,
        $pdl->case_number
    );

    // Charge or offense
    $this->field(
        $pdf, 114.5, 77, 66, 5.8,
        $pdl->charge_offense
    );

    // Date impression was taken
    $this->field(
        $pdf, 114.5, 278, 66, 6,
        $pdl->impression_date?->format('F d, Y')
    );

    // Assistant Paralegal
    $this->field(
        $pdf, 114.5, 288, 66, 6,
        $pdl->interviewing_officer
    );

    // Fingerprint sections remain blank.
    // Only genuine, authorized impressions may be used.

    $this->markDraft($pdf);

    return $pdf->Output('S');
}

/*
|--------------------------------------------------------------------------
| MANIPESTO NG DETENIDO
|--------------------------------------------------------------------------
*/

public function manifesto(Pdl $pdl): string
{
    $pdf = $this->loadTemplate(
        'manipesto-ng-detenido.pdf'
    );

    $pdf->SetTitle('Manipesto ng Detenido');

    // Detainee name
    $this->field(
        $pdf, 37.5, 65, 57, 5,
        $pdl->full_name
    );

    // Age
    $this->field(
        $pdf, 94.5, 65, 9, 5,
        $pdl->age
    );

    // Charge or offense
    $this->field(
        $pdf, 26, 91.5, 67, 6,
        $pdl->charge_offense
    );

    // Criminal case number
    $this->field(
        $pdf, 139, 91.5, 44, 6,
        $pdl->case_number
    );

    // Pending court
    $this->field(
        $pdf, 60, 103.5, 33, 6,
        $pdl->committing_court
    );

    // Actual signed date, if recorded
    $signedDate = $pdl->manifesto_signed_date;

    $this->field(
        $pdf, 93.5, 187, 11, 5,
        $signedDate?->format('d')
    );

    $this->field(
        $pdf, 116, 187, 22, 5,
        $signedDate?->format('F')
    );

    $this->field(
        $pdf, 150, 187, 22, 5,
        $signedDate?->format('Y')
    );

    // Provincial Warden
    $this->field(
        $pdf, 127.5, 272, 55.5, 6,
        $pdl->provincial_warden
    );

    // Legal counsel details
    $this->field(
        $pdf, 45, 284.5, 70, 5,
        $pdl->counsel_name,
        'L'
    );

    $this->field(
        $pdf, 32, 290, 83, 5,
        $pdl->counsel_roll_number,
        'L'
    );

    $this->field(
        $pdf, 32, 295, 83, 5,
        $pdl->counsel_ibp_number,
        'L'
    );

    $this->field(
        $pdf, 28, 300, 87, 5,
        $pdl->counsel_certification_date?->format('F d, Y'),
        'L'
    );

    // No signature or voluntary declaration is authenticated
    // merely by generating this document.

    $this->markDraft($pdf);

    return $pdf->Output('S');
}

/*
|--------------------------------------------------------------------------
| CERTIFICATE OF DETENTION
|--------------------------------------------------------------------------
*/

public function certificateOfDetention(Pdl $pdl): string
{
    $pdf = $this->loadTemplate(
        'certificate-of-detention.pdf'
    );

    $pdf->SetTitle('Certificate of Detention');

    // Name of accused
    $this->field(
        $pdf, 65.5, 90.5, 52, 6,
        $pdl->full_name
    );

    // Age
    $this->field(
        $pdf, 117.5, 90.5, 8.5, 6,
        $pdl->age
    );

    // Criminal case number
    $this->field(
        $pdf, 31.5, 99, 13, 5.5,
        $pdl->case_number
    );

    // Charge or offense
    $this->field(
        $pdf, 52, 99, 80, 5.5,
        $pdl->charge_offense
    );

    // Committing court
    $this->field(
        $pdf, 147.5, 99, 29, 5.5,
        $pdl->committing_court
    );

    // Actual commitment date
    $this->field(
        $pdf, 119.5, 106, 34.5, 5.5,
        $pdl->commitment_date?->format('F d, Y')
    );

    // Proposed issuance date for this draft
    $this->field(
        $pdf, 45, 124.5, 54, 6,
        now()->format('F d, Y')
    );

    // Records Officer-Designate
    $this->field(
        $pdf, 133, 147, 44, 6,
        $pdl->reviewing_officer
    );

    // Administrative Officer II
    $this->field(
        $pdf, 133, 185, 44, 6,
        $pdl->administrative_officer
    );

    // Provincial Warden
    $this->field(
        $pdf, 133, 223, 44, 6,
        $pdl->provincial_warden
    );

    $this->markDraft($pdf);

    return $pdf->Output('S');
}


    private function field(
        Fpdi $pdf,
        float $x,
        float $y,
        float $width,
        float $height,
        mixed $value,
        string $align = 'C'
    ): void {

        if ($value === null || $value === '') {
            return;
        }

        $text = trim((string) $value);

        if ($text === '') {
            return;
        }

        $text = preg_replace('/\s+/u', ' ', $text);

        $encoded = iconv(
            'UTF-8',
            'Windows-1252',
            $text
        );

        abort_if(
            $encoded === false,
            422,
            'A document field contains unsupported characters.'
        );

        $fontSize = 9;
        $availableWidth = $width - 2;

        /*
        | Automatically resize and wrap text without
        | allowing it to overflow into neighboring fields.
        */

        while ($fontSize >= 6) {

            $pdf->SetFont('Helvetica', '', $fontSize);

            $lineHeight = $fontSize * 0.42;

            $lines = $this->wrapText(
                $pdf,
                $encoded,
                $availableWidth
            );

            $totalHeight = count($lines) * $lineHeight;

            if ($totalHeight <= $height) {

                $startY = $y + (($height - $totalHeight) / 2);

                foreach ($lines as $index => $line) {

                    $pdf->SetXY(
                        $x,
                        $startY + ($index * $lineHeight)
                    );

                    $pdf->Cell(
                        $width,
                        $lineHeight,
                        $line,
                        0,
                        0,
                        $align
                    );
                }

                return;
            }

            $fontSize -= 0.25;
        }

        abort(
            422,
            'A document field is too long for the original form. Review the record before printing.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEXT WRAPPING
    |--------------------------------------------------------------------------
    */

    private function wrapText(
        Fpdi $pdf,
        string $text,
        float $width
    ): array {

        $words = explode(' ', $text);

        $lines = [];
        $currentLine = '';

        foreach ($words as $word) {

            $candidate = $currentLine === ''
                ? $word
                : $currentLine . ' ' . $word;

            if ($pdf->GetStringWidth($candidate) <= $width) {

                $currentLine = $candidate;
                continue;
            }

            if ($currentLine !== '') {

                $lines[] = $currentLine;
                $currentLine = '';
            }

            // Handle long individual words.
            while ($pdf->GetStringWidth($word) > $width) {

                $chunk = '';

                while ($word !== '') {

                    $character = substr($word, 0, 1);

                    if (
                        $pdf->GetStringWidth($chunk . $character)
                        > $width
                    ) {
                        break;
                    }

                    $chunk .= $character;
                    $word = substr($word, 1);
                }

                abort_if(
                    $chunk === '',
                    422,
                    'Unable to fit document text.'
                );

                $lines[] = $chunk;
            }

            $currentLine = $word;
        }

        if ($currentLine !== '') {
            $lines[] = $currentLine;
        }

        return $lines;
    }
}
