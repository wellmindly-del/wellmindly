@extends('template.admin.layout')
@section('title', 'Add New Chat - Well Mindly')
@section('main')
<style>
    :root {
        --primary: #6366f1;
        --primary-dark: #4f46e5;
        --primary-light: #818cf8;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
    }

    button.ghost {
        background: transparent;
        border: 1px solid var(--gray-200);
        color: var(--gray-700);
    }

    /* Tree Layout Styles */
    .tree-wrap {
        background: linear-gradient(135deg, var(--gray-50) 0%, #e0e7ff 100%);
        padding-top: 18px;
        border-radius: 16px;
        border: 1px solid var(--gray-200);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .tree {
        justify-content: center;
        align-items: flex-start;
        padding: 20px;
        overflow: auto;
        min-height: 70vh;
    }

    ul.tree-root {
        position: relative;
        white-space: nowrap;
        padding-left: 0;
        margin: 0;
        list-style: none;
    }

    ul.tree-root li {
        display: inline-block;
        vertical-align: top;
        text-align: center;
        padding: 16px 12px 0 12px;
        position: relative;
    }

    ul.tree-root li::before,
    ul.tree-root li::after {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        width: 2px;
        height: 16px;
        background: transparent;
        transform: translateX(-50%);
    }

    ul.tree-root li:not(:only-child)::before {
        background: linear-gradient(180deg, var(--primary-light), var(--primary));
    }

    ul.tree-root li::after {
        top: 16px;
        height: 2px;
        width: 50%;
        background: linear-gradient(90deg, var(--primary-light), var(--primary));
    }

    ul.tree-root li:first-child::after {
        left: 50%;
    }

    ul.tree-root li:last-child::after {
        left: 0;
    }

    ul.tree-root li:only-child::after,
    ul.tree-root li:only-child::before {
        display: none;
    }

    ul.tree-root ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .node {
        display: inline-block;
        padding: 16px 24px;
        border-radius: 14px;
        background: white;
        border: 2px solid var(--gray-200);
        min-width: 140px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .node::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--primary-light));
        opacity: 0;
        transition: opacity 0.3s;
    }

    .node:hover {
        border-color: var(--primary-light);
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.2);
        transform: translateY(-4px);
    }

    .node:hover::before {
        opacity: 1;
    }

    .node.selected {
        border-color: var(--primary);
        background: linear-gradient(180deg, rgba(99, 102, 241, 0.05) 0%, white 100%);
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.25);
    }

    .node.selected::before {
        opacity: 1;
    }

    .node .label {
        font-weight: 700;
        color: var(--gray-800);
        font-size: 14px;
        margin-bottom: 12px;
    }

    .node .meta {
        font-size: 12px;
        color: var(--gray-500);
        margin-top: 6px;
    }

    .node .actions {
        margin-top: 12px;
        display: flex;
        gap: 6px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .node .actions button {
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .node .actions button:first-child {
        background: linear-gradient(135deg, var(--success), #059669);
        color: white;
    }

    .node .actions button:first-child:hover {
        filter: brightness(1.1);
        transform: scale(1.05);
    }

    .node .actions button:nth-child(2) {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
    }

    .node .actions button:nth-child(2):hover {
        filter: brightness(1.1);
        transform: scale(1.05);
    }

    .node .actions button:last-child {
        background: linear-gradient(135deg, var(--danger), #dc2626);
        color: white;
    }

    .node .actions button:last-child:hover {
        filter: brightness(1.1);
        transform: scale(1.05);
    }

    @media (max-width: 700px) {
        .node {
            min-width: 100px;
            padding: 12px 16px;
        }

        .controls {
            flex-wrap: wrap;
        }
    }

    .tree {
        justify-content: center;
        align-items: flex-start;
        padding: 20px;
        overflow-x: auto;
        overflow-y: visible;
        -webkit-overflow-scrolling: touch;
    }

    @media (max-width: 700px) {
        .node {
            min-width: 90px;
            padding: 10px;
            font-size: 12px;
        }

        .node .actions button {
            font-size: 10px;
            padding: 6px 8px;
        }

        .controls {
            flex-wrap: wrap;
            gap: 6px;
        }
    }

    .tree-scroll {
        overflow: auto;
        width: 100%;
        touch-action: pan-x pan-y;
    }

    /* Zoom Controls */
    .zoom-controls-fixed {
        position: fixed;
        top: 100px;
        right: 24px;
        z-index: 50;
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        border-radius: 14px;
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        border: 1px solid var(--gray-200);
    }

    .zoom-btn {
        width: 44px;
        height: 44px;
        border: none;
        border-radius: 10px;
        background: var(--gray-50);
        color: var(--gray-700);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 20px;
        font-weight: 700;
    }

    .zoom-btn:hover {
        background: var(--primary);
        color: white;
        transform: scale(1.05);
    }

    .zoom-btn:active {
        transform: scale(0.95);
    }

    .zoom-level {
        text-align: center;
        font-weight: 700;
        font-size: 12px;
        color: var(--gray-600);
        padding: 10px 8px;
        border-top: 1px solid var(--gray-200);
        border-bottom: 1px solid var(--gray-200);
        cursor: pointer;
        transition: all 0.2s;
        min-width: 44px;
    }

    .zoom-level:hover {
        background: var(--gray-50);
        color: var(--primary);
    }

    .zoom-hint {
        font-size: 9px;
        color: var(--gray-400);
        text-align: center;
        padding: 6px 4px 2px;
        line-height: 1.3;
    }

    /* Modal Styles */
    #nodeModaldiv {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .modal-header-custom {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        padding: 20px 24px;
        position: relative;
        overflow: hidden;
    }

    .modal-header-custom::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .modal-header-custom h3 {
        color: white;
        font-size: 20px;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .modal-close-btn {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 10px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: rotate(90deg);
    }

    .modal-close-btn svg {
        color: white;
    }

    /* Form Styles */
    .form-input-modern {
        border: 2px solid var(--gray-200) !important;
        border-radius: 12px !important;
        background: var(--gray-50) !important;
        transition: all 0.2s !important;
        padding: 12px 14px 12px 44px !important;
    }

    .form-input-modern:hover {
        border-color: var(--gray-300) !important;
        background: white !important;
    }

    .form-input-modern:focus {
        border-color: var(--primary) !important;
        background: white !important;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
        outline: none !important;
    }

    .form-label-modern {
        font-size: 13px;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 8px;
        letter-spacing: 0.025em;
    }

    .input-icon-wrapper {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
    }

    .input-icon-wrapper svg {
        color: var(--gray-400);
        transition: color 0.2s;
    }

    /* Note Box */
    .note-box {
        background: linear-gradient(135deg, #fef3c7 0%, #fef9c3 100%);
        border: 1px solid #fcd34d;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }

    .note-box b {
        color: #92400e;
        font-size: 13px;
    }

    .note-box sub {
        color: #a16207;
        font-size: 12px;
        line-height: 1.6;
    }

    /* Buttons */
    .btn-cancel-modern {
        background: white;
        border: 2px solid var(--gray-300);
        color: var(--gray-700);
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-cancel-modern:hover {
        background: var(--gray-100);
        border-color: var(--gray-400);
    }

    .btn-submit-modern {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
        transition: all 0.2s;
    }

    .btn-submit-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
    }

    /* Page Header */
    .page-header-modern {
        background: white;
        border-bottom: 1px solid var(--gray-200);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .breadcrumb-modern a {
        color: var(--gray-500);
        transition: color 0.2s;
    }

    .breadcrumb-modern a:hover {
        color: var(--primary);
    }

    .page-title-modern {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 700;
        color: var(--gray-800);
    }

    .page-title-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    /* Alert Styles */
    .alert-modern {
        border-radius: 14px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .alert-error-modern {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border-left: 4px solid var(--danger);
    }

    .alert-success-modern {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-left: 4px solid var(--success);
    }

    /* App Container */
    .app-modern {
        background: linear-gradient(135deg, #f0f4ff 0%, #e8f4f8 50%, #f5f3ff 100%);
        min-height: calc(100vh - 80px);
        padding: 24px;
    }

    /* SVG Connectors */
    svg.tree-connectors path {
        stroke: var(--primary);
        stroke-opacity: 0.5;
    }

    /* Modal Overlay */
    #nodeModal {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(8px);
    }

    /* Tree wrapper */
    .tree-zoom-wrapper {
        transition: transform 0.2s ease-out;
    }

    /* Empty State Styles */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 50vh;
        text-align: center;
        padding: 40px;
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
    }

    .empty-state-icon svg {
        width: 60px;
        height: 60px;
        color: var(--gray-400);
    }

    .empty-state h3 {
        font-size: 24px;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 12px;
    }

    .empty-state p {
        font-size: 16px;
        color: var(--gray-500);
        max-width: 400px;
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .btn-create-first {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
        transition: all 0.2s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-create-first:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
    }

    .btn-create-first svg {
        width: 20px;
        height: 20px;
    }
</style>

<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">

<main>
    @if($errors->any())
    <div class="alert-modern alert-error-modern p-4 mb-6 mx-4 mt-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-semibold text-red-800">Please correct the following errors:</h3>
                <div class="mt-2 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if (session('success'))
    <div class="alert-modern alert-success-modern p-4 mb-6 mx-4 mt-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-semibold text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if (session('error'))
    <div class="alert-modern alert-error-modern p-4 mb-6 mx-4 mt-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-semibold text-red-800">{{ session('error') }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Header Section -->
    <div class="page-header-modern p-4 lg:mt-1.5">
        <div class="w-full">
            <div class="flex items-center justify-between px-2 flex-wrap gap-4">
                <nav class="flex breadcrumb-modern" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center">
                        <li class="inline-flex items-center">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-base hover:text-blue-600 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <a href="{{ route('chat.message.list') }}" class="ml-1 md:ml-2 text-sm font-medium text-base hover:text-blue-600 transition-colors duration-200">Chat Message</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-500 ml-1 md:ml-2 text-sm font-medium text-base" aria-current="page">{{ isset($service) ? 'Edit' : 'Add' }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="page-title-modern">
                    <div class="page-title-icon">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    {{ isset($service) ? 'Edit Service' : 'Add New Chat' }}
                </div>
            </div>
        </div>
    </div>

    <div class="app-modern">
        <!-- Fixed Zoom Controls -->
        <div class="zoom-controls-fixed" id="zoomControls" style="display: none;">
            <button type="button" id="zoomIn" class="zoom-btn" title="Zoom In">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </button>
            <div id="zoomReset" class="zoom-level" title="Click to reset zoom">50%</div>
            <button type="button" id="zoomOut" class="zoom-btn" title="Zoom Out">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                </svg>
            </button>
            <div class="zoom-hint">Ctrl + Scroll<br>to zoom</div>
        </div>

        <div class="tree-wrap tree-scroll">
            <div class="tree" id="treeContainer"></div>
        </div>
    </div>
</main>

<!-- Modal -->
<div id="nodeModal" class="hidden fixed inset-0 flex items-center justify-center z-50">
    <div class="absolute inset-0 bg-black opacity-50" onclick="closeModal()"></div>
    <div id="nodeModaldiv" class="bg-white w-11/12 max-w-4xl relative z-10">
        <div class="modal-header-custom flex items-center justify-between">
            <h3 class="text-xl font-semibold flex items-center gap-3" id="typeform">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span id="modalTitleText">Update Chat</span>
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal()">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>

        <form action="{{ route('chat.form') }}" id="questionform" method="POST" class="p-6 space-y-4" onsubmit="return submitForm('{{route('chat.form')}}'); return false;">
            @csrf
            <div class="space-y-4">
                <!-- Question Field -->
                <div class="space-y-2">
                    <label for="question" class="form-label-modern block">
                        Question <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-icon-wrapper">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <input type="text" id="question" name="question" class="form-input-modern block w-full" placeholder="Enter question" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Question Type -->
                    <div class="space-y-2">
                        <label for="question_type" class="form-label-modern block">
                            Question Type <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="input-icon-wrapper">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                            </div>
                            <select name="question_type" id="question_type" onchange="return changeSelect(this.value)" class="form-input-modern block w-full">
                                <option value="">Select Question Type</option>
                                @foreach(['multi_select','single_select','radio','input','form','normal_message'] as $messege_type)
                                <option value="{{$messege_type}}">{{ ucfirst(str_replace('_',' ',$messege_type)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Name Field -->
                    <div class="space-y-2">
                        <label for="modalTitle" class="form-label-modern block">
                            Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="input-icon-wrapper">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <input type="text" id="modalTitle" name="name" class="form-input-modern block w-full" placeholder="Enter name to show" required>
                        </div>
                    </div>
                </div>

                <!-- Answer Field -->
                <div class="space-y-2">
                    <label for="modalAnswer" class="form-label-modern block">
                        Answer Option <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="input-icon-wrapper">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <input type="text" id="modalAnswer" name="answer" class="form-input-modern block w-full" placeholder="Enter answer" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Note/Message Field -->
                    <div class="space-y-2">
                        <label for="note_messege" class="form-label-modern block">Note / Message</label>
                        <div class="relative">
                            <div class="input-icon-wrapper" style="top: 16px; transform: none;">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <textarea id="note_messege" name="note_messege" class="form-input-modern block w-full" placeholder="Enter note or message if needed" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- Condition Answer Field -->
                    <div class="space-y-2">
                        <label for="condition_answer" class="form-label-modern block">Condition Answer</label>
                        <div class="relative">
                            <div class="input-icon-wrapper" style="top: 16px; transform: none;">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <textarea id="condition_answer" name="condition_answer" class="form-input-modern block w-full" placeholder="Enter condition if needed" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="modalId" name="id">
            <input type="hidden" id="modalPrevId" name="previous_id">
            <input type="hidden" id="mainId" name="main_id">

            <!-- Note Box -->
            <div class="note-box">
                <b>📝 Important Notes:</b><br>
                <sub>
                    <strong>1. Answer Options:</strong> Use <code style="background:#fef3c7;padding:2px 6px;border-radius:4px;">country_list</code> for country dropdown, <code style="background:#fef3c7;padding:2px 6px;border-radius:4px;">age</code> for age selector, or comma-separated values for custom options.<br>
                    <strong>2. Condition Answer:</strong> For multi-path flows, use format like <code style="background:#fef3c7;padding:2px 6px;border-radius:4px;">Gender == Male</code> (where Gender is previous node's name, Male is the option triggering this path). Leave blank if no conditions.
                </sub>
            </div>

            <!-- Form Buttons -->
            <div class="flex flex-wrap justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeModal()" class="btn-cancel-modern">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Cancel
                    </span>
                </button>
                <button type="submit" class="btn-submit-modern">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Submit
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('jsscript')
@php 
    $treeJson = null;
    $hasTreeData = false;
    $mainId = $previd ?? null;
    
    if (isset($allchats) && !empty($allchats)) {
        if (is_array($allchats) && count($allchats) > 0 && isset($allchats[0])) {
            $treeJson = json_encode($allchats);
            $hasTreeData = true;
            // Get main_id from first node if available
            if (isset($allchats[0]['main_id'])) {
                $mainId = $allchats[0]['main_id'];
            } elseif (isset($allchats[0]['id'])) {
                $mainId = $allchats[0]['id'];
            }
        } elseif (is_object($allchats)) {
            $arr = json_decode(json_encode($allchats), true);
            if (!empty($arr) && isset($arr[0])) {
                $treeJson = json_encode($arr);
                $hasTreeData = true;
            }
        }
    }
@endphp

<script>
// ========== GLOBAL VARIABLES ==========
var MAIN_ID = {!! json_encode($mainId) !!};
var HAS_TREE_DATA = {{ $hasTreeData ? 'true' : 'false' }};

// ========== GLOBAL FUNCTIONS ==========

// Create First Node - Opens modal for creating root node
function createFirstNode() {
    var form = document.getElementById('questionform');
    if (form) form.reset();
    
    // Clear all hidden fields - for first node, these can be empty/null
    var modalId = document.getElementById('modalId');
    var modalPrevId = document.getElementById('modalPrevId');
    var mainId = document.getElementById('mainId');
    
    if (modalId) modalId.value = '';
    if (modalPrevId) modalPrevId.value = ''; // Empty for first node
    if (mainId) mainId.value = ''; // Empty for first node
    
    // Update modal title
    var titleText = document.getElementById('modalTitleText');
    if (titleText) titleText.textContent = 'Create First Chat Node';
    
    // Show modal
    var modal = document.getElementById('nodeModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

// Close Modal
function closeModal() {
    var form = document.getElementById('questionform');
    if (form) form.reset();
    
    var modal = document.getElementById('nodeModal');
    if (modal) modal.classList.add('hidden');
    
    document.body.style.overflow = 'auto';
}

// Submit Form with better error handling
function submitForm(actionurl) {
    var form = $('#questionform');
    var formData = form.serialize();
    
    // Show loading state
    var submitBtn = form.find('button[type="submit"]');
    var originalText = submitBtn.html();
    submitBtn.prop('disabled', true).html(
        '<svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">' +
        '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>' +
        '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>' +
        '</svg> Saving...'
    );

    $.ajax({
        url: form.attr('action'),
        method: form.attr('method'),
        data: formData,
        dataType: 'json',
        success: function(response) {
            console.log('✅ Success:', response);
            
            if (response.status === 'ok') {
                // Show success message
                showToast('success', response.message || 'Saved successfully!');
                
                // Reload page after short delay
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
            } else {
                showToast('error', response.message || 'Something went wrong');
                submitBtn.prop('disabled', false).html(originalText);
            }
        },
        error: function(xhr) {
            console.error('❌ Error:', xhr.responseText);
            
            var errorMessage = 'Check all required fields and try again!';
            
            try {
                var response = JSON.parse(xhr.responseText);
                if (response.message) {
                    errorMessage = response.message;
                } else if (response.errors) {
                    var errors = Object.values(response.errors).flat();
                    errorMessage = errors.join('\n');
                }
            } catch (e) {
                // Use default error message
            }
            
            showToast('error', errorMessage);
            submitBtn.prop('disabled', false).html(originalText);
        }
    });

    return false;
}

// Toast notification helper
function showToast(type, message) {
    // Remove existing toasts
    var existingToasts = document.querySelectorAll('.toast-notification');
    existingToasts.forEach(function(toast) {
        toast.remove();
    });
    
    var bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    var icon = type === 'success' 
        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />'
        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
    
    var toast = document.createElement('div');
    toast.className = 'toast-notification fixed top-4 right-4 z-[9999] ' + bgColor + ' text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 animate-slide-in';
    toast.innerHTML = 
        '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">' + icon + '</svg>' +
        '<span>' + message + '</span>';
    
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        toast.classList.add('animate-slide-out');
        setTimeout(function() {
            toast.remove();
        }, 300);
    }, 5000);
}

// Change Select
function changeSelect(value) {
    console.log('Question type changed to:', value);
    
    // You can add logic here to show/hide fields based on question type
    var answerField = document.getElementById('modalAnswer');
    if (answerField) {
        if (value === 'normal_message') {
            answerField.placeholder = 'Enter message text...';
        } else if (value === 'input') {
            answerField.placeholder = 'Enter input field placeholder...';
        } else {
            answerField.placeholder = 'Enter comma-separated options (e.g., Yes, No, Maybe)';
        }
    }
}

// ========== TREE INITIALIZATION ==========
(function() {
    var container = document.getElementById('treeContainer');
    var zoomControls = document.getElementById('zoomControls');
    
    if (!container) {
        console.error('Tree container not found');
        return;
    }
    
    // Parse tree data with null handling
    var treeDataFromServer = null;
    var hasData = HAS_TREE_DATA;
    
    @if($hasTreeData && $treeJson)
    try {
        treeDataFromServer = {!! $treeJson !!};
        if (treeDataFromServer && Array.isArray(treeDataFromServer) && treeDataFromServer.length > 0 && treeDataFromServer[0]) {
            hasData = true;
        } else {
            hasData = false;
        }
    } catch (e) {
        console.error('Error parsing tree data:', e);
        treeDataFromServer = null;
        hasData = false;
    }
    @endif
    
    // Show empty state if no data
    if (!hasData) {
        showEmptyState();
        if (zoomControls) zoomControls.style.display = 'none';
        return;
    }
    
    // Show zoom controls if we have data
    if (zoomControls) zoomControls.style.display = 'flex';
    
    function showEmptyState() {
        container.innerHTML = 
            '<div class="empty-state">' +
                '<div class="empty-state-icon">' +
                    '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor">' +
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />' +
                    '</svg>' +
                '</div>' +
                '<h3>No Chat Flow Found</h3>' +
                '<p>You haven\'t created any chat flow yet. Start by creating your first chat node to build your conversation tree.</p>' +
                '<button type="button" class="btn-create-first" onclick="createFirstNode()">' +
                    '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor">' +
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />' +
                    '</svg>' +
                    'Create First Node' +
                '</button>' +
            '</div>';
    }
    
    // Tree state
    var uid = 1;
    var makeId = function() { return 'n' + (uid++); };
    var tree = treeDataFromServer[0];
    var selectedNodeId = tree.id;
    var zoom = 0.5;

    function Node(label) {
        this.id = makeId();
        this.label = label || 'node';
        this.children = [];
    }

    function findById(node, id) {
        if (!node) return null;
        if (node.id === id) return node;
        if (!node.children || !Array.isArray(node.children)) return null;
        for (var i = 0; i < node.children.length; i++) {
            var r = findById(node.children[i], id);
            if (r) return r;
        }
        return null;
    }

    function findParent(node, id) {
        if (!node || !node.children || !Array.isArray(node.children)) return null;
        for (var i = 0; i < node.children.length; i++) {
            if (node.children[i].id === id) return node;
            var r = findParent(node.children[i], id);
            if (r) return r;
        }
        return null;
    }

    function findWrapper() {
        return container.querySelector('.tree-zoom-wrapper');
    }

    function ensureSvg(wrapper) {
        var svg = wrapper.querySelector('svg.tree-connectors');
        if (!svg) {
            svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'tree-connectors');
            svg.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;overflow:visible;z-index:5;';
            wrapper.insertBefore(svg, wrapper.firstChild);
        }
        var rect = wrapper.getBoundingClientRect();
        var actualWidth = rect.width / zoom;
        var actualHeight = rect.height / zoom;
        svg.setAttribute('viewBox', '0 0 ' + Math.max(1, actualWidth) + ' ' + Math.max(1, actualHeight));
        svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
        return svg;
    }

    function applyZoom(wrapper) {
        wrapper.style.transformOrigin = 'top left';
        wrapper.style.transform = 'scale(' + zoom + ')';

        var reset = document.getElementById('zoomReset');
        if (reset) reset.textContent = Math.round(zoom * 100) + '%';

        setTimeout(function() {
            var svg = wrapper.querySelector('svg.tree-connectors');
            if (svg) drawConnectors(svg, wrapper);
        }, 50);
    }

    function getCenter(el, wrapper) {
        var r = el.getBoundingClientRect();
        var wRect = wrapper.getBoundingClientRect();
        return {
            x: (r.left - wRect.left) / zoom + r.width / (2 * zoom),
            y: (r.top - wRect.top) / zoom + r.height / (2 * zoom)
        };
    }

    function drawConnectors(svg, wrapper) {
        while (svg.firstChild) svg.removeChild(svg.firstChild);

        var lis = wrapper.querySelectorAll('li');
        lis.forEach(function(li) {
            var parentDiv = li.querySelector(':scope > div.node');
            if (!parentDiv) return;
            var childLis = li.querySelectorAll(':scope > ul > li');
            childLis.forEach(function(childLi) {
                var childDiv = childLi.querySelector(':scope > div.node');
                if (!childDiv) return;
                var p = getCenter(parentDiv, wrapper);
                var c = getCenter(childDiv, wrapper);

                var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                var dx = Math.abs(c.x - p.x);
                var curvature = Math.min(200, dx / 2 + 30);
                var d = 'M ' + p.x + ' ' + p.y + ' C ' + p.x + ' ' + (p.y + curvature) + ' ' + c.x + ' ' + (c.y - curvature) + ' ' + c.x + ' ' + c.y;
                path.setAttribute('d', d);
                path.setAttribute('stroke', 'rgba(99, 102, 241, 0.6)');
                path.setAttribute('fill', 'none');
                path.setAttribute('stroke-width', '2.5');
                path.setAttribute('stroke-linecap', 'round');
                svg.appendChild(path);
            });
        });
    }

    function renderNode(node) {
        if (!node) {
            return document.createElement('li');
        }
        
        var li = document.createElement('li');
        var nodeDiv = document.createElement('div');
        nodeDiv.className = 'node' + (node.id === selectedNodeId ? ' selected' : '');

        var label = document.createElement('div');
        label.className = 'label';
        label.textContent = node.label || 'Unnamed';
        nodeDiv.appendChild(label);

        var actions = document.createElement('div');
        actions.className = 'actions';

        var btnAdd = document.createElement('button');
        btnAdd.textContent = '+ Child';
        btnAdd.onclick = function(e) { e.stopPropagation(); addChild(node); };

        var btnEdit = document.createElement('button');
        btnEdit.textContent = 'Edit';
        btnEdit.onclick = function(e) { e.stopPropagation(); editNode(node); };

        var btnDel = document.createElement('button');
        btnDel.textContent = 'Delete';
        btnDel.onclick = function(e) { e.stopPropagation(); deleteNode(node.id); };

        actions.appendChild(btnAdd);
        actions.appendChild(btnEdit);
        actions.appendChild(btnDel);
        nodeDiv.appendChild(actions);

        nodeDiv.onclick = function() {
            selectedNodeId = node.id;
            render();
        };

        li.appendChild(nodeDiv);

        if (node.children && Array.isArray(node.children) && node.children.length > 0) {
            var childUl = document.createElement('ul');
            for (var i = 0; i < node.children.length; i++) {
                if (node.children[i]) {
                    childUl.appendChild(renderNode(node.children[i]));
                }
            }
            li.appendChild(childUl);
        }
        return li;
    }

    function render() {
        container.innerHTML = '';
        container.style.position = 'relative';

        var wrapper = document.createElement('div');
        wrapper.className = 'tree-zoom-wrapper';
        wrapper.style.position = 'relative';
        wrapper.style.display = 'inline-block';

        var ul = document.createElement('ul');
        ul.className = 'tree-root';
        ul.appendChild(renderNode(tree));
        wrapper.appendChild(ul);
        container.appendChild(wrapper);

        applyZoom(wrapper);

        var svg = ensureSvg(wrapper);
        requestAnimationFrame(function() {
            drawConnectors(svg, wrapper);
            centerRootNode();
        });
    }

    function centerRootNode() {
        setTimeout(function() {
            var wrapper = findWrapper();
            if (!wrapper) return;

            var rootNode = wrapper.querySelector('.tree-root > li > .node');
            if (!rootNode) return;

            var containerRect = container.getBoundingClientRect();
            var wrapperRect = wrapper.getBoundingClientRect();
            var nodeRect = rootNode.getBoundingClientRect();

            var nodeX = (nodeRect.left - wrapperRect.left) / zoom;
            var nodeWidth = nodeRect.width / zoom;
            var nodeCenterX = nodeX + nodeWidth / 2;
            var viewportCenterX = containerRect.width / 2;
            var scrollX = (nodeCenterX * zoom) - viewportCenterX;

            container.scrollTo({
                left: Math.max(0, scrollX),
                top: 0,
                behavior: 'smooth'
            });
        }, 100);
    }

    function addChild(node) {
        openModalData(node, node.id);
    }

    function editNode(node) {
        openModalData(node, null);
    }

    function deleteNode(id) {
        if (id === tree.id) {
            if (!confirm('Delete the root? This will reset the entire tree.')) return;
            
            // TODO: Make AJAX call to delete from database
            // For now, just show message
            alert('Root node cannot be deleted from here. Please use the admin panel.');
            return;
        }
        
        if (!confirm('Are you sure you want to delete this node and all its children?')) return;
        
        var parent = findParent(tree, id);
        if (!parent) {
            alert('Parent not found');
            return;
        }
        
        // TODO: Make AJAX call to delete from database
        parent.children = parent.children.filter(function(c) { return c.id !== id; });
        selectedNodeId = parent.id;
        render();
    }

    function openModalData(node, previnode) {
        var form = document.getElementById('questionform');
        if (form) form.reset();

        var isAddingChild = (previnode !== null && previnode !== undefined);
        var titleText = document.getElementById('modalTitleText');

        if (!isAddingChild) {
            // Editing existing node
            if (titleText) titleText.textContent = 'Edit Chat Node';
            
            setValue('modalTitle', node.label || '');
            setValue('question_type', node.question_type || '');
            setValue('modalAnswer', node.answer || '');
            setValue('modalId', node.id || '');
            setValue('question', node.question || '');
            setValue('modalPrevId', node.previous_id || '');
            setValue('mainId', node.main_id || MAIN_ID || '');
            setValue('condition_answer', node.condition_answer || '');
            setValue('note_messege', node.note_messege || '');
        } else {
            // Adding child node
            if (titleText) titleText.textContent = 'Add Child Node';
            
            setValue('modalId', '');
            setValue('modalPrevId', previnode);
            setValue('mainId', node.main_id || MAIN_ID || '');
            setValue('condition_answer', '');
            setValue('note_messege', '');
        }

        document.getElementById('nodeModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Focus on first input
        setTimeout(function() {
            var questionInput = document.getElementById('question');
            if (questionInput) questionInput.focus();
        }, 100);
    }
    
    function setValue(id, value) {
        var el = document.getElementById(id);
        if (el) el.value = value;
    }

    // Make openModalData globally accessible
    window.openModalData = openModalData;

    // Initial render
    render();

    // Resize observer
    var resizeObserver = new ResizeObserver(function() {
        var wrapper = findWrapper();
        var svg = wrapper ? wrapper.querySelector('svg.tree-connectors') : null;
        if (svg && wrapper) drawConnectors(svg, wrapper);
    });
    resizeObserver.observe(container);

    container.addEventListener('scroll', function() {
        var wrapper = findWrapper();
        var svg = wrapper ? wrapper.querySelector('svg.tree-connectors') : null;
        if (svg && wrapper) drawConnectors(svg, wrapper);
    }, { passive: true });

    // ========== ZOOM FUNCTIONALITY ==========
    
    var zoomInBtn = document.getElementById('zoomIn');
    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            zoom = Math.min(2, zoom + 0.1);
            var w = findWrapper();
            if (w) applyZoom(w);
        });
    }

    var zoomOutBtn = document.getElementById('zoomOut');
    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            zoom = Math.max(0.1, zoom - 0.1);
            var w = findWrapper();
            if (w) applyZoom(w);
        });
    }

    var zoomResetBtn = document.getElementById('zoomReset');
    if (zoomResetBtn) {
        zoomResetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            zoom = 0.5;
            var w = findWrapper();
            if (w) applyZoom(w);
        });
    }

    // Ctrl + Mouse Wheel Zoom
    container.addEventListener('wheel', function(e) {
        if (e.ctrlKey) {
            e.preventDefault();
            var delta = e.deltaY > 0 ? -0.05 : 0.05;
            zoom = Math.max(0.1, Math.min(2, zoom + delta));
            var w = findWrapper();
            if (w) applyZoom(w);
        }
    }, { passive: false });

    // ========== DRAG TO SCROLL ==========
    var isDown = false;
    var startX, startY, scrollLeft, scrollTop;

    container.addEventListener('mousedown', function(e) {
        if (e.target.closest('.node') || e.target.closest('button')) return;
        isDown = true;
        container.style.cursor = 'grabbing';
        container.style.userSelect = 'none';
        startX = e.pageX - container.offsetLeft;
        startY = e.pageY - container.offsetTop;
        scrollLeft = container.scrollLeft;
        scrollTop = container.scrollTop;
    });

    container.addEventListener('mouseleave', function() {
        isDown = false;
        container.style.cursor = 'grab';
        container.style.userSelect = 'auto';
    });

    container.addEventListener('mouseup', function() {
        isDown = false;
        container.style.cursor = 'grab';
        container.style.userSelect = 'auto';
    });

    container.addEventListener('mousemove', function(e) {
        if (!isDown) return;
        e.preventDefault();
        var x = e.pageX - container.offsetLeft;
        var y = e.pageY - container.offsetTop;
        container.scrollLeft = scrollLeft - (x - startX) * 1.5;
        container.scrollTop = scrollTop - (y - startY) * 1.5;
    });

    container.addEventListener('mousemove', function(e) {
        if (!isDown && !e.target.closest('.node') && !e.target.closest('button')) {
            container.style.cursor = 'grab';
        } else if (!isDown) {
            container.style.cursor = 'default';
        }
    });

})();
</script>

<style>
/* Toast animations */
@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

.animate-slide-in {
    animation: slideIn 0.3s ease-out forwards;
}

.animate-slide-out {
    animation: slideOut 0.3s ease-out forwards;
}

.animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
@endsection