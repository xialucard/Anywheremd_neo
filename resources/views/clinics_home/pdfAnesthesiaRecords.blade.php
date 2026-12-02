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
            font-size:8pt;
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
            <td style="width: 50%; padding: 5px; border: 1px solid black; background-color: #000; color: #fff; text-align: center;" colspan="5">Anesthesia Record</td>
        </tr>
        <tr>
            <td style="width: 50%; padding: 5px; border: 1px solid black; width: 2.5in;"><strong>Patient Name:</strong><br>{{ $datum->patient->name }}</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black; width: .5in;"><strong>Age:</strong><br>{{ floor((strtotime($datum->bookingDate) - strtotime($datum->patient->birthdate))/(60*60*24*365.25)) }}</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black; width: 1in;"><strong>Sex:</strong><br>{{ $datum->patient->gender }}</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black; width: 1.5in;"><strong>ASA:</strong><br>1 2 3 4 5 6 E</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black; width: 1in;"><strong>Date:</strong><br>{{ $datum->bookingDate }}</td>
        </tr>
        <tr>
            <td style="width: 50%; padding: 5px; border: 1px solid black;" colspan="2"><strong>Procedure:</strong><br>{{ $datum->procedure_details }}</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black;" colspan="3"><strong>Surgeon/s:</strong><br>&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 50%; padding: 5px; border: 1px solid black;"><strong>Preoperative Diagnosis:</strong><br>&nbsp;</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black;" colspan="2"><strong>Operative Diagnosis:</strong><br>&nbsp;</td>
            <td style="width: 50%; padding: 5px; border: 1px solid black;" colspan="2"><strong>Anesthesiologist:</strong><br>&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 50%; padding: 5px; border: 1px solid black; background-color: #000; color: #fff; text-align: left;" colspan="5">Preoperative Evaluation</td>
        </tr>
        <tr>
            <td colspan="5" style="width: 100%; vertical-align: top;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 15%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>SYSTEM:</strong></td>
                        <td style="width: 5%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Comment/s:</strong></td>
                        <td style="width: 25%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Personal/Social History:</strong></td>
                        <td style="width: 25%; padding: 5px; border: 1px solid black; vertical-align: top;" rowspan="2">
                            <strong>Preoperative Vital Signs:</strong><br>
                            BP: __/__<br>
                            PR: __BPM<br>
                            RR: __CPM<br>
                            SPO2: __% at __<br>  
                        </td>
                        <td style="width: 5%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Height:</strong></td>
                        <td style="width: 5%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>Weight:</strong></td>
                        <td style="width: 5%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>BMI:</strong></td>
                        <td style="width: 5%; padding: 5px; border: 1px solid black; vertical-align: top;"><strong>NPO:</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Respiratory<br>
                            _Asthma _URI<br>
                            _Bronchitis _SOB<br>
                            _COPD _Pneumonia<br>
                            _Onthopnea
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">:Unremarkable</td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Smoke: Y/N<br>
                            If Yes, # of packs/years: <br>
                            Alcohol: Y/N<br>
                            Illegal Substance: Y/N
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;" colspan="4">
                            <strong>Allergies:</strong><br>
                            ____Medications:___________<br>
                            ____Food:_________________<br>
                            ____Others:________________<br>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Cardiovascular<br>
                            _Hypertension _Infract<br>
                            _Ang ECF _Valvular<br>
                            _Angina _Problem<br>
                            _CHF _HRD<br>
                            _Murmur _Pacemaker Use
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">:Unremarkable</td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            OB History:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;_NA<br>
                            LMP: <br>
                            Contraceptive Use: <br>
                            Others:
                        </td>
                        <td style="border: 1px solid black; vertical-align: top;" colspan="5">
                            <strong>Diagnostics:</strong><br>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        HGB:<br>
                                        HCT:<br>
                                        Platelets:<br>
                                    </td>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        ECG:<br>
                                        CXR:<br>
                                    </td>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        Bleeding Parameters:<br>
                                        PT:<br>
                                        PA:<br>
                                        INR:<br>
                                        APTT:                                    
                                    </td>
                                </tr>
                            </table>        
                       </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Hepatic/Gastrointestinal<br>
                            _Diarhea _Ulcer<br>
                            _GERD _Bowel Obstruction<br>
                            _Vomiting _Jaundice
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">:Unremarkable</td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;" rowspan="4">
                            Physincal Exam:<br>
                            General Appearance:&nbsp;_E/N<br>
                            Skin/HEENT:&nbsp;_E/N<br>
                            Chest/Lungs:&nbsp;_E/N<br>
                            Cardiovascular:&nbsp;_E/N<br>
                            Respiratory:&nbsp;_E/N<br>
                            Abdomen:&nbsp;_E/N<br>
                            Extremities:&nbsp;_E/N<br>
                            Airway:<br>
                            Malimpati: 1 2 3 4 <br>
                            Teeth:<br>
                            _Complete<br>
                            _Incomplete<br>
                            _Edentulous<br>
                            TM Distance: _cm<br>
                            Neck ROM: _cm<br>
                            Others:                           
                        </td>
                        <td style="border: 1px solid black; vertical-align: top;" colspan="5">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 50%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Medical Risk Assessment:</strong><br>
                                        Cardio:______<br>
                                        Pulmonary:______<br>
                                        Others:______<br>
                                        Done By:_________________M.D.<br>
                                       
                                    </td>
                                    <td style="width: 50%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Anesthetic Plan:</strong><br>
                                        __GETA&nbsp;&nbsp;__GA-Regoinal<br>
                                        __GA-IV&nbsp;&nbsp;__SAB<br>
                                        __IV Sedation&nbsp;&nbsp;__Epidural
                                    </td>
                                    
                                </tr>
                            </table>        
                       </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Renal/Endocrine<br>
                            _CKD _Hyperthyroidism<br>
                            _AKI _Hypothyroidism<br>
                            _TLDM _T2DM
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">:Unremarkable</td>
                        <td style="border: 1px solid black; vertical-align: top; text-align: center;" colspan="5">
                            Anesthesia Preoperative Assessment Done By:<br>
                            _____________________________M.D.<br>
                            Signature over Printed Name<br>
                            Date:____________________
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Neuromasculoskeletal<br>
                            _CVA/Stroke/TIA _LOC<br>
                            _Paresthesia _Paresthesia<br>
                            _Paralysis _Seizure<br>
                            _Headache
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">:Unremarkable</td>
                        <td style="border: 1px solid black; vertical-align: top;" colspan="5">
                            <strong>INTRAOPERATIVE</strong><br>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Anesthesia Technique</strong><br>
                                        __GETA<br>
                                        __GA-IV<br>
                                        __IV Sedation<br>
                                        __GA-Regional<br>
                                        __Others
                                    </td>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Premedication/s</strong><br>
                                        1.<br>
                                        2.<br>
                                        3.<br>
                                        4.<br>
                                    </td>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Induction and Maintenance</strong><br>                                
                                    </td>
                                </tr>
                            </table>        
                       </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">
                            Others<br>
                            _Anemia<br>
                            _Bleeding Tendency<br>
                            _Hemophilia
                        </td>
                        <td style="padding: 5px; border: 1px solid black; vertical-align: top;">:Unremarkable</td>
                        <td style="border: 1px solid black; vertical-align: top;" colspan="5">
                            <strong>INTRAOPERATIVE</strong><br>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Medication/s</strong><br>
                                        1.<br>
                                        2.<br>
                                        3.<br>
                                        4.<br>
                                        5.<br>
                                        6.<br>
                                    </td>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>O2</strong><br>
                                        __Nasal Cannula @ ___<br>
                                        __Face Mask<br>
                                        __Orotracheal Tube<br>
                                        __Nasotracheal Tube<br>
                                    </td>
                                    <td style="width: 33.33%; padding: 5px; border: 1px solid black; vertical-align: top;">
                                        <strong>Condition of Patient on Departure from OR</strong><br>
                                        __Good<br>
                                        __Fair<br>
                                        __Poor<br>
                                        __Guarded<br>
                                        To<br>
                                        __Recovery Room<br>
                                        __May go home<br>                                
                                    </td>
                                </tr>
                            </table>        
                       </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="padding: 5px; border: 1px solid black; background-color: #000; color: #fff; text-align: center;" colspan="44">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 20%; padding: 5px; border: 1px solid black;" rowspan="2" colspan="2">
                Time<br>
                O2 (LPM)
            </td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 20%; padding: 5px; border: 1px solid black;" colspan="2">
                Sevoflurane
            </td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 20%; padding: 5px; border: 1px solid black; vertical-align: top;" rowspan="3" colspan="2">
                Fluids
            </td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 20%; padding: 5px; border: 1px solid black; vertical-align: top;" colspan="2">
                SPO2
            </td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 20%; padding: 5px; border: 1px solid black; vertical-align: top;" colspan="2">
                ECG
            </td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 20%; padding: 5px; border: 1px solid black; vertical-align: top;" colspan="2">
                ETCO2
            </td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="width: 12%; padding: 5px; border: 1px solid black; vertical-align: top;" rowspan="22">
                Baseline<br>
                Vitals Signs:<br><br>
                BP<br>
                PR<br>
                RR<br>
                SpO2<br><br>
                Anes Start:<br><br>
                Anes End:<br><br>
                OR Start:<br><br>
                OR End:<br><br>
                X-Anes&nbsp;Start:<br><br>
                _OR Start:<br><br>
                _OR End:<br><br>

            </td>
            <td style="width: 8%; padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">200</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">180</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">160</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">140</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">120</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">800</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">60</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">60</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">40</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">20</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black; vertical-align: bottom;" rowspan="2">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
        <tr>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
            <td style="padding: 5px; border: 1px solid black;">&nbsp;</td>
        </tr>
    </table>
</body>

