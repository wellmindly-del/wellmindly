@extends('homenew.template.layout')

@section('title')
Emotional Check-In - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}
@endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

.checkin-page {
    min-height: 100vh;
   /* background: linear-gradient(180deg, #fffbeb 0%, #fef3c7 50%, #fde68a 100%); */
       background: radial-gradient(ellipse 60vw 55vh at 0% 10%, rgba(230, 180, 255, 0.38) 0%, transparent 55%), radial-gradient(ellipse 55vw 45vh at 100% 12%, rgba(78, 205, 196, 0.18) 0%, transparent 60%), #fff;
    padding: 2rem 1.5rem;
  /*  margin-top: 80px; */
    position: relative;
    overflow: hidden;
}

/* Enhanced animated background */
.bg-orb {
    position: absolute;
    border-radius: 50%;
    opacity: 0.15;
    filter: blur(100px);
    animation: orb-float 25s ease-in-out infinite;
}

.orb-1 {
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, #f59e0b, #ef4444);
    top: -250px;
    right: -200px;
}

.orb-2 {
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, #10b981, #3b82f6);
    bottom: -200px;
    left: -150px;
    animation-delay: 8s;
}

.orb-3 {
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, #8b5cf6, #ec4899);
    top: 50%;
    right: 10%;
    animation-delay: 15s;
}

@keyframes orb-float {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(40px, -40px) scale(1.1); }
    66% { transform: translate(-30px, 30px) scale(0.9); }
}

/* Floating particles */
.particle {
    position: absolute;
    width: 6px;
    height: 6px;
    background: rgba(245, 158, 11, 0.3);
    border-radius: 50%;
    animation: particle-float 20s linear infinite;
}

.particle:nth-child(1) { left: 10%; animation-delay: 0s; }
.particle:nth-child(2) { left: 25%; animation-delay: 5s; }
.particle:nth-child(3) { left: 40%; animation-delay: 10s; }
.particle:nth-child(4) { left: 55%; animation-delay: 15s; }
.particle:nth-child(5) { left: 70%; animation-delay: 20s; }
.particle:nth-child(6) { left: 85%; animation-delay: 25s; }

@keyframes particle-float {
    0% {
        transform: translateY(100vh) scale(0);
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        transform: translateY(-100vh) scale(1);
        opacity: 0;
    }
}

.checkin-container {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
    animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Enhanced Progress indicator */
.progress-container {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 1.5rem 2rem;
    margin-bottom: 2rem;
    box-shadow: 
        0 4px 6px rgba(0, 0, 0, 0.05),
        0 10px 30px -10px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.8);
}

.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.progress-label {
    font-size: 0.8125rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
   /* color: #92400e; */
   color: #035c59;
}

.progress-count {
    font-size: 0.875rem;
    font-weight: 600;
   /* color: #d97706; */
    color: #caabd5;
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.progress-line {
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 4px;
   /* background: rgba(251, 191, 36, 0.2); */
    background: #035c59;
    transform: translateY(-50%);
    z-index: 0;
    border-radius: 2px;
}

.progress-line-fill {
    height: 100%;
    background: linear-gradient(90deg, #f59e0b, #10b981);
    border-radius: 2px;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    width: 0%;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

.progress-step {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ffffff;
   /* border: 3px solid #fde68a; */
    border: 3px solid #13b9dd;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.8125rem;
    color: #94a3b8;
    position: relative;
    z-index: 1;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.progress-step.active {
   /* background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%); */
    background: linear-gradient(135deg, #13b9dd 0%, #69c5ca 100%);
    color: #ffffff;
   /* border-color: #f59e0b; */
    border-color: #69c5ca;
   /* box-shadow: 
        0 0 0 6px rgba(245, 158, 11, 0.15),
        0 6px 16px rgba(245, 158, 11, 0.3); */
	box-shadow: 
	0 0 0 6px #caabd5,
	0 6px 16px #caabd5;
    transform: scale(1.15); 
}

.progress-step.completed {
   /* background: linear-gradient(135deg, #10b981 0%, #059669 100%); */
    background: linear-gradient(135deg, #035c59 0%, #035c59 100%);
    color: #ffffff;
    border-color: #10b981;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
}

.progress-step.completed::after {
    content: '✓';
    font-size: 1.125rem;
}

/* Main card with enhanced styling */
.checkin-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(30px);
    border-radius: 28px;
    padding: 3.5rem 3rem;
    box-shadow: 
        0 1px 3px rgba(0, 0, 0, 0.05),
        0 20px 60px -15px rgba(0, 0, 0, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.9);
    animation: card-entrance 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
}

.checkin-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #f59e0b, #10b981, #3b82f6);
    background-size: 200% 100%;
    animation: gradient-flow 3s linear infinite;
}

@keyframes gradient-flow {
    0% { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
}

@keyframes card-entrance {
    from {
        opacity: 0;
        transform: translateY(40px) scale(0.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Step screen animations */
.step-screen {
    animation: step-reveal 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes step-reveal {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.step-screen.hidden {
    display: none;
}

/* Enhanced Header */
.step-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.step-icon {
    width: 90px;
    height: 90px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.75rem;
    box-shadow: 
        0 8px 20px rgba(245, 158, 11, 0.25),
        0 2px 8px rgba(245, 158, 11, 0.15);
    animation: icon-float 3s ease-in-out infinite;
}

@keyframes icon-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

.step-title {
    font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
    font-size: 2.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.75rem;
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.step-subtitle {
    font-size: 1.0625rem;
    color: #64748b;
    line-height: 1.6;
}

/* Question */
.question-text {
    font-size: 1.25rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: 1.75rem;
}

/* Enhanced Options */
.options-grid {
    display: grid;
    gap: 1rem;
    margin-bottom: 2rem;
}

.options-grid.grid-2 {
    grid-template-columns: repeat(2, 1fr);
}

.option-card {
    position: relative;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.option-input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.option-label {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    font-size: 1rem;
    font-weight: 600;
    color: #334155;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.option-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    background: #f8fafc;
    flex-shrink: 0;
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.option-icon::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 12px;
    height: 12px;
   /* background: #f59e0b; */
    background: #035c59;
    border-radius: 50%;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.option-label:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
}

.option-input:checked + .option-label {
   /* background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); */
    background: linear-gradient(135deg, #69c5ca 0%, #69c5ca 100%);
   /* border-color: #f59e0b; */
    border-color: #13b9dd;
  /*  box-shadow: 
        0 8px 20px rgba(245, 158, 11, 0.2),
        0 0 0 4px rgba(245, 158, 11, 0.08); */
	box-shadow: 
	0 8px 20px #caabd5,
	0 0 0 4px #caabd5;
    transform: translateY(-3px);
}

.option-input:checked + .option-label .option-icon {
   /* border-color: #f59e0b; */
    border-color: #035c59;
    background: #ffffff;
}

.option-input:checked + .option-label .option-icon::after {
    transform: translate(-50%, -50%) scale(1);
}

/* Enhanced Slider */
.slider-container {
    margin: 2.5rem 0;
}

.energy-slider {
    width: 100%;
    height: 14px;
    border-radius: 7px;
    background: linear-gradient(90deg, #ef4444 0%, #fbbf24 50%, #10b981 100%);
    outline: none;
    -webkit-appearance: none;
    appearance: none;
    cursor: pointer;
    box-shadow: 
        0 4px 12px rgba(0, 0, 0, 0.08),
        inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

.energy-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 4px solid #f59e0b;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(245, 158, 11, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.energy-slider::-moz-range-thumb {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 4px solid #f59e0b;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(245, 158, 11, 0.3);
}

.energy-slider::-webkit-slider-thumb:hover,
.energy-slider::-webkit-slider-thumb:active {
    transform: scale(1.15);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.4);
}

.energy-label {
    text-align: center;
    margin-top: 2rem;
    padding: 1.5rem 2rem;
   /* background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); */
    background: linear-gradient(135deg, #69c5ca 0%, #69c5ca 100%);
    border-radius: 20px;
   /* border: 2px solid #fbbf24; */
    border: 2px solid #13b9dd;
    box-shadow: 0 4px 12px rgba(251, 191, 36, 0.2);
}

.energy-emoji {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
    animation: emoji-bounce 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes emoji-bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

.energy-label-text {
    font-size: 1.25rem;
    font-weight: 700;
   /* color: #92400e; */
    color: red;
}

/* Enhanced Breathing Exercise */
.breathing-container {
    text-align: center;
    padding: 2rem 0;
}

.breathing-title {
    font-size: 1.625rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 2rem;
}

.breathing-instructions {
   /* background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); */
    background: linear-gradient(135deg, #69c5ca 0%, #69c5ca 100%);
   /* border: 2px solid #3b82f6;
    border-left: 5px solid #3b82f6;  */
	border: 2px solid #13b9dd;
    border-left: 5px solid #13b9dd;
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2.5rem;
    text-align: left;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
}

.breathing-instructions ul {
    list-style: none;
    padding: 0;
    margin: 1.5rem 0 0 0;
}

.breathing-instructions li {
    padding: 0.875rem 0;
    font-size: 1.0625rem;
  /*  color: #1e40af; */
    color: antiquewhite;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.breathing-instructions li::before {
    content: '●';
  /*  color: #3b82f6; */
    color: #caabd5;
    font-size: 1.5rem;
    animation: pulse-dot 2s ease-in-out infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.breathing-tip {
    font-size: 0.9375rem;
    color: #1e40af;
    font-style: italic;
    margin-top: 1.25rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.6);
    border-radius: 12px;
}

.breath-circle {
    width: 260px;
    height: 260px;
    margin: 3rem auto;
    border-radius: 50%;
  /*  background: linear-gradient(135deg, #60a5fa, #3b82f6); */
    background: linear-gradient(135deg, #caabd5, #caabd5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 700;
    color: #ffffff;
    box-shadow: 
        0 20px 50px rgba(59, 130, 246, 0.3),
        inset 0 -4px 20px rgba(0, 0, 0, 0.1);
    animation: breath-cycle 12s ease-in-out infinite;
    position: relative;
}

@keyframes breath-cycle {
    0%, 100% { 
        transform: scale(1); 
        box-shadow: 0 20px 50px rgba(59, 130, 246, 0.3), inset 0 -4px 20px rgba(0, 0, 0, 0.1);
    }
    33% { 
        transform: scale(1.35); 
        box-shadow: 0 30px 70px rgba(59, 130, 246, 0.5), inset 0 -4px 20px rgba(0, 0, 0, 0.1);
    }
    50% { 
        transform: scale(1.35); 
        box-shadow: 0 30px 70px rgba(59, 130, 246, 0.5), inset 0 -4px 20px rgba(0, 0, 0, 0.1);
    }
    83% { 
        transform: scale(1); 
        box-shadow: 0 20px 50px rgba(59, 130, 246, 0.3), inset 0 -4px 20px rgba(0, 0, 0, 0.1);
    }
}

.breath-text {
    font-size: 1.375rem;
    font-weight: 700;
    color: #ffffff;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.breath-timer {
    margin-top: 1.5rem;
    font-size: 1.0625rem;
    color: #64748b;
    font-weight: 600;
}

/* Enhanced Safety Warning */
.safety-warning {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border: 3px solid #ef4444;
    border-left: 6px solid #ef4444;
    border-radius: 20px;
    padding: 2rem 2.5rem;
    margin-bottom: 2rem;
    text-align: left;
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.15);
}

.warning-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.warning-icon {
    width: 52px;
    height: 52px;
    background: #ef4444;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.625rem;
    font-weight: bold;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.warning-title {
    font-size: 1.375rem;
    font-weight: 800;
    color: #991b1b;
    margin: 0;
}

.warning-text {
    font-size: 1.0625rem;
    color: #991b1b;
    line-height: 1.8;
    margin: 0;
    font-weight: 500;
}

.warning-text strong {
    font-weight: 800;
    text-decoration: underline;
}

/* Enhanced Buttons */
.button-group {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-top: 2.5rem;
    padding-top: 2rem;
    border-top: 2px solid #f1f5f9;
}

.button-group.center {
    justify-content: center;
}

.btn {
    padding: 1rem 2.5rem;
    font-size: 1rem;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    border-radius: 14px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    inset: 0;
   /* background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), transparent); */
   background: linear-gradient(135deg, #caabd5, transparent);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.btn:hover::before {
    opacity: 1;
}

.btn-back {
    background: #ffffff;
    color: #475569;
    border: 2px solid #e2e8f0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.btn-back:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.btn-primary {
   /* background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%); */
    background: #caabd5;
    color: #ffffff;
  /*  box-shadow: 
        0 4px 12px rgba(245, 158, 11, 0.25),
        0 2px 6px rgba(245, 158, 11, 0.15); */
		
box-shadow: 
	0 8px 24px #f6fcfc,
	0 4px 12px #69c5ca;
}

.btn-primary:hover {
    transform: translateY(-2px);
  /*  box-shadow: 
        0 8px 24px rgba(245, 158, 11, 0.3),
        0 4px 12px rgba(245, 158, 11, 0.2); */
	box-shadow: 
	0 8px 24px #f6fcfc,
	0 4px 12px #69c5ca;
}

.btn-success {
  /*  background: linear-gradient(135deg, #10b981 0%, #059669 100%); */
    background: linear-gradient(135deg, #035c59 0%, #035c59 100%);
    color: #ffffff;
    box-shadow: 
        0 4px 12px rgba(16, 185, 129, 0.25),
        0 2px 6px rgba(16, 185, 129, 0.15);
    padding: 1.125rem 3rem;
    font-size: 1.0625rem;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 
        0 8px 24px rgba(16, 185, 129, 0.3),
        0 4px 12px rgba(16, 185, 129, 0.2);
}

.btn-skip {
    background: transparent;
    color: #64748b;
    border: 2px solid #e2e8f0;
    box-shadow: none;
}

.btn-skip:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Enhanced Alert */
.alert-info {
   /* background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); */
    background: linear-gradient(135deg, #caabd5 0%, #caabd5 100%);
    border: 2px solid #93c5fd;
   /* border-left: 5px solid #3b82f6; */
    border-left: 5px solid #13b9dd;
    border-radius: 16px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    font-size: 0.9375rem;
   /* color: #1e40af; */
    color: #035c59;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
}

.alert-icon {
    font-size: 1.25rem;
}

/* Content blocks */
.content-block {
    background: #f8fafc;
    border-radius: 16px;
    padding: 1.75rem 2rem;
    margin-bottom: 1.75rem;
    border: 2px solid #e2e8f0;
}

.content-text {
    font-size: 1.0625rem;
    color: #475569;
    line-height: 1.8;
}

.content-text strong {
    color: #1e293b;
    font-weight: 700;
}

/* Grounding screen */
.grounding-screen {
    text-align: center;
}

.grounding-text {
    font-size: 1.25rem;
    color: #334155;
    margin-bottom: 2.5rem;
    line-height: 1.8;
}

.grounding-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
}

/* Final screen */
.final-icon {
    font-size: 5rem;
    margin-bottom: 1.5rem;
    animation: icon-celebrate 1s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes icon-celebrate {
    0%, 100% { transform: scale(1) rotate(0deg); }
    25% { transform: scale(1.1) rotate(-10deg); }
    50% { transform: scale(1.1) rotate(10deg); }
    75% { transform: scale(1.1) rotate(-10deg); }
}

.final-title {
    font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
    letter-spacing: -0.02em;
}

.final-message {
    font-size: 1.125rem;
    color: #64748b;
    margin-bottom: 2.5rem;
    line-height: 1.8;
}

/* Responsive */
@media (max-width: 768px) {
    .checkin-page {
        padding: 1.5rem 1rem;
        margin-top: 60px;
    }
    
    .progress-container {
        padding: 1rem 1.25rem;
    }
    
    .progress-step {
        width: 32px;
        height: 32px;
        font-size: 0.75rem;
    }
    
    .progress-step.active {
        transform: scale(1.1);
    }
    
    .checkin-card {
        padding: 2.5rem 2rem;
    }
    
    .step-title {
        font-size: 1.875rem;
    }
    
    .options-grid.grid-2 {
        grid-template-columns: 1fr;
    }
    
    .button-group {
        flex-direction: column-reverse;
    }
    
    .btn {
        width: 100%;
    }
    
    .breath-circle {
        width: 220px;
        height: 220px;
    }
    
    .orb-3,
    .particle {
        display: none;
    }
}

@media (max-width: 480px) {
    .progress-container {
        padding: 0.875rem 1rem;
    }
    
    .progress-step {
        width: 28px;
        height: 28px;
        font-size: 0.6875rem;
        border-width: 2px;
    }
    
    .progress-step.active {
        box-shadow: 
            0 0 0 4px rgba(245, 158, 11, 0.15),
            0 4px 12px rgba(245, 158, 11, 0.25);
    }
    
    .progress-label {
        font-size: 0.75rem;
    }
    
    .progress-count {
        font-size: 0.8125rem;
    }
    
    .checkin-card {
        padding: 2rem 1.5rem;
    }
    
    .step-title {
        font-size: 1.625rem;
    }
    
    .question-text {
        font-size: 1.125rem;
    }
    
    .final-title {
        font-size: 2rem;
    }
    
    .breath-circle {
        width: 200px;
        height: 200px;
    }
}
</style>
@endsection
@section('content')
<div class="checkin-page">
    <!-- Enhanced background elements -->
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="bg-orb orb-3"></div>
    
    <!-- Floating particles -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    
    <div class="checkin-container">
        <!-- Enhanced Progress indicator -->
        <div class="progress-container">
            <div class="progress-header">
                <span class="progress-label">Your Journey</span>
                <span class="progress-count" id="progressCount">Step 1 of 9</span>
            </div>
            <div class="progress-steps">
                <div class="progress-line">
                    <div class="progress-line-fill" id="progressBar"></div>
                </div>
                <div class="progress-step active" id="step-indicator-0">1</div>
                <div class="progress-step" id="step-indicator-1">2</div>
                <div class="progress-step" id="step-indicator-2">3</div>
                <div class="progress-step" id="step-indicator-3">4</div>
                <div class="progress-step" id="step-indicator-4">5</div>
                <div class="progress-step" id="step-indicator-5">6</div>
                <div class="progress-step" id="step-indicator-6">7</div>
                <div class="progress-step" id="step-indicator-7">8</div>
                <div class="progress-step" id="step-indicator-8">9</div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('onboarding.checkin.save') }}">
            @csrf
            
            <div class="checkin-card">
                
                {{-- STEP 1 – MOOD --}}
                <div class="step-screen">
                    <div class="step-header">
                        <div class="step-icon">😊</div>
                        <h2 class="step-title">Emotional Check-In</h2>
                        <p class="step-subtitle">
                            Thank you for sharing. Let's ease into this together.
                        </p>
                    </div>
                    
                    <p class="question-text">How are you feeling right now?</p>
                    
                    <div class="options-grid">
                        @foreach(['Not great','Okay / neutral','Fairly good','Calm / settled'] as $mood)
                        <div class="option-card">
                            <input type="radio" name="mood" value="{{ $mood }}" 
                                   class="option-input" id="mood-{{ $loop->index }}" required>
                            <label class="option-label" for="mood-{{ $loop->index }}">
                                <div class="option-icon"></div>
                                <span>{{ $mood }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="button-group">
                        <div></div>
                        <button type="button" onclick="nextStep()" class="btn btn-primary">
                            Continue →
                        </button>
                    </div>
                </div>
                
                {{-- STEP 2 – FEELINGS --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">💭</div>
                    </div>
                    
                 <!--   <p class="question-text">
                        Which feelings describe your current state?
                    </p>   -->
					<p class="question-text">
                        Which of these feelings describe your current state?  Choose up to two. 
                    </p>
                    
                    <div class="alert-info">
                        <span class="alert-icon">ℹ️</span>
                        <span>You can choose up to 2 feelings</span>
                    </div>
                    
                    <div class="options-grid grid-2">
                        @foreach(['Calm','Tired','Anxious','Overwhelmed','Low','Motivated','Stressed','Hopeful','Unsure'] as $f)
                        <div class="option-card">
                            <input type="checkbox" name="feelings[]" value="{{ $f }}" 
                                   class="option-input feeling-checkbox" id="feeling-{{ $loop->index }}">
                            <label class="option-label" for="feeling-{{ $loop->index }}">
                                <div class="option-icon"></div>
                                <span>{{ $f }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="button-group">
                        <button type="button" onclick="prevStep()" class="btn btn-back">
                            ← Back
                        </button>
                        <button type="button" onclick="nextStep()" class="btn btn-primary">
                            Continue →
                        </button>
                    </div>
                </div>
                
                {{-- STEP 3 – BODY TENSION --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">🧘</div>
                    </div>
                    
                  <!--  <p class="question-text">
                        Where do you feel the most tension today?
                    </p>    -->
					<p class="question-text">
                       Where do you feel the most tension or discomfort today? 
                    </p>
                    
                    <div class="options-grid grid-2">
                        @foreach(['Head / neck','Shoulders','Chest','Stomach','Lower body','No tension noticed'] as $b)
                        <div class="option-card">
                            <input type="checkbox" name="body_tension[]" value="{{ $b }}" 
                                   class="option-input" id="tension-{{ $loop->index }}">
                            <label class="option-label" for="tension-{{ $loop->index }}">
                                <div class="option-icon"></div>
                                <span>{{ $b }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="button-group">
                        <button type="button" onclick="prevStep()" class="btn btn-back">
                            ← Back
                        </button>
                        <button type="button" onclick="nextStep()" class="btn btn-primary">
                            Continue →
                        </button>
                    </div>
                </div>
                
                {{-- STEP 4 – ENERGY --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">⚡</div>
                    </div>
                    
                    <p class="question-text">
                        How much energy do you feel you have today?
                    </p>
                    
                    <div class="slider-container">
                        <input type="range" name="energy_level" min="1" max="100" value="50"
                               id="energySlider" class="energy-slider">
                        
                        <div class="energy-label">
                            <div class="energy-emoji" id="energyEmoji">😐</div>
                            <p class="energy-label-text" id="energyLabel">Today feels: stretched</p>
                        </div>
                        
                        <input type="hidden" name="capacity_label" id="capacityInput">
                    </div>
                    
                    <div class="button-group">
                        <button type="button" onclick="prevStep()" class="btn btn-back">
                            ← Back
                        </button>
                        <button type="button" onclick="nextStep()" class="btn btn-primary">
                            Continue →
                        </button>
                    </div>
                </div>
                
                {{-- STEP 5 – GROUNDING PROMPT --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">🌟</div>
                    </div>
                    
                    <div class="grounding-screen">
                        <p class="grounding-text">
                            Would you like to try a short grounding exercise?<br>
                            <small style="color: #64748b; font-size: 0.9375rem;">
                                It only takes a minute and can help you feel more present
                            </small>
                        </p>
                        
                        <div class="grounding-buttons">
                            <button type="button" onclick="setGrounding(1); nextStep();" 
                                    class="btn btn-primary">
                                Yes, let's try it
                            </button>
                            
                            <button type="button" onclick="setGrounding(0); skipToReadiness();" 
                                    class="btn btn-skip">
                                Skip for now
                            </button>
                        </div>
                        
                        <input type="hidden" name="grounding_taken" id="groundingInput" value="0">
                    </div>
                </div>
                
                {{-- STEP 6 – BREATHING EXERCISE --}}
                <div class="step-screen hidden">
                    <div class="breathing-container">
                        <h3 class="breathing-title">Let's take three slow breaths together</h3>
                        
                        <div class="breathing-instructions">
                            <ul>
                                <li>Breathe in through your nose (4 seconds)</li>
                                <li>Hold gently (2 seconds)</li>
                                <li>Breathe out slowly through your mouth (6 seconds)</li>
                            </ul>
                            <p class="breathing-tip">If it helps, soften your shoulders and jaw.</p>
                        </div>
                        
                        <div class="breath-circle">
                            <span class="breath-text" id="breathText">Breathe In</span>
                        </div>
                        
                        <p class="breath-timer" id="breathTimer">Starting in 3...</p>
                        
                        <div class="button-group center">
                            <button type="button" onclick="skipBreathing()" class="btn btn-skip">
                                Skip Exercise
                            </button>
                        </div>
                    </div>
                </div>
                
                {{-- STEP 7 – POST-GROUNDING FEEDBACK --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">💚</div>
                    </div>
                    
                    <p class="question-text">How do you feel after this?</p>
                    
                    <div class="options-grid">
                        @foreach(['About the same','Slightly better','Different, but okay'] as $feeling)
                        <div class="option-card">
                            <input type="radio" name="post_grounding_feeling" value="{{ $feeling }}" 
                                   class="option-input" id="post-{{ $loop->index }}">
                            <label class="option-label" for="post-{{ $loop->index }}">
                                <div class="option-icon"></div>
                                <span>{{ $feeling }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="button-group">
                        <div></div>
                        <button type="button" onclick="nextStep()" class="btn btn-primary">
                            Continue →
                        </button>
                    </div>
                </div>
                
                {{-- STEP 8 – READINESS & CHOICE --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">📋</div>
                        <h2 class="step-title">Thank you for checking in</h2>
                    </div>
                    
                    <div class="content-block">
                        <p class="content-text">
                            The next step includes wellbeing questionnaires. These help understand what kind of support may be useful, but <strong>they are not diagnoses</strong>.
                        </p>
                    </div>
                    
                    <p class="question-text">How would you like to continue?</p>
                    
                    <div class="options-grid">
                        @foreach([
                            'Continue to wellbeing questionnaires',
                            'Explore wellbeing resources instead',
                            'Pause and come back later'
                        ] as $choice)
                        <div class="option-card">
                            <input type="radio" name="next_step_choice" value="{{ $choice }}" 
                                   class="option-input" id="choice-{{ $loop->index }}">
                            <label class="option-label" for="choice-{{ $loop->index }}">
                                <div class="option-icon"></div>
                                <span>{{ $choice }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="button-group">
                        <div></div>
                        <button type="button" onclick="nextStepad()" class="btn btn-primary">
                            Continue →
                        </button>
                    </div>
                </div>
                
                {{-- STEP 9 – SAFETY REMINDER --}}
                <div class="step-screen hidden">
                    <div class="step-header">
                        <div class="step-icon">🛡️</div>
                        <h2 class="step-title">Important Safety Reminder</h2>
                    </div>
                    
                    <div class="safety-warning">
                        <div class="warning-header">
                            <div class="warning-icon">⚠️</div>
                            <h3 class="warning-title">Non-Clinical Support</h3>
                        </div>
                        <p class="warning-text">
                            If at any point you feel <strong>overwhelmed or unsafe</strong>, please pause and reach out for immediate help through local emergency services or a recognised crisis helpline.
                            <br><br>
                            <strong>This platform is not designed for crisis support.</strong>
                        </p>
                    </div>
                    
                    <div class="button-group center">
                        <button type="submit" class="btn btn-success">
                            Continue to Assessment →
                        </button>
                    </div>
                </div>
                
            </div>
        </form>
    </div>
</div>

<script>
let currentStep = 0;
const steps = document.querySelectorAll('.step-screen');
const totalSteps = steps.length;

function updateProgress() {
    const progressPercent = (currentStep / (totalSteps - 1)) * 100;
    document.getElementById('progressBar').style.width = progressPercent + '%';
    document.getElementById('progressCount').textContent = `Step ${currentStep + 1} of ${totalSteps}`;
    
    // Update step indicators
    document.querySelectorAll('.progress-step').forEach((step, index) => {
        step.classList.remove('active', 'completed');
        if (index < currentStep) {
            step.classList.add('completed');
            step.innerHTML = '';
        } else if (index === currentStep) {
            step.classList.add('active');
            step.innerHTML = index + 1;
        } else {
            step.innerHTML = index + 1;
        }
    });
}

function showStep(index) {
    steps.forEach((step, i) => {
        step.classList.toggle('hidden', i !== index);
    });
    updateProgress();
    
    // Scroll to top smoothly
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // Start breathing exercise if on that step
    if (index === 5) {
        startBreathingExercise();
    }
}

function nextStep() {
    if (currentStep < steps.length - 1) {
        currentStep++;
        showStep(currentStep);
    }
}

function nextStepad() {
    let selected = document.querySelector('input[name="next_step_choice"]:checked');

    if (!selected) {
        alert("Please select an option");
        return;
    }

    let value = selected.value;

    // 👇 YAHI MAGIC HAI
    if (value === 'Pause and come back later') {
        window.location.href = '/customer/dashboard'; // Laravel route URL
        return;
    }

    // Normal flow
    if (currentStep < steps.length - 1) {
        currentStep++;
        showStep(currentStep);
    }
}

function prevStep() {
    if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
    }
}

function skipToReadiness() {
    currentStep = 7;
    showStep(currentStep);
}

function skipBreathing() {
    nextStep();
}

showStep(currentStep);

// Limit Feelings to 2
document.querySelectorAll('.feeling-checkbox').forEach(cb => {
    cb.addEventListener('change', function () {
        let checked = document.querySelectorAll('.feeling-checkbox:checked');
        if (checked.length > 2) {
            this.checked = false;
            alert("You can select up to 2 feelings only.");
        }
    });
});

// Energy Slider Logic
const slider = document.getElementById('energySlider');
const label = document.getElementById('energyLabel');
const emoji = document.getElementById('energyEmoji');
const hiddenInput = document.getElementById('capacityInput');

if(slider){
    function updateEnergy(value){
        let text, emojiChar;
        
        if(value <= 30) {
            text = 'overwhelming';
            emojiChar = '😰';
        } else if(value <= 70) {
            text = 'stretched';
            emojiChar = '😐';
        } else {
            text = 'manageable';
            emojiChar = '😊';
        }

        label.innerText = "Today feels: " + text;
        emoji.innerText = emojiChar;
        hiddenInput.value = text;
        
        // Animate emoji change
        emoji.style.animation = 'none';
        setTimeout(() => {
            emoji.style.animation = 'emoji-bounce 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
        }, 10);
    }

    slider.addEventListener('input', function(){
        updateEnergy(this.value);
    });

    updateEnergy(slider.value);
}

function setGrounding(val){
    document.getElementById('groundingInput').value = val;
}

// Breathing Exercise Animation
function startBreathingExercise() {
    const breathText = document.getElementById('breathText');
    const breathTimer = document.getElementById('breathTimer');
    
    let countdown = 3;
    const countdownInterval = setInterval(() => {
        breathTimer.innerText = `Starting in ${countdown}...`;
        countdown--;
        if (countdown < 0) {
            clearInterval(countdownInterval);
            runBreathCycle();
        }
    }, 1000);
    
    function runBreathCycle() {
        let cycleCount = 0;
        const totalCycles = 3;
        
        function cycle() {
            if (cycleCount >= totalCycles) {
                breathText.innerText = 'Complete ✓';
                breathTimer.innerText = 'Well done!';
                setTimeout(() => {
                    nextStep();
                }, 2000);
                return;
            }
            
            cycleCount++;
            breathTimer.innerText = `Cycle ${cycleCount} of ${totalCycles}`;
            
            // Breathe in (4 seconds)
            breathText.innerText = 'Breathe In';
            setTimeout(() => {
                // Hold (2 seconds)
                breathText.innerText = 'Hold';
                setTimeout(() => {
                    // Breathe out (6 seconds)
                    breathText.innerText = 'Breathe Out';
                    setTimeout(() => {
                        cycle();
                    }, 6000);
                }, 2000);
            }, 4000);
        }
        
        cycle();
    }
}
</script>
@endsection