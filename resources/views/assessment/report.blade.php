@extends('customer.template.newlayout')

@section('title')
Assessment Results - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}
@endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>
    :root {
      /*  --primary-orange: #E85D2C; */
        --primary-orange: #69c5ca;
        --light-peach: #F9DDD4;
        --success-green: #10b981;
        --warning-yellow: #f59e0b;
        --danger-red: #ef4444;
        --dark-gray: #333;
        --light-gray: #f5f5f5;
        --white: #fff;
        --text-dark: #2c2c2c;
        --text-gray: #666;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #fff 0%, #FFF5F2 100%);
        min-height: 100vh;
        padding: 20px;
    }

    .report-container {
        max-width: 900px;
      /*  margin: 80px auto 40px; */
        margin: 0px auto 40px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* Report Header */
    .report-header {
      /*  background: linear-gradient(135deg, var(--primary-orange), #ff7f50); */
        background: linear-gradient(135deg, #69c5ca, #13b9dd);
        color: white;
        padding: 40px;
        text-align: center;
        position: relative;
    }

    .report-logo {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5em;
    }

    .report-header h1 {
        font-size: 2em;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .report-header p {
        font-size: 1.1em;
        opacity: 0.9;
    }

    .report-date {
        margin-top: 15px;
        font-size: 0.9em;
        opacity: 0.8;
    }

    /* Report Content */
    .report-content {
        padding: 40px;
    }

    .pdf-page {
        page-break-after: always;
        min-height: 1000px;
    }

    .pdf-page:last-child {
        page-break-after: auto;
    }

    /* Patient Info */
    .patient-info {
        background: var(--light-gray);
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 0.85em;
        color: var(--text-gray);
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1.1em;
        color: var(--text-dark);
        font-weight: 600;
    }

    /* Section Headers */
    .section-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 40px 0 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--primary-orange);
    }

    .section-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-orange);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3em;
    }

    .section-title {
        font-size: 1.5em;
        color: var(--text-dark);
        font-weight: 700;
    }

    /* Risk Level Badge */
    .risk-level-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 25px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.2em;
        margin: 20px 0;
    }

    .risk-low {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .risk-well {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #1caab7;
    }

    .risk-moderate {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .risk-high {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }

    /* Score Cards */
    .score-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin: 25px 0;
    }

    .score-card {
        background: linear-gradient(135deg, var(--light-gray), #e5e5e5);
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .score-card:hover {
        border-color: var(--primary-orange);
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(232, 93, 44, 0.2);
    }

    .score-label {
        font-size: 0.9em;
        color: var(--text-gray);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .score-value {
        font-size: 2.5em;
        font-weight: 700;
        color: var(--primary-orange);
        margin-bottom: 5px;
    }

    .score-max {
        font-size: 0.85em;
        color: var(--text-gray);
    }

    /* Chart Container */
    .chart-container {
        background: var(--light-gray);
        padding: 30px;
        border-radius: 15px;
        margin: 25px 0;
    }

    .chart-wrapper {
        position: relative;
        height: 350px;
    }

    /* Symptoms Breakdown */
    .symptoms-list {
        display: grid;
        gap: 15px;
        margin: 25px 0;
    }

    .symptom-item {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid var(--primary-orange);
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .symptom-name {
        font-weight: 600;
        color: var(--text-dark);
        flex: 1;
    }

    .symptom-score {
        font-size: 1.5em;
        font-weight: 700;
        color: var(--primary-orange);
        min-width: 60px;
        text-align: right;
    }

    .severity-badge {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: 600;
        margin-left: 15px;
    }

    .severity-none {
        background: #d1fae5;
        color: #065f46;
    }

    .severity-mild {
        background: #fef3c7;
        color: #92400e;
    }

    .severity-moderate {
        background: #fed7aa;
        color: #9a3412;
    }

    .severity-severe {
        background: #fecaca;
        color: #991b1b;
    }

    /* Recommendations */
    .recommendations {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        padding: 30px;
        border-radius: 15px;
        margin: 25px 0;
    }

    .recommendation-item {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin: 15px 0;
        display: flex;
        gap: 15px;
    }

    .recommendation-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-orange);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2em;
        flex-shrink: 0;
    }

    .recommendation-content h4 {
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .recommendation-content p {
        color: var(--text-gray);
        line-height: 1.6;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin: 30px 0;
        padding: 30px;
        background: var(--light-gray);
        border-radius: 15px;
    }

    .btn {
        padding: 15px 30px;
        border: none;
        border-radius: 50px;
        font-size: 1em;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-primary {
        background: var(--primary-orange);
        color: white;
        box-shadow: 0 8px 25px rgba(232, 93, 44, 0.3);
    }

    .btn-primary:hover {
        background: #d54d1c;
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(232, 93, 44, 0.4);
    }

    .btn-secondary {
        background: white;
        color: var(--primary-orange);
        border: 2px solid var(--primary-orange);
    }

    .btn-secondary:hover {
      /*  background: var(--light-peach); */
        background: #69c5ca;
        transform: translateY(-2px);
    }

    .btn-success {
        background: var(--success-green);
        color: white;
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    /* Disclaimer */
    .disclaimer {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 20px;
        border-radius: 10px;
        margin: 30px 0;
        font-size: 0.9em;
        color: #856404;
    }

    .disclaimer strong {
        display: block;
        margin-bottom: 10px;
        font-size: 1.1em;
    }

    /* Footer */
    .report-footer {
        background: var(--light-gray);
        padding: 30px;
        text-align: center;
        border-top: 2px solid #e5e5e5;
    }

    .report-footer p {
        color: var(--text-gray);
        font-size: 0.9em;
        margin: 5px 0;
    }

    /* Loading indicator for PDF generation */
    .pdf-loading {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .pdf-loading.active {
        display: flex;
    }

    .pdf-loading-content {
        background: white;
        padding: 40px;
        border-radius: 15px;
        text-align: center;
        max-width: 400px;
    }

    .pdf-spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid var(--primary-orange);
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .pdf-progress {
        margin-top: 15px;
        font-size: 0.9em;
        color: var(--text-gray);
    }

    /* Print Styles */
    @media print {
        body {
            background: white !important;
            padding: 0 !important;
        }

        .action-buttons {
            display: none !important;
        }

        .report-container {
            box-shadow: none !important;
            margin: 0 !important;
            border-radius: 0 !important;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .report-container {
            margin: 20px auto;
        }

        .report-content {
            padding: 25px;
        }

        .score-grid {
            grid-template-columns: 1fr;
        }

        .patient-info {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }
    }

</style>
@endsection

@section('main')
<!-- PDF Loading Indicator -->
<div class="pdf-loading" id="pdfLoading">
    <div class="pdf-loading-content">
        <div class="pdf-spinner"></div>
        <h3>Generating PDF Report...</h3>
        <p>Please wait while we create your professional report</p>
        <div class="pdf-progress" id="pdfProgress">Processing...</div>
    </div>
</div>

<div class="report-container" id="assessment-report">
    <!-- Report Header -->
    <div class="report-header">
        <div class="report-logo">🧠</div>
        <h1>Mental Health Assessment Report</h1>
        <p>Comprehensive Wellbeing Analysis</p>
        <div class="report-date">
            Generated on: {{ date('F d, Y \a\t h:i A') }}
        </div>
    </div>

    <!-- Report Content -->
    <div class="report-content">
        <!-- Patient Information -->
        <div class="patient-info">
            <div class="info-item">
                <span class="info-label">Patient Name</span>
                <span class="info-value">{{ Auth::user()->name ?? 'Anonymous User' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value">{{ Auth::user()->email ?? 'N/A' }}</span>
            </div> 
            <div class="info-item">
                <span class="info-label">Age</span>
                <!-- <span class="info-value">{{ Auth::user()->userDetail->dob ?? 'N/A' }}</span> -->
                <span class="info-value">{{ \Carbon\Carbon::parse(Auth::user()->userDetail->dob)->age ?? 'N/A' }}</span>
                
            </div>
            <div class="info-item">
                <span class="info-label">Assessment Date</span>
                <span class="info-value">{{ date('M d, Y') }}</span>
            </div>
        </div> 

        <!-- Overall Risk Assessment -->
        <div class="section-header">
            <div class="section-icon">⚠️</div>
            <h2 class="section-title">Overall Risk Assessment</h2>
        </div>

        <div style="text-align: center;">
            <div class="risk-level-badge risk-{{ $riskLevel ?? 'low' }}">
                <span>●</span>
                <span>{{ ucfirst($riskLevel ?? 'Low') }} Risk Level</span>
            </div>
        </div>

        <!-- Overall Scores -->
        <div class="section-header">
            <div class="section-icon">📊</div>
            <h2 class="section-title">Assessment Scores</h2>
        </div>

        <div class="score-grid">
            <div class="score-card">
                <div class="score-label">Total DSM-5 Score</div>
                <div class="score-value">{{ $totalScore ?? 0 }}</div>
                <div class="score-max">out of 92</div>
            </div>
            <div class="score-card">
                <div class="score-label">Depression Score</div>
                <div class="score-value">{{ $depressionScore ?? 0 }}</div>
                <div class="score-max">out of 8</div>
            </div>
            <div class="score-card">
                <div class="score-label">Anxiety Score</div>
                <div class="score-value">{{ $anxietyScore ?? 0 }}</div>
                <div class="score-max">out of 12</div>
            </div>
            <div class="score-card">
                <div class="score-label">Overall Severity</div>
                <div class="score-value">{{ round(($totalScore ?? 0) / 92 * 100) }}%</div>
                <div class="score-max">severity index</div>
            </div>
        </div>

        <!-- Symptom Breakdown Chart -->
        <div class="section-header">
            <div class="section-icon">📈</div>
            <h2 class="section-title">Symptom Categories Breakdown</h2>
        </div>

        <div class="chart-container">
            <div class="chart-wrapper">
                <canvas id="symptomChart"></canvas>
            </div>
        </div>

        <!-- Detailed Symptoms -->
        <div class="section-header">
            <div class="section-icon">📋</div>
            <h2 class="section-title">Detailed Symptom Analysis</h2>
        </div>

        <div class="symptoms-list">
            @foreach($symptoms ?? [] as $symptom)
            <div class="symptom-item">
                <span class="symptom-name">{{ $symptom['name'] }}</span>
                <span class="symptom-score">{{ $symptom['score'] }}/4</span>
                <span class="severity-badge severity-{{ $symptom['severity'] }}">
                    {{ ucfirst($symptom['severity']) }}
                </span>
            </div>
            @endforeach
        </div>

        <!-- Columbia Scale Results -->
        <div class="section-header">
            <div class="section-icon">🔍</div>
            <h2 class="section-title">Suicide Risk Screening Results</h2>
        </div>

        <div class="chart-container">
            <p style="color: var(--text-dark); line-height: 1.8; margin-bottom: 20px;">
                The Columbia-Suicide Severity Rating Scale (C-SSRS) assessment was completed to evaluate suicide risk.
            </p>
            <div class="symptoms-list">
                @foreach($columbiaResults ?? [] as $question => $answer)
                <div class="symptom-item">
                    <span class="symptom-name">{{ $question }}</span>
                    <span class="severity-badge {{ $answer == 'Yes' ? 'severity-severe' : 'severity-none' }}">
                        {{ $answer }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recommendations -->
        <div class="section-header">
            <div class="section-icon">💡</div>
            <h2 class="section-title">Recommendations & Next Steps</h2>
        </div>

        <div class="recommendations">
            @foreach($recommendations ?? [] as $recommendation)
            <div class="recommendation-item">
                <div class="recommendation-icon">{{ $recommendation['icon'] }}</div>
                <div class="recommendation-content">
                    <h4>{{ $recommendation['title'] }}</h4>
                    <p>{{ $recommendation['description'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Disclaimer -->
        <div class="disclaimer">
            <strong>⚠️ Important Disclaimer</strong>
            <p>
                This assessment is a screening tool and not a diagnostic instrument. It is designed to help identify areas where you may benefit from professional support. The results should not be interpreted as a clinical diagnosis. If you are experiencing severe distress or thoughts of self-harm, please contact emergency services or a mental health professional immediately.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('assessment.download', $assessment->id) }}" 
   class="btn btn-primary">
    📥 Download PDF Report
</a>

            <button class="btn btn-success" onclick="window.print()">
                <span>🖨️</span>
                <span>Print Report</span>
            </button>
            <button class="btn btn-secondary" onclick="emailReport()">
                <span>📧</span>
                <span>Email Report</span>
            </button>
            <button class="btn btn-secondary" onclick="window.location.href='{{ route('customer.dashboard') }}'">
                <span>🏠</span>
                <span>Back to Dashboard</span>
            </button>
        </div>
    </div>

    <!-- Report Footer -->
    <div class="report-footer">
        <p><strong>{{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}</strong></p>
        <p>Digital Mental Health Support Platform</p>
        <p>Report ID: {{ strtoupper(uniqid()) }} | Confidential Document</p>
        <p style="margin-top: 15px; font-size: 0.85em;">
            For support: contact@mindly.com | 24/7 Helpline: 1800-599-0019
        </p>
    </div>
</div>

<script>
    // Chart.js - Symptom Categories Visualization
    const ctx = document.getElementById('symptomChart').getContext('2d');
    const symptomChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Depression', 'Anxiety', 'Mania', 'Psychosis', 'Sleep', 'Memory', 'Substance Use'],
            datasets: [{
                label: 'Severity Score',
                data: [
                    {{ $depressionScore ?? 0 }},
                    {{ $anxietyScore ?? 0 }},
                    {{ $maniaScore ?? 0 }},
                    {{ $psychosisScore ?? 0 }},
                    {{ $sleepScore ?? 0 }},
                    {{ $memoryScore ?? 0 }},
                    {{ $substanceScore ?? 0 }}
                ],
                backgroundColor: [
                    'rgba(232, 93, 44, 0.8)',
                    'rgba(255, 127, 80, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(255, 205, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(153, 102, 255, 0.8)'
                ],
                borderColor: [
                    'rgba(232, 93, 44, 1)',
                    'rgba(255, 127, 80, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Symptom Category Scores',
                    font: {
                        size: 16,
                        weight: 'bold',
                        family: 'Poppins'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 20,
                    ticks: {
                        stepSize: 2,
                        font: {
                            family: 'Poppins'
                        }
                    },
                    title: {
                        display: true,
                        text: 'Severity Score',
                        font: {
                            family: 'Poppins'
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Poppins'
                        }
                    },
                    title: {
                        display: true,
                        text: 'Symptom Categories',
                        font: {
                            family: 'Poppins'
                        }
                    }
                }
            }
        }
    });

    // Advanced PDF Download Function using jsPDF and html2canvas
    async function downloadPDF() {
        const { jsPDF } = window.jspdf;
        const element = document.getElementById('assessment-report');
        const actionButtons = document.querySelector('.action-buttons');
        const loadingIndicator = document.getElementById('pdfLoading');
        const progressText = document.getElementById('pdfProgress');
        
        // Show loading indicator
        loadingIndicator.classList.add('active');
        progressText.textContent = 'Preparing document...';
        
        // Hide action buttons temporarily
        if (actionButtons) {
            actionButtons.style.display = 'none';
        }

        try {
            // Wait a moment for any rendering to complete
            await new Promise(resolve => setTimeout(resolve, 500));
            
            progressText.textContent = 'Capturing content...';
            
            // Capture the element as canvas with high quality
            const canvas = await html2canvas(element, {
                scale: 2, // Higher quality
                useCORS: true,
                logging: false,
                windowWidth: element.scrollWidth,
                windowHeight: element.scrollHeight,
                backgroundColor: '#ffffff'
            });

            progressText.textContent = 'Generating PDF...';

            // Calculate PDF dimensions
            const imgWidth = 210; // A4 width in mm
            const pageHeight = 297; // A4 height in mm
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            
            // Create PDF
            const pdf = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4',
                compress: true
            });

            let heightLeft = imgHeight;
            let position = 0;
            let pageCount = 0;

            // Add image to PDF (handle multiple pages if needed)
            const imgData = canvas.toDataURL('image/jpeg', 0.95);
            
            // First page
            pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight, undefined, 'FAST');
            heightLeft -= pageHeight;

            // Add additional pages if content is longer
            while (heightLeft > 0) {
                position = heightLeft - imgHeight;
                pdf.addPage();
                pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight, undefined, 'FAST');
                heightLeft -= pageHeight;
                pageCount++;
            }

            progressText.textContent = 'Finalizing...';

            // Generate filename
            const filename = `Mental-Health-Assessment-Report-{{ date("Y-m-d") }}.pdf`;
            
            // Save the PDF
            pdf.save(filename);

            // Success message
            setTimeout(() => {
                loadingIndicator.classList.remove('active');
                if (actionButtons) {
                    actionButtons.style.display = 'flex';
                }
                alert('✅ PDF downloaded successfully!');
            }, 500);

        } catch (error) {
            console.error('PDF generation error:', error);
            loadingIndicator.classList.remove('active');
            if (actionButtons) {
                actionButtons.style.display = 'flex';
            }
            alert('❌ Error generating PDF. Please try using the Print option or contact support.');
        }
    }

    // Email Report Function
    function emailReport() {
        if (confirm('Would you like to email this report to {{ Auth::user()->email ?? "your registered email" }}?')) {
            fetch('/email-assessment-report', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    report_html: document.getElementById('assessment-report').innerHTML
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Report has been sent to your email successfully!');
                } else { 
                    alert('❌ Failed to send email. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ An error occurred while sending the email.');
            });
        }
    }
</script>
@endsection