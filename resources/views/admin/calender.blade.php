@extends('template.admin.layout')
@section('title', 'Calendar - Well Mindly')

@section('metadata')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
    /* ===== Calendar Page Variables ===== */
    :root {
        --calendar-primary: #06b6d4;
        --calendar-primary-light: #cffafe;
        --calendar-gradient: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --calendar-hover: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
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
        font-size: var(--base-size);
        font-weight: 500;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(6, 182, 212, 0.3);
    }

    .nav-btn:hover {
        background: var(--calendar-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
    }

    .nav-btn svg {
        width: 16px;
        height: 16px;
    }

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
        font-size: var(--base-size);
    }

    .view-toggle button.active {
        background: var(--calendar-gradient);
        color: #ffffff;
    }

    .view-toggle button:hover:not(.active) {
        background: var(--calendar-primary-light);
    }

    .view-toggle button svg {
        width: 16px;
        height: 16px;
    }

    /* ===== Calendar Grid ===== */
    .calendar-grid {
        padding: 1.5rem;
    }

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

    .day.other-month .day-number {
        color: #d1d5db;
    }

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

    /* ===== Event Tags ===== */
    .event-tag {
        background: var(--calendar-gradient);
        color: #ffffff;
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
        border: none;
    }
	
	/* Confirmed - Light Green */
.event-tag.confirmed {
    background: #dcfce7;
    color: #166534;
}

/* Completed - Light Sky Blue */
.event-tag.completed {
    background: #e0f2fe;
    color: #075985;
}

.event-tag.paid {
    background: #de6eb8;
    color: #c71f62;
}

/* Rejected - Light Red */
.event-tag.rejected {
    background: #fee2e2;
    color: #991b1b;
}

/* Pending - Light Yellow */
.event-tag.pending {
    background: #fef9c3;
    color: #854d0e;
}

    .event-tag:hover {
        background: var(--calendar-hover);
        transform: scale(1.02);
    }

    .day.today .event-tag {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    }

    /* ===== Modal Styles ===== */
    .calendar-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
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

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from { 
            transform: translateY(20px);
            opacity: 0;
        }
        to { 
            transform: translateY(0);
            opacity: 1;
        }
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
        width: 36px;
        height: 36px;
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

    .calendar-modal-body {
        padding: 1.5rem;
    }

    /* ===== Form Styles ===== */
    .event-form-section {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .event-form-section h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        font-size: var(--base-size);
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--calendar-primary);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    /* ===== Existing Meetings Section ===== */
    .existing-meetings-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #e5e7eb;
    }

    .existing-meetings-section h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .meeting-item {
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
    }

    .meeting-item:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-color: var(--calendar-primary);
    }

    .meeting-info {
        flex: 1;
    }

    .meeting-info h4 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 0.375rem 0;
    }

    .meeting-info p {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 0.25rem 0;
    }

    .meeting-time-badge {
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

    .btn-delete-meeting {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        border: none;
        padding: 0.5rem;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
    }

    .btn-delete-meeting:hover {
        transform: translateY(-1px) scale(1.05);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.4);
    }

    .btn-delete-meeting svg {
        width: 18px;
        height: 18px;
    }

    /* ===== Buttons ===== */
    .btn-group {
        display: flex;
        gap: 0.75rem;
        margin-top: 1rem;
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
        font-size: var(--base-size);
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn svg {
        width: 16px;
        height: 16px;
    }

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

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .no-meetings {
        text-align: center;
        color: #9ca3af;
        padding: 2rem 1rem;
        font-style: italic;
    }

    .btn-view {
      display: inline-flex;
      align-items: center;
      gap: 0.375rem;
      padding: 0.5rem;
      background: var(--gradient-indigo);
      color: #ffffff;
	  height:32px;
	  width:32px;
      font-size: 0.75rem;
      font-weight: 500;
      border-radius: 0.375rem;
      text-decoration: none;
      transition: all 0.15s ease;
      box-shadow: 0 1px 4px rgba(79, 70, 229, 0.25);
    }

    .btn-view svg {
        width: 18px;
        height: 18px;
    }

    /* ===== Searchable Dropdown Styles ===== */
    .searchable-select-wrapper {
        position: relative;
        width: 100%;
    }

    .searchable-select-trigger {
        width: 100%;
        padding: 0.625rem 2.5rem 0.625rem 0.875rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: var(--base-size);
        color: #1f2937;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 42px;
    }

    .searchable-select-trigger:hover {
        border-color: var(--calendar-primary);
    }

    .searchable-select-trigger.active {
        border-color: var(--calendar-primary);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    .searchable-select-trigger .placeholder {
        color: #9ca3af;
    }

    .searchable-select-trigger .selected-text {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .searchable-select-trigger .arrow {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        color: #6b7280;
        transition: transform 0.2s ease;
        pointer-events: none;
    }

    .searchable-select-trigger.active .arrow {
        transform: translateY(-50%) rotate(180deg);
    }

    .searchable-select-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1.5px solid var(--calendar-primary);
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        margin-top: 4px;
        display: none;
        max-height: 280px;
        overflow: hidden;
    }

    .searchable-select-dropdown.show {
        display: block;
        animation: dropdownSlide 0.15s ease;
    }

    @keyframes dropdownSlide {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .searchable-select-search {
        padding: 0.75rem;
        border-bottom: 1px solid #e5e7eb;
        position: sticky;
        top: 0;
        background: #ffffff;
        z-index: 1;
    }

    .searchable-select-search input {
        width: 100%;
        padding: 0.5rem 0.75rem 0.5rem 2.25rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        outline: none;
        transition: all 0.2s ease;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 0.5rem center;
        background-size: 18px;
    }

    .searchable-select-search input:focus {
        border-color: var(--calendar-primary);
        box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.1);
    }

    .searchable-select-search input::placeholder {
        color: #9ca3af;
    }

    .searchable-select-options {
        max-height: 200px;
        overflow-y: auto;
        padding: 0.375rem 0;
    }

    .searchable-select-options::-webkit-scrollbar {
        width: 6px;
    }

    .searchable-select-options::-webkit-scrollbar-track {
        background: #f3f4f6;
    }

    .searchable-select-options::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }

    .searchable-select-options::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    .searchable-select-option {
        padding: 0.625rem 1rem;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
    }

    .searchable-select-option:hover {
        background: var(--calendar-primary-light);
        color: var(--calendar-primary);
    }

    .searchable-select-option.selected {
        background: var(--calendar-gradient);
        color: #ffffff;
    }

    .searchable-select-option.selected:hover {
        background: var(--calendar-hover);
        color: #ffffff;
    }

    .searchable-select-option.no-results {
        color: #9ca3af;
        font-style: italic;
        cursor: default;
        text-align: center;
        padding: 1rem;
    }

    .searchable-select-option.no-results:hover {
        background: transparent;
        color: #9ca3af;
    }

    .searchable-select-option .option-icon {
        width: 18px;
        height: 18px;
        color: currentColor;
    }

    .searchable-select-option .check-icon {
        margin-left: auto;
        width: 16px;
        height: 16px;
        opacity: 0;
    }

    .searchable-select-option.selected .check-icon {
        opacity: 1;
    }

    /* Clear button */
    .searchable-select-clear {
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        border: none;
        background: #ef4444;
        color: #ffffff;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        line-height: 1;
        padding: 0;
        transition: all 0.2s ease;
    }

    .searchable-select-clear:hover {
        background: #dc2626;
        transform: translateY(-50%) scale(1.1);
    }

    .searchable-select-wrapper.has-value .searchable-select-clear {
        display: flex;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        
     .page-header-card {
            padding: 0.75rem 1rem;
        }

        .page-title {
            font-size: 1rem;
        }

        .page-icon {
            width: 36px;
            height: 36px;
        }

        .page-icon svg {
            width: 18px;
            height: 18px;
        }
        
    .calendar-nav {
            flex-direction: column;
        }
        
        .nav-controls {
            width: 100%;
            justify-content: space-between;
        }
        
        .current-month {
            font-size: 1rem;
            min-width: auto;
        }
        
        .view-toggle {
            width: 100%;
        }
        
        .view-toggle button {
            flex: 1;
            justify-content: center;
        }
        
        .day {
            min-height: 80px;
            padding: 0.375rem;
        }
        
        .event-tag {
            font-size: 0.6rem;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .searchable-select-dropdown {
            max-height: 250px;
        }
    }
	
	/* ===== Status Legend ===== */
.status-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    font-size: 13px;
    font-weight: 500;
}

/* Dot */
.status-badge .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

/* Confirmed */
.status-badge.confirmed {
    background: #dcfce7;
    color: #166534;
}
.status-badge.confirmed .dot {
    background: #22c55e;
}
.status-badge.active .dot {
    background: black;
}

/* Completed */
.status-badge.completed {
    background: #e0f2fe;
    color: #075985;
}
.status-badge.completed .dot {
    background: #0ea5e9;
}

/* Pending */
.status-badge.pending {
    background: #fef9c3;
    color: #854d0e;
}
.status-badge.pending .dot {
    background: #eab308;
}

/* Rejected */
.status-badge.rejected {
    background: #fee2e2;
    color: #991b1b;
}
.status-badge.rejected .dot {
    background: #ef4444;
}
.status-badge.paid {
    background: #de6eb8;
    color: #c71f62;
}
.status-badge.paid .dot {
    background: #d9265f;
}

/* Click active effect */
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

.status-badge {
    padding: 4px 10px;
    border-radius: 0.375rem;
    font-size: 12px;
    font-weight: 600;
}

/* Colors */
.status-badge.confirmed {
    background: #dcfce7;
    color: #166534;
}
.status-badge.paid {
    background: #de6eb8;
    color: #c71f62;
}

.status-badge.completed {
    background: #e0f2fe;
    color: #075985;
}

.status-badge.pending {
    background: #fef9c3;
    color: #854d0e;
}

.status-badge.rejected {
    background: #fee2e2;
    color: #991b1b;
}

/* on cursor title tooltip */
.event-tag {
    position: relative;
}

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
}

.event-tag:hover::after {
    opacity: 1;
    transform: translateY(0);
}
 /* ===== Page Container ===== */
    .customer-list-container {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        min-height: 100vh;
    }

    /* ===== Header Section ===== */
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

    .breadcrumb-item:hover {
        color: var(--primary-cyan);
    }

    .breadcrumb-item.active {
        color: #9ca3af;
    }

    .breadcrumb-item svg {
        width: 16px;
        height: 16px;
    }

    .breadcrumb-separator {
        width: 16px;
        height: 16px;
        color: #9ca3af;
    }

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
       background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
    }

    .page-icon svg {
        width: 20px;
        height: 20px;
        color: #ffffff;
    }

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


</style>
@endsection

@section('main')
<main>
    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>
    
    <!-- Page Header -->
   <!-- <div class="page-header-card">
        <nav class="breadcrumb-container">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">Calendar</span>
        </nav>
        
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="page-title">Calendar 📅</h1>
                    <p class="page-subtitle">Schedule and manage therapy sessions</p>
                </div>
            </div>
        </div>
    </div>-->
	
	<div class="page-header-card">
    
    <!-- TOP BAR -->
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
        
        <!-- LEFT: Breadcrumb -->
        <nav class="breadcrumb-container">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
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
		
		

        <!-- RIGHT: Info Badge -->
<div class="status-filters" style="
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
">

    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-funnel" style=" margin-right: 2px;
    vertical-align: middle;" viewBox="0 0 16 16">
        <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .39.812L10 7.75v5.69a.5.5 0 0 1-.276.447l-2 1a.5.5 0 0 1-.448 0L6 13.44V7.75L1.61 1.812A.5.5 0 0 1 1.5 1.5z"/>
    </svg> 
	
    <!-- All -->
    <div class="status-badge active" data-status="all">
        <span class="dot"></span>
        All
    </div>

    <!-- Confirmed -->
    <div class="status-badge confirmed" data-status="confirmed">
        <span class="dot"></span>
        Confirmed
    </div>  

    <!-- Paid -->
    <div class="status-badge paid" data-status="paid">
        <span class="dot"></span>
        Paid
    </div>

    <!-- Completed -->
    <div class="status-badge completed" data-status="completed">
        <span class="dot"></span>
        Completed
    </div>

    <!-- Pending -->
    <div class="status-badge pending" data-status="pending">
        <span class="dot"></span>
        Pending
    </div>

    <!-- Rejected -->
    <div class="status-badge rejected" data-status="rejected">
        <span class="dot"></span>
        Rejected
    </div>

</div>

    </div>
    
    <!-- TITLE -->
    <div class="page-title-section">
        <div class="page-title-wrapper">
            <div class="page-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Calendar 📅</h1>
                <p class="page-subtitle">Schedule and manage therapy sessions</p>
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
            </div>
        </div>

        <!-- Calendar Grid -->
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
    </div>
</main>

<!-- Event Modal -->
<div class="calendar-modal" id="eventModal">
    <div class="calendar-modal-content">
        <div class="calendar-modal-header">
            <h2 id="modalDate">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Schedule Session
            </h2>
            <button class="modal-close-btn" id="closeModal">×</button>
        </div>

        <div class="calendar-modal-body">
            <form id="eventForm">
                @csrf
                <input type="hidden" id="booking_id" name="booking_id">
                <input type="hidden" id="action_type" name="action_type" value="save">
                <input type="hidden" id="service_duration">

                <div class="event-form-section">
				<h3 style="display:flex; justify-content:space-between; align-items:center;">
					<span style="display:flex; align-items:center; gap:6px;">
						<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
						</svg>
						Meeting Details
					</span>
					<!-- 👇 Status Badge -->
					<span id="meetingStatusBadge" class="status-badge pending">
						Pending
					</span>
				</h3>
                    <!--<h3>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Meeting Details
                    </h3>-->
					
					<div class="form-group">
    <label>Meeting Status</label>
    <select id="meeting_status" name="status" class="status-dropdown">
        <option value="confirmed">Confirmed</option>
        <option value="paid">Paid</option>
        <option value="completed">Completed</option>
        <option value="pending">Pending</option>
        <option value="rejected">Rejected</option>
    </select>
</div>
                    
                    <!-- Searchable Service Dropdown -->
                    <div class="form-group">
                        <label>Select Service</label>
                        <div class="searchable-select-wrapper" id="service-select-wrapper">
                            <input type="hidden" id="service_id" name="service_id" required>
                            <div class="searchable-select-trigger" id="service-trigger">
                                <span class="selected-text placeholder">-- Select Service --</span>
                                <svg class="arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <button type="button" class="searchable-select-clear" id="service-clear">×</button>
                            <div class="searchable-select-dropdown" id="service-dropdown">
                                <div class="searchable-select-search">
                                    <input type="text" placeholder="Search service..." id="service-search">
                                </div>
                                <div class="searchable-select-options" id="service-options">
                                    @foreach($services as $service)
                                        <div class="searchable-select-option" data-value="{{ $service->id }}" data-duration="{{ $service->service_duration ?? 60 }}">
                                            <svg class="option-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $service->service_name }}
                                            <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Searchable User Dropdown -->
                    <div class="form-group">
                        <label>Select User</label>
                        <div class="searchable-select-wrapper" id="user-select-wrapper">
                            <input type="hidden" id="user_id" name="user_id" required>
                            <div class="searchable-select-trigger" id="user-trigger">
                                <span class="selected-text placeholder">-- Select User --</span>
                                <svg class="arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <button type="button" class="searchable-select-clear" id="user-clear">×</button>
                            <div class="searchable-select-dropdown" id="user-dropdown">
                                <div class="searchable-select-search">
                                    <input type="text" placeholder="Search user..." id="user-search">
                                </div>
                                <div class="searchable-select-options" id="user-options">
                                    @foreach($users as $user)
                                        <div class="searchable-select-option" data-value="{{ $user->id }}">
                                            <svg class="option-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            {{ $user->name }}
                                            <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Searchable Counsellor Dropdown -->
                    <div class="form-group">
                        <label>Select Counsellor</label>
                        <div class="searchable-select-wrapper" id="therapist-select-wrapper">
                            <input type="hidden" id="therapist_id" name="therapist_id">
                            <div class="searchable-select-trigger" id="therapist-trigger">
                                <span class="selected-text placeholder">-- Select Counsellor --</span>
                                <svg class="arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <button type="button" class="searchable-select-clear" id="therapist-clear">×</button>
                            <div class="searchable-select-dropdown" id="therapist-dropdown">
                                <div class="searchable-select-search">
                                    <input type="text" placeholder="Search counsellor..." id="therapist-search">
                                </div>
                                <div class="searchable-select-options" id="therapist-options">
                                    @foreach($therapists as $therapist)
                                        <div class="searchable-select-option" data-value="{{ $therapist->id }}">
                                            <svg class="option-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $therapist->therepistdetail->full_name ?? 'N/A' }}
                                            <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Meeting Date</label>
                        <input type="date" id="meeting_date" name="meeting_date" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Time</label>
                            <select id="start_time" name="start_time" required>
                                <option value="">-- Select Start Time --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>End Time</label>
                            <select id="end_time" name="end_time" disabled>
                                <option value="">-- Auto End Time --</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Meeting Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Enter notes..."></textarea>
                    </div>

                    <div class="btn-group">
                        <button type="button" id="cancelEvent" class="btn btn-secondary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </button>
                        <button type="submit" id="saveEvent" class="btn btn-primary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Meeting
                        </button>
                    </div>
                </div>

                <!-- Existing Meetings -->
                <div class="existing-meetings-section" id="existingMeetings">
                    <h3>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Existing Meetings on <span id="meetingDateLabel"></span>
                    </h3>
                    <div id="meetingList">
                        <p class="no-meetings">Select a date to view meetings</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('jsscript')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ===== GLOBAL VARIABLES =====
let currentDate = new Date();
let events = @json($events ?? []);
const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

// Pre-cache DOM elements
const calendarDays = document.getElementById('calendarDays');
const currentMonthEl = document.getElementById('currentMonth');
const eventModal = document.getElementById('eventModal');
const modalDate = document.getElementById('modalDate');
const meetingDateLabel = document.getElementById('meetingDateLabel');
const meetingList = document.getElementById('meetingList');
const eventForm = document.getElementById('eventForm');

// ===== SEARCHABLE SELECT CLASS =====
class SearchableSelect {
    constructor(config) {
        this.wrapper = document.getElementById(config.wrapperId);
        this.hiddenInput = document.getElementById(config.inputId);
        this.trigger = document.getElementById(config.triggerId);
        this.dropdown = document.getElementById(config.dropdownId);
        this.searchInput = document.getElementById(config.searchId);
        this.optionsContainer = document.getElementById(config.optionsId);
        this.clearBtn = document.getElementById(config.clearId);
        this.onSelect = config.onSelect || function() {};
        
        this.allOptions = [...this.optionsContainer.querySelectorAll('.searchable-select-option:not(.no-results)')];
        this.selectedValue = '';
        this.selectedText = '';
        
        this.init();
    }
    
    init() {
        // Toggle dropdown
        this.trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            this.toggle();
        });
        
        // Search functionality
        this.searchInput.addEventListener('input', (e) => {
            this.filter(e.target.value);
        });
        
        // Prevent dropdown close when clicking inside
        this.dropdown.addEventListener('click', (e) => {
            e.stopPropagation();
        });
        
        // Option selection
        this.allOptions.forEach(option => {
            option.addEventListener('click', () => {
                this.select(option.dataset.value, option.textContent.trim(), option.dataset.duration);
            });
        });
        
        // Clear button
        this.clearBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            this.clear();
        });
        
        // Close on outside click
        document.addEventListener('click', () => {
            this.close();
        });
    }
    
    toggle() {
        if (this.dropdown.classList.contains('show')) {
            this.close();
        } else {
            this.open();
        }
    }
    
    open() {
        // Close all other dropdowns
        document.querySelectorAll('.searchable-select-dropdown.show').forEach(d => {
            d.classList.remove('show');
        });
        document.querySelectorAll('.searchable-select-trigger.active').forEach(t => {
            t.classList.remove('active');
        });
        
        this.dropdown.classList.add('show');
        this.trigger.classList.add('active');
        this.searchInput.value = '';
        this.filter('');
        setTimeout(() => this.searchInput.focus(), 100);
    }
    
    close() {
        this.dropdown.classList.remove('show');
        this.trigger.classList.remove('active');
    }
    
    filter(query) {
        const lowerQuery = query.toLowerCase().trim();
        let hasResults = false;
        
        this.allOptions.forEach(option => {
            const text = option.textContent.toLowerCase();
            if (text.includes(lowerQuery)) {
                option.style.display = 'flex';
                hasResults = true;
            } else {
                option.style.display = 'none';
            }
        });
        
        // Show no results message
        let noResultsEl = this.optionsContainer.querySelector('.no-results');
        if (!hasResults) {
            if (!noResultsEl) {
                noResultsEl = document.createElement('div');
                noResultsEl.className = 'searchable-select-option no-results';
                noResultsEl.textContent = 'No results found';
                this.optionsContainer.appendChild(noResultsEl);
            }
            noResultsEl.style.display = 'flex';
        } else if (noResultsEl) {
            noResultsEl.style.display = 'none';
        }
    }
    
    select(value, text, duration = null) {
        this.selectedValue = value;
        this.selectedText = text;
        
        // Update hidden input
        this.hiddenInput.value = value;
        
        // Update trigger text
        const selectedTextEl = this.trigger.querySelector('.selected-text');
        selectedTextEl.textContent = text;
        selectedTextEl.classList.remove('placeholder');
        
        // Update selected state
        this.allOptions.forEach(opt => {
            opt.classList.toggle('selected', opt.dataset.value === value);
        });
        
        // Add has-value class for clear button
        this.wrapper.classList.add('has-value');
        
        // Close dropdown
        this.close();
        
        // Callback
        this.onSelect(value, text, duration);
    }
    
    clear() {
        this.selectedValue = '';
        this.selectedText = '';
        this.hiddenInput.value = '';
        
        const selectedTextEl = this.trigger.querySelector('.selected-text');
        selectedTextEl.textContent = selectedTextEl.dataset.placeholder || '-- Select --';
        selectedTextEl.classList.add('placeholder');
        
        this.allOptions.forEach(opt => {
            opt.classList.remove('selected');
        });
        
        this.wrapper.classList.remove('has-value');
        
        // Callback with empty value
        this.onSelect('', '', null);
    }
    
    setValue(value) {
        if (!value) {
            this.clear();
            return;
        }
        
        const option = this.allOptions.find(opt => opt.dataset.value === value);
        if (option) {
            this.select(value, option.textContent.trim(), option.dataset.duration);
        }
    }
    
    getValue() {
        return this.selectedValue;
    }
}

// ===== INITIALIZE SEARCHABLE SELECTS =====
let serviceSelect, userSelect, therapistSelect;

	let activeStatusFilter = 'all';

document.addEventListener('DOMContentLoaded', function() {
	

    document.querySelectorAll('.status-filters .status-badge').forEach(el => {
        el.addEventListener('click', function () {

            // UI active toggle
            document.querySelectorAll('.status-filters .status-badge')
                .forEach(b => b.classList.remove('active'));

            this.classList.add('active');

            // Set filter
            activeStatusFilter = this.dataset.status;

            // Re-render calendar or meetings
            renderCalendar();
        });
    });


    // Set placeholder data attributes
    document.querySelector('#service-trigger .selected-text').dataset.placeholder = '-- Select Service --';
    document.querySelector('#user-trigger .selected-text').dataset.placeholder = '-- Select User --';
    document.querySelector('#therapist-trigger .selected-text').dataset.placeholder = '-- Select Counsellor --';
    
    // Initialize Service Select
    serviceSelect = new SearchableSelect({
        wrapperId: 'service-select-wrapper',
        inputId: 'service_id',
        triggerId: 'service-trigger',
        dropdownId: 'service-dropdown',
        searchId: 'service-search',
        optionsId: 'service-options',
        clearId: 'service-clear',
        onSelect: async function(value, text, duration) {
            console.log('Service selected:', value, 'Duration:', duration);
            
            // Reset end time when service changes
            document.getElementById('end_time').innerHTML = '<option value="">-- Auto End Time --</option>';
            document.getElementById('end_time').disabled = true;
            
            if (value) {
                await fetchAndSetDuration(value);
                // Recalculate end time if start time is already selected
                if (document.getElementById('start_time').value) {
                    calculateEndTime();
                }
            } else {
                document.getElementById('service_duration').value = 0;
            }
        }
    });
    
    // Initialize User Select
    userSelect = new SearchableSelect({
        wrapperId: 'user-select-wrapper',
        inputId: 'user_id',
        triggerId: 'user-trigger',
        dropdownId: 'user-dropdown',
        searchId: 'user-search',
        optionsId: 'user-options',
        clearId: 'user-clear',
        onSelect: function(value, text) {
            console.log('User selected:', value);
        }
    });
    
    // Initialize Therapist Select
    therapistSelect = new SearchableSelect({
        wrapperId: 'therapist-select-wrapper',
        inputId: 'therapist_id',
        triggerId: 'therapist-trigger',
        dropdownId: 'therapist-dropdown',
        searchId: 'therapist-search',
        optionsId: 'therapist-options',
        clearId: 'therapist-clear',
        onSelect: function(value, text) {
            console.log('Therapist selected:', value);
        }
    });
    
    generateTimeOptions();
    renderCalendar();
});

// ===== RENDER CALENDAR =====
function renderCalendar() {
	
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    calendarDays.innerHTML = '';
    currentMonthEl.textContent = `${monthNames[month]} ${year}`;

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const daysInPrevMonth = new Date(year, month, 0).getDate();
    const today = new Date().toISOString().split('T')[0];

    // Previous month days
    for (let i = firstDay - 1; i >= 0; i--) {
        const d = daysInPrevMonth - i;
        calendarDays.appendChild(createDayElement(d, 'other-month'));
    }

    // Current month days
    for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
        // const list = events[dateStr] || [];
		 let list = events[dateStr] || []; // <-- let instead of const
		
		  // ✅ STATUS FILTER APPLY
        if (activeStatusFilter !== 'all') {
            list = list.filter(ev => (ev.status || 'pending').toLowerCase() === activeStatusFilter);
        }
		
        const isToday = dateStr === today;
        calendarDays.appendChild(createDayElement(d, isToday ? 'today' : '', dateStr, list));
    }
}

// ===== CREATE DAY ELEMENT =====
function createDayElement(day, className = '', dateStr = '', list = []) {
    const el = document.createElement('div');
    el.className = `day ${className} ${list.length ? 'has-event' : ''}`;
    
    let eventsHtml = '';
    if (list.length > 0) {
        // eventsHtml = list.slice(0, 2).map(ev => `
            // <div class="event-tag" data-id="${ev.id}" onclick="openEditModal(${ev.id}, event)">
                // ${ev.service || ev.title || 'Meeting'}
            // </div>
        // `).join('');
		
		
		// eventsHtml = list.slice(0, 2).map(ev => {
    // const status = (ev.status || 'pending').toLowerCase();

    // return `
        // <div class="event-tag ${status}" data-id="${ev.id}" onclick="openEditModal(${ev.id}, event)">
            // ${ev.service || ev.title || 'Meeting'}
        // </div>
    // `;
// }).join('');

eventsHtml = list.slice(0, 2).map(ev => {
    const status = (ev.status || 'pending').toLowerCase();
    const title = `${ev.service || ev.title || 'Meeting'} (${status})`;
	const tooltip = `${ev.service || ev.title || 'Meeting'} • ${status}`;

    return `
        <div class="event-tag ${status}" 
		     data-tooltip="${tooltip}"
             title="${title}"
             data-id="${ev.id}" 
             onclick="openEditModal(${ev.id}, event)">
            ${ev.service || ev.title || 'Meeting'}
        </div>
    `;
}).join('');
    }
    
    el.innerHTML = `
        <div class="day-number">${day}</div>
        ${list.length ? `<span class="event-count">${list.length}</span>` : ''}
        ${eventsHtml}
    `;
    
    if (className !== 'other-month') {
        el.onclick = (e) => {
            if (!e.target.classList.contains('event-tag')) {
                openAddModal(dateStr);
            }
        };
    }
    
    return el;
}

// ===== MODAL FUNCTIONS =====
function showModal() {
    eventModal.classList.add('active');
}

function hideModal() {
    eventModal.classList.remove('active');
}

// Backdrop click se modal band karo
eventModal.addEventListener('click', function(e) {
    if (e.target === eventModal) {
        hideModal();
    }
});

// ===== FETCH SERVICE DURATION FROM API =====
async function fetchAndSetDuration(serviceId) {
    const durationInput = document.getElementById("service_duration");
    
    if (!serviceId) {
        durationInput.value = 0;
        return 0;
    }
    
    try {
        const res = await fetch(`/get-service-duration/${serviceId}`);
        const data = await res.json();
        const duration = data.duration || 0;
        durationInput.value = duration;
        console.log('Service duration fetched:', duration);
        return duration;
    } catch (err) {
        console.error("Duration fetch error:", err);
        durationInput.value = 0;
        return 0;
    }
}

// ===== CALCULATE END TIME BASED ON SERVICE DURATION =====
function calculateEndTime() {
    const startValue = document.getElementById('start_time').value;
    const duration = parseInt(document.getElementById('service_duration').value || 0);
    const endSel = document.getElementById('end_time');

    console.log('Calculating end time - Start:', startValue, 'Duration:', duration);

    if (!startValue || !duration) {
        endSel.innerHTML = '<option value="">-- Auto End Time --</option>';
        endSel.disabled = true;
        return;
    }

    const [h, m] = startValue.split(':').map(Number);
    const start = new Date();
    start.setHours(h, m, 0, 0);

    const end = new Date(start.getTime() + duration * 60000);
    const endH = end.getHours();
    const endM = end.getMinutes();

    const formattedValue = `${endH.toString().padStart(2, '0')}:${endM.toString().padStart(2, '0')}`;
    const formattedLabel = `${(endH % 12 || 12)}:${endM.toString().padStart(2, '0')} ${endH < 12 ? 'AM' : 'PM'}`;

    console.log('End time calculated:', formattedValue, formattedLabel);

    endSel.innerHTML = `<option value="${formattedValue}" selected>${formattedLabel}</option>`;
    endSel.disabled = false;
}

// ===== SET END TIME OPTION (FOR EDIT) =====
function setEndTimeOption(endTime) {
    const endSel = document.getElementById('end_time');
    
    if (!endTime) return;
    
    const timeParts = endTime.split(':');
    const endH = parseInt(timeParts[0]);
    const endM = parseInt(timeParts[1]);
    
    const formattedValue = `${endH.toString().padStart(2, '0')}:${endM.toString().padStart(2, '0')}`;
    const formattedLabel = `${(endH % 12 || 12)}:${endM.toString().padStart(2, '0')} ${endH < 12 ? 'AM' : 'PM'}`;
    
    endSel.innerHTML = `<option value="${formattedValue}" selected>${formattedLabel}</option>`;
    endSel.disabled = false;
}

// ===== TIME GENERATION =====
function generateTimeOptions() {
    const startSel = document.getElementById('start_time');
    startSel.innerHTML = '<option value="">-- Select Start Time --</option>';

    for (let h = 0; h < 24; h++) {
        for (let m = 0; m < 60; m += 15) {
            let hour = h % 12 || 12;
            let ampm = h < 12 ? 'AM' : 'PM';
            let label = `${hour}:${m.toString().padStart(2, '0')} ${ampm}`;
            let value = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}`;
            startSel.innerHTML += `<option value="${value}">${label}</option>`;
        }
    }
}

// ===== START TIME CHANGE EVENT =====
document.getElementById('start_time').addEventListener('change', function() {
    console.log('Start time changed to:', this.value);
    calculateEndTime();
});

// ===== ADD MEETING =====
function openAddModal(date) {
    // Reset form
    eventForm.reset();
    document.getElementById('booking_id').value = '';
    document.getElementById('action_type').value = 'save';
    document.getElementById('meeting_date').value = date;
    document.getElementById('service_duration').value = 0;
    document.getElementById('start_time').value = '';
    document.getElementById('end_time').innerHTML = '<option value="">-- Auto End Time --</option>';
    document.getElementById('end_time').disabled = true;
    document.getElementById('notes').value = '';
	document.getElementById('meeting_status').value = 'confirmed'; // ✅ ADD THIS (default confirmed)
    
    // Reset searchable selects
    serviceSelect.clear();
    userSelect.clear();
    therapistSelect.clear();
    
    modalDate.innerHTML = `
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Add Meeting on ${date}
    `;
    meetingDateLabel.textContent = date;
    
    // Load existing meetings for this date
    loadExistingMeetings(date);
    
    // Show modal immediately
    //showModal();
}

// ===== EDIT MEETING =====
async function openEditModal(id, event) {
    event?.stopPropagation();
    
    // Find the event in our local data first for instant display
    let foundEvent = null;
    for (const dateKey in events) {
        const dayEvents = events[dateKey];
        foundEvent = dayEvents.find(ev => ev.id === id);
        if (foundEvent) break;
    }
    
    if (foundEvent) {
        // Set form values immediately from local data
        document.getElementById('booking_id').value = foundEvent.id;
        document.getElementById('action_type').value = 'update';
        document.getElementById('meeting_date').value = foundEvent.meeting_date || '';
        document.getElementById('notes').value = foundEvent.notes || '';
        
        // Set searchable select values
        serviceSelect.setValue(foundEvent.service_id);
        userSelect.setValue(foundEvent.user_id);
        therapistSelect.setValue(foundEvent.therapist_id);
        
        modalDate.innerHTML = `
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Meeting - ${foundEvent.service || 'Meeting'}
        `;
        
        // Load existing meetings for this date
        //meetingDateLabel.textContent = foundEvent.meeting_date;
		
		meetingDateLabel.textContent = foundEvent.meeting_date
    ? new Date(foundEvent.meeting_date).toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric'
    })
    : "N/A";
	
        loadExistingMeetings(foundEvent.meeting_date, foundEvent.id);
		setStatusBadge(foundEvent.status);
		document.getElementById('meeting_status').value = foundEvent.status || 'pending'; // ✅ ADD THIS
        
        // Show modal immediately
        showModal();
        
        // Fetch service duration first, then set times
        if (foundEvent.service_id) {
            await fetchAndSetDuration(foundEvent.service_id);
        }
        
        // Set start time
        if (foundEvent.start_time) {
            document.getElementById('start_time').value = foundEvent.start_time;
            calculateEndTime();
        }
        
        // If end_time exists from data, override calculated value
        if (foundEvent.end_time) {
            setEndTimeOption(foundEvent.end_time);
        }
    }
	
	function setStatusBadge(status) {
    const badge = document.getElementById('meetingStatusBadge');
    if (!badge) return;

    status = (status || 'pending').toLowerCase();

    badge.className = `status-badge ${status}`;
    badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
}
    
    // Fetch fresh data in background
    try {
        const url = "{{ route('fetch.meeting.calendar', ':id') }}".replace(':id', id);
        const res = await fetch(url);
        const data = await res.json();
        
        if (data.status && data.data) {
            const booking = data.data;
            document.getElementById('meeting_date').value = booking.meeting_date || '';
            document.getElementById('notes').value = booking.notes || '';
            
            // Set searchable select values
            serviceSelect.setValue(booking.service_id);
            userSelect.setValue(booking.user_id);
            therapistSelect.setValue(booking.therapist_id);
			setStatusBadge(booking.status);
            
            // Fetch service duration
            if (booking.service_id) {
                await fetchAndSetDuration(booking.service_id);
            }
            
            // Set start time
            if (booking.start_time) {
                document.getElementById('start_time').value = booking.start_time;
                calculateEndTime();
            }
			
			setStatusBadge(booking.status);
            document.getElementById('meeting_status').value = booking.status || 'pending'; // ✅ ADD THIS
            
            // Set end time if available (override calculated)
            if (booking.end_time) {
                setEndTimeOption(booking.end_time);
            }
        }
    } catch (err) {
        console.error('Fetch booking error:', err);
    }
}

// ===== SAVE/UPDATE FORM =====
eventForm.addEventListener('submit', async e => {
    e.preventDefault();

    const fd = new FormData(e.target);
    const bookingId = fd.get('booking_id');
    const action = fd.get('action_type');
    
    const saveUrl = "{{ route('admin.calendar.saveBooking') }}";
    const updateTpl = "{{ route('admin.calendar.updateBooking', ':id') }}";

    const url = (bookingId && action === 'update')
        ? updateTpl.replace(':id', bookingId)
        : saveUrl;

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: fd
        });

        const data = await res.json();

        if (data.status) {
            showToast('success', action === 'update' ? 'Meeting Updated!' : 'Meeting Added!');
            hideModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', data.message || 'Failed to save meeting!');
        }
    } catch (err) {
        console.error('Save/Update error:', err);
        showToast('error', err.message || 'Something went wrong!');
    }
});

// ===== LOAD EXISTING MEETINGS =====
function loadExistingMeetings(date, highlightId = null) {
    // First, try to get from local events data
    const localEvents = events[date] || [];
    
    if (localEvents.length > 0) {
        renderMeetingList(localEvents, highlightId);
    } else {
        meetingList.innerHTML = '<p class="no-meetings">No meetings for this date</p>';
    }
    
    // Fetch from server for fresh data
    const meetingsByDateUrl = "{{ route('admin.calendar.meetingsByDate') }}";
    fetch(`${meetingsByDateUrl}?date=${encodeURIComponent(date)}`)
        .then(response => response.json())
        .then(data => {
            if (data.status && data.meetings && data.meetings.length > 0) {
                renderMeetingList(data.meetings, highlightId);
            }
        })
        .catch(err => {
            console.error("Meeting list error:", err);
        });
}

// ===== RENDER MEETING LIST =====
function renderMeetingList(meetings, highlightId = null) {
    meetingList.innerHTML = '';
    
    if (meetings.length === 0) {
        meetingList.innerHTML = '<p class="no-meetings">No meetings for this date</p>';
        return;
    }
    
    meetings.forEach(m => {
        const detailUrl = "{{ route('admin.bookings.details', ':id') }}";
        const url = detailUrl.replace(':id', m.id);
		const status = (m.status || 'pending').toLowerCase();
		const isHighlighted = highlightId && m.id === highlightId; // ✅ check
        const item = document.createElement("div");
        item.className = "meeting-item";
		
		  // ✅ Highlight style agar yahi wala meeting open hai
        if (isHighlighted) {
            item.style.cssText = `
                border-left-color: #f59e0b;
                background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
                box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            `;
        }
		
		
        item.innerHTML = `
		    <div class="meeting-info">
        
        <!-- Title + Status -->
       <!-- <div style="display:flex; justify-content:space-between; align-items:center;">
            <h4>${m.service || m.title || 'Meeting'}</h4>
            <span class="status-badge ${status}">
                ${status.charAt(0).toUpperCase() + status.slice(1)}
            </span>
        </div>-->
		<div style="display:flex; justify-content:space-between; align-items:center;">
                    <h4>
                        ${isHighlighted ? '👉 ' : ''}
                        ${m.service || m.title || 'Meeting'}
                        ${isHighlighted ? ' <span style="font-size:0.7rem; background:#f59e0b; color:#fff; padding:2px 8px; border-radius:20px; margin-left:6px;">Current</span>' : ''}
                    </h4>
                </div>
				                    <span class="status-badge ${status}" style="  display: inline-block;
  padding: 2px 6px;
  margin: 0;
  width: auto; ">
                        ${status.charAt(0).toUpperCase() + status.slice(1)}
                    </span>

        <p>Customer: ${m.customer || 'N/A'}</p>
        <p>Therapist: ${m.therapist || 'N/A'}</p>

			{{-- <span class="meeting-time-badge">
            ${m.start_time || m.time || "Not set"} - ${m.end_time || "Not set"}
</span> --}}

<span class="meeting-time-badge">
    ${
        m.start_time && m.end_time
            ? `${m.start_time} - ${m.end_time}`
            : m.time
                ? m.time.split(' - ')[0] + ' - ' + m.time.split(' - ').slice(-1)
                : "Not set"
    }
</span>
    </div>

    <a href="${url}" class="btn-view mx-2" title="Meeting Details">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
    </a>

    <button type="button" class="btn-delete-meeting" onclick="deleteMeeting(${m.id})" title="Delete Meeting">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
    </button>
            <!--<div class="meeting-info">
                <h4>${m.service || m.title || 'Meeting'}</h4>
                <p>Customer: ${m.customer || 'N/A'}</p>
                <p>Therapist: ${m.therapist || 'N/A'}</p>
                <span class="meeting-time-badge">
                    ${m.start_time || m.time || "Not set"} - ${m.end_time || "Not set"}
                </span>
            </div>

            <a href="${url}" class="btn-view mx-2" title="Meeting Details">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </a>
            <button type="button" class="btn-delete-meeting" onclick="deleteMeeting(${m.id})" title="Delete Meeting">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>-->
        `;
        meetingList.appendChild(item);
    });
}

// ===== DELETE MEETING =====
async function deleteMeeting(id) {
    const result = await Swal.fire({
        title: 'Delete Meeting?',
        text: 'Are you sure you want to delete this meeting?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!'
    });

    if (!result.isConfirmed) return;

    try {
        const deleteTpl = "{{ route('admin.calendar.deleteBooking', ':id') }}";
        const url = deleteTpl.replace(':id', id);
        const res = await fetch(url, {
            method: 'DELETE',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();
        
        if (data.status) {
            showToast('success', 'Meeting deleted successfully');
            loadExistingMeetings(document.getElementById('meeting_date').value);
            
            // Remove from local events
            for (const dateKey in events) {
                events[dateKey] = events[dateKey].filter(ev => ev.id !== id);
            }
            hideModal();
            renderCalendar();
        } else {
            showToast('error', data.message || 'Failed to delete meeting');
        }
    } catch (err) {
        console.error('Delete error:', err);
        showToast('error', err?.message ?? 'Failed to delete meeting');
    }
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
document.getElementById('closeModal').onclick = hideModal;
document.getElementById('cancelEvent').onclick = hideModal;

window.onclick = e => {
    if (e.target.classList.contains('calendar-modal')) hideModal();
};


//showModal(); 1595 uncomment for add
</script>
@endsection