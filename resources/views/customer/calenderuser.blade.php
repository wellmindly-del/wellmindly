@extends('customer.template.layout')
@section('title', 'Customer Calendar - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* ===== Calendar Page Variables ===== */
    :root {
        --calendar-primary: #06b6d4;
        --calendar-primary-light: #cffafe;
        --calendar-gradient: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --calendar-hover: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
         --primary-cyan: #06b6d4;
        --primary-cyan-light: #99FFFF;
        --gradient-primary: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --gradient-success: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        --gradient-danger: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        --base-size: 0.8rem;

    }
.page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #e5e7eb;
    }

    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.75rem;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        color: #6b7280;
        font-size: var(--base-size);
        transition: color 0.2s;
        text-decoration: none;
    }

    .breadcrumb-item:hover { color: var(--primary-cyan); }
    .breadcrumb-item.active { color: #9ca3af; }
    .breadcrumb-item svg { width: 16px; height: 16px; }
    .breadcrumb-separator { width: 16px; height: 16px; color: #9ca3af; }

    .page-title-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .page-title-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-icon {
        width: 40px;
        height: 40px;
        background: var(--gradient-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg { width: 20px !important; height: 20px !important; color: #ffffff; }

    .page-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-top: 0.125rem;
    }
    /* ===== Calendar Container ===== */
    .calendar-container {
        background: #ffffff;
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    /* ===== Calendar Navigation ===== */
    .calendar-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-bottom: 1px solid #e5e7eb;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .nav-controls {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .nav-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--calendar-gradient);
        color: #ffffff;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
    }

    .nav-btn:hover {
        background: var(--calendar-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .nav-btn svg { width: 16px; height: 16px; }

    .current-month {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
        min-width: 180px;
        text-align: center;
    }

    /* ===== View Toggle ===== */
    .view-toggle {
        display: flex;
        background: #ffffff;
        border-radius: 0.5rem;
        overflow: hidden;
        border: 2px solid var(--calendar-primary);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .view-toggle button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border: none;
        background: #ffffff;
        color: var(--calendar-primary);
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .view-toggle button.active {
        background: var(--calendar-gradient);
        color: #ffffff;
    }

    .view-toggle button:hover:not(.active) {
        background: var(--calendar-primary-light);
    }

    .view-toggle button svg { width: 16px; height: 16px; }

    /* ===== Calendar Grid ===== */
    .calendar-grid { padding: 1.5rem; }

    .weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .weekday {
        text-align: center;
        font-weight: 600;
        color: var(--calendar-primary);
        padding: 0.75rem 0.5rem;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: var(--calendar-primary-light);
        border-radius: 0.5rem;
    }

    .days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
    }

    /* ===== Day Cell ===== */
    .day {
        min-height: 110px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-start;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        padding: 0.5rem;
        overflow: hidden;
        background: #ffffff;
    }

    .day:hover {
        background: #f0fdff;
        border-color: var(--calendar-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.15);
    }

    .day.other-month {
        background: #f9fafb;
        color: #d1d5db;
        cursor: default;
    }

    .day.other-month:hover {
        background: #f9fafb;
        border-color: #e5e7eb;
        transform: none;
        box-shadow: none;
    }

    .day.today {
        border-color: #22c55e;
        border-width: 2px;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    }

    .day.today .day-number {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
    }

    .day.has-event {
        background: linear-gradient(135deg, #f0fdff 0%, #e0f7fa 100%);
        border-color: var(--calendar-primary);
    }

    .day-number {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.375rem;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
        color: #374151;
    }

    .day:hover .day-number {
        background: var(--calendar-primary-light);
        color: var(--calendar-primary);
    }

    .day.other-month .day-number { color: #d1d5db; }

    /* ===== Event Count Badge ===== */
    .event-count {
        position: absolute;
        top: 0.375rem;
        right: 0.375rem;
        background: var(--calendar-gradient);
        color: #ffffff;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3);
    }

    .day.today .event-count {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    }

    /* ===== Event Tags - Status Colors (same as admin) ===== */
    .event-tag {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.65rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
        width: 100%;
        text-align: left;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(6, 182, 212, 0.2);
        cursor: pointer;
        position: relative;
        /* default cyan */
        background: var(--calendar-gradient);
        color: #ffffff;
    }

    .event-tag:hover { transform: scale(1.02); }

    /* Status-based colors */
    .event-tag.confirmed { background: #dcfce7; color: #166534; }
    .event-tag.completed { background: #e0f2fe; color: #075985; }
    .event-tag.paid      { background: #de6eb8; color: #c71f62; }
    .event-tag.rejected  { background: #fee2e2; color: #991b1b; }
    .event-tag.pending   { background: #fef9c3; color: #854d0e; }

    /* Tooltip */
    .event-tag::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 110%;
        left: 0;
        background: #111827;
        color: #fff;
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 4px;
        white-space: nowrap;
        opacity: 0;
        transform: translateY(5px);
        transition: 0.2s ease;
        pointer-events: none;
        z-index: 10;
    }

    .event-tag:hover::after {
        opacity: 1;
        transform: translateY(0);
    }

    /* ===== Status Legend / Filter ===== */
    .status-badge {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 0.375rem;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .status-badge.confirmed { background: #dcfce7; color: #166534; }
    .status-badge.confirmed .dot { background: #22c55e; }

    .status-badge.completed { background: #e0f2fe; color: #075985; }
    .status-badge.completed .dot { background: #0ea5e9; }

    .status-badge.pending { background: #fef9c3; color: #854d0e; }
    .status-badge.pending .dot { background: #eab308; }

    .status-badge.rejected { background: #fee2e2; color: #991b1b; }
    .status-badge.rejected .dot { background: #ef4444; }

    .status-badge.paid { background: #de6eb8; color: #c71f62; }
    .status-badge.paid .dot { background: #d9265f; }

    .status-badge.active .dot { background: #111; }

    .status-filters .status-badge {
        cursor: pointer;
        transition: 0.2s;
        opacity: 0.6;
    }

    .status-filters .status-badge.active {
        opacity: 1;
        transform: scale(1.05);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    /* ===== Modal Styles ===== */
    .calendar-modal {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 1000;
    }

    .calendar-modal.active {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem;
        animation: fadeIn 0.15s ease;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to   { transform: translateY(0);    opacity: 1; }
    }

    .calendar-modal-content {
        background: #ffffff;
        border-radius: 1rem;
        max-width: 600px;
        width: 100%;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: slideUp 0.2s ease;
    }

    .calendar-modal-header {
        background: var(--calendar-gradient);
        color: #ffffff;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .calendar-modal-header h2 {
        font-size: 1.125rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-close-btn {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        font-size: 1.25rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .calendar-modal-body { padding: 1.5rem; }

    /* ===== Events List ===== */
    .events-list-section { margin-top: 0; }

    .events-list-section h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 1rem 0;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .event-item {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-left: 4px solid var(--calendar-primary);
        padding: 1rem;
        margin-bottom: 0.75rem;
        border-radius: 0.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .event-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-color: var(--calendar-primary);
    }

    /* Status-based left border colors for event-item */
    .event-item.confirmed { border-left-color: #22c55e; }
    .event-item.completed { border-left-color: #0ea5e9; }
    .event-item.paid      { border-left-color: #d9265f; }
    .event-item.rejected  { border-left-color: #ef4444; }
    .event-item.pending   { border-left-color: #eab308; }

    .event-item:last-child { margin-bottom: 0; }

    .event-info { flex: 1; }

    .event-info h4 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 0.375rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .event-info p {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 0.2rem 0;
    }

    .event-time-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background: var(--calendar-gradient);
        color: #ffffff;
        padding: 0.25rem 0.625rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .event-time-badge svg { width: 12px; height: 12px; }

    /* inline status badge inside modal list */
    .inline-status {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .inline-status.confirmed { background: #dcfce7; color: #166534; }
    .inline-status.completed { background: #e0f2fe; color: #075985; }
    .inline-status.paid      { background: #de6eb8; color: #c71f62; }
    .inline-status.rejected  { background: #fee2e2; color: #991b1b; }
    .inline-status.pending   { background: #fef9c3; color: #854d0e; }

    .no-events {
        text-align: center;
        color: #9ca3af;
        padding: 2rem;
        font-style: italic;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }

    .no-events svg { width: 48px; height: 48px; color: #d1d5db; }

    /* ===== Detail Modal ===== */
    .detail-section { margin-bottom: 1.25rem; }
    .detail-section:last-child { margin-bottom: 0; }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--calendar-primary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .detail-value {
        font-size: 0.95rem;
        color: #374151;
        padding: 0.75rem;
        background: #f9fafb;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
    }

    .detail-time-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        background: var(--calendar-gradient);
        color: #ffffff;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .detail-time-badge svg { width: 16px; height: 16px; }

    /* ===== Buttons ===== */
    .btn-group {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn svg { width: 16px; height: 16px; }

    .btn-primary {
        background: var(--calendar-gradient);
        color: #ffffff;
        flex: 1;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(6, 182, 212, 0.4);
    }

    .btn-view {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
    }

    .btn-secondary:hover { background: #e5e7eb; }

    /* ===== Timeline View ===== */
    .timeline-view { display: none; padding: 1.5rem; }
    .timeline-view.active { display: block; }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .timeline-header h2 {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
    }

    .timeline-filter { display: flex; gap: 0.75rem; }

    .timeline-filter select {
        padding: 0.625rem 1rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        cursor: pointer;
        background: #ffffff;
        color: #374151;
        transition: all 0.2s ease;
    }

    .timeline-filter select:focus {
        outline: none;
        border-color: var(--calendar-primary);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .timeline-events { max-height: 600px; overflow-y: auto; }

    .timeline-date-group { margin-bottom: 1.5rem; }

    .timeline-date-header {
        background: var(--calendar-gradient);
        color: #ffffff;
        padding: 0.875rem 1.25rem;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        font-weight: 600;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .timeline-date-header svg { width: 18px; height: 18px; }

    .timeline-event-item {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-left: 4px solid var(--calendar-primary);
        border-radius: 0.75rem;
        padding: 1.25rem;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .timeline-event-item:hover {
        border-color: var(--calendar-primary);
        transform: translateX(8px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.15);
    }

    /* Status-based left border for timeline */
    .timeline-event-item.confirmed { border-left-color: #22c55e; }
    .timeline-event-item.completed { border-left-color: #0ea5e9; }
    .timeline-event-item.paid      { border-left-color: #d9265f; }
    .timeline-event-item.rejected  { border-left-color: #ef4444; }
    .timeline-event-item.pending   { border-left-color: #eab308; }

    .timeline-event-content { flex: 1; }

    .timeline-event-title {
        font-size: 1rem;
        color: #1f2937;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .timeline-event-time {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background: var(--calendar-gradient);
        color: #ffffff;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 0.5rem;
    }

    .timeline-event-desc {
        color: #6b7280;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .no-timeline-events {
        text-align: center;
        padding: 3rem 1.5rem;
        color: #9ca3af;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .no-timeline-events svg { width: 64px; height: 64px; color: #d1d5db; }
    .no-timeline-events h3 { font-size: 1.1rem; color: #6b7280; margin: 0; }

    /* ===== Custom Scrollbar ===== */
    .timeline-events::-webkit-scrollbar,
    .calendar-modal-content::-webkit-scrollbar { width: 6px; }

    .timeline-events::-webkit-scrollbar-track,
    .calendar-modal-content::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 3px; }

    .timeline-events::-webkit-scrollbar-thumb,
    .calendar-modal-content::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

    .timeline-events::-webkit-scrollbar-thumb:hover,
    .calendar-modal-content::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .calendar-nav { flex-direction: column; gap: 1rem; }
        .nav-controls { width: 100%; justify-content: space-between; }
        .current-month { font-size: 1rem; min-width: auto; }
        .view-toggle { width: 100%; }
        .view-toggle button { flex: 1; justify-content: center; }
        .weekday { font-size: 0.7rem; padding: 0.5rem 0.25rem; }
        .day { min-height: 80px; padding: 0.375rem; }
        .day-number { font-size: 0.8rem; width: 24px; height: 24px; }
        .event-tag { font-size: 0.6rem; padding: 0.2rem 0.375rem; }
        .event-count { width: 18px; height: 18px; font-size: 0.6rem; }
        .timeline-header { flex-direction: column; align-items: flex-start; }
        .timeline-filter { width: 100%; }
        .timeline-filter select { flex: 1; }
        .btn-group { flex-direction: column; }
        .status-filters { flex-wrap: wrap; }
    }

    @media (max-width: 480px) {
        .days { gap: 0.25rem; }
        .weekdays { gap: 0.25rem; }
        .day { min-height: 60px; }
        .event-tag { display: none; }
    }
</style>
@endsection

@section('main')
<div>
    <!-- Page Header -->
    <div class="page-header-card" style="margin-bottom: 1.5rem;">

        <!-- TOP BAR: Breadcrumb + Status Filters -->
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">

            <!-- Breadcrumb -->
            <nav class="breadcrumb-container">
                <a href="{{ route('customer.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Home
                </a>
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/>
                </svg>
                <span class="breadcrumb-item active">Calendar</span>
            </nav>

            <!-- Status Filter Badges (same as admin) -->
            <div class="status-filters" style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-funnel" viewBox="0 0 16 16" style="margin-right:2px; vertical-align:middle;">
                    <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .39.812L10 7.75v5.69a.5.5 0 0 1-.276.447l-2 1a.5.5 0 0 1-.448 0L6 13.44V7.75L1.61 1.812A.5.5 0 0 1 1.5 1.5z"/>
                </svg>

                <div class="status-badge active" data-status="all">
                    <span class="dot"></span> All
                </div>
                <div class="status-badge confirmed" data-status="confirmed">
                    <span class="dot"></span> Confirmed
                </div>
                <div class="status-badge paid" data-status="paid">
                    <span class="dot"></span> Paid
                </div>
                <div class="status-badge completed" data-status="completed">
                    <span class="dot"></span> Completed
                </div>
                <div class="status-badge pending" data-status="pending">
                    <span class="dot"></span> Pending
                </div>
                <div class="status-badge rejected" data-status="rejected">
                    <span class="dot"></span> Rejected
                </div>
            </div>
        </div>

        <!-- Page Title -->
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">My Calendar 📅</h1>
                    <p class="page-subtitle">View and manage your scheduled bookings</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Container -->
    <div class="calendar-container">
        <!-- Calendar Navigation -->
        <div class="calendar-nav">
            <div class="nav-controls">
                <button class="nav-btn" id="prevMonth">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>
                <div class="current-month" id="currentMonth"></div>
                <button class="nav-btn" id="nextMonth">
                    Next
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            <div class="view-toggle">
                <button id="calendarViewBtn" class="active">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Calendar
                </button>
                <button id="timelineViewBtn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Timeline
                </button>
            </div>
        </div>

        <!-- Calendar View -->
        <div class="calendar-grid" id="calendarView">
            <div class="weekdays">
                <div class="weekday">Sun</div>
                <div class="weekday">Mon</div>
                <div class="weekday">Tue</div>
                <div class="weekday">Wed</div>
                <div class="weekday">Thu</div>
                <div class="weekday">Fri</div>
                <div class="weekday">Sat</div>
            </div>
            <div class="days" id="calendarDays"></div>
        </div>

        <!-- Timeline View -->
        <div class="timeline-view" id="timelineView">
            <div class="timeline-header">
                <h2>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Events Timeline
                </h2>
                <!-- <div class="timeline-filter">
                    <select id="monthFilter">
                        <option value="all">All Months</option>
                        <option value="0">January</option><option value="1">February</option>
                        <option value="2">March</option><option value="3">April</option>
                        <option value="4">May</option><option value="5">June</option>
                        <option value="6">July</option><option value="7">August</option>
                        <option value="8">September</option><option value="9">October</option>
                        <option value="10">November</option><option value="11">December</option>
                    </select>
                    <select id="yearFilter">
                        <option value="2024">2024</option>
                        <option value="2025" selected>2025</option>
                        <option value="2026">2026</option>
                    </select>
                </div> -->
            </div>
            <div class="timeline-events" id="timelineEvents"></div>
        </div>
    </div>
</div>

<!-- Date Modal (List of Events) -->
<div class="calendar-modal" id="eventModal">
    <div class="calendar-modal-content">
        <div class="calendar-modal-header">
            <h2 id="modalDate">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span id="modalDateText"></span>
            </h2>
            <button class="modal-close-btn" id="closeModal">×</button>
        </div>
        <div class="calendar-modal-body">
            <div class="events-list-section">
                <h3>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Bookings for this day
                </h3>
                <div id="eventsContainer"></div>
            </div>
        </div>
    </div>
</div>

<!-- Event Detail Modal -->
<div class="calendar-modal" id="eventDetailModal">
    <div class="calendar-modal-content" style="max-width: 500px;">
        <div class="calendar-modal-header">
            <h2>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Booking Details
            </h2>
            <button class="modal-close-btn" id="closeDetailModal">×</button>
        </div>
        <div class="calendar-modal-body">
            <div class="detail-section">
                <div class="detail-label">Service</div>
                <div class="detail-value" id="detailTitle"></div>
            </div>
            <div class="detail-section">
                <div class="detail-label">Status</div>
                <div id="detailStatusWrap"></div>
            </div>
            <div class="detail-section">
                <div class="detail-label">Time</div>
                <div class="detail-time-badge" id="detailTime">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span id="detailTimeText"></span>
                </div>
            </div>
            <div class="detail-section">
                <div class="detail-label">Date</div>
                <div class="detail-value" id="detailDate"></div>
            </div>
            <div class="detail-section">
                <div class="detail-label">Counsellor</div>
                <div class="detail-value" id="detailDesc"></div>
            </div>

            <div class="btn-group">
                <a id="viewBookingLink" href="#" class="btn btn-view">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    View Booking
                </a>
                <button class="btn btn-secondary" id="detailClose">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDate   = new Date();
let selectedDateStr  = '';
let selectedEventIndex = null;
let currentView   = 'calendar';
let activeStatusFilter = 'all'; // ✅ Status filter

const events = @json($events ?? []);

const monthNames = [
    "January","February","March","April","May","June",
    "July","August","September","October","November","December"
];

// ===== STATUS FILTER INIT =====
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.status-filters .status-badge').forEach(el => {
        el.addEventListener('click', function () {
            document.querySelectorAll('.status-filters .status-badge').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeStatusFilter = this.dataset.status;
            renderCalendar();
            // Re-render timeline if active
            if (currentView === 'timeline') renderTimeline();
        });
    });

    renderCalendar();
});

// ===== RENDER CALENDAR =====
function renderCalendar() {
    const year  = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const calendarDays = document.getElementById('calendarDays');
    calendarDays.innerHTML = '';

    document.getElementById('currentMonth').textContent = `${monthNames[month]} ${year}`;

    const firstDay        = new Date(year, month, 1).getDay();
    const daysInMonth     = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();
    const today           = new Date();

    // Previous month filler
    for (let i = firstDay - 1; i >= 0; i--) {
        calendarDays.appendChild(createDayElement(daysInPrevMonth - i, 'other-month'));
    }

    // Current month
    for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const isToday = (today.getDate() === day && today.getMonth() === month && today.getFullYear() === year);

        // ✅ Apply status filter
        let list = events[dateStr] || [];
        if (activeStatusFilter !== 'all') {
            list = list.filter(ev => (ev.status || 'pending').toLowerCase() === activeStatusFilter);
        }

        calendarDays.appendChild(createDayElement(day, isToday ? 'today' : '', dateStr, list, month, year));
    }

    // Next month filler to fill 42 cells
    const totalCells     = calendarDays.children.length;
    const remainingCells = 42 - totalCells;
    for (let i = 1; i <= remainingCells; i++) {
        calendarDays.appendChild(createDayElement(i, 'other-month'));
    }
}

// ===== CREATE DAY ELEMENT =====
function createDayElement(day, className = '', dateStr = '', eventsList = [], month, year) {
    const dayEl = document.createElement('div');
    dayEl.className = `day ${className} ${eventsList.length > 0 ? 'has-event' : ''}`;

    // Day number
    const dayNumber = document.createElement('div');
    dayNumber.className = 'day-number';
    dayNumber.textContent = day;
    dayEl.appendChild(dayNumber);

    if (eventsList.length > 0) {
        // Count badge
        const badge = document.createElement('span');
        badge.className = 'event-count';
        badge.textContent = eventsList.length;
        dayEl.appendChild(badge);

        // Event tags (max 2, same as admin)
        eventsList.slice(0, 2).forEach((ev, i) => {
            const status  = (ev.status || 'pending').toLowerCase();
            const tooltip = `${ev.title} • ${status}`;

            const tag = document.createElement('div');
            tag.className    = `event-tag ${status}`;
            tag.textContent  = ev.title;
            tag.setAttribute('data-tooltip', tooltip);
            tag.title        = tooltip;

            tag.onclick = (e) => {
                e.stopPropagation();
                selectedDateStr = dateStr;
                // Find real index in unfiltered list
                const allList = events[dateStr] || [];
                const realIdx = allList.findIndex(x => x.id === ev.id);
                openEventDetail(realIdx >= 0 ? realIdx : i);
            };
            dayEl.appendChild(tag);
        });
    }

    if (className !== 'other-month') {
        dayEl.onclick = (e) => {
            if (!e.target.classList.contains('event-tag') && dateStr) {
                openModal(dateStr, day, month, year);
            }
        };
    }

    return dayEl;
}

// ===== OPEN DATE MODAL =====
// function openModal(dateStr, day, month, year) {
    // selectedDateStr = dateStr;
    // const dateObj  = new Date(year, month, day);
    // const dayName  = dateObj.toLocaleString('en-US', { weekday: 'long' });
    // document.getElementById('modalDateText').textContent = `${dayName}, ${monthNames[month]} ${day}, ${year}`;
    // document.getElementById('eventModal').classList.add('active');
    // renderEvents();
// }

// ===== RENDER EVENTS IN MODAL =====
function renderEvents() {
    const container = document.getElementById('eventsContainer');
    container.innerHTML = '';

    // Show all events for this date (unfiltered) in modal
    const list = events[selectedDateStr] || [];

    if (list.length === 0) {
        container.innerHTML = `
            <div class="no-events">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p>No bookings scheduled for this day</p>
            </div>
        `;
        return;
    }

    list.forEach((ev, index) => {
        const status  = (ev.status || 'pending').toLowerCase();
        const timeStr = ev.start_time && ev.end_time
            ? `${ev.start_time} - ${ev.end_time}`
            : (ev.time || 'All day');

        const div = document.createElement('div');
        div.className = `event-item ${status}`;
        div.innerHTML = `
            <div class="event-info">
                <h4>
                    ${ev.title}
                    <span class="inline-status ${status}">
                        ${status.charAt(0).toUpperCase() + status.slice(1)}
                    </span>
                </h4>
                <p>Counsellor: ${ev.desc || 'N/A'}</p>
                <span class="event-time-badge">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    ${timeStr}
                </span>
            </div>
        `;
        div.onclick = () => openEventDetail(index);
        container.appendChild(div);
    });
}

// ===== EVENT DETAIL MODAL =====
function openEventDetail(index) {
    selectedEventIndex = index;
    const ev     = events[selectedDateStr][index];
    const status = (ev.status || 'pending').toLowerCase();

    // const timeStr = ev.start_time && ev.end_time
    //     ? `${ev.start_time} - ${ev.end_time}`
    //     : (ev.time || 'Not specified');

    const timeStr = ev.meeting_slot
    ? `${ev.meeting_slot.split(' - ')[0]} - ${ev.meeting_slot.split(' - ').pop()}`
    : 'N/A';

    document.getElementById('detailTitle').textContent    = ev.title;
    document.getElementById('detailTimeText').textContent = timeStr;
    document.getElementById('detailDate').textContent     = selectedDateStr;
    document.getElementById('detailDesc').textContent     = ev.desc || 'N/A';

    // Status badge in detail modal
    document.getElementById('detailStatusWrap').innerHTML =
        `<span class="status-badge ${status}" style="display:inline-flex;">
            <span class="dot"></span>
            ${status.charAt(0).toUpperCase() + status.slice(1)}
        </span>`;

    document.getElementById('viewBookingLink').href = `/customer/booking/details/${ev.id}`;
    document.getElementById('eventDetailModal').classList.add('active');
}

// ===== TIMELINE =====
function renderTimeline() {
    const timeline = document.getElementById('timelineEvents');
    timeline.innerHTML = '';
    const allDates = Object.keys(events).sort();

    if (allDates.length === 0) {
        timeline.innerHTML = `
            <div class="no-timeline-events">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3>No bookings scheduled</h3>
            </div>
        `;
        return;
    }

    allDates.forEach(dateStr => {
        // Apply status filter in timeline too
        let evs = events[dateStr];
        if (activeStatusFilter !== 'all') {
            evs = evs.filter(ev => (ev.status || 'pending').toLowerCase() === activeStatusFilter);
        }
        if (evs.length === 0) return;

        const group    = document.createElement('div');
        group.className = 'timeline-date-group';

        const dateObj      = new Date(dateStr);
        const formattedDate = dateObj.toLocaleDateString('en-US', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });

        group.innerHTML = `
            <div class="timeline-date-header">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                ${formattedDate}
            </div>
        `;

        evs.forEach((ev, idx) => {
            const status  = (ev.status || 'pending').toLowerCase();
            // const timeStr = ev.start_time && ev.end_time
            //     ? `${ev.start_time} - ${ev.end_time}`
            //     : (ev.time || 'All day');

            const timeStr = ev.meeting_slot
            ? `${ev.meeting_slot.split(' - ')[0]} - ${ev.meeting_slot.split(' - ').pop()}`
            : 'N/A';

            const allList = events[dateStr];
            const realIdx = allList.findIndex(x => x.id === ev.id);

            const item = document.createElement('div');
            item.className = `timeline-event-item ${status}`;
            item.innerHTML = `
                <div class="timeline-event-content">
                    <div class="timeline-event-title">
                        ${ev.title}
                        <span class="inline-status ${status}">
                            ${status.charAt(0).toUpperCase() + status.slice(1)}
                        </span>
                    </div>
                    <div class="timeline-event-time">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        ${timeStr}
                    </div>
                    <div class="timeline-event-desc">Counsellor: ${ev.desc || 'N/A'}</div>
                </div>
            `;
            item.onclick = () => {
                selectedDateStr = dateStr;
                openEventDetail(realIdx >= 0 ? realIdx : idx);
            };
            group.appendChild(item);
        });

        timeline.appendChild(group);
    });

    // If nothing rendered after filter
    if (!timeline.querySelector('.timeline-date-group')) {
        timeline.innerHTML = `
            <div class="no-timeline-events">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3>No bookings for selected filter</h3>
            </div>
        `;
    }
}

// ===== VIEW TOGGLE =====
document.getElementById('calendarViewBtn').onclick = () => toggleView('calendar');
document.getElementById('timelineViewBtn').onclick = () => toggleView('timeline');

function toggleView(view) {
    currentView = view;
    document.getElementById('calendarView').style.display    = view === 'calendar' ? 'block' : 'none';
    document.getElementById('timelineView').classList.toggle('active', view === 'timeline');
    document.getElementById('calendarViewBtn').classList.toggle('active', view === 'calendar');
    document.getElementById('timelineViewBtn').classList.toggle('active', view === 'timeline');
    if (view === 'timeline') renderTimeline();
}

// ===== NAVIGATION =====
document.getElementById('prevMonth').onclick = () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
};

document.getElementById('nextMonth').onclick = () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
};

// ===== MODAL CLOSE =====
document.getElementById('closeModal').onclick = () =>
    document.getElementById('eventModal').classList.remove('active');

document.getElementById('closeDetailModal').onclick = () =>
    document.getElementById('eventDetailModal').classList.remove('active');

document.getElementById('detailClose').onclick = () =>
    document.getElementById('eventDetailModal').classList.remove('active');

document.getElementById('eventModal').onclick = (e) => {
    if (e.target === document.getElementById('eventModal'))
        document.getElementById('eventModal').classList.remove('active');
};

document.getElementById('eventDetailModal').onclick = (e) => {
    if (e.target === document.getElementById('eventDetailModal'))
        document.getElementById('eventDetailModal').classList.remove('active');
};
</script>
@endsection

@section('jsscript')
<script async defer src="{{asset('public/admin/assets/buttons.js')}}"></script>
<script src="{{asset('public/admin/assets/app.bundle.js')}}"></script>
@endsection