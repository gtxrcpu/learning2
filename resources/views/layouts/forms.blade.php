<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nexed Academy - Editor Soal')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        :root {
            --color-primary: #2563eb;
            --color-primary-600: #1d4ed8;
            --color-accent: #f59e0b;
            --color-success: #16a34a;
            --color-danger: #dc2626;
            --color-bg: #f8fafc;
            --color-surface: #ffffff;
            --color-text: #0f172a;
            --color-muted: #64748b;
            --color-border: #e2e8f0;
            --shadow-sm: 0 4px 12px rgba(15, 23, 42, 0.08);
            --shadow-md: 0 10px 30px rgba(15, 23, 42, 0.12);
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
        }

        body {
            background-color: var(--color-bg);
            margin: 0;
            padding: 0;
            color: var(--color-text);
        }

        /* Sleek Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.02);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.25);
        }

        /* Header */
        .top-header {
            background: var(--color-surface);
            padding: 12px 24px;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-title h5 {
            margin: 0;
            font-weight: 600;
            color: var(--color-text);
        }

        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-preview {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            padding: 8px 20px;
            border-radius: 8px;
            color: var(--color-text);
            font-weight: 500;
        }

        .btn-publish {
            background: var(--color-primary);
            border: none;
            padding: 8px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
        }

        /* Main Layout */
        .main-layout {
            display: flex;
            max-width: 1400px;
            margin: 24px auto;
            gap: 24px;
            padding: 0 24px;
        }

        /* Sidebar Layout - Independent Scrolling */
        .questions-sidebar {
            width: 320px;
            background: var(--color-surface);
            border-radius: var(--radius-md);
            padding: 16px;
            position: sticky;
            top: 80px;
            border: 1px solid var(--color-border);
            /* Flex layout to contain the scrollable list */
            display: flex;
            flex-direction: column;
            gap: 12px;
            height: calc(100vh - 110px);
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--color-border);
        }

        .sidebar-header h6 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: var(--color-muted);
            letter-spacing: 0.5px;
        }

        /* Virtual Scrolling / Container Strategy for Questions List */
        .questions-list {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            margin: 0 -8px;
            /* Offset padding for scrollbar */
            padding: 0 8px;
            scrollbar-width: thin;
        }

        .question-item {
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 6px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            background: #fff;
        }

        .question-item:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            transform: translateY(-1px);
        }

        .question-item.active {
            background: #eff6ff;
            border-color: var(--color-primary);
        }

        .question-number {
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--color-text);
        }

        .question-type {
            font-size: 12px;
            color: var(--color-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Main Content */
        .content-area {
            flex: 1;
        }

        .question-card {
            background: var(--color-surface);
            border-radius: var(--radius-md);
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
        }

        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .question-title-input {
            border: none;
            border-bottom: 1px solid var(--color-border);
            padding: 8px 0;
            font-size: 16px;
            width: 100%;
            outline: none;
        }

        .question-title-input:focus {
            border-bottom-color: var(--color-primary);
        }

        /* Answers Area Grid Styling */
        .answers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .option-item {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--color-border);
            transition: all 0.2s;
            background: var(--color-surface);
            min-width: 0;
            overflow: visible;
        }

        .option-item:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .drag-handle {
            cursor: move;
            color: var(--color-muted);
            padding-top: 2px;
        }

        .option-input {
            flex: 1;
            min-width: 0;
            border: none;
            border-bottom: 1px solid var(--color-border);
            padding: 8px 4px;
            outline: none;
            resize: none;
            overflow-y: auto;
            min-height: 40px;
            max-height: 300px;
            line-height: 1.6;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .option-input::-webkit-scrollbar {
            width: 6px;
        }

        .option-input::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .option-input:focus {
            border-bottom-color: var(--color-primary);
        }

        .delete-option {
            color: #5f6368;
            cursor: pointer;
        }

        .delete-option:hover {
            color: #d32f2f;
        }

        .add-option-btn {
            border: none;
            background: none;
            color: #5f6368;
            padding: 8px 0;
            font-size: 14px;
            cursor: pointer;
        }

        .question-settings {
            display: flex;
            gap: 24px;
            padding-top: 16px;
            border-top: 1px solid #dadce0;
            margin-top: 16px;
        }

        .setting-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .setting-label {
            font-size: 12px;
            color: var(--color-muted);
        }

        .setting-input {
            padding: 4px 8px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            font-size: 14px;
        }

        /* Sidebar Footer (Sticky Bottom inside Sidebar) */
        .sidebar-footer {
            flex-shrink: 0;
            padding-top: 12px;
            border-top: 1px solid var(--color-border);
        }

        /* Alert Messages */
        .alert {
            border-radius: var(--radius-md);
            border: none;
        }

        .form-check-input:checked {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(37, 99, 235, 0.4);
            outline-offset: 2px;
        }

        @media (max-width: 1024px) {
            .main-layout {
                flex-direction: column;
            }

            .questions-sidebar {
                width: 100%;
                position: static;
            }
        }

        @media (max-width: 768px) {
            .main-layout {
                padding: 0 16px;
            }

            .top-header {
                padding: 10px 16px;
            }
        }

        @media (max-width: 480px) {
            .top-header {
                flex-direction: column;
                gap: 12px;
                padding: 16px;
            }

            .header-title {
                width: 100%;
                justify-content: space-between;
            }

            .header-actions {
                width: 100%;
                justify-content: space-between;
            }

            .btn-preview,
            .btn-publish {
                flex: 1;
                display: flex;
                justify-content: center;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Header -->
    <div class="top-header">
        <div class="header-title">
            @if(View::hasSection('back_url'))
                <a href="@yield('back_url')" class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-left"></i>
                </a>
            @else
                <button class="btn btn-sm btn-light" onclick="history.back()">
                    <i class="fas fa-arrow-left"></i>
                </button>
            @endif
            <h5>@yield('header_title', 'UI Design Fundamentals & Best Practice')</h5>
        </div>
        <div class="header-actions">
            <span class="text-muted small">Edited Just now</span>
            <button class="btn-preview" type="button" onclick="openPreview()">
                <i class="fas fa-eye me-2"></i>Preview
            </button>
            <button class="btn-publish" type="button" onclick="submitForm()">
                <i class="fas fa-upload me-2"></i>Publish
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-layout">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    @stack('scripts')
</body>

</html>