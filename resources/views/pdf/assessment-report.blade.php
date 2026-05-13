<html>
<head>
<style>
    /* DOMPDF compatible styles - simple and clean */
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 20px;
        background: #ffffff;
        color: #333333;
        font-size: 12px;
        line-height: 1.4;
    }

    .pdf-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 30px;
    }

    /* Header */
    .pdf-header {
        text-align: center;
        padding: 20px 0;
        border-bottom: 3px solid #E85D2C;
        margin-bottom: 20px;
    }

    .pdf-header h1 {
        color: #E85D2C;
        font-size: 24px;
        margin: 0 0 5px 0;
        font-weight: bold;
    }

    .pdf-header p {
        color: #666;
        font-size: 12px;
        margin: 3px 0;
    }

    /* Patient Info Table */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        background: #f8f8f8;
    }

    .info-table td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    .info-label {
        font-weight: bold;
        width: 120px;
        background: #f0f0f0;
    }

    .info-value {
        color: #333;
    }

    /* Section Headers */
    .section-title {
        color: #E85D2C;
        font-size: 18px;
        font-weight: bold;
        margin: 25px 0 15px 0;
        padding-bottom: 5px;
        border-bottom: 2px solid #E85D2C;
    }

    /* Risk Badge */
    .risk-badge {
        display: inline-block;
        padding: 8px 25px;
        border-radius: 25px;
        font-weight: bold;
        font-size: 14px;
        margin: 10px 0;
        text-align: center;
    }

    .risk-low {
        background-color: #10b981;
        color: white;
    }

    .risk-moderate {
        background-color: #f59e0b;
        color: white;
    }

    .risk-high {
        background-color: #dc2626;
        color: white;
    }

    /* Score Cards - using table for DOMPDF compatibility */
    .score-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }

    .score-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: center;
    }

    .score-table .score-label {
        background: #f5f5f5;
        font-weight: 600;
    }

    .score-table .score-value {
        color: #E85D2C;
        font-size: 20px;
        font-weight: bold;
    }

    /* Symptom Categories Table */
    .symptom-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }

    .symptom-table th {
        background: #E85D2C;
        color: white;
        padding: 10px;
        text-align: left;
        font-size: 12px;
    }

    .symptom-table td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    .symptom-table tr:nth-child(even) {
        background: #f9f9f9;
    }

    /* Severity Badges */
    .severity-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: bold;
        color: white;
    }

    .sev-none {
        background-color: #10b981;
    }

    .sev-mild {
        background-color: #f59e0b;
    }

    .sev-moderate {
        background-color: #f97316;
    }

    .sev-severe {
        background-color: #dc2626;
    }

    /* Columbia Results */
    .columbia-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
        background: #f9f9f9;
    }

    .columbia-table td {
        padding: 12px;
        border: 1px solid #ddd;
    }

    .answer-yes {
        color: #dc2626;
        font-weight: bold;
    }

    .answer-no {
        color: #10b981;
        font-weight: bold;
    }

    /* Recommendations */
    .recommendation-item {
        margin: 15px 0;
        padding: 15px;
        background: #f8f9fa;
        border-left: 4px solid #E85D2C;
        border-radius: 0 8px 8px 0;
    }

    .rec-title {
        font-weight: bold;
        font-size: 14px;
        color: #333;
        margin-bottom: 5px;
    }

    .rec-desc {
        color: #666;
        font-size: 12px;
        line-height: 1.5;
    }

    /* Disclaimer */
    .disclaimer {
        background: #fff3cd;
        border-left: 5px solid #ffc107;
        padding: 15px 20px;
        margin: 20px 0;
        color: #856404;
    }

    .disclaimer strong {
        display: block;
        font-size: 14px;
        margin-bottom: 8px;
    }

    /* Footer */
    .pdf-footer {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid #E85D2C;
        text-align: center;
        font-size: 11px;
        color: #666;
    }

    .footer-line {
        margin: 3px 0;
    }

    /* Action Buttons for Web */
    .action-buttons {
        margin: 30px 0;
        text-align: center;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        margin: 0 5px;
        background: #E85D2C;
        color: white;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-size: 12px;
        text-decoration: none;
    }

    .btn-secondary {
        background: white;
        color: #E85D2C;
        border: 1px solid #E85D2C;
    }

    /* Print/PDF styles */
    @media print {
        body {
            padding: 0;
        }
        .action-buttons {
            display: none;
        }
    }
</style>
</head>
<div class="pdf-container" id="pdf-content">

    <!-- Header -->
    <div class="pdf-header">
        <h1>Mental Health Assessment Report</h1>
        <p>Comprehensive Wellbeing Analysis</p>
        <p>Generated on: {{ date('F d, Y \a\t h:i A') }}</p>
    </div>

    <!-- Patient Information Table -->
    <table class="info-table">
        <tr>
            <td class="info-label">Patient Name</td>
            <td class="info-value">{{ Auth::user()->name ?? 'Anonymous User' }}</td>
            <td class="info-label">Email</td>
            <td class="info-value">{{ Auth::user()->email ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="info-label">Age</td>
            <td class="info-value">{{ Auth::user()->age ?? 'N/A' }}</td>
            <td class="info-label">Assessment Date</td>
            <td class="info-value">{{ date('M d, Y') }}</td>
        </tr>
    </table>

    <!-- Overall Risk Assessment -->
    <div class="section-title">Overall Risk Assessment</div>
    <div style="text-align: center;">
        <span class="risk-badge risk-{{ $riskLevel ?? 'low' }}">
            {{ ucfirst($riskLevel ?? 'Low') }} Risk Level
        </span>
    </div>

    <!-- Assessment Scores -->
    <div class="section-title">Assessment Scores</div>
    <table class="score-table">
        <tr>
            <td class="score-label">Total DSM-5 Score</td>
            <td class="score-value">{{ $totalScore ?? 0 }}</td>
            <td>out of 92</td>
        </tr>
        <tr>
            <td class="score-label">Depression Score</td>
            <td class="score-value">{{ $depressionScore ?? 0 }}</td>
            <td>out of 8</td>
        </tr>
        <tr>
            <td class="score-label">Anxiety Score</td>
            <td class="score-value">{{ $anxietyScore ?? 0 }}</td>
            <td>out of 12</td>
        </tr>
        <tr>
            <td class="score-label">Overall Severity</td>
            <td class="score-value">{{ round(($totalScore ?? 0) / 92 * 100) }}%</td>
            <td>severity index</td>
        </tr>
    </table>

    <!-- Symptom Categories Breakdown -->
    <div class="section-title">Symptom Categories Breakdown</div>
    <table class="symptom-table">
        <tr>
            <th>Category</th>
            <th>Score</th>
            <th>Severity</th>
        </tr>
        <tr>
            <td>Depression</td>
            <td>{{ $depressionScore ?? 0 }}/8</td>
            <td>
                @php
                    $sev = $depressionScore > 6 ? 'severe' : ($depressionScore > 4 ? 'moderate' : ($depressionScore > 2 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
        <tr>
            <td>Anxiety</td>
            <td>{{ $anxietyScore ?? 0 }}/12</td>
            <td>
                @php
                    $sev = $anxietyScore > 9 ? 'severe' : ($anxietyScore > 6 ? 'moderate' : ($anxietyScore > 3 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
        <tr>
            <td>Mania</td>
            <td>{{ $maniaScore ?? 0 }}/8</td>
            <td>
                @php
                    $sev = $maniaScore > 6 ? 'severe' : ($maniaScore > 4 ? 'moderate' : ($maniaScore > 2 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
        <tr>
            <td>Psychosis</td>
            <td>{{ $psychosisScore ?? 0 }}/8</td>
            <td>
                @php
                    $sev = $psychosisScore > 6 ? 'severe' : ($psychosisScore > 4 ? 'moderate' : ($psychosisScore > 2 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
        <tr>
            <td>Sleep</td>
            <td>{{ $sleepScore ?? 0 }}/8</td>
            <td>
                @php
                    $sev = $sleepScore > 6 ? 'severe' : ($sleepScore > 4 ? 'moderate' : ($sleepScore > 2 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
        <tr>
            <td>Memory</td>
            <td>{{ $memoryScore ?? 0 }}/8</td>
            <td>
                @php
                    $sev = $memoryScore > 6 ? 'severe' : ($memoryScore > 4 ? 'moderate' : ($memoryScore > 2 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
        <tr>
            <td>Substance Use</td>
            <td>{{ $substanceScore ?? 0 }}/8</td>
            <td>
                @php
                    $sev = $substanceScore > 6 ? 'severe' : ($substanceScore > 4 ? 'moderate' : ($substanceScore > 2 ? 'mild' : 'none'));
                @endphp
                <span class="severity-badge sev-{{ $sev }}">{{ ucfirst($sev) }}</span>
            </td>
        </tr>
    </table>

    <!-- Detailed Symptom Analysis -->
    <div class="section-title">Detailed Symptom Analysis</div>
    <table class="symptom-table">
        <tr>
            <th>Symptom</th>
            <th>Score</th>
            <th>Severity</th>
        </tr>
        @foreach($symptoms ?? [] as $symptom)
        <tr>
            <td>{{ $symptom['name'] }}</td>
            <td>{{ $symptom['score'] }}/4</td>
            <td>
                <span class="severity-badge sev-{{ $symptom['severity'] }}">
                    {{ ucfirst($symptom['severity']) }}
                </span>
            </td>
        </tr>
        @endforeach
    </table>

    <!-- Columbia Scale Results -->
    <div class="section-title">Suicide Risk Screening Results</div>
    <div style="margin: 15px 0; padding: 15px; background: #f9f9f9;">
        <p style="margin-bottom: 15px;">The Columbia-Suicide Severity Rating Scale (C-SSRS) assessment was completed to evaluate suicide risk.</p>
        <table class="columbia-table">
            @foreach($columbiaResults ?? [] as $question => $answer)
            <tr>
                <td>{{ $question }}</td>
                <td style="text-align: right;">
                    <span class="answer-{{ strtolower($answer) }}">{{ $answer }}</span>
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Recommendations -->
    <div class="section-title">Recommendations & Next Steps</div>
    @foreach($recommendations ?? [] as $rec)
    <div class="recommendation-item">
        <div class="rec-title">{{ $rec['icon'] ?? '•' }} {{ $rec['title'] ?? '' }}</div>
        <div class="rec-desc">{{ $rec['description'] ?? '' }}</div>
    </div>
    @endforeach

    <!-- Disclaimer -->
    <div class="disclaimer">
        <strong>⚠️ Important Disclaimer</strong>
        <p>This assessment is a screening tool and not a diagnostic instrument. It is designed to help identify areas where you may benefit from professional support. The results should not be interpreted as a clinical diagnosis. If you are experiencing severe distress or thoughts of self-harm, please contact emergency services or a mental health professional immediately.</p>
    </div>

    <!-- Footer -->
    <div class="pdf-footer">
        <div class="footer-line"><strong>{{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}</strong></div>
        <div class="footer-line">Digital Mental Health Support Platform</div>
        <div class="footer-line">Report ID: {{ strtoupper(uniqid()) }} | Confidential Document</div>
        <div class="footer-line">For support: contact@mindly.com | 24/7 Helpline: 1800-599-0019</div>
    </div>

</div>

