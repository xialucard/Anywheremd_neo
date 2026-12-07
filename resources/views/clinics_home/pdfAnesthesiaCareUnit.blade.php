@php
    unset($referal_conso);
    // $referal_conso = array();
    if(isset($datum->clinic->id))
        $clinicDat = $datum->clinic->id;
    if(isset($datum->doctor->id))
        $doctorDat = $datum->doctor->id;
    $key = false;
    if(isset($datum->parent_consultation)){
        $referal_conso = $datum;
        $datum = $datum->parent_consultation;
        $key = true;
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ 'hd_' . $datum->id . '-' . $datum->treatment_number }}.pdf</title>
    <style>
        body {
            font-size:12pt;
            font-family: Arial, Helvetica, sans-serif;
        }
        p {
            padding: 3px;
            margin: 0px;
        }
        .item {
            display: inline-block;
            padding: 5px;
            margin: 0px;
            font-weight: bold;
            /* border: 1px solid black; */
            vertical-align: top; /* Important for alignment */
        }
        .form-check {
            display: inline-block;
            font-size:6pt;
            padding: 0px 3px;
            margin: 0px;
            vertical-align: top; /* Important for alignment */
        }
        .form-check-not-inline {
            font-size:6pt;
            padding: 0px 3px;
            margin: 0px;
            vertical-align: top; /* Important for alignment */
        }
        input[type="checkbox"] {
            vertical-align: middle; /* Aligns the checkbox vertically with the middle of the label text */
        }
        input[type="radio"] {
            vertical-align: middle; /* Aligns the radio vertically with the middle of the label text */
        }
        label {
            vertical-align: middle; /* Ensures the label also aligns with the middle */
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
     <div>
        @if(isset($referal_conso->clinic->letterhead_pic) && $referal_conso->clinic->letterhead_pic != '')
            <img src="{{ public_path('storage/printable_forms_files/' . $referal_conso->clinic->letterhead_pic) }}" alt="" style="width:7.4in; margin-bottom:5px">
        @elseif(!isset($referal_conso) && $datum->clinic->letterhead_pic)
            <img src="{{ public_path('storage/printable_forms_files/' . $datum->clinic->letterhead_pic) }}" alt="" style="width:7.4in; margin-bottom:5px">
        @else
        <div class="item" style="width: 3in; height:90px">
            <h1 style="margin-bottom: 5px">{{ isset($referal_conso->clinic->name) ? $referal_conso->clinic->name : (!isset($referal_conso) ? $datum->clinic->name : '') }}</h1>
        </div>
        <div class="item" style="width: 4in; height:90px">
            <p>{{ isset($referal_conso->clinic->address) ? $referal_conso->clinic->address : (!isset($referal_conso) ? $datum->clinic->address : '') }}</p>
            <p>Contact Numbers:{{ isset($referal_conso->clinic->tel) ? $referal_conso->clinic->tel : (!isset($referal_conso) ? $datum->clinic->tel : '') }}/{{ isset($referal_conso->clinic->mobile_no) ? $referal_conso->clinic->mobile_no : (!isset($referal_conso) ? $datum->clinic->mobile_no : '') }}</p>
        </div>
        @endif
    </div>
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 40%; padding: 5px; border: 1px solid black;">
                <strong>Surgeon:</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">
                <strong>Anesthesiologist:</strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" rowspan="2">&nbsp;</td>
            <td style="width: 30%; padding: 5px; border: 1px solid black;">
                <strong>Scrub Nurse:</strong>
            </td>
            <td style="width: 30%; padding: 5px; border: 1px solid black;">
                <strong>Circulating Nurse:</strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">
                <strong>Time In:</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black;">
                <strong>Time Out:</strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">
                <strong>Airway Upon Admission:</strong><br>
                __ Nasal Cannula<br>
                __ 02 Face Mask<br>
                __ Oral Airway<br>
                __ Nasal Airway<br>
                __ Others:
            </td>
            <td style="padding: 5px; border: 1px solid black; vertical-align: top;" colspan="2">
                <strong>Condition Upon Admission:</strong><br>
                __ Comfortable&nbsp;&nbsp;&nbsp;__ Restless&nbsp;&nbsp;&nbsp;&nbsp;__ In Pain&nbsp;&nbsp;&nbsp;__ Others:<br>
                <strong>Accompanied to PACU by:</strong><br>
                Anesthetic Technique:<br>
                Procedure Performed:<br>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="3">
                <strong>Initial Vital Signs:</strong>&nbsp;&nbsp;&nbsp;BP: ______&nbsp;&nbsp;&nbsp;PR: ______&nbsp;&nbsp;&nbsp;RR: ______&nbsp;&nbsp;&nbsp;Temp: ______&nbsp;&nbsp;&nbsp;SPO2: ______
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; text-align: center;" colspan="3">
                <strong>Discharge Criteria</strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; text-align: center;" colspan="3">
                <strong>MODIFIED BROMAGE - FOR REGIONAL ANESTHESIA</strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Complete block – Unable to move feet and knees</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">1</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Almost complete block – Able to move feet only</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">2</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Partial block – Just able to move knees</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">3</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Detectable weakness of hip flexion (In between 3 & 5)</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">4</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">No detectable weakness of hip flexion while supine</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">5</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Able to perform partial knee bend</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">6</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; text-align: center;" colspan="3">
                <strong>ALDRETE SCORE</strong>
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">
                <strong>ACTIVITY</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Able to move 4 extremities voluntarily or on command</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">2</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Able to move 2 extremities voluntarily or on command</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">1</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Unable to control or move extremities</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">0</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">
                <strong>RESPIRATION</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Able to do deep breathing or cough freely</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">2</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Dyspneic, shallow, or limited breathing</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">1</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Apneic</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">0</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">
                <strong>CIRCULATION</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">BP < 20% pre-anesthesia level</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">2</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">BP 20-50% pre-anesthesia level</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">1</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">BP >50% pre-anesthesia level</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">0</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">
                <strong>CONSCIOUSNESS</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Fully awake</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">2</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Arousable on calling</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">1</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Not responding</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">0</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">
                <strong>O2 SATURATION</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Able to maintain O2 saturation => 94% at room air</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">2</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">Needs O2 inhalation to maintain O2 saturation > 90%</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">1</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;" colspan="2">O2 saturation < 90% even with O2 supplementation</td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">0</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; text-align: right;" colspan="2">
                <strong>Total</strong>
            </td>
            <td style="padding: 5px; border: 1px solid black; text-align: center;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; text-align: center;" colspan="3">
                <strong>A MINIMUM TOTAL SCORE OF 8 IS REQUIRED FOR DISCHARGE.</strong>
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="width:20%; padding: 5px; border: 1px solid black; text-align: center;">No Pain<br>1</td>
            <td style="width:20%; padding: 5px; border: 1px solid black; text-align: center;">Mild Pain<br>2</td>
            <td style="width:20%; padding: 5px; border: 1px solid black; text-align: center;">Moderate Pain<br>3</td>
            <td style="width:20%; padding: 5px; border: 1px solid black; text-align: center;">Severe Pain<br>4</td>
            <td style="width:20%; padding: 5px; border: 1px solid black; text-align: center;">Worst Pain<br>5</td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="width:25%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Patient Name</strong></td>
            <td style="width:25%; padding: 5px; border: 1px solid black;"><strong>Last Name:</strong><br>{{ $datum->patient->l_name }}</td>
            <td style="width:25%; padding: 5px; border: 1px solid black;"><strong>First Name:</strong><br>{{ $datum->patient->f_name }}</td>
            <td style="width:25%; padding: 5px; border: 1px solid black;"><strong>Middle Name:</strong><br>{{ $datum->patient->m_name }}</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; text-align: center;" colspan="4"><strong>Attending Physician:</strong></td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Room Number:</strong></td>
            <td style="padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Hospital Number:</strong></td>
            <td style="padding: 5px; border: 1px solid black;"><strong>Age/Gender:</strong><br>{{ floor((strtotime($datum->bookingDate) - strtotime($datum->patient->birthdate))/(60*60*24*365.25)) }}/{{ $datum->patient->gender }}</td>
            <td style="padding: 5px; border: 1px solid black;"><strong>BOD:</strong><br>{{ $datum->patient->birthdate }}</td>
        </tr>
    </table>
</body>

