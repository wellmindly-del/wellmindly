/* ================================================================
   MINDLY DASHBOARD - COMMON STYLES (ENHANCED)
   ================================================================
   Version: 2.0.0
   Description: Unified shared styles for all dashboard pages
   ================================================================ */

/* ================================================================
   1. CSS VARIABLES
   ================================================================ */
:root {
    /* Primary Colors */
    --color-primary: #0d9488;
    --color-primary-light: #14b8a6;
    --color-primary-dark: #0f766e;
    --color-cyan: #06b6d4;
    --color-cyan-light: #22d3ee;
    --primary-cyan: #06b6d4;
    --primary-cyan-light: #99FFFF;
    
    /* Secondary Colors */
    --color-indigo: #06b6d4;
    --color-indigo-dark: #0891b2;
    --color-purple: #a855f7;
    --color-purple-dark: #9333ea;
    --color-pink: #ec4899;
    --color-pink-dark: #db2777;
    
    /* Status Colors */
    --color-success: #22c55e;
    --color-join: #06b6d4;
    --color-pay: #10b981;
    --color-success-dark: #16a34a;
    --color-join-dark: #0891b2;
    --color-pay-dark: #059669;
    --color-warning: #f59e0b;
    --color-warning-dark: #d97706;
    --color-danger: #ef4444;
    --color-danger-dark: #dc2626;
    --color-info: #3b82f6;
    --color-info-dark: #2563eb;
    
    /* Neutral Colors */
    --color-white: #ffffff;
    --color-gray-50: #f9fafb;
    --color-gray-100: #f3f4f6;
    --color-gray-200: #e5e7eb;
    --color-gray-300: #d1d5db;
    --color-gray-400: #9ca3af;
    --color-gray-500: #6b7280;
    --color-gray-600: #4b5563;
    --color-gray-700: #374151;
    --color-gray-800: #1f2937;
    --color-gray-900: #111827;
    
    /* Gradients */
    --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    --gradient-cyan: linear-gradient(135deg, var(--color-cyan) 0%, #0891b2 100%);
    --gradient-indigo: linear-gradient(135deg, var(--color-indigo) 0%, var(--color-indigo-dark) 100%);
    --gradient-purple: linear-gradient(135deg, var(--color-purple) 0%, var(--color-purple-dark) 100%);
    --gradient-pink: linear-gradient(135deg, var(--color-pink) 0%, var(--color-pink-dark) 100%);
    --gradient-success: linear-gradient(135deg, var(--color-success) 0%, var(--color-success-dark) 100%);
    --gradient-join: linear-gradient(135deg, var(--color-join) 0%, var(--color-join-dark) 100%);
    --gradient-pay: linear-gradient(135deg, var(--color-pay) 0%, var(--color-pay-dark) 100%);
    --gradient-warning: linear-gradient(135deg, var(--color-warning) 0%, var(--color-warning-dark) 100%);
    --gradient-danger: linear-gradient(135deg, var(--color-danger) 0%, var(--color-danger-dark) 100%);
    --gradient-info: linear-gradient(135deg, var(--color-info) 0%, var(--color-info-dark) 100%);
    --gradient-card: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
    --gradient-page: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    
    /* Shadows */
    --shadow-xs: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    --shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
    --shadow-primary: 0 4px 14px rgba(13, 148, 136, 0.3);
    --shadow-indigo: 0 4px 14px rgba(99, 102, 241, 0.3);
    --shadow-purple: 0 4px 14px rgba(168, 85, 247, 0.3);
    --shadow-warning: 0 4px 14px rgba(245, 158, 11, 0.3);
    --shadow-danger: 0 4px 14px rgba(239, 68, 68, 0.3);
    
    /* Border Radius */
    --radius-sm: 0.375rem;
    --radius-md: 7px;
    --radius-lg: 0.625rem;
    --radius-xl: 0.75rem;
    --radius-2xl: 1rem;
    --radius-3xl: 1.25rem;
    --radius-full: 6px;
    
    /* Transitions */
    --transition-fast: 0.15s ease;
    --transition-normal: 0.2s ease;
    --transition-slow: 0.3s ease;
    --transition-bounce: 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    
    /* Typography */
    --font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --font-mono: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    --base-size: 0.8rem;
    --text-xs: 0.75rem;
    --text-sm: 0.8125rem;
    --text-base: 0.875rem;
    --text-lg: 1rem;
    --text-xl: 1.125rem;
    --text-2xl: 1.25rem;
    --text-3xl: 1.5rem;
    --text-4xl: 1.875rem;
    
    /* Spacing */
    --spacing-1: 0.25rem;
    --spacing-2: 2px 5px;
    --spacing-3: 0.75rem;
    --spacing-4: 1rem;
    --spacing-5: 1.25rem;
    --spacing-6: 1.5rem;
    --spacing-8: 2rem;
    --spacing-10: 2.5rem;
    --spacing-12: 3rem;
    
    /* Z-Index */
    --z-dropdown: 100;
    --z-sticky: 200;
    --z-fixed: 300;
    --z-modal-backdrop: 9999;
    --z-modal: 10000;
    --z-toast: 10001;
}

/* ================================================================
   2. BASE STYLES
   ================================================================ */
*,
*::before,
*::after {
    box-sizing: border-box;
}

body {
    font-family: var(--font-family);
    font-size: var(--base-size);
    line-height: 1.5;
    color: var(--color-gray-700);
    background: var(--gradient-page);
    margin: 0;
    padding: 0;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

a {
    color: var(--color-primary);
    text-decoration: none;
    transition: color var(--transition-normal);
}

a:hover {
    color: var(--color-primary-dark);
}

img {
    max-width: 100%;
    height: auto;
}

/* ================================================================
   3. PAGE LAYOUT
   ================================================================ */
.page-container,
.subscription-container {
    background: var(--gradient-page);
    min-height: 100vh;
    /* padding: var(--spacing-4); */
}

.page-content {
    max-width: 1600px;
    margin: 0 auto;
}

/* ================================================================
   4. PAGE HEADER CARD
   ================================================================ */
.page-header-card {
    background: var(--gradient-card);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    padding: var(--spacing-4) var(--spacing-5);
    margin-bottom: var(--spacing-6);
    border: 1px solid var(--color-gray-200);
}

/* ================================================================
   5. BREADCRUMB
   ================================================================ */
.breadcrumb,
.breadcrumb-container {
    display: flex;
    align-items: center;
    gap: var(--spacing-1);
    margin-bottom: var(--spacing-3);
    flex-wrap: wrap;
}

.breadcrumb-item {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-1);
    color: var(--color-gray-500);
    font-size: var(--base-size);
    text-decoration: none;
    transition: color var(--transition-normal);
}

.breadcrumb-item:hover {
    color: var(--primary-cyan);
}

.breadcrumb-item.active {
    color: var(--color-gray-400);
    pointer-events: none;
}

.breadcrumb-item svg {
    width: 16px;
    height: 16px;
}

.breadcrumb-separator {
    width: 16px;
    height: 16px;
    color: var(--color-gray-300);
    flex-shrink: 0;
}

/* ================================================================
   6. PAGE TITLE SECTION
   ================================================================ */
.page-title-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: var(--spacing-3);
}

.page-title-wrapper {
    display: flex;
    align-items: center;
    gap: var(--spacing-3);
}

.page-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--gradient-purple);
    box-shadow: var(--shadow-purple);
}

.page-icon svg {
    width: 24px;
    height: 24px;
    color: var(--color-white);
}

.page-icon.primary { background: var(--gradient-primary); box-shadow: var(--shadow-primary); }
.page-icon.indigo { background: var(--gradient-indigo); box-shadow: var(--shadow-indigo); }
.page-icon.purple { background: var(--gradient-purple); box-shadow: var(--shadow-purple); }
.page-icon.warning { background: var(--gradient-warning); box-shadow: var(--shadow-warning); }
.page-icon.danger { background: var(--gradient-danger); box-shadow: var(--shadow-danger); }

.page-title {
    font-size: var(--text-2xl);
    font-weight: 600;
    color: var(--color-gray-800);
    margin: 0;
}

.page-subtitle {
    font-size: var(--base-size);
    color: var(--color-gray-500);
    margin-top: var(--spacing-1);
}

/* ================================================================
   7. ACTION BAR & HEADER ACTIONS
   ================================================================ */
.action-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: var(--spacing-4);
}

.action-bar-left {
    flex: 1;
    min-width: 0;
}

.action-bar-left h1 {
    font-size: var(--text-3xl);
    font-weight: 700;
    color: var(--color-gray-800);
    margin: 0 0 var(--spacing-1) 0;
    display: flex;
    align-items: center;
    gap: var(--spacing-3);
}

.action-bar-left h1 svg {
    width: 28px;
    height: 28px;
    color: var(--color-primary);
}

.action-bar-left p {
    color: var(--color-gray-500);
    font-size: var(--base-size);
    margin: 0;
}

.action-bar-right,
.action-buttons,
.header-actions {
    display: flex;
    align-items: center;
    gap: var(--spacing-3);
    flex-wrap: wrap;
}

/* ================================================================
   8. STATS BADGE
   ================================================================ */
.stats-badge {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-2);
    padding: 0.625rem 1.125rem;
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    color: #5b21b6;
    font-size: var(--base-size);
    font-weight: 600;
    border-radius: var(--radius-md);
    border: 1px solid #c4b5fd;
}

.stats-badge svg {
    width: 18px;
    height: 18px;
}

/* ================================================================
   9. SEARCH BOX
   ================================================================ */
.search-box {
    position: relative;
    max-width: 320px;
    width: 100%;
}

.search-box .search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: var(--color-gray-400);
    pointer-events: none;
}

.search-box .form-input,
.search-box .search-input {
    padding-left: 2.75rem;
}

.search-input {
    width: 100%;
    padding: 0.625rem 1rem 0.625rem 2.75rem;
    border: 1.5px solid var(--color-gray-300);
    border-radius: var(--radius-md);
    font-size: var(--base-size);
    color: var(--color-gray-800);
    background: var(--color-white);
    transition: all var(--transition-normal);
}

.search-input:hover {
    border-color: var(--color-gray-400);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-cyan);
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
}

/* ================================================================
   10. BUTTONS
   ================================================================ */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: var(--spacing-2);
    padding: 0.625rem 1.125rem;
    border-radius: var(--radius-lg);
    font-size: var(--base-size);
    font-weight: 500;
    font-family: inherit;
    cursor: pointer;
    transition: all var(--transition-normal);
    border: none;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: var(--shadow-sm);
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

.btn svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    pointer-events: none;
}

/* Button Sizes */
.btn-sm {
    padding: 0.5rem 0.875rem;
    font-size: var(--text-sm);
}

.btn-sm svg {
    width: 16px;
    height: 16px;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: var(--text-lg);
}

.btn-lg svg {
    width: 20px;
    height: 20px;
}

/* Button Variants */
.btn-primary {
    background: var(--gradient-warning);
    color: var(--color-white) !important;
    box-shadow: var(--shadow-warning);
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.35);
}

.btn-secondary {
    background: var(--color-white) !important;
    color: var(--color-gray-700);
    border: 1.5px solid var(--color-gray-300);
}

.btn-secondary:hover:not(:disabled) {
    background: var(--color-gray-50);
    border-color: var(--color-gray-400);
}

.btn-indigo {
    background: var(--gradient-indigo);
    color: var(--color-white) !important;
}

.btn-indigo:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
}

.btn-purple {
    background: var(--gradient-purple);
    color: var(--color-white) !important;
}

.btn-purple:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(168, 85, 247, 0.35);
}

.btn-warning {
    background: var(--gradient-warning);
    color: var(--color-white) !important;
}

.btn-warning:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.35);
}

.btn-danger {
    background: var(--gradient-danger);
    color: var(--color-white) !important;
}

.btn-danger:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.35);
}

.btn-success {
    background: var(--gradient-join);
    color: var(--color-white) !important;
}

.btn-join {
    background: var(--gradient-join);
    color: var(--color-white) !important;
	margin-top: 3px;
	border-radius: 7px;
}

.btn-pay {
    background: var(--gradient-pay);
    color: var(--color-white) !important;
	margin-top: 3px;
	border-radius: 7px;
}

.btn-join:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(34, 197, 94, 0.35);
}

.btn-pay:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(34, 197, 94, 0.35);
}

.btn-success:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(34, 197, 94, 0.35);
}

.btn-info {
    background: var(--gradient-info);
    color: var(--color-white);
}

.btn-info:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.35);
}

.btn-ghost {
    background: transparent;
    color: var(--color-gray-600);
    box-shadow: none;
}

.btn-ghost:hover:not(:disabled) {
    background: var(--color-gray-100);
    color: var(--color-gray-800);
}

/* Icon Only Button */
.btn-icon {
    width: 40px;
    height: 40px;
    padding: 0;
    border-radius: var(--radius-lg);
}

.btn-icon.btn-sm {
    width: 34px;
    height: 34px;
}

.btn-icon.btn-lg {
    width: 48px;
    height: 48px;
}

/* Button with Badge */
.btn-badge {
    position: relative;
}

.btn-badge .badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    background: var(--color-danger);
    color: var(--color-white);
    font-size: 0.6875rem;
    font-weight: 600;
    border-radius: var(--radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--color-white);
}

/* Action Buttons */
.action-btn-group {
    display: flex;
    gap: var(--spacing-2);
    justify-content: center;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: var(--radius-md);
    transition: all var(--transition-normal);
    text-decoration: none;
    cursor: pointer;
    border: none;
}

.btn-view {
    background: var(--gradient-indigo);
    color: var(--color-white) !important;
    box-shadow: 0 2px 6px rgba(99, 102, 241, 0.3);
}

.btn-view:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
}

.btn-mail {
    background: var(--gradient-warning);
    color: var(--color-white);
    box-shadow: 0 2px 6px rgba(245, 158, 11, 0.3);
}

.btn-mail:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}

.btn-action svg {
    width: 18px;
    height: 18px;
}

/* ================================================================
   11. CARDS
   ================================================================ */
.card {
    background: var(--color-white);
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-md);
    border: 1px solid var(--color-gray-200);
    overflow: hidden;
}

.card-header {
    padding: var(--spacing-4) var(--spacing-5);
    border-bottom: 1px solid var(--color-gray-100);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--spacing-4);
}

.card-title {
    font-size: var(--text-lg);
    font-weight: 600;
    color: var(--color-gray-800);
    margin: 0;
}

.card-body {
    padding: var(--spacing-5);
}

.card-footer {
    padding: var(--spacing-4) var(--spacing-5);
    border-top: 1px solid var(--color-gray-100);
    background: var(--color-gray-50);
}

/* ================================================================
   12. STATS CARDS
   ================================================================ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--spacing-4);
    margin-bottom: var(--spacing-6);
}

.stat-card {
    background: var(--color-white);
    border-radius: var(--radius-2xl);
    padding: var(--spacing-5);
    box-shadow: var(--shadow-md);
    border: 1px solid var(--color-gray-200);
    display: flex;
    align-items: center;
    gap: var(--spacing-4);
    transition: all var(--transition-normal);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-icon svg {
    width: 28px;
    height: 28px;
    color: var(--color-white);
}

.stat-content {
    flex: 1;
    min-width: 0;
}

.stat-label {
    font-size: var(--text-sm);
    color: var(--color-gray-500);
    margin-bottom: var(--spacing-1);
    font-weight: 500;
}

.stat-value {
    font-size: var(--text-3xl);
    font-weight: 700;
    color: var(--color-gray-800);
    display: flex;
    align-items: baseline;
    gap: var(--spacing-2);
    line-height: 1.2;
}

.stat-subvalue {
    font-size: var(--text-base);
    font-weight: 400;
    color: var(--color-gray-400);
}

/* Stat Card Color Variants */
.stat-card-primary .stat-icon { background: var(--gradient-primary); }
.stat-card-cyan .stat-icon { background: var(--gradient-cyan); }
.stat-card-indigo .stat-icon { background: var(--gradient-indigo); }
.stat-card-purple .stat-icon { background: var(--gradient-purple); }
.stat-card-pink .stat-icon { background: linear-gradient(135deg, #f8c9e1 0%, #ec4899 100%); }
.stat-card-success .stat-icon { background: var(--gradient-success); }
.stat-card-warning .stat-icon { background: var(--gradient-warning); }
.stat-card-danger .stat-icon { background: var(--gradient-danger); }
.stat-card-info .stat-icon { background: var(--gradient-info); }
.stat-card-teal .stat-icon { background: linear-gradient(135deg, #26d9bb 0%, #0d9488 100%); }
.stat-card-amber .stat-icon { background: linear-gradient(135deg, #fde68a 0%, #f59e0b 100%); }
.stat-card-rose .stat-icon { background: linear-gradient(135deg, #fca5a5 0%, #f87171 100%); }
.stat-card-fuchsia .stat-icon { background: linear-gradient(135deg, #f6acef 0%, #d946ef 100%); }
.stat-card-blue .stat-icon { background: linear-gradient(135deg, #93c5fd 0%, #3b82f6 100%); }
.stat-card-emerald .stat-icon { background: linear-gradient(135deg, #86efac 0%, #22c55e 100%); }
.stat-card-violet .stat-icon { background: linear-gradient(135deg, #c4b5fd 0%, #a855f7 100%); }
.stat-card-sessions .stat-icon { background: linear-gradient(135deg, #f8c9e1 0%, #ec4899 100%); }
.stat-card-students .stat-icon { background: linear-gradient(135deg, #26d9bb 0%, #0d9488 100%); }
.stat-card-per-user .stat-icon { background: linear-gradient(135deg, #c4b5fd 0%, #a855f7 100%); }
.stat-card-price .stat-icon { background: linear-gradient(135deg, #fde68a 0%, #f59e0b 100%); }
.stat-card-code .stat-icon { background: linear-gradient(135deg, #93c5fd 0%, #3b82f6 100%); }
.stat-card-status .stat-icon { background: linear-gradient(135deg, #86efac 0%, #22c55e 100%); }
.stat-card-latest .stat-icon { background: linear-gradient(135deg, #f6acef 0%, #d946ef 100%); }
.stat-card-period .stat-icon { background: linear-gradient(135deg, #fca5a5 0%, #f87171 100%); }

/* ================================================================
   13. TABLES
   ================================================================ */
.table-card {
    background: var(--color-white);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--color-gray-200);
}

.table-wrapper {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.data-table thead {
    background: linear-gradient(135deg, var(--color-gray-50) 0%, var(--color-gray-100) 100%);
}

.data-table th {
    padding: 0.875rem 1rem;
    text-align: left;
    font-size: var(--text-xs);
    font-weight: 600;
    color: var(--color-gray-500);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--color-gray-200);
    white-space: nowrap;
}

.data-table th.text-center {
    text-align: center;
}

.data-table tbody tr {
    border-bottom: 1px solid var(--color-gray-100);
    transition: all var(--transition-fast);
}

.data-table tbody tr:hover {
    background: linear-gradient(90deg, #faf5ff 0%, var(--color-white) 100%);
}

.data-table tbody tr:last-child {
    border-bottom: none;
}

.data-table td {
    padding: 0.5rem 0.75rem;
    font-size: var(--base-size);
    color: var(--color-gray-700);
    vertical-align: middle;
}

.data-table td.text-center {
    text-align: center;
}

.data-table td a {
    color: var(--color-primary);
    text-decoration: none;
    transition: color var(--transition-normal);
}

.data-table td a:hover {
    color: var(--color-primary-dark);
    /* text-decoration: underline; */
}

/* Table Action Buttons */
.table-actions {
    display: flex;
    gap: var(--spacing-2);
    justify-content: center;
}

/* ================================================================
   14. BADGES & STATUS
   ================================================================ */
.badge {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-1);
    padding: 0.875rem 0.75rem;
    font-size: var(--text-xs);
    font-weight: 600;
    border-radius: var(--radius-full);
    white-space: nowrap;
}

.badge svg {
    width: 14px;
    height: 14px;
}

/* Badge Variants */
.badge-primary {
    background: linear-gradient(135deg, #ccfbf1 0%, #99f6e4 100%);
    color: #0f766e;
    border: 1px solid #5eead4;
}

.badge-indigo {
    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
    color: #4338ca;
    border: 1px solid #a5b4fc;
}

.badge-purple {
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    color: #5b21b6;
    border: 1px solid #c4b5fd;
}

.badge-success {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.badge-warning {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    border: 1px solid #fcd34d;
}

.badge-danger {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.badge-info {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #1e40af;
    border: 1px solid #93c5fd;
}

.badge-gray {
    background: linear-gradient(135deg, var(--color-gray-100) 0%, var(--color-gray-200) 100%);
    color: var(--color-gray-600);
    border: 1px solid var(--color-gray-300);
}

/* Subscription Code Badge */
.subscription-code {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-2);
    padding: var(--spacing-2);
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    color: #5b21b6;
    font-size: var(--base-size);
    font-weight: 600;
    border-radius: var(--radius-md);
    border: 1px solid #c4b5fd;
    font-family: var(--font-mono);
}

.subscription-code svg {
    width: 16px;
    height: 16px;
}

/* Session Badge */
.session-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #1e40af;
    font-size: var(--base-size);
    font-weight: 600;
    border-radius: var(--radius-md);
    border: 1px solid #93c5fd;
}

.session-badge svg {
    width: 14px;
    height: 14px;
}

/* Date Badge */
.date-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #4b5563;
    font-size: 0.8rem;
    font-weight: 500;
    border-radius: var(--radius-sm);
}

.date-badge svg {
    width: 14px;
    height: 14px;
    color: #6b7280;
}

.date-badge.start {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.date-badge.end {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 2px 5px;
    font-size: var(--text-xs);
    font-weight: 600;
    border-radius: var(--radius-full);
    text-transform: capitalize;
}

.status-active {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.status-active::before {
    content: '';
    width: 8px;
    height: 8px;
    background: var(--color-success);
    border-radius: 50%;
    animation: pulse-dot 2s infinite;
}

.status-inactive {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.status-inactive::before {
    content: '';
    width: 8px;
    height: 8px;
    background: var(--color-danger);
    border-radius: 50%;
}

.status-pending {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    border: 1px solid #fcd34d;
}

.status-pending::before {
    content: '';
    width: 8px;
    height: 8px;
    background: var(--color-warning);
    border-radius: 50%;
    animation: pulse-dot 2s infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* ================================================================
   15. FORMS
   ================================================================ */
.form-group {
    margin-bottom: var(--spacing-5);
}

.form-label {
    display: block;
    font-size: var(--base-size);
    font-weight: 500;
    color: var(--color-gray-700);
    margin-bottom: var(--spacing-2);
}

.form-label.required::after {
    content: '*';
    color: var(--color-danger);
    margin-left: var(--spacing-1);
}

.form-input,
.form-select,
.form-textarea {
    width: 100%;
    padding: 0.625rem 1rem;
    border: 1.5px solid var(--color-gray-300);
    border-radius: var(--radius-lg);
    font-size: var(--base-size);
    font-family: inherit;
    color: var(--color-gray-800);
    background: var(--color-white);
    transition: all var(--transition-normal);
}

.form-input:hover,
.form-select:hover,
.form-textarea:hover {
    border-color: var(--color-gray-400);
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
}

.form-input::placeholder,
.form-textarea::placeholder {
    color: var(--color-gray-400);
}

.form-input.error,
.form-select.error,
.form-textarea.error {
    border-color: var(--color-danger);
}

.form-input.error:focus,
.form-select.error:focus,
.form-textarea.error:focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
}

.form-textarea {
    min-height: 100px;
    resize: vertical;
}

.form-hint {
    font-size: var(--text-sm);
    color: var(--color-gray-500);
    margin-top: var(--spacing-1);
}

.form-error {
    font-size: var(--text-sm);
    color: var(--color-danger);
    margin-top: var(--spacing-1);
}

/* Checkbox & Radio */
.form-check {
    display: flex;
    align-items: center;
    gap: var(--spacing-2);
    cursor: pointer;
}

.form-check-input,
.checkbox-custom {
    width: 18px;
    height: 18px;
    accent-color: var(--color-primary);
    cursor: pointer;
}

.form-check-label {
    font-size: var(--base-size);
    color: var(--color-gray-700);
    cursor: pointer;
}

/* Date Range Grid */
.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--spacing-4);
}

/* Searchable Dropdown */
.searchable-dropdown {
    position: relative;
}

.dropdown-list {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    max-height: 200px;
    overflow-y: auto;
    background: var(--color-white);
    border: 1.5px solid var(--color-gray-300);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    z-index: var(--z-dropdown);
}

.dropdown-list.hidden {
    display: none;
}

.dropdown-item {
    padding: 0.75rem 1rem;
    font-size: var(--base-size);
    color: var(--color-gray-700);
    cursor: pointer;
    transition: background var(--transition-fast);
}

.dropdown-item:hover {
    background: #faf5ff;
    color: var(--color-primary);
}

/* ================================================================
   16. MODALS
   ================================================================ */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: var(--z-modal);
    padding: var(--spacing-4);
}

.modal-overlay.show {
    display: flex;
}

.modal-overlay.show .modal-container {
    animation: modalSlideIn 0.25s cubic-bezier(0.22, 1, 0.36, 1);
}

/* .modal-overlay:not(.hidden) {
    display: flex;
} */

.modal-container {
    background: var(--color-white);
    border-radius: var(--radius-2xl);
    box-shadow: var(--shadow-2xl);
    overflow: hidden;
    max-width: 560px;
    width: 100%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    animation: none;
}

.modal-container.modal-lg {
    max-width: 720px;
}

.modal-container.modal-sm {
    max-width: 400px;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(-20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.modal-header {
    background: var(--gradient-indigo);
    padding: var(--spacing-4) var(--spacing-5);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal-header.primary { background: var(--gradient-primary); }
.modal-header.purple { background: var(--gradient-purple); }
.modal-header.warning { background: var(--gradient-warning); }
.modal-header.danger { background: var(--gradient-danger); }
.modal-header.success { background: var(--gradient-success); }

.modal-title {
    font-size: var(--text-xl);
    font-weight: 600;
    color: var(--color-white);
    margin: 0;
    display: flex;
    align-items: center;
    gap: var(--spacing-2);
}

.modal-title svg {
    width: 22px;
    height: 22px;
}

.modal-header h3 {
    font-size: var(--text-xl);
    font-weight: 600;
    color: var(--color-white);
    margin: 0;
    display: flex;
    align-items: center;
    gap: var(--spacing-2);
}

.modal-header svg {
    width: 22px;
    height: 22px;
}

.modal-close,
.modal-close-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    border: none;
    color: var(--color-white);
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background var(--transition-normal);
    line-height: 1;
}

.modal-close:hover,
.modal-close-btn:hover {
    background: rgba(255, 255, 255, 0.25);
}

.modal-body {
    padding: var(--spacing-6);
    overflow-y: auto;
    flex: 1;
}

.modal-footer {
    padding: var(--spacing-4) var(--spacing-6);
    background: var(--color-gray-50);
    border-top: 1px solid var(--color-gray-200);
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: var(--spacing-3);
}

/* ================================================================
   17. SELECT ALL WRAPPER (For Mail Modal)
   ================================================================ */
.select-all-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-radius: var(--radius-md);
    margin-bottom: var(--spacing-4);
    border: 1px solid #fcd34d;
}

.select-all-wrapper label {
    display: flex;
    align-items: center;
    gap: var(--spacing-2);
    cursor: pointer;
    font-size: var(--base-size);
    font-weight: 500;
    color: #92400e;
}

.select-all-label {
    display: flex;
    align-items: center;
    gap: var(--spacing-2);
    cursor: pointer;
    font-size: var(--base-size);
    font-weight: 500;
    color: #92400e;
}

.selected-count {
    font-size: var(--text-xs);
    color: #92400e;
    font-weight: 600;
}

/* ================================================================
   18. STUDENT LIST (For Mail Modal)
   ================================================================ */
.student-list,
.student-dropdown {
    border: 1.5px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    max-height: 280px;
    overflow-y: auto;
    background: var(--color-white);
}

.student-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-3);
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--color-gray-100);
    cursor: pointer;
    transition: all var(--transition-fast);
}

.student-item:last-child {
    border-bottom: none;
}

.student-item:hover {
    background: #fef3c7;
}

.student-item.selected {
    background: #fef3c7;
}

.student-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--gradient-purple);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-white);
    font-weight: 600;
    font-size: var(--text-sm);
    text-transform: uppercase;
    flex-shrink: 0;
}

.student-info {
    flex: 1;
    min-width: 0;
}

.student-name {
    font-weight: 600;
    color: var(--color-gray-800);
    font-size: var(--base-size);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.student-email {
    font-size: var(--text-xs);
    color: var(--color-gray-500);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.student-hint {
    font-size: var(--text-xs);
    color: var(--color-gray-500);
    margin-top: var(--spacing-2);
    text-align: center;
}

/* ================================================================
   19. MODAL SEARCH
   ================================================================ */
.modal-search {
    margin-bottom: var(--spacing-4);
}

.modal-search-wrapper {
    position: relative;
}

.modal-search-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: var(--color-gray-400);
    pointer-events: none;
}

.modal-search-input {
    width: 100%;
    padding: 0.625rem 1rem 0.625rem 2.5rem;
    border: 1.5px solid var(--color-gray-300);
    border-radius: var(--radius-md);
    font-size: var(--base-size);
    transition: all var(--transition-normal);
}

.modal-search-input:focus {
    outline: none;
    border-color: var(--color-warning);
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
}

/* ================================================================
   20. TOAST NOTIFICATIONS
   ================================================================ */
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: var(--z-toast);
    display: flex;
    flex-direction: column;
    gap: var(--spacing-3);
    pointer-events: none;
}

.toast,
.toast-notification {
    min-width: 300px;
    max-width: 420px;
    padding: 1rem 1.25rem;
    border-radius: var(--radius-xl);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    gap: var(--spacing-3);
    animation: toastSlideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    pointer-events: auto;
}

.toast-success {
    background: var(--gradient-success);
    color: var(--color-white);
}

.toast-error {
    background: var(--gradient-danger);
    color: var(--color-white);
}

.toast-warning {
    background: var(--gradient-warning);
    color: var(--color-white);
}

.toast-info {
    background: var(--gradient-info);
    color: var(--color-white);
}

.toast-icon {
    width: 22px;
    height: 22px;
    flex-shrink: 0;
}

.toast-message {
    flex: 1;
    font-size: var(--base-size);
    font-weight: 500;
}

.toast-close {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: var(--color-white);
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background var(--transition-normal);
    line-height: 1;
}

.toast-close:hover {
    background: rgba(255, 255, 255, 0.3);
}

@keyframes toastSlideIn {
    from {
        transform: translateX(120%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.toast.hiding,
.toast-notification.hiding {
    animation: toastSlideOut 0.3s ease forwards;
}

@keyframes toastSlideOut {
    to {
        transform: translateX(120%);
        opacity: 0;
    }
}

/* ================================================================
   21. NO DATA STATE
   ================================================================ */
.no-data,
.no-data-state {
    text-align: center;
    padding: 4rem var(--spacing-4);
}

.no-data-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto var(--spacing-6);
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.no-data-icon svg {
    width: 40px;
    height: 40px;
    color: #7c3aed;
}

.no-data-title {
    font-size: var(--text-xl);
    font-weight: 600;
    color: var(--color-gray-700);
    margin-bottom: var(--spacing-2);
}

.no-data-subtitle {
    font-size: var(--base-size);
    color: var(--color-gray-500);
}

/* ================================================================
   22. ALERTS
   ================================================================ */
.alert {
    padding: var(--spacing-4);
    border-radius: var(--radius-lg);
    margin-bottom: var(--spacing-4);
    display: flex;
    align-items: flex-start;
    gap: var(--spacing-3);
}

.alert svg {
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    margin-top: 1px;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.alert-warning {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
}

.alert-info {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
}

/* ================================================================
   23. LOADING SPINNER
   ================================================================ */
.spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: var(--color-white);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

.spinner-dark {
    border-color: rgba(0, 0, 0, 0.1);
    border-top-color: var(--color-gray-600);
}

.spinner-primary {
    border-color: rgba(13, 148, 136, 0.2);
    border-top-color: var(--color-primary);
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}

/* ================================================================
   24. UTILITY CLASSES
   ================================================================ */
/* Text */
.text-xs { font-size: var(--text-xs); }
.text-sm { font-size: var(--text-sm); }
.text-base { font-size: var(--text-base); }
.text-lg { font-size: var(--text-lg); }
.text-xl { font-size: var(--text-xl); }
.text-2xl { font-size: var(--text-2xl); }
.text-3xl { font-size: var(--text-3xl); }

.font-normal { font-weight: 400; }
.font-medium { font-weight: 500; }
.font-semibold { font-weight: 600; }
.font-bold { font-weight: 700; }

.text-center { text-align: center; }
.text-left { text-align: left; }
.text-right { text-align: right; }

.text-primary { color: var(--color-primary); }
.text-gray-400 { color: var(--color-gray-400); }
.text-gray-500 { color: var(--color-gray-500); }
.text-gray-600 { color: var(--color-gray-600); }
.text-gray-700 { color: var(--color-gray-700); }
.text-gray-800 { color: var(--color-gray-800); }

.text-success { color: var(--color-success); }
.text-danger { color: var(--color-danger); }
.text-warning { color: var(--color-warning); }

.text-mono { font-family: var(--font-mono); }

/* Display */
.hidden { display: none !important; }
.block { display: block; }
.inline-block { display: inline-block; }
.flex { display: flex; }
.inline-flex { display: inline-flex; }
.grid { display: grid; }

/* Flexbox */
.items-center { align-items: center; }
.items-start { align-items: flex-start; }
.items-end { align-items: flex-end; }
.justify-center { justify-content: center; }
.justify-between { justify-content: space-between; }
.justify-end { justify-content: flex-end; }
.flex-wrap { flex-wrap: wrap; }
.flex-1 { flex: 1; }
.gap-1 { gap: var(--spacing-1); }
.gap-2 { gap: var(--spacing-2); }
.gap-3 { gap: var(--spacing-3); }
.gap-4 { gap: var(--spacing-4); }
.gap-6 { gap: var(--spacing-6); }

/* Margin */
.m-0 { margin: 0; }
.mt-1 { margin-top: var(--spacing-1); }
.mt-2 { margin-top: var(--spacing-2); }
.mt-4 { margin-top: var(--spacing-4); }
.mt-6 { margin-top: var(--spacing-6); }
.mb-1 { margin-bottom: var(--spacing-1); }
.mb-2 { margin-bottom: var(--spacing-2); }
.mb-4 { margin-bottom: var(--spacing-4); }
.mb-6 { margin-bottom: var(--spacing-6); }
.ml-auto { margin-left: auto; }
.mr-auto { margin-right: auto; }

/* Padding */
.p-0 { padding: 0; }
.p-2 { padding: var(--spacing-2); }
.p-4 { padding: var(--spacing-4); }
.p-6 { padding: var(--spacing-6); }
.px-4 { padding-left: var(--spacing-4); padding-right: var(--spacing-4); }
.py-2 { padding-top: var(--spacing-2); padding-bottom: var(--spacing-2); }

/* Width */
.w-full { width: 100%; }
.max-w-full { max-width: 100%; }
.min-w-0 { min-width: 0; }

/* Border Radius */
.rounded { border-radius: var(--radius-md); }
.rounded-lg { border-radius: var(--radius-lg); }
.rounded-xl { border-radius: var(--radius-xl); }
.rounded-2xl { border-radius: var(--radius-2xl); }
.rounded-full { border-radius: var(--radius-full); }

/* Shadows */
.shadow-sm { box-shadow: var(--shadow-sm); }
.shadow-md { box-shadow: var(--shadow-md); }
.shadow-lg { box-shadow: var(--shadow-lg); }

/* Transitions */
.transition { transition: all var(--transition-normal); }

/* Overflow */
.overflow-hidden { overflow: hidden; }
.overflow-auto { overflow: auto; }
.overflow-x-auto { overflow-x: auto; }
.overflow-y-auto { overflow-y: auto; }

/* Visibility */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* ================================================================
   25. CUSTOM SCROLLBAR
   ================================================================ */
.custom-scrollbar::-webkit-scrollbar,
.table-wrapper::-webkit-scrollbar,
.dropdown-list::-webkit-scrollbar,
.student-list::-webkit-scrollbar,
.student-dropdown::-webkit-scrollbar,
.modal-body::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track,
.table-wrapper::-webkit-scrollbar-track,
.dropdown-list::-webkit-scrollbar-track,
.student-list::-webkit-scrollbar-track,
.student-dropdown::-webkit-scrollbar-track,
.modal-body::-webkit-scrollbar-track {
    background: var(--color-gray-100);
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb,
.table-wrapper::-webkit-scrollbar-thumb,
.dropdown-list::-webkit-scrollbar-thumb,
.student-list::-webkit-scrollbar-thumb,
.student-dropdown::-webkit-scrollbar-thumb,
.modal-body::-webkit-scrollbar-thumb {
    background: var(--color-gray-300);
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover,
.table-wrapper::-webkit-scrollbar-thumb:hover,
.dropdown-list::-webkit-scrollbar-thumb:hover,
.student-list::-webkit-scrollbar-thumb:hover,
.student-dropdown::-webkit-scrollbar-thumb:hover,
.modal-body::-webkit-scrollbar-thumb:hover {
    background: var(--color-gray-400);
}

/* ================================================================
   26. RESPONSIVE DESIGN
   ================================================================ */
@media (max-width: 1024px) {
    /* .page-container,
    .subscription-container {
        padding: var(--spacing-3);
    } */
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }
}

@media (max-width: 768px) {
    :root {
        --text-3xl: 1.375rem;
        --text-2xl: 1.125rem;
    }
    
    .page-header-card {
        padding: var(--spacing-3) var(--spacing-4);
    }

    .page-title {
        font-size: 1.125rem;
    }

    .page-icon {
        width: 40px;
        height: 40px;
    }

    .page-icon svg {
        width: 20px;
        height: 20px;
    }
    
    .action-bar,
    .page-title-section {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .action-buttons,
    .header-actions {
        width: 100%;
        justify-content: space-between;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-value {
        font-size: var(--text-2xl);
    }
    
    .data-table th,
    .data-table td {
        padding: 0.75rem var(--spacing-2);
        font-size: var(--text-sm);
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .modal-container {
        max-width: 95%;
    }
    
    .modal-footer {
        flex-direction: column;
    }
    
    .modal-footer .btn {
        width: 100%;
    }
    
    .toast,
    .toast-notification {
        min-width: auto;
        max-width: calc(100vw - 2rem);
    }
    
    .search-box {
        max-width: 100%;
    }

    .action-btn-group {
        flex-direction: column;
        gap: 0.375rem;
    }
}

@media (max-width: 480px) {
    /* .page-container,
    .subscription-container {
        padding: var(--spacing-2);
    } */
    
    .stat-card {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
    }
    
    .btn {
        padding: 0.5rem 0.875rem;
        font-size: var(--text-sm);
    }
    
    .breadcrumb-item span {
        display: none;
    }
    
    .modal-header {
        padding: var(--spacing-4);
    }
    
    .modal-body {
        padding: var(--spacing-4);
    }
    
    .modal-footer {
        padding: var(--spacing-3) var(--spacing-4);
    }
}

/* ================================================================
   27. PRINT STYLES
   ================================================================ */
@media print {
    .page-header-card,
    .action-buttons,
    .action-bar-right,
    .header-actions,
    .toast-container,
    .modal-overlay {
        display: none !important;
    }
    
    .card,
    .table-card {
        box-shadow: none;
        border: 1px solid #ccc;
    }
    
    body {
        background: white;
    }
}