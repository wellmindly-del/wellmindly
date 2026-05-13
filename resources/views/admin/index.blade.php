@extends('template.admin.layout')
@section('title', 'Admin Dashboard - Well Mindly')

@section('main')
<style>
    /* ========== STATS GRID ========== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        border-radius: 16px 0 0 16px;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .stat-card-users::before { background: linear-gradient(135deg, #10B981, #059669); }
    .stat-card-therapists::before { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .stat-card-bookings::before { background: linear-gradient(135deg, #EF4444, #DC2626); }
    .stat-card-revenue::before { background: linear-gradient(135deg, #3B82F6, #2563EB); }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-card-users .stat-icon { background: linear-gradient(135deg, #d1fae5, #a7f3d0); }
    .stat-card-therapists .stat-icon { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .stat-card-bookings .stat-icon { background: linear-gradient(135deg, #fee2e2, #fecaca); }
    .stat-card-revenue .stat-icon { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }

    .stat-card-users .stat-icon svg { color: #059669; }
    .stat-card-therapists .stat-icon svg { color: #D97706; }
    .stat-card-bookings .stat-icon svg { color: #DC2626; }
    .stat-card-revenue .stat-icon svg { color: #2563EB; }

    .stat-icon svg {
        width: 28px;
        height: 28px;
    }

    .stat-content {
        flex: 1;
    }

    .stat-value {
        display: block;
        font-size: 1.75rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 500;
    }

    .stat-arrow {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .stat-card:hover .stat-arrow {
        background: #0d9488;
    }

    .stat-card:hover .stat-arrow svg {
        color: white;
    }

    .stat-arrow svg {
        width: 16px;
        height: 16px;
        color: #9ca3af;
    }

    /* ========== DASHBOARD CARDS ========== */
    .dashboard-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .card-title-wrapper {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .card-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .card-icon svg {
        width: 22px;
        height: 22px;
        color: white;
    }

    .card-icon.blue { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .card-icon.green { background: linear-gradient(135deg, #10B981, #059669); }
    .card-icon.yellow { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .card-icon.purple { background: linear-gradient(135deg, #8B5CF6, #7C3AED); }

    .card-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .card-subtitle {
        font-size: 0.8125rem;
        color: #6b7280;
        margin: 0.125rem 0 0 0;
    }

    .card-filters {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.8rem;
        color: #374151;
        background: white;
        cursor: pointer;
        transition: all 0.2s;
		width:152px;
		margin-left:2px;
    }

    .filter-select:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    /* ========== CHARTS GRID ========== */
    .charts-grid {
        display: grid;
        gap: 1.5rem;
        margin-bottom: 1.5rem;   
    }

    .charts-grid-2 {
        grid-template-columns: repeat(2, 1fr);
    }

    .charts-grid-revenue {
        grid-template-columns: 1fr 1fr;
    }

    .chart-card {
        margin-bottom: 0;
    }

    .chart-card-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        padding: 1.25rem;
        text-align: center;
    }
	
	/* 📱 Mobile fix */
@media (max-width: 768px) {
  .charts-grid {
    grid-template-columns: 1fr; /* ek hi column */
  }
}

    .chart-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chart-icon svg {
        width: 24px;
        height: 24px;
        color: white;
    }

    .chart-icon.users { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .chart-icon.therapists { background: linear-gradient(135deg, #0d9488, #14b8a6); }
    .chart-icon.sessions { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .chart-icon.revenue { background: linear-gradient(135deg, #10B981, #059669); }

    .chart-title {
        font-size: 1rem;
        font-weight: 600;
        color: #374151;
        margin: 0;
    }

    .chart-body {
        padding: 0 1.5rem 1rem;
        display: flex;
        justify-content: center;
    }

    .chart-legend {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        padding: 0 1.5rem 1.5rem;
    }

    /* Legend Item Styles */
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid transparent;
    }

    .legend-item:hover {
        background: #f3f4f6;
    }

    .legend-item.focused {
        background: #f0fdfa;
        border-color: #0d9488;
        box-shadow: 0 2px 8px rgba(13, 148, 136, 0.2);
    }

    /* ========== TABLES ========== */
    .tables-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .table-card {
        margin-bottom: 0;
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
    }

    .table-title-wrapper {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .table-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-icon svg {
        width: 22px;
        height: 22px;
        color: white;
    }

    .table-icon.therapist { background: linear-gradient(135deg, #0d9488, #14b8a6); }
    .table-icon.customer { background: linear-gradient(135deg, #3B82F6, #2563EB); }

    .table-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .table-subtitle {
        font-size: 0.8125rem;
        color: #6b7280;
        margin: 0;
    }

    .view-all-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f0fdfa, #e0f7fa);
        color: #0d9488;
        border-radius: 8px;
        font-size: 0.8125rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .view-all-btn:hover {
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        color: white;
        transform: translateY(-1px);
    }

    .view-all-btn svg {
        width: 14px;
        height: 14px;
    }

    .table-body {
        padding: 0;
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table thead {
        background: #f9fafb;
    }

    .modern-table th {
        padding: 0.875rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .modern-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: background 0.2s;
    }

    .modern-table tbody tr:hover {
        background: #f0fdfa;
    }

    .modern-table tbody tr:last-child {
        border-bottom: none;
    }

    .modern-table td {
        padding: 1rem 1.5rem;
        font-size: 0.8rem;
        color: #374151;
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
    }

    .user-name {
        font-weight: 600;
        color: #111827;
    }

    /* Customer List */
    .customer-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .customer-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: background 0.2s;
    }

    .customer-item:hover {
        background: #f0fdfa;
    }

    .customer-item:last-child {
        border-bottom: none;
    }

    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
    }

    .customer-info {
        flex: 1;
        min-width: 0;
    }

    .customer-name {
        display: block;
        font-size: 0.9375rem;
        font-weight: 600;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .customer-email {
        display: block;
        font-size: 0.8125rem;
        color: #6b7280;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .customer-location {
        font-size: 0.8125rem;
        color: #9ca3af;
        text-align: right;
    }

    /* Acquisition Table */
    .acquisition-card {
        max-width: 800px;
    }

    .acquisition-table {
        width: 100%;
        border-collapse: collapse;
    }

    .acquisition-table thead {
        background: #f9fafb;
    }

    .acquisition-table th {
        padding: 0.875rem 1rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .acquisition-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
    }

    .acquisition-table tbody tr:last-child {
        border-bottom: none;
    }

    .acquisition-table td {
        padding: 1rem;
        font-size: 0.8rem;
        color: #374151;
    }

    .acquisition-table td strong {
        color: #111827;
    }

    .progress-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .progress-value {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        min-width: 32px;
    }

    .progress-bar {
        flex: 1;
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.5s ease;
    }

    .progress-fill.cyan { background: linear-gradient(90deg, #06b6d4, #0891b2); }
    .progress-fill.orange { background: linear-gradient(90deg, #fb923c, #f97316); }
    .progress-fill.teal { background: linear-gradient(90deg, #14b8a6, #0d9488); }
    .progress-fill.pink { background: linear-gradient(90deg, #ec4899, #db2777); }
    .progress-fill.indigo { background: linear-gradient(90deg, #6366f1, #4f46e5); }
    .progress-fill.purple { background: linear-gradient(90deg, #a855f7, #9333ea); }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1280px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .charts-grid-3 {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .charts-grid-revenue {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 1024px) {
        .tables-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .charts-grid-3 {
            grid-template-columns: 1fr;
        }
        
        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .card-filters {
            width: 100%;
        }
        
        .filter-select {
            flex: 1;
        }

        .stat-card {
            padding: 1.25rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 640px) {
        .table-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .modern-table th,
        .modern-table td {
            padding: 0.75rem 1rem;
        }

        .customer-location {
            display: none;
        }
    }

    /* ========== PAGE HEADER CARD ========== */
    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #f0fdf4 100%);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
    }

    /* ========== BREADCRUMB ========== */
    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.2s;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }

    .breadcrumb-item:hover:not(.active) {
        color: #0d9488;
        background: rgba(13, 148, 136, 0.08);
    }

    .breadcrumb-item.active {
        color: #374151;
        font-weight: 600;
        background: rgba(13, 148, 136, 0.1);
        padding: 0.25rem 0.75rem;
    }

    .breadcrumb-item svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .breadcrumb-separator {
        width: 16px;
        height: 16px;
        color: #d1d5db;
        flex-shrink: 0;
    }

    /* ========== PAGE TITLE SECTION ========== */
    .page-title-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-title-wrapper {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    }

    .page-icon svg {
        width: 24px;
        height: 24px;
        color: white;
    }

    .page-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
        line-height: 1.2;
    }

    .page-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 0.25rem 0 0 0;
    }

    /* ========== PAGE ACTIONS ========== */
    .page-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        color: white;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.4);
        color: white;
    }

    .btn-primary svg {
        width: 18px;
        height: 18px;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: white;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
        color: #374151;
    }

    .btn-secondary svg {
        width: 18px;
        height: 18px;
    }

    .btn-danger {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
        color: white;
    }

    .btn-danger svg {
        width: 18px;
        height: 18px;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header-card {
            padding: 1rem;
        }

        .page-title-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-title-wrapper {
            width: 100%;
        }

        .page-icon {
            width: 40px;
            height: 40px;
        }

        .page-icon svg {
            width: 20px;
            height: 20px;
        }

        .page-title {
            font-size: 1.25rem;
        }

        .page-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .breadcrumb-container {
            gap: 0.25rem;
        }

        .breadcrumb-item {
            font-size: 0.8125rem;
            padding: 0.125rem 0.375rem;
        }
    }

    @media (max-width: 480px) {
        .breadcrumb-item span {
            display: none;
        }

        .breadcrumb-item svg {
            display: block;
        }

        .breadcrumb-item:last-child span {
            display: inline;
        }
    }
	
	#usersChart {
        height: 265px !important;
        width: 265px !important;
    }	  
	
	#therapistsChart {
        height: 265px !important;
        width: 265px !important;
    }	 
	
	#sessionsChart {
        height: 265px !important;
        width: 265px !important;
    }
	
	#revenueChart {
        height: 265px !important;
        width: 265px !important;
    }

    /* Doughnut Chart Cursor */
    #usersChart,
    #therapistsChart,
    #sessionsChart,
    #revenueChart {
        cursor: pointer;
    }
	
	
.select2-container .select2-selection--single {
    height: 38px !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 8px !important;
    background: white !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
    color: #374151 !important;
    font-size: 0.8rem !important;
    padding-left: 10px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}

.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #0d9488 !important;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1) !important;
    outline: none !important;
}

.select2-dropdown {
    border: 1px solid #e5e7eb !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    font-size: 0.8rem !important;
}

.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #0d9488 !important;
}

.select2-search--dropdown .select2-search__field {
    border: 1px solid #e5e7eb !important;
    border-radius: 6px !important;
    padding: 6px 10px !important;
    font-size: 0.8rem !important;
}

.select2-search--dropdown .select2-search__field:focus {
    outline: none !important;
    border-color: #0d9488 !important;
}
</style>

{{-- Page Header --}}
<div class="page-header-card">
    <nav class="breadcrumb-container" aria-label="Breadcrumb">
        <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item active">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Dashboard
        </a>
    </nav>

    <div class="page-title-section">
        <div class="page-title-wrapper">
            <div class="page-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Admin Dashboard 📊</h1>
                <p class="page-subtitle">Welcome back! Here's your business overview</p>
            </div>
        </div>
		
		{{-- ✅ YAHAN BUTTON ADD KARO --}}
        <div class="page-actions">
            <button onclick="exportDashboardPDF()" class="btn-primary" id="exportBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export PDF
            </button>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="stats-grid">
    <a href="{{route('admin.userlist')}}" class="stat-card stat-card-users">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value counter" data-target="{{ $totalUsers }}">0</span>
            <span class="stat-label">Total Users</span>
        </div>
        <div class="stat-arrow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <a href="{{route('admin.therapylist')}}" class="stat-card stat-card-therapists">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value counter" data-target="{{ $totalTherapists }}">0</span>
            <span class="stat-label">Total Counsellors</span>
        </div>
        <div class="stat-arrow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <a href="{{route('admin.bookings.index')}}" class="stat-card stat-card-bookings">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value counter" data-target="{{ $totalBookings }}">0</span>
            <span class="stat-label">Total Bookings</span>
        </div>
        <div class="stat-arrow">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <div class="stat-card stat-card-revenue">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value counter" data-target="{{ (int) $totalRevenue }}" data-prefix="AED">AED 0</span>
            <span class="stat-label">Total Revenue</span>
        </div>
    </div>
</div>

{{-- Therapy Usage Chart --}}
<div class="dashboard-card">
    <div class="card-header">
        <div class="card-title-wrapper">
            <div class="card-icon blue">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="card-title">Therapy Usage 📈</h2>
                <p class="card-subtitle">No. of Used Therapy per Year</p>
            </div>
        </div>
        <div class="card-filters">
            <select id="yearFilter" class="filter-select">
                @foreach($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
            <select id="statusFilter" class="filter-select">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="rejected">Rejected</option>
                <option value="paid">Paid</option>
                <option value="completed">Completed</option>
            </select>
			
			<select id="therapistFilter" class="filter-select select2-therapist">
                <option value="all">All Counsellors</option>
                @foreach($therapists as $therapist)
                    <option value="{{ $therapist->user_id }}">
                        {{ $therapist->full_name }}
                    </option>
                @endforeach
            </select>

        </div>
    </div>
    <div class="card-body">
        <canvas id="therapyChart" height="110"></canvas>
    </div>
</div>

{{-- Doughnut Charts Row --}}
<div class="charts-grid charts-grid-2">
    <div class="dashboard-card chart-card">
        <div class="chart-card-header">
            <div class="chart-icon users">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <h3 class="chart-title">Total Users</h3>
        </div>
        <div class="chart-body">
            <canvas id="usersChart" height="180"></canvas>
        </div>
        <div id="usersLegend" class="chart-legend"></div>
    </div>

    <div class="dashboard-card chart-card">
        <div class="chart-card-header">
            <div class="chart-icon therapists">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 class="chart-title">Registered Entities</h3>
        </div>
        <div class="chart-body">
            <canvas id="therapistsChart" height="180"></canvas>
        </div>
        <div id="therapistsLegend" class="chart-legend"></div>
    </div>
</div>

{{-- Revenue & User/Therapist Charts --}}
<div class="charts-grid charts-grid-revenue">
    <div class="dashboard-card chart-card">
        <div class="chart-card-header">
            <div class="chart-icon revenue">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="chart-title">Total Revenue 💰</h3>
			<select id="revenueTherapistFilter" class="filter-select select2-therapist">
                <option value="all">All Counsellors</option>
                @foreach($therapists as $therapist)
                    <option value="{{ $therapist->user_id }}">
                        {{ $therapist->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="chart-body">
            <canvas id="revenueChart"></canvas>
        </div>
        <div id="revenueLegend" class="chart-legend"></div>
    </div>
	
	<div class="dashboard-card chart-card">
        <div class="chart-card-header">
            <div class="chart-icon sessions">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; gap:15px;">
                <h3 class="chart-title" style="margin: 0;">
                    Total Sessions
                </h3>
                <select id="sessionstherapistFilter" class="filter-select select2-therapist">
                    <option value="all">All Counsellors</option>
                    @foreach($therapists as $therapist)
                        <option value="{{ $therapist->user_id }}">
                            {{ $therapist->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="sessionsChart" height="180"></canvas>
        </div>
        <div id="sessionsLegend" class="chart-legend"></div> 
    </div>
</div>

<div class="dashboard-card">
    <div class="card-header">
        <div class="card-title-wrapper">
            <div class="card-icon green">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <div>
                <h2 class="card-title">User & Counsellor Registrations</h2>
                <p class="card-subtitle">Monthly registration trends</p>
            </div>
        </div>
        <select id="yearFilterUserTherapist" class="filter-select">
            @foreach($years as $y)
            <option value="{{ $y }}">{{ $y }}</option>
            @endforeach
        </select>
    </div>
    <div class="card-body">
        <canvas id="userTherapistChart" height="90"></canvas>
    </div>
</div>

{{-- Revenue Month Chart --}}
<div class="dashboard-card">
    <div class="card-header">
        <div class="card-title-wrapper">
            <div class="card-icon yellow">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="card-title">Revenue Month-wise 📊</h2>
                <p class="card-subtitle">Subscription vs Service Revenue</p>
            </div>
        </div>
		<div class="filter-wrapper" style="display:flex; gap:10px;">
            <select id="therapistFilterRevenueMonth" class="filter-select select2-therapist">
                <option value="all">All Counsellors</option> 
                @foreach($therapists as $therapist)
                    <option value="{{ $therapist->user_id }}">
                        {{ $therapist->full_name }}
                    </option>
                @endforeach
            </select>
            <select id="yearFilterRevenue" class="filter-select">
                @foreach($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="card-body">
        <canvas id="revenueMonthChart" height="100"></canvas>
    </div>
</div>

{{-- Tables Row --}}
<div class="tables-grid">
    {{-- Therapists Table --}}
    <div class="dashboard-card table-card">
        <div class="table-header">
            <div class="table-title-wrapper">
                <div class="table-icon therapist">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="table-title">Counsellors 👨‍⚕️</h3>
                    <p class="table-subtitle">Latest registered Counsellors</p>
                </div>
            </div>
            <a href="{{route('admin.therapylist')}}" class="view-all-btn">
                View all
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="table-body">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($therapylist as $therapist)
                    <tr onclick="window.location='{{ route('admin.theraphistform',['id'=>$therapist->id]) }}'">
                        <td>
                            <div class="user-cell">
                                <img src="{{asset('public')}}/{{$therapist->profile_photo}}" alt="{{$therapist->first_name}}" class="user-avatar">
                                <span class="user-name">{{$therapist->first_name}}</span>
                            </div>
                        </td>
                        <td>{{$therapist->email}}</td>
                        <td>{{$therapist->phone_number}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Customers List --}}
    <div class="dashboard-card table-card">
        <div class="table-header">
            <div class="table-title-wrapper">
                <div class="table-icon customer">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="table-title">Latest Customers 👥</h3>
                    <p class="table-subtitle">Recently registered customers</p>
                </div>
            </div>
            <a href="{{route('admin.userlist')}}" class="view-all-btn">
                View all
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="table-body">
            <ul class="customer-list">
                @foreach($customerlist as $customers)
                <li class="customer-item" onclick="window.location='{{route('admin.customerform',['id'=>$customers->id])}}'">
                    <img src="{{ $customers->detail && $customers->detail->profile_photo ? asset('public/'.$customers->detail->profile_photo) : asset('public/'.'profile_photos/idPrULcRyukIz1z1tVC1YTZqZfITN28EuCy1sKk0.png') }}" alt="{{ $customers->name }}" class="customer-avatar">
                    <div class="customer-info">
                        <span class="customer-name">{{ $customers->name ?? 'N/A' }}</span>
                        <span class="customer-email">{{ $customers->email ?? 'N/A' }}</span>
                    </div>
                    <span class="customer-location">
                        {{ optional($customers->detail)->city ?? '' }}
                        {{ optional($customers->detail)->state ? ', '.optional($customers->detail)->state : '' }}
                    </span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

{{-- Acquisition Overview --}}
{{-- ===== DYNAMIC THERAPIST ACQUISITION OVERVIEW ===== --}}
<div class="dashboard-card acquisition-card">
    <div class="card-header">
        <div class="card-title-wrapper">
            <div class="card-icon purple">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="card-title">Counsellor Performance 🎯</h2>
                <p class="card-subtitle">Completed sessions per Counsellor</p>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="acquisition-table" id="therapist-acquisition-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Counsellors Name</th>
                    <th>Total Bookings</th>
                    <th>Completed</th>
                    <th>Progress (Completed %)</th>
                </tr>
            </thead>
            <tbody id="therapist-acquisition-body">
                <tr>
                    <td colspan="5" class="text-center py-4" style="color:#9ca3af;">
                        Loading...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Extra CSS for new columns --}}
<style>
    .acquisition-card { max-width: 100%; }

    .acquisition-table th:nth-child(1),
    .acquisition-table td:nth-child(1) {
        width: 40px;
        text-align: center;
    }

    .acquisition-table th:nth-child(3),
    .acquisition-table td:nth-child(3),
    .acquisition-table th:nth-child(4),
    .acquisition-table td:nth-child(4) {
        text-align: center;
        width: 120px;
    }

    .acquisition-table th:nth-child(5),
    .acquisition-table td:nth-child(5) {
        width: 280px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
{{-- jsPDF + html2canvas CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

{{-- Progress bar colors cycle karte hain --}}
<script>
(function () {
    const progressColors = ['cyan', 'orange', 'teal', 'pink', 'indigo', 'purple', 'cyan', 'orange', 'teal', 'pink'];

    function loadTherapistAcquisition() {
        fetch("{{ route('admin.therapist.acquisition.stats') }}")
            .then(res => res.json())
            .then(res => {
                const tbody = document.getElementById('therapist-acquisition-body');

                if (!res.therapists || res.therapists.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center py-4" style="color:#9ca3af;">
                                No data found
                            </td>
                        </tr>`;
                    return;
                }

                tbody.innerHTML = res.therapists.map((t, i) => `
                    <tr>
                        <td style="color:#6b7280; font-weight:600;">${i + 1}</td>
                        <td style="font-weight:600; color:#111827;">${t.name || 'N/A'}</td>
                        <td><strong>${t.total_bookings}</strong></td>
                        <td><strong style="color:#059669;">${t.completed_bookings}</strong></td>
                        <td>
                            <div class="progress-wrapper">
                                <span class="progress-value">${t.percentage}%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill ${progressColors[i % progressColors.length]}"
                                         style="width: 0%"
                                         data-width="${t.percentage}%">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                `).join('');

                // Animate progress bars
                setTimeout(() => {
                    document.querySelectorAll('#therapist-acquisition-body .progress-fill').forEach(bar => {
                        bar.style.transition = 'width 0.8s ease';
                        bar.style.width = bar.dataset.width;
                    });
                }, 100);
            })
            .catch(() => {
                document.getElementById('therapist-acquisition-body').innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4" style="color:#ef4444;">
                            Failed to load data
                        </td>
                    </tr>`;
            });
    }

    document.addEventListener('DOMContentLoaded', loadTherapistAcquisition);
})();
</script>


<script>
async function exportDashboardPDF() {
    const btn = document.getElementById('exportBtn');
    btn.innerHTML = `
        <svg class="animate-spin" style="animation: spin 1s linear infinite; width:18px; height:18px;" 
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Generating...
    `;
    btn.disabled = true;

    try {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'mm', 'a4');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 10;
        const contentWidth = pageWidth - margin * 2;

        pdf.setFillColor(13, 148, 136);
        pdf.rect(0, 0, pageWidth, 18, 'F');
        pdf.setTextColor(255, 255, 255);
        pdf.setFontSize(13);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Admin Dashboard Report', margin, 12);
        pdf.setFontSize(8);
        pdf.setFont('helvetica', 'normal');
        const now = new Date().toLocaleString('en-IN');
        pdf.text(`Exported: ${now}`, pageWidth - margin, 12, { align: 'right' });

        let yPos = 24;

        const sections = [
            { selector: '.stats-grid',          label: 'Statistics Overview' },
            { selector: '#therapyChart',         label: 'Therapy Usage Chart',      isCanvas: true },
            { selector: '.charts-grid.charts-grid-2', label: 'User & Entity Charts' },
            { selector: '.charts-grid.charts-grid-revenue', label: 'Revenue & Sessions Charts' },
            { selector: '#userTherapistChart',   label: 'User & Therapist Registrations', isCanvas: true },
            { selector: '#revenueMonthChart',    label: 'Revenue Month-wise Chart',  isCanvas: true },
            { selector: '.tables-grid',          label: 'Therapists & Customers' },
            { selector: '.acquisition-card',     label: 'Acquisition Overview' },
        ];

        for (const section of sections) {
            const el = document.querySelector(section.selector);
            if (!el) continue;

            if (yPos + 8 > pageHeight - 10) {
                pdf.addPage();
                yPos = 15;
            }
            pdf.setTextColor(13, 148, 136);
            pdf.setFontSize(9);
            pdf.setFont('helvetica', 'bold');
            pdf.text(section.label, margin, yPos);
            yPos += 4;

            const canvas = await html2canvas(el, {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: '#ffffff'
            });

            const imgData = canvas.toDataURL('image/jpeg', 0.92);
            const imgWidth = contentWidth;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            if (yPos + imgHeight > pageHeight - 10) {
                pdf.addPage();
                yPos = 15;  
            }

            pdf.addImage(imgData, 'JPEG', margin, yPos, imgWidth, imgHeight);
            yPos += imgHeight + 8;
        }

        const totalPages = pdf.internal.getNumberOfPages();
        for (let i = 1; i <= totalPages; i++) {
            pdf.setPage(i);
            pdf.setFillColor(245, 247, 250);
            pdf.rect(0, pageHeight - 8, pageWidth, 8, 'F');
            pdf.setTextColor(107, 114, 128);
            pdf.setFontSize(7);
            pdf.setFont('helvetica', 'normal');
            pdf.text('Admin Dashboard — Confidential', margin, pageHeight - 3);
            pdf.text(`Page ${i} of ${totalPages}`, pageWidth - margin, pageHeight - 3, { align: 'right' });
        }

        pdf.save(`dashboard-report-${new Date().toISOString().slice(0,10)}.pdf`);

    } catch (err) {
        console.error('PDF export failed:', err);
        alert('PDF export mein error aaya. Please try again.');
    } finally {
        btn.innerHTML = `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export PDF
        `;
        btn.disabled = false;
    }
}
</script>

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$('.select2-therapist').select2({ placeholder: "Search ...", allowClear: false, width: '152px' });
$('.select2-therapist').on('change', function() { loadChart(); });
</script>
<script>
const ctxUT = document.getElementById('userTherapistChart');

let userTherapistChart = new Chart(ctxUT, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
                label: 'Users',
                backgroundColor: '#3B82F6',
                data: []
            },
            {
                label: 'Therapists',
                backgroundColor: '#10B981',
                data: []
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

function loadUserTherapistChart() {
    const year = document.getElementById('yearFilterUserTherapist').value;

    fetch(`{{ route('admin.userTherapistMonthly') }}?year=${year}`)
        .then(res => res.json())
        .then(data => {
            userTherapistChart.data.datasets[0].data = data.users;
            userTherapistChart.data.datasets[1].data = data.therapists;
            userTherapistChart.update();
        });
}

document.getElementById('yearFilterUserTherapist').addEventListener('change', loadUserTherapistChart);
loadUserTherapistChart();
</script>

<script>
const ctx = document.getElementById('therapyChart').getContext('2d');

const colors = {
    pending: '#F59E0B',
    confirmed: '#3B82F6',
    rejected: '#EF4444',
    paid: '#10B981',
    completed: '#13c1cd'
};

let chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [],
        datasets: []
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

function loadChart() {
    const year = document.getElementById('yearFilter').value;
    const status = document.getElementById('statusFilter').value;
	const therapist = document.getElementById('therapistFilter').value;

    fetch(`{{ route('admin.therapy.chart.data') }}?year=${year}&status=${status}&therapist=${therapist}`)
        .then(res => res.json())
        .then(res => {
            const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            let datasets = [];

            Object.keys(res).forEach(key => {
                datasets.push({
                    label: key.charAt(0).toUpperCase() + key.slice(1),
                    data: res[key],
                    backgroundColor: colors[key]
                });
            });

            chart.data.labels = labels;
            chart.data.datasets = datasets;
            chart.update();
        });
}

document.getElementById('yearFilter').addEventListener('change', loadChart);
document.getElementById('statusFilter').addEventListener('change', loadChart);
document.getElementById('therapistFilter').addEventListener('change', loadChart);
loadChart();
</script>

{{-- ═══════════════════════════════════════════════════════════════════════════
     CENTER TEXT PLUGIN + CLICK EXPAND FUNCTIONALITY
     ═══════════════════════════════════════════════════════════════════════════ --}}
<script>
// ═══════════════════════════════════════════════════════════════════════════
// CENTER TEXT PLUGIN - Draw text in center of doughnut
// ═══════════════════════════════════════════════════════════════════════════
const centerTextPlugin = {
    id: 'centerText',
    beforeDraw: function(chart) {
        if (!chart.config.options.plugins.centerText) return;
        
        const centerConfig = chart.config.options.plugins.centerText;
        if (!centerConfig.display) return;
        
        const ctx = chart.ctx;
        const chartArea = chart.chartArea;
        const centerX = (chartArea.left + chartArea.right) / 2;
        const centerY = (chartArea.top + chartArea.bottom) / 2;
        
        ctx.save();
        
        // Label (top text)
        if (centerConfig.label) {
            ctx.font = "600 12px 'Plus Jakarta Sans', sans-serif";
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'center';
            ctx.fillStyle = centerConfig.labelColor || '#6B7280';
            ctx.fillText(centerConfig.label, centerX, centerY - 16);
        }
        
        // Value (main big text)
        if (centerConfig.value !== undefined) {
            ctx.font = "700 22px 'JetBrains Mono', monospace";
            ctx.fillStyle = centerConfig.valueColor || '#111827';
            ctx.fillText(centerConfig.value, centerX, centerY + 6);
        }
        
        // Percentage (bottom text)
        if (centerConfig.percentage) {
            ctx.font = "500 10px 'Plus Jakarta Sans', sans-serif";
            ctx.fillStyle = centerConfig.percentageColor || '#6B7280';
            ctx.fillText(centerConfig.percentage, centerX, centerY + 24);
        }
        
        ctx.restore();
    }
};

Chart.register(centerTextPlugin);

// ═══════════════════════════════════════════════════════════════════════════
// HELPER FUNCTIONS
// ═══════════════════════════════════════════════════════════════════════════

// Create Offset Array - Focused slice ko expand karo
function createOffsetArray(dataLength, focusedIndex, expandSize = 20) {
    const offsets = new Array(dataLength).fill(0);
    if (focusedIndex !== null && focusedIndex >= 0 && focusedIndex < dataLength) {
        offsets[focusedIndex] = expandSize;
    }
    return offsets;
}

// Update Chart Center Label
function updateChartCenter(chartInstance, label, value, total, color, prefix = '') {
    const pct = total ? ((value / total) * 100).toFixed(1) : 0;
    
    chartInstance.options.plugins.centerText = {
        display: true,
        label: label,
        labelColor: color,
        value: prefix + (typeof value === 'number' ? value.toLocaleString() : value),
        valueColor: '#111827',
        percentage: pct + '% of total',
        percentageColor: color
    };
}

// Reset Chart Center to Default
function resetChartCenter(chartInstance, defaultLabel, defaultValue, prefix = '') {
    chartInstance.options.plugins.centerText = {
        display: true,
        label: defaultLabel,
        labelColor: '#6B7280',
        value: prefix + (typeof defaultValue === 'number' ? defaultValue.toLocaleString() : defaultValue),
        valueColor: '#111827',
        percentage: '',
        percentageColor: '#6B7280'
    };
}

// Update Legend Focus State
function updateLegendFocus(containerId, focusedIdx) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    const items = container.querySelectorAll('.legend-item');
    
    items.forEach((item, idx) => {
        if (focusedIdx === null) {
            item.classList.remove('focused');
        } else if (idx === focusedIdx) {
            item.classList.add('focused');
        } else {
            item.classList.remove('focused');
        }
    });
}

// Create Interactive Legend with Click Support
function createInteractiveLegend(containerId, labels, data, colors, total, chartInstance, focusState, prefix = '') {
    const container = document.getElementById(containerId);
    container.innerHTML = '';

    labels.forEach((label, idx) => {
        const pct = total ? ((data[idx] / total) * 100).toFixed(1) : 0;
        const item = document.createElement('div');
        item.className = 'legend-item flex items-center gap-2 text-sm';
        item.dataset.index = idx;

        item.innerHTML = `
            <span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color:${colors[idx % colors.length]}"></span>
            <span class="flex-1">${label}</span>
            <span class="font-semibold ml-2" style="color:${colors[idx % colors.length]}">${prefix}${typeof data[idx] === 'number' ? data[idx].toLocaleString() : data[idx]}</span>
            <span class="text-xs text-gray-500">(${pct}%)</span>
        `;

        // Legend item click handler
        item.addEventListener('click', (e) => {
            e.stopPropagation();
            
            if (focusState.index === idx) {
                // Unfocus - same item click
                focusState.index = null;
                resetChartCenter(chartInstance, focusState.defaultLabel, focusState.defaultValue, prefix);
                // Reset offset
                chartInstance.data.datasets[0].offset = createOffsetArray(data.length, null);
                updateLegendFocus(containerId, null);
            } else {
                // Focus - new item click
                focusState.index = idx;
                updateChartCenter(chartInstance, labels[idx], data[idx], total, colors[idx % colors.length], prefix);
                // Expand clicked slice
                chartInstance.data.datasets[0].offset = createOffsetArray(data.length, idx);
                updateLegendFocus(containerId, idx);
            }
            
            chartInstance.update();
        });

        container.appendChild(item);
    });
}

// Setup Chart Click Handler with Expand Effect
function setupChartClickHandler(chartInstance, labels, data, colors, total, legendContainerId, focusState, prefix = '') {
    const canvas = chartInstance.canvas;
    
    canvas.onclick = function(evt) {
        const points = chartInstance.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
        
        if (points.length > 0) {
            const clickedIndex = points[0].index;
            
            if (focusState.index === clickedIndex) {
                // Unfocus - same slice click
                focusState.index = null;
                resetChartCenter(chartInstance, focusState.defaultLabel, focusState.defaultValue, prefix);
                // Reset offset
                chartInstance.data.datasets[0].offset = createOffsetArray(data.length, null);
                updateLegendFocus(legendContainerId, null);
            } else {
                // Focus - new slice click
                focusState.index = clickedIndex;
                updateChartCenter(chartInstance, labels[clickedIndex], data[clickedIndex], total, colors[clickedIndex % colors.length], prefix);
                // Expand clicked slice
                chartInstance.data.datasets[0].offset = createOffsetArray(data.length, clickedIndex);
                updateLegendFocus(legendContainerId, clickedIndex);
            }
            
            chartInstance.update();
        }
    };
}
</script>

{{-- ═══════════════════════════════════════════════════════════════════════════
     CHART 1 & 2: USERS & THERAPISTS DOUGHNUT CHARTS
     ═══════════════════════════════════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('/adminarea/admin/dashboard-circle-stats')
        .then(res => res.json())
        .then(res => {
            // ═══════════════════════════════════════════════════════════
            // USERS CHART
            // ═══════════════════════════════════════════════════════════
            const usersLabels = Object.keys(res.users);
            const usersData = Object.values(res.users);
            const usersTotal = usersData.reduce((a, b) => a + b, 0);
            const usersColors = ['#3B82F6', '#10B981'];
            
            const usersFocusState = {
                index: null,
                defaultLabel: 'Total Users',
                defaultValue: usersTotal
            };
            
            const usersChartInstance = new Chart(document.getElementById('usersChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: usersLabels,
                    datasets: [{
                        data: usersData,
                        backgroundColor: usersColors,
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 0, // Hover par expand nahi
                        offset: createOffsetArray(usersData.length, null) // Initial: no offset
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true,
                            backgroundColor: '#1F2937',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const pct = usersTotal ? ((context.parsed / usersTotal) * 100).toFixed(1) : 0;
                                    return `${context.parsed.toLocaleString()} (${pct}%)`;
                                }
                            }
                        },
                        centerText: {
                            display: true,
                            label: 'Total Users',
                            labelColor: '#6B7280',
                            value: usersTotal.toLocaleString(),
                            valueColor: '#111827',
                            percentage: '',
                            percentageColor: '#6B7280'
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 800
                    },
                    // Hover effect off karo
                    onHover: (event, elements) => {
                        event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                    }
                }
            });
            
            setupChartClickHandler(usersChartInstance, usersLabels, usersData, usersColors, usersTotal, 'usersLegend', usersFocusState);
            createInteractiveLegend('usersLegend', usersLabels, usersData, usersColors, usersTotal, usersChartInstance, usersFocusState);
            
            // Click Outside Handler
            document.addEventListener('click', function(event) {
                const chartContainer = document.getElementById('usersChart');
                const legendContainer = document.getElementById('usersLegend');
                
                if (chartContainer && legendContainer) {
                    if (!chartContainer.contains(event.target) && !legendContainer.contains(event.target)) {
                        if (usersFocusState.index !== null) {
                            usersFocusState.index = null;
                            resetChartCenter(usersChartInstance, 'Total Users', usersTotal);
                            usersChartInstance.data.datasets[0].offset = createOffsetArray(usersData.length, null);
                            updateLegendFocus('usersLegend', null);
                            usersChartInstance.update();
                        }
                    }
                }
            });

            // ═══════════════════════════════════════════════════════════
            // THERAPISTS/ENTITIES CHART
            // ═══════════════════════════════════════════════════════════
            const therapistsLabels = ['Therapists', 'Total Users', 'Universities'];
            const therapistsData = [{{ $totalTherapists }}, {{ $allUsers }}, {{ $totalUniversities }}];
            const therapistsTotal = therapistsData.reduce((a, b) => a + b, 0);
            const therapistsColors = ['#13c1cd', '#b5122a', '#00b894'];
            
            const therapistsFocusState = {
                index: null,
                defaultLabel: 'Total Entities',
                defaultValue: therapistsTotal
            };
            
            const therapistsChartInstance = new Chart(document.getElementById('therapistsChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: therapistsLabels,
                    datasets: [{
                        data: therapistsData,
                        backgroundColor: therapistsColors,
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 0,
                        offset: createOffsetArray(therapistsData.length, null)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true,
                            backgroundColor: '#1F2937',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const pct = therapistsTotal ? ((context.parsed / therapistsTotal) * 100).toFixed(1) : 0;
                                    return `${context.parsed.toLocaleString()} (${pct}%)`;
                                }
                            }
                        },
                        centerText: {
                            display: true,
                            label: 'Total Entities',
                            labelColor: '#6B7280',
                            value: therapistsTotal.toLocaleString(),
                            valueColor: '#111827',
                            percentage: '',
                            percentageColor: '#6B7280'
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 800
                    },
                    onHover: (event, elements) => {
                        event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                    }
                }
            });
            
            setupChartClickHandler(therapistsChartInstance, therapistsLabels, therapistsData, therapistsColors, therapistsTotal, 'therapistsLegend', therapistsFocusState);
            createInteractiveLegend('therapistsLegend', therapistsLabels, therapistsData, therapistsColors, therapistsTotal, therapistsChartInstance, therapistsFocusState);
            
            // Click Outside Handler
            document.addEventListener('click', function(event) {
                const chartContainer = document.getElementById('therapistsChart');
                const legendContainer = document.getElementById('therapistsLegend');
                
                if (chartContainer && legendContainer) {
                    if (!chartContainer.contains(event.target) && !legendContainer.contains(event.target)) {
                        if (therapistsFocusState.index !== null) {
                            therapistsFocusState.index = null;
                            resetChartCenter(therapistsChartInstance, 'Total Entities', therapistsTotal);
                            therapistsChartInstance.data.datasets[0].offset = createOffsetArray(therapistsData.length, null);
                            updateLegendFocus('therapistsLegend', null);
                            therapistsChartInstance.update();
                        }
                    }
                }
            });
        });
});
</script>

{{-- ═══════════════════════════════════════════════════════════════════════════
     CHART 3: SESSIONS DOUGHNUT CHART (with filter)
     ═══════════════════════════════════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    let sessionsChartInstance = null;
    let sessionsFocusState = {
        index: null,
        defaultLabel: 'Total Sessions',
        defaultValue: 0
    };
    let sessionsLabels = [];
    let sessionsData = [];
    let sessionsTotal = 0;
    const sessionColors = ['#F59E0B', '#3B82F6', '#EF4444', '#10B981', '#8B5CF6'];

    function loadSessionsChart() {
        const therapist = document.getElementById('sessionstherapistFilter').value;

        fetch(`/adminarea/admin/dashboard-circle-stats?therapist=${therapist}`)
            .then(res => res.json())
            .then(res => {
                sessionsLabels = Object.keys(res.sessions);
                sessionsData = Object.values(res.sessions);
                sessionsTotal = sessionsData.reduce((a, b) => a + b, 0);
                
                sessionsFocusState.index = null;
                sessionsFocusState.defaultValue = sessionsTotal;

                if (sessionsChartInstance) {
                    sessionsChartInstance.destroy();
                }

                sessionsChartInstance = new Chart(
                    document.getElementById('sessionsChart').getContext('2d'),
                    {
                        type: 'doughnut',
                        data: {
                            labels: sessionsLabels,
                            datasets: [{
                                data: sessionsData,
                                backgroundColor: sessionColors,
                                borderColor: '#ffffff',
                                borderWidth: 3,
                                hoverOffset: 0,
                                offset: createOffsetArray(sessionsData.length, null)
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            cutout: '65%',
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    enabled: true,
                                    backgroundColor: '#1F2937',
                                    padding: 12,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(context) {
                                            const pct = sessionsTotal ? ((context.parsed / sessionsTotal) * 100).toFixed(1) : 0;
                                            return `${context.parsed.toLocaleString()} (${pct}%)`;
                                        }
                                    }
                                },
                                centerText: {
                                    display: true,
                                    label: 'Total Sessions',
                                    labelColor: '#6B7280',
                                    value: sessionsTotal.toLocaleString(),
                                    valueColor: '#111827',
                                    percentage: '',
                                    percentageColor: '#6B7280'
                                }
                            },
                            animation: {
                                animateRotate: true,
                                animateScale: true,
                                duration: 800
                            },
                            onHover: (event, elements) => {
                                event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                            }
                        }
                    }
                );

                // Setup Click Handler
                const canvas = sessionsChartInstance.canvas;
                canvas.onclick = function(evt) {
                    const points = sessionsChartInstance.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
                    
                    if (points.length > 0) {
                        const clickedIndex = points[0].index;
                        
                        if (sessionsFocusState.index === clickedIndex) {
                            sessionsFocusState.index = null;
                            resetChartCenter(sessionsChartInstance, 'Total Sessions', sessionsTotal);
                            sessionsChartInstance.data.datasets[0].offset = createOffsetArray(sessionsData.length, null);
                            updateLegendFocus('sessionsLegend', null);
                        } else {
                            sessionsFocusState.index = clickedIndex;
                            updateChartCenter(sessionsChartInstance, sessionsLabels[clickedIndex], sessionsData[clickedIndex], sessionsTotal, sessionColors[clickedIndex % sessionColors.length]);
                            sessionsChartInstance.data.datasets[0].offset = createOffsetArray(sessionsData.length, clickedIndex);
                            updateLegendFocus('sessionsLegend', clickedIndex);
                        }
                        
                        sessionsChartInstance.update();
                    }
                };

                createInteractiveLegend('sessionsLegend', sessionsLabels, sessionsData, sessionColors, sessionsTotal, sessionsChartInstance, sessionsFocusState);
            });
    }

    document.getElementById('sessionstherapistFilter').addEventListener('change', loadSessionsChart);
    
    // Click Outside Handler
    document.addEventListener('click', function(event) {
        const chartContainer = document.getElementById('sessionsChart');
        const legendContainer = document.getElementById('sessionsLegend');
        const filterSelect = document.getElementById('sessionstherapistFilter');
        
        if (chartContainer && legendContainer && sessionsChartInstance) {
            if (!chartContainer.contains(event.target) && !legendContainer.contains(event.target) && !filterSelect.contains(event.target)) {
                if (sessionsFocusState.index !== null) {
                    sessionsFocusState.index = null;
                    resetChartCenter(sessionsChartInstance, 'Total Sessions', sessionsTotal);
                    sessionsChartInstance.data.datasets[0].offset = createOffsetArray(sessionsData.length, null);
                    updateLegendFocus('sessionsLegend', null);
                    sessionsChartInstance.update();
                }
            }
        }
    });

    loadSessionsChart();
});
</script>

{{-- ═══════════════════════════════════════════════════════════════════════════
     CHART 4: REVENUE DOUGHNUT CHART (with filter)
     ═══════════════════════════════════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    let revenueChartInstance = null;
    let revenueFocusState = {
        index: null,
        defaultLabel: 'Total Revenue',
        defaultValue: 0
    };
    let revenueLabels = [];
    let revenueData = [];
    let revenueTotal = 0;
    const revenueColors = ['#3B82F6', '#F59E0B', '#10B981', '#EF4444', '#8B5CF6'];

    function loadRevenueChart() {
        const therapist = document.getElementById('revenueTherapistFilter').value;

        fetch(`/adminarea/admin/dashboard-revenue-stats?therapist=${therapist}`)
            .then(res => res.json())
            .then(res => {
                revenueLabels = Object.keys(res.revenue);
                
                // 👇 FIX: Convert strings to numbers
                revenueData = Object.values(res.revenue).map(val => {
                    const num = parseFloat(val);
                    return isNaN(num) ? 0 : num;
                });
                
                // 👇 FIX: Calculate total properly
                revenueTotal = revenueData.reduce((a, b) => a + b, 0);
                
                revenueFocusState.index = null;
                revenueFocusState.defaultValue = revenueTotal;

                if (revenueChartInstance) {
                    revenueChartInstance.destroy();
                }

                const colorsToUse = revenueColors.slice(0, revenueLabels.length);

                revenueChartInstance = new Chart(
                    document.getElementById('revenueChart').getContext('2d'),
                    {
                        type: 'doughnut',
                        data: {
                            labels: revenueLabels,
                            datasets: [{
                                data: revenueData,
                                backgroundColor: [...colorsToUse],
                                borderColor: '#ffffff',
                                borderWidth: 3,
                                hoverOffset: 0,
                                hoverBorderWidth: 3,
                                hoverBackgroundColor: [...colorsToUse]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            cutout: '65%',
                            animation: false,
                            hover: { mode: null },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    enabled: true,
                                    backgroundColor: '#1F2937',
                                    padding: 12,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(context) {
                                            const value = context.parsed || 0;
                                            const pct = revenueTotal > 0 ? ((value / revenueTotal) * 100).toFixed(1) : '0.0';
                                            return 'AED' + value.toLocaleString() + ' (' + pct + '%)';
                                        }
                                    }
                                },
                                centerText: {
                                    display: true, 
                                    label: 'Total Revenue',
                                    labelColor: '#6B7280',
                                    value: 'AED' + revenueTotal.toLocaleString(),
                                    valueColor: '#111827',
                                    percentage: '',
                                    percentageColor: '#6B7280' 
                                }
                            },
                            onHover: function(event, elements) {
                                if (event.native && event.native.target) {
                                    event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                                }
                            }
                        }
                    }
                );

                // Click Handler
                revenueChartInstance.canvas.onclick = function(evt) {
                    const points = revenueChartInstance.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
                    
                    if (points.length > 0) {
                        const clickedIndex = points[0].index;
                        
                        if (revenueFocusState.index === clickedIndex) {
                            // Unfocus
                            revenueFocusState.index = null;
                            
                            // Reset center
                            revenueChartInstance.options.plugins.centerText = {
                                display: true,
                                label: 'Total Revenue',
                                labelColor: '#6B7280',
                                value: 'AED' + revenueTotal.toLocaleString(),
                                valueColor: '#111827',
                                percentage: '',
                                percentageColor: '#6B7280'
                            };
                            
                            // Reset colors
                            revenueChartInstance.data.datasets[0].backgroundColor = [...colorsToUse];
                            revenueChartInstance.data.datasets[0].borderWidth = 3;
                            
                            highlightLegend('revenueLegend', null);
                        } else {
                            // Focus new slice
                            revenueFocusState.index = clickedIndex;
                            
                            const value = revenueData[clickedIndex];
                            const pct = revenueTotal > 0 ? ((value / revenueTotal) * 100).toFixed(1) : '0.0';
                            const color = colorsToUse[clickedIndex % colorsToUse.length];
                            
                            // Update center
                            revenueChartInstance.options.plugins.centerText = {
                                display: true,
                                label: revenueLabels[clickedIndex],
                                labelColor: color,
                                value: 'AED' + value.toLocaleString(),
                                valueColor: '#111827',
                                percentage: pct + '% of total',
                                percentageColor: color
                            };
                            
                            // Darken clicked slice
                            const newColors = colorsToUse.map((c, i) => {
                                if (i === clickedIndex) {
                                    return darkenHexColor(c, 30);
                                }
                                return c;
                            });
                            revenueChartInstance.data.datasets[0].backgroundColor = newColors;
                            
                            // Thicker border for focused
                            const borderWidths = colorsToUse.map((_, i) => i === clickedIndex ? 5 : 3);
                            revenueChartInstance.data.datasets[0].borderWidth = borderWidths;
                            
                            highlightLegend('revenueLegend', clickedIndex);
                        }
                        
                        revenueChartInstance.update('none');
                    }
                };

                // Build Legend
                buildRevenueLegend('revenueLegend', revenueLabels, revenueData, colorsToUse, revenueTotal, revenueChartInstance, revenueFocusState);
            });
    }

    // Darken color function
    function darkenHexColor(hex, percent) {
        hex = hex.replace('#', '');
        let r = parseInt(hex.substring(0, 2), 16);
        let g = parseInt(hex.substring(2, 4), 16);
        let b = parseInt(hex.substring(4, 6), 16);
        
        r = Math.floor(r * (1 - percent / 100));
        g = Math.floor(g * (1 - percent / 100));
        b = Math.floor(b * (1 - percent / 100));
        
        return '#' + [r, g, b].map(x => x.toString(16).padStart(2, '0')).join('');
    }

    // Highlight Legend
    function highlightLegend(containerId, idx) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.querySelectorAll('.legend-item').forEach((el, i) => {
            el.classList.toggle('focused', i === idx);
        });
    }

    // Build Legend
    function buildRevenueLegend(containerId, labels, data, colors, total, chart, state) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';

        labels.forEach((label, idx) => {
            const value = data[idx] || 0;
            const pct = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
            const div = document.createElement('div');
            div.className = 'legend-item flex items-center gap-2 text-sm';
            div.innerHTML = `
                <span class="w-3 h-3 rounded-full flex-shrink-0" style="background:${colors[idx % colors.length]}"></span>
                <span class="flex-1">${label}</span>
                <span class="font-semibold ml-2" style="color:${colors[idx % colors.length]}">AED${value.toLocaleString()}</span>
                <span class="text-xs text-gray-500">(${pct}%)</span>
            `;
            
            div.onclick = function(e) {
                e.stopPropagation();
                
                if (state.index === idx) {
                    // Unfocus
                    state.index = null;
                    
                    chart.options.plugins.centerText = {
                        display: true,
                        label: 'Total Revenue',
                        labelColor: '#6B7280',
                        value: 'AED' + total.toLocaleString(),
                        valueColor: '#111827',
                        percentage: '',
                        percentageColor: '#6B7280'
                    };
                    
                    chart.data.datasets[0].backgroundColor = [...colors];
                    chart.data.datasets[0].borderWidth = 3;
                    
                    highlightLegend(containerId, null);
                } else {
                    // Focus
                    state.index = idx;
                    
                    const val = data[idx];
                    const percentage = total > 0 ? ((val / total) * 100).toFixed(1) : '0.0';
                    const color = colors[idx % colors.length];
                    
                    chart.options.plugins.centerText = {
                        display: true,
                        label: labels[idx],
                        labelColor: color,
                        value: 'AED' + val.toLocaleString(),
                        valueColor: '#111827',
                        percentage: percentage + '% of total',
                        percentageColor: color
                    };
                    
                    const newColors = colors.map((c, i) => i === idx ? darkenHexColor(c, 30) : c);
                    chart.data.datasets[0].backgroundColor = newColors;
                    
                    const borderWidths = colors.map((_, i) => i === idx ? 5 : 3);
                    chart.data.datasets[0].borderWidth = borderWidths;
                    
                    highlightLegend(containerId, idx);
                }
                
                chart.update('none');
            };
            
            container.appendChild(div);
        });
    }

    document.getElementById('revenueTherapistFilter').addEventListener('change', loadRevenueChart);
    
    // Click Outside Handler
    document.addEventListener('click', function(event) {
        const chartContainer = document.getElementById('revenueChart');
        const legendContainer = document.getElementById('revenueLegend');
        const filterSelect = document.getElementById('revenueTherapistFilter');
        
        if (chartContainer && legendContainer && revenueChartInstance) {
            if (!chartContainer.contains(event.target) && !legendContainer.contains(event.target) && !filterSelect.contains(event.target)) {
                if (revenueFocusState.index !== null) {
                    revenueFocusState.index = null;
                    
                    const colorsToUse = revenueColors.slice(0, revenueLabels.length);
                    
                    revenueChartInstance.options.plugins.centerText = {
                        display: true,
                        label: 'Total Revenue',
                        labelColor: '#6B7280',
                        value: 'AED ' + revenueTotal.toLocaleString(),
                        valueColor: '#111827',
                        percentage: '',
                        percentageColor: '#6B7280'
                    };
                    
                    revenueChartInstance.data.datasets[0].backgroundColor = [...colorsToUse];
                    revenueChartInstance.data.datasets[0].borderWidth = 3;
                    
                    highlightLegend('revenueLegend', null);
                    revenueChartInstance.update('none');
                }
            }
        }
    });

    loadRevenueChart();
});
</script>
{{-- Revenue Month Chart --}}
<script>
const revenueCtx = document.getElementById('revenueMonthChart').getContext('2d');

let revenueMonthChart = new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: [],
        datasets: []
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
            }
        }
    }
});

function loadRevenueMonthChart() {
    const year = document.getElementById('yearFilterRevenue').value;
    const therapist = document.getElementById('therapistFilterRevenueMonth').value;

    fetch(`/adminarea/admin/revenue-chart-data?year=${year}&therapist=${therapist}`)
        .then(res => res.json())
        .then(res => {
            revenueMonthChart.data.labels = res.months;
            revenueMonthChart.data.datasets = [{
                    label: 'Subscription Revenue',
                    data: res.subscription,
                    backgroundColor: '#3B82F6',
                    borderColor: '#3B82F6',
                    borderWidth: 1
                },
                {
                    label: 'Service Revenue',
                    data: res.service,
                    backgroundColor: '#F59E0B',
                    borderColor: '#F59E0B',
                    borderWidth: 1
                }
            ];
            revenueMonthChart.update();
        });
}

document.getElementById('yearFilterRevenue').addEventListener('change', loadRevenueMonthChart);
document.getElementById('therapistFilterRevenueMonth').addEventListener('change', loadRevenueMonthChart);
loadRevenueMonthChart();
</script>

{{-- Counter Animation --}}
<script>
function animateCounter(el, duration = 1800) {
    const target = parseInt(el.dataset.target);
    const prefix = el.dataset.prefix || '';
    let startTime = null;

    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    function update(timestamp) {
        if (!startTime) startTime = timestamp; 

        const progress = Math.min((timestamp - startTime) / duration, 1);
        const eased = easeOutCubic(progress);
        const value = Math.floor(eased * target);

        el.innerText = prefix + value.toLocaleString('en-IN');

        if (progress < 1) {
            requestAnimationFrame(update);
        } else {
            el.innerText = prefix + target.toLocaleString('en-IN');
        }
    }

    requestAnimationFrame(update);
}

document.addEventListener('DOMContentLoaded', () => { 
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        counter.innerText = counter.dataset.prefix ? counter.dataset.prefix + '0' : '0';
        animateCounter(counter);
    });
});
</script>
@endsection