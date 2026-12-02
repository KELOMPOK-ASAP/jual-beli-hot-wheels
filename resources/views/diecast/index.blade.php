<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Hot Wheels - DnT STORE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d21f2b;
            --primary-hover: #a4161a;
            --primary-light: #fdf5f5;
            --primary-border: #f3d3d5;
            --dark: #14171c;
            --dark-card: #1e242d;
            --text-main: #14171c;
            --text-muted: #5b6472;
            --border: #e4e1db;
            --control-line: #7b7f87;
            --bg: #faf9f7;
            --card-bg: #ffffff;
            --success: #166534;
            --success-light: #f0fdf4;
            --warning: #b45309;
            --warning-light: #fffaeb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a[href],
        button,
        label,
        select {
            cursor: pointer;
        }

        input {
            cursor: text;
        }

        :focus-visible {
            outline: 2px solid var(--primary-hover);
            outline-offset: 2px;
            border-radius: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 0.9rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--dark);
        }

        .brand-logo {
            background: var(--primary);
            color: #ffffff;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .brand-text h1 {
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: var(--dark);
        }

        .brand-text span {
            color: var(--primary);
        }

        .brand-text small {
            display: block;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .nav-links {
            display: flex;
            gap: 0.35rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        /* Container */
        .container {
            max-width: 1240px;
            margin: 2rem auto;
            padding: 0 1.5rem;
            flex: 1;
            width: 100%;
        }

        /* Page Header */
        .header-section {
            margin-bottom: 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1.25rem;
        }

        .header-title h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 0.35rem;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .header-title p {
            color: var(--text-muted);
            font-size: 0.95rem;
            max-width: 70ch;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 1.1rem 1.25rem;
            border: 1px solid var(--border);
        }

        .stat-info p {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.35rem;
        }

        .stat-info h3 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
        }

        .stat-info small {
            display: block;
            margin-top: 0.35rem;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Visualization Box */
        .vis-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: 1.25rem;
            margin-bottom: 1.75rem;
        }

        .vis-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .vis-header h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .vis-toggle-btn {
            background: #ffffff;
            border: 1px solid var(--control-line);
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .vis-toggle-btn:hover {
            border-color: var(--text-muted);
            color: var(--dark);
        }

        .vis-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            transition: all 0.3s;
        }

        @media (max-width: 900px) {
            .vis-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        .vis-subtitle {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 0.85rem;
        }

        .cat-bar-item {
            margin-bottom: 0.9rem;
        }

        .cat-bar-labels {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }

        .cat-progress-bg {
            height: 8px;
            background: #f1ede6;
            border-radius: 4px;
            overflow: hidden;
            display: flex;
        }

        .cat-progress-fill {
            height: 100%;
            border-radius: 4px;
            width: 0;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .color-0, .color-1, .color-2, .color-3, .color-4 { background: var(--primary); }

        .scale-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .scale-pill-item {
            background: var(--bg);
            border: 1px solid var(--border);
            padding: 0.45rem 0.75rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex: 1;
            min-width: 110px;
        }

        .scale-pill-item span:first-child {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--dark);
        }

        .scale-pill-item span:last-child {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            background: #f1ede6;
            padding: 0.15rem 0.45rem;
            border-radius: 4px;
            white-space: nowrap;
        }

        /* Filter & Controls Toolbar */
        .toolbar {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .toolbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            min-width: 280px;
        }

        .search-wrapper input {
            width: 100%;
            min-height: 44px;
            padding: 0.65rem 1rem 0.65rem 2.6rem;
            border: 1px solid var(--control-line);
            border-radius: 8px;
            font-size: 0.925rem;
            background: var(--bg);
            color: var(--text-main);
        }

        .search-wrapper input:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(210, 31, 43, 0.1);
        }

        .search-wrapper svg {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: var(--text-muted);
        }

        .view-switchers {
            display: flex;
            align-items: center;
            background: #f1ede6;
            padding: 3px;
            border-radius: 8px;
            gap: 3px;
        }

        .view-btn {
            background: transparent;
            border: none;
            min-height: 38px;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .view-btn.active {
            background: #ffffff;
            color: var(--dark);
            border: 1px solid var(--control-line);
        }

        .toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .filter-select {
            min-height: 40px;
            padding: 0.5rem 0.9rem;
            border: 1px solid var(--control-line);
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-main);
            background: #ffffff;
        }

        .filter-select:focus {
            border-color: var(--primary);
        }

        .cat-pills-row {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
        }

        .cat-pills-row::-webkit-scrollbar {
            display: none;
        }

        .cat-pill {
            min-height: 38px;
            padding: 0.4rem 0.85rem;
            border-radius: 6px;
            border: 1px solid var(--control-line);
            background: #ffffff;
            color: var(--text-muted);
            font-size: 0.825rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .cat-pill:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .cat-pill.active {
            background: var(--dark);
            border-color: var(--dark);
            color: #ffffff;
        }

        .results-summary {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        /* CARD VIEW (GRID KARTU HOT WHEELS) */
        .diecast-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .diecast-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .diecast-card:hover {
            border-color: var(--text-muted);
            box-shadow: 0 8px 20px rgba(20, 23, 28, 0.06);
        }

        /* Hot Wheels Picture Showcase */
        .card-img-wrapper {
            position: relative;
            width: 100%;
            height: 200px;
            background: var(--dark);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-car-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .card-badge-scale {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            font-family: 'JetBrains Mono', monospace;
            background: rgba(20, 23, 28, 0.85);
            color: #ffffff;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
        }

        .card-badge-status {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            z-index: 2;
        }

        .card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .card-category {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.35rem;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.3;
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6rem;
        }

        /* Hot Wheels Price Tag */
        .card-price-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            background: var(--primary-light);
            padding: 0.45rem 0.7rem;
            border-radius: 6px;
            border: 1px solid var(--primary-border);
        }

        .card-price-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #7f1d1d;
        }

        .card-price-value {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--primary);
            font-family: 'JetBrains Mono', monospace;
        }

        .stock-progress-container {
            margin-top: auto;
            padding-top: 0.75rem;
            border-top: 1px solid var(--border);
        }

        .stock-progress-header {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .stock-bar-bg {
            height: 6px;
            background: #f1ede6;
            border-radius: 4px;
            overflow: hidden;
        }

        .stock-bar-fill {
            height: 100%;
            border-radius: 4px;
            width: 0;
        }

        .stock-bar-high { background: #16a34a; }
        .stock-bar-med { background: #f59e0b; }
        .stock-bar-low { background: #ef4444; }

        .card-footer {
            padding: 0.75rem 1rem;
            background: var(--bg);
            border-top: 1px solid var(--border);
            display: flex;
            gap: 0.5rem;
        }

        .btn-buy {
            flex: 1;
            background: var(--primary);
            border: none;
            color: #ffffff;
            padding: 0.55rem 0.9rem;
            min-height: 40px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .btn-buy:hover {
            background: var(--primary-hover);
        }

        /* TABLE VIEW */
        .table-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: var(--bg);
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: var(--bg);
        }

        .table-model-info {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .table-thumb-wrapper {
            width: 52px;
            height: 40px;
            border-radius: 6px;
            overflow: hidden;
            background: var(--dark);
            flex-shrink: 0;
            border: 1px solid var(--border);
        }

        .table-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .table-model-name {
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .badge-cat {
            background: var(--bg);
            color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .badge-ready { background: var(--success-light); color: var(--success); border-color: #bbf7d0; }
        .badge-warn { background: var(--warning-light); color: var(--warning); border-color: #fde68a; }
        .badge-out { background: var(--primary-light); color: var(--primary); border-color: var(--primary-border); }

        /* Empty State */
        .empty-state {
            padding: 3.5rem 2rem;
            text-align: center;
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-bottom: 2rem;
        }

        .empty-state h4 {
            font-size: 1.15rem;
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 0.95rem;
            max-width: 440px;
            margin: 0 auto 1.5rem;
        }

        .btn-reset-filter {
            background: var(--dark);
            color: #ffffff;
            border: none;
            min-height: 40px;
            padding: 0.55rem 1.25rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .btn-reset-filter:hover {
            background: var(--primary);
        }

        /* MODAL DETAIL & PEMBELIAN */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(20, 23, 28, 0.7);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .modal-overlay.open {
            display: flex;
            opacity: 1;
        }

        .modal-card {
            background: #ffffff;
            border-radius: 12px;
            max-width: 680px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 48px rgba(20, 23, 28, 0.18);
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            position: sticky;
            top: 0;
            background: #ffffff;
            z-index: 2;
        }

        .modal-header-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-header-info h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.25;
        }

        .modal-header-info p {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .modal-close-btn {
            background: var(--bg);
            border: 1px solid var(--control-line);
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-muted);
        }

        .modal-close-btn:hover {
            border-color: var(--text-muted);
            color: var(--dark);
        }

        .modal-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        /* Large Image Preview in Modal */
        .modal-image-container {
            width: 100%;
            height: 280px;
            background: var(--dark);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }

        .modal-image-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .modal-price-box {
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .modal-price-box span {
            font-size: 0.8rem;
            font-weight: 600;
            color: #7f1d1d;
        }

        .modal-price-box h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary);
            font-family: 'JetBrains Mono', monospace;
        }

        .modal-spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        @media (max-width: 540px) {
            .modal-spec-grid {
                grid-template-columns: 1fr;
            }
        }

        .spec-box {
            background: var(--bg);
            border: 1px solid var(--border);
            padding: 0.85rem 1rem;
            border-radius: 6px;
        }

        .spec-box span {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.2rem;
        }

        .spec-box strong {
            font-size: 0.95rem;
            color: var(--dark);
        }

        .guarantee-box {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.9rem 1rem;
            font-size: 0.85rem;
            color: var(--text-main);
            line-height: 1.55;
        }

        .guarantee-box strong {
            display: block;
            margin-bottom: 0.2rem;
            font-weight: 700;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            background: var(--bg);
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            position: sticky;
            bottom: 0;
            border-radius: 0 0 12px 12px;
        }

        .btn-wa-order {
            background: #0b7a3e;
            color: #ffffff;
            text-decoration: none;
            min-height: 40px;
            padding: 0.55rem 1.1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-wa-order:hover {
            background: #0a6734;
        }

        .btn-modal-close {
            background: #ffffff;
            color: var(--dark);
            border: 1px solid var(--control-line);
            min-height: 40px;
            padding: 0.55rem 1.1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .btn-modal-close:hover {
            border-color: var(--text-muted);
        }

        /* Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid var(--border);
            padding: 1.5rem 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: stretch;
                gap: 0.75rem;
                padding: 1rem;
                position: static;
            }
            .nav-links {
                gap: 0.35rem;
            }
            .nav-link,
            .btn-login-nav,
            .btn-logout,
            .btn-create-nav {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
            }
            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }
            .toolbar {
                padding: 1rem;
            }
            .toolbar-top {
                flex-direction: column;
                align-items: stretch;
            }
            .filter-select,
            .view-btn,
            .cat-pill,
            .vis-toggle-btn,
            .btn-buy,
            .btn-edit,
            .btn-delete,
            .btn-edit-sm,
            .btn-delete-sm {
                min-height: 44px;
            }
            .modal-close-btn {
                width: 44px;
                height: 44px;
            }
            .modal-footer {
                flex-direction: column;
                align-items: stretch;
            }
            .btn-wa-order,
            .btn-modal-close {
                justify-content: center;
                min-height: 44px;
            }
        }

        /* Action buttons for CRUD */
        .btn-create-nav {
            background: var(--primary);
            color: #ffffff !important;
            font-size: 0.85rem;
            font-weight: 700;
            padding: 0.45rem 0.9rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-create-nav:hover {
            background: var(--primary-hover);
        }

        .btn-primary-action {
            background: var(--primary);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 700;
            padding: 0.55rem 1.1rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-action:hover {
            background: var(--primary-hover);
            color: #ffffff;
        }

        .btn-secondary-action {
            background: #ffffff;
            border: 1px solid var(--control-line);
            color: var(--dark);
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.55rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .btn-secondary-action:hover {
            border-color: var(--text-muted);
            background: var(--bg);
        }

        /* Alert Notifications */
        .alert {
            padding: 0.9rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .alert-success {
            background: var(--success-light);
            border: 1px solid #bbf7d0;
            color: var(--success);
        }

        .alert-error {
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
            color: var(--primary-hover);
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: inherit;
            line-height: 1;
            padding: 0 0.25rem;
        }

        /* Card CRUD Action Buttons */
        .card-actions-wrapper {
            display: flex;
            gap: 0.4rem;
            align-items: center;
            width: 100%;
        }

        .btn-edit {
            background: var(--bg);
            border: 1px solid var(--control-line);
            color: var(--dark);
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s;
        }

        .btn-edit:hover {
            background: #e2e8f0;
            border-color: #94a3b8;
        }

        .btn-delete {
            background: var(--primary-light);
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-delete:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        .btn-edit-sm {
            padding: 0.35rem 0.6rem;
            border-radius: 6px;
            border: 1px solid var(--control-line);
            background: #ffffff;
            color: var(--dark);
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s;
        }

        .btn-edit-sm:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .btn-delete-sm {
            padding: 0.35rem 0.6rem;
            border-radius: 6px;
            border: 1px solid var(--primary);
            background: var(--primary-light);
            color: var(--primary);
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-delete-sm:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        .btn-login-nav {
            background: #ffffff;
            border: 1.5px solid var(--border);
            color: var(--dark);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 0.45rem 0.95rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s;
        }

        .btn-login-nav:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        .badge-role-admin {
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #b45309;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .badge-role-user {
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #0369a1;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .btn-logout {
            background: none;
            border: 1px solid #e2e8f0;
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.35rem 0.7rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: var(--primary);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <a href="{{ url('/') }}" class="brand" aria-label="DnT STORE, beranda">
            <div class="brand-logo" aria-hidden="true">DnT</div>
            <div class="brand-text">
                <h1>DnT <span>STORE</span></h1>
                <small>Jual beli Hot Wheels</small>
            </div>
        </a>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="nav-link">Beranda</a>
            <a href="{{ route('diecast.index') }}" class="nav-link active" aria-current="page">Katalog Hot Wheels</a>

            @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('kategori.index') }}" class="nav-link">Kategori</a>
                <a href="{{ route('diecast.create') }}" class="btn-create-nav">Tambah diecast</a>
            @endif

            @auth
                @if (auth()->user()->isAdmin())
                    <span class="badge-role-admin">Admin: {{ auth()->user()->name }}</span>
                @else
                    <span class="badge-role-user">{{ auth()->user()->name }}</span>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login-nav">Masuk</a>
            @endauth
        </nav>
    </header>

    <!-- Main Container -->
    <main class="container">
        
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                <span>{{ session('error') }}</span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-title">
                <h2>Katalog Hot Wheels</h2>
                <p>Koleksi Hot Wheels original: Mainline, JDM, Muscle Car, Car Culture, sampai Super Treasure Hunt. Stok dan harga mengikuti data toko.</p>
            </div>
            @if (auth()->check() && auth()->user()->isAdmin())
                <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
                    <a href="{{ route('kategori.index') }}" class="btn-secondary-action">Kelola kategori</a>
                    <a href="{{ route('diecast.create') }}" class="btn-primary-action">Tambah diecast</a>
                </div>
            @else
                <p style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">Mode pembeli</p>
            @endif
        </div>

        <!-- 4 Quick Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <p>Model Hot Wheels</p>
                    <h3>{{ $totalDiecast }}</h3>
                    <small>Model di katalog</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Stok Unit</p>
                    <h3>{{ $totalStok }}</h3>
                    <small>Unit siap kirim</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Seri / Kategori</p>
                    <h3>{{ $totalKategori }}</h3>
                    <small>Seri terdaftar</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Unit Terbooking</p>
                    <h3>{{ $totalDipinjam }}</h3>
                    <small>Dalam proses transaksi</small>
                </div>
            </div>
        </div>

        <!-- Visualisasi Seri & Kategori (Collection Insights) -->
        <div class="vis-card">
            <div class="vis-header">
                <h3>Sebaran stok per seri</h3>
                <button class="vis-toggle-btn" id="visToggleBtn" type="button" aria-expanded="true" aria-controls="visContent" onclick="toggleVisualization()">
                    <span id="visToggleText">Sembunyikan</span>
                    <span id="visToggleIcon" aria-hidden="true">▲</span>
                </button>
            </div>

            <div class="vis-content" id="visContent">
                <!-- Distribusi Seri -->
                <div>
                    <h4 class="vis-subtitle">Sebaran Stok per Seri Hot Wheels</h4>
                    @php
                        $colorClasses = ['color-0', 'color-1', 'color-2', 'color-3', 'color-4'];
                    @endphp
                    @foreach ($kategoriList as $index => $kat)
                        @php
                            $modelCount = $kat->diecasts_count;
                            $unitCount = $kat->diecasts->sum('stok');
                            $percent = $totalDiecast > 0 ? round(($modelCount / $totalDiecast) * 100) : 0;
                            $barClass = $colorClasses[$index % count($colorClasses)];
                        @endphp
                        <div class="cat-bar-item">
                            <div class="cat-bar-labels">
                                <span>{{ $kat->nama }} ({{ $modelCount }} Model, {{ $unitCount }} Unit)</span>
                                <span>{{ $percent }}%</span>
                            </div>
                            <div class="cat-progress-bg">
                                <div class="cat-progress-fill {{ $barClass }}" data-percent="{{ $percent }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Distribusi Skala & Status Siap Jual -->
                <div>
                    <h4 class="vis-subtitle">Varian Skala Miniatur</h4>
                    <div class="scale-pills">
                        @foreach ($skalaList as $skala)
                            @php
                                $skalaCount = $diecastList->where('skala', $skala)->count();
                            @endphp
                            <div class="scale-pill-item">
                                <span>{{ $skala }}</span>
                                <span>{{ $skalaCount }} Model</span>
                            </div>
                        @endforeach
                    </div>

                    <h4 class="vis-subtitle" style="margin-top: 1.5rem;">Kesiapan pengiriman</h4>
                    <div style="background: var(--bg); border: 1px solid var(--border); padding: 0.85rem 1rem; border-radius: 8px; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--success); font-weight: 700;">Stok banyak (lebih dari 3 unit)</span>
                            <strong>{{ $diecastList->where('stok', '>', 3)->count() }} model</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--warning); font-weight: 700;">Stok menipis (1-3 unit)</span>
                            <strong>{{ $diecastList->whereBetween('stok', [1, 3])->count() }} model</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--primary); font-weight: 700;">Habis (0 unit)</span>
                            <strong>{{ $diecastList->where('stok', 0)->count() }} model</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="toolbar">
            <div class="toolbar-top">
                <div class="search-wrapper">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari nama Hot Wheels, skala, atau seri mobil..." aria-label="Cari diecast" oninput="applyFilters()">
                </div>

                <!-- View Switchers (Grid Card vs Table) -->
                <div class="view-switchers">
                    <button class="view-btn active" id="btnViewCard" type="button" aria-pressed="true" onclick="switchView('card')">Grid</button>
                    <button class="view-btn" id="btnViewTable" type="button" aria-pressed="false" onclick="switchView('table')">Tabel</button>
                </div>
            </div>

            <!-- Filter Controls -->
            <div class="toolbar-filters">
                <!-- Dropdown Skala -->
                <select class="filter-select" id="skalaFilter" onchange="applyFilters()">
                    <option value="">Semua Skala</option>
                    @foreach ($skalaList as $skala)
                        <option value="{{ $skala }}">Skala {{ $skala }}</option>
                    @endforeach
                </select>

                <!-- Dropdown Status Ketersediaan -->
                <select class="filter-select" id="statusFilter" onchange="applyFilters()">
                    <option value="">Semua Status Stok</option>
                    <option value="available">Ready Stock (>3 unit)</option>
                    <option value="limited">Stok Menipis (1-3 unit)</option>
                    <option value="out">Habis / Sold Out</option>
                </select>

                <!-- Sorting Dropdown -->
                <select class="filter-select" id="sortFilter" onchange="applySorting()">
                    <option value="id-asc">Urutan Terbaru</option>
                    <option value="name-asc">Nama Hot Wheels (A - Z)</option>
                    <option value="name-desc">Nama Hot Wheels (Z - A)</option>
                    <option value="price-asc">Harga Termurah</option>
                    <option value="price-desc">Harga Tertinggi</option>
                    <option value="stock-desc">Stok Terbanyak</option>
                </select>

                <!-- Reset Filter Button -->
                <button type="button" class="filter-select" onclick="resetAllFilters()" style="color: var(--primary); font-weight: 700;">
                    Reset filter
                </button>
            </div>

            <!-- Category Pills Bar -->
            <div class="cat-pills-row">
                <button type="button" class="cat-pill active" onclick="selectCategoryPill('', this)">Semua seri ({{ $totalDiecast }})</button>
                @foreach ($kategoriList as $kat)
                    <button type="button" class="cat-pill" onclick="selectCategoryPill('{{ $kat->nama }}', this)">
                        {{ $kat->nama }} ({{ $kat->diecasts_count }})
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Results Counter -->
        <div class="results-summary">
            <span>Menampilkan <strong id="visibleCount">{{ $totalDiecast }}</strong> dari <strong>{{ $totalDiecast }}</strong> model Hot Wheels</span>
            <span id="activeFilterBadge" style="color: var(--primary); font-size: 0.8rem; display: none;">Filter aktif diterapkan</span>
        </div>

        <!-- 1. GRID KARTU (CARD VIEW DENGAN FOTO ASLI HOT WHEELS) -->
        <div class="diecast-grid" id="cardViewContainer">
            @foreach ($diecastList as $item)
                @php
                    $katNama = $item->kategori->nama ?? 'Umum';
                    $price = $diecastJsonData[$item->id]['price'] ?? 45000;
                    $imageUrl = $item->gambar_url;

                    // Stock status
                    $stockStatus = 'available';
                    $stockBarClass = 'stock-bar-high';
                    $stockWidth = min(100, ($item->stok / 8) * 100);
                    if ($item->stok <= 0) {
                        $stockStatus = 'out';
                        $stockBarClass = 'stock-bar-low';
                    } elseif ($item->stok <= 3) {
                        $stockStatus = 'limited';
                        $stockBarClass = 'stock-bar-med';
                    }
                @endphp
                <div class="diecast-card"
                     data-id="{{ $item->id }}"
                     data-name="{{ strtolower($item->nama_diecast) }}"
                     data-category="{{ strtolower($katNama) }}"
                     data-scale="{{ $item->skala }}"
                     data-stock="{{ $item->stok }}"
                     data-price="{{ $price }}"
                     data-status="{{ $stockStatus }}">
                    
                    <!-- Card Hot Wheels Photo Showcase -->
                    <div class="card-img-wrapper">
                        <img src="{{ $imageUrl }}" alt="{{ $item->nama_diecast }}" class="card-car-img" loading="lazy">
                        <span class="card-badge-scale">{{ $item->skala }}</span>
                        <div class="card-badge-status">
                            @if ($item->stok > 3)
                                <span class="badge badge-ready">Ready Stock</span>
                            @elseif ($item->stok > 0)
                                <span class="badge badge-warn">Sisa Sedikit</span>
                            @else
                                <span class="badge badge-out">Sold Out</span>
                            @endif
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="card-category">{{ $katNama }}</div>
                        <h3 class="card-title" title="{{ $item->nama_diecast }}">{{ $item->nama_diecast }}</h3>

                        <!-- Price Tag -->
                        <div class="card-price-row">
                            <span class="card-price-label">Harga Jual</span>
                            <span class="card-price-value">Rp {{ number_format($price, 0, ',', '.') }}</span>
                        </div>

                        <!-- Stock Progress Indicator -->
                        <div class="stock-progress-container">
                            <div class="stock-progress-header">
                                <span>Ketersediaan Unit:</span>
                                <strong>{{ $item->stok }} Unit Ready</strong>
                            </div>
                            <div class="stock-bar-bg">
                                <div class="stock-bar-fill {{ $stockBarClass }}" data-percent="{{ $stockWidth }}"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Action -->
                    <div class="card-footer">
                        @if (auth()->check() && auth()->user()->isAdmin())
                            <div class="card-actions-wrapper">
                                <button class="btn-buy" style="flex: 1;" type="button" data-id="{{ $item->id }}" onclick="openDetailFromBtn(this)">Detail</button>
                                <a href="{{ route('diecast.edit', $item) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('diecast.destroy', $item) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus diecast {{ addslashes($item->nama_diecast) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        @else
                            <button class="btn-buy" type="button" data-id="{{ $item->id }}" onclick="openDetailFromBtn(this)">Beli / Detail unit</button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- 2. TABEL RINCI (TABLE VIEW DENGAN THUMBNAIL FOTO) -->
        <div class="table-card" id="tableViewContainer" style="display: none;">
            <div class="table-responsive">
                <table id="diecastDataTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Model Hot Wheels</th>
                            <th>Seri / Kategori</th>
                            <th>Skala</th>
                            <th>Harga Jual</th>
                            <th>Stok Ready</th>
                            @if (auth()->check() && auth()->user()->isAdmin())
                                <th style="text-align: right; min-width: 140px;">Aksi Admin</th>
                            @else
                                <th style="text-align: right;">Beli</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($diecastList as $item)
                        @php
                            $katNama = $item->kategori->nama ?? 'Umum';
                            $price = $diecastJsonData[$item->id]['price'] ?? 45000;
                            $stockStatus = $item->stok > 3 ? 'available' : ($item->stok > 0 ? 'limited' : 'out');
                        @endphp
                        <tr class="table-row-item"
                            data-id="{{ $item->id }}"
                            data-name="{{ strtolower($item->nama_diecast) }}"
                            data-category="{{ strtolower($katNama) }}"
                            data-scale="{{ $item->skala }}"
                            data-stock="{{ $item->stok }}"
                            data-price="{{ $price }}"
                            data-status="{{ $stockStatus }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="table-model-info">
                                    <div class="table-thumb-wrapper">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_diecast }}" class="table-thumb-img" loading="lazy">
                                    </div>
                                    <span class="table-model-name">{{ $item->nama_diecast }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-cat">{{ $katNama }}</span>
                            </td>
                            <td>
                                <span style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: var(--dark);">
                                    {{ $item->skala }}
                                </span>
                            </td>
                            <td>
                                <strong style="color: var(--primary); font-family: 'JetBrains Mono', monospace;">
                                    Rp {{ number_format($price, 0, ',', '.') }}
                                </strong>
                            </td>
                            <td>
                                @if ($item->stok > 3)
                                    <span class="badge badge-ready">{{ $item->stok }} Unit</span>
                                @elseif ($item->stok > 0)
                                    <span class="badge badge-warn">{{ $item->stok }} Unit</span>
                                @else
                                    <span class="badge badge-out">Habis</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                @if (auth()->check() && auth()->user()->isAdmin())
                                    <div style="display: flex; gap: 0.35rem; justify-content: flex-end; align-items: center;">
                                        <button class="btn-buy" style="padding: 0.35rem 0.65rem; font-size: 0.78rem;" type="button" data-id="{{ $item->id }}" onclick="openDetailFromBtn(this)">Beli</button>
                                        <a href="{{ route('diecast.edit', $item) }}" class="btn-edit-sm">Edit</a>
                                        <form action="{{ route('diecast.destroy', $item) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus diecast {{ addslashes($item->nama_diecast) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-sm">Hapus</button>
                                        </form>
                                    </div>
                                @else
                                    <button class="btn-buy" style="padding: 0.4rem 0.85rem; font-size: 0.8rem;" type="button" data-id="{{ $item->id }}" onclick="openDetailFromBtn(this)">Beli</button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. EMPTY STATE JIKA PENCARIAN/FILTER KOSONG -->
        <div class="empty-state" id="emptyStateBox" style="display: none;">
            <h4>Hot Wheels tidak ditemukan</h4>
            <p>Tidak ada seri Hot Wheels yang cocok dengan kata kunci atau kriteria filter yang Anda pilih.</p>
            <button type="button" class="btn-reset-filter" onclick="resetAllFilters()">Reset semua filter</button>
        </div>

    </main>

    <!-- MODAL DETAIL & PEMBELIAN HOT WHEELS -->
    <div class="modal-overlay" id="detailModalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalDiecastName" onclick="handleBackdropClick(event)">
        <div class="modal-card">
            <div class="modal-header">
                <div class="modal-header-info">
                    <div>
                        <h3 id="modalDiecastName">Nama Hot Wheels</h3>
                        <p id="modalCategoryScale">Seri dan skala</p>
                    </div>
                </div>
                <button class="modal-close-btn" type="button" aria-label="Tutup detail" onclick="closeDetailModal()">&times;</button>
            </div>

            <div class="modal-body">
                <!-- Large Image Preview in Modal -->
                <div class="modal-image-container">
                    <img id="modalCarImage" src="" alt="Hot Wheels Preview" class="modal-image-preview">
                </div>

                <!-- Price Banner -->
                <div class="modal-price-box">
                    <div>
                        <span>Harga satuan</span>
                        <h2 id="modalPriceDisplay">Rp 0</h2>
                    </div>
                </div>

                <!-- Grid Spesifikasi Produk -->
                <div class="modal-spec-grid">
                    <div class="spec-box">
                        <span>Kode Katalog</span>
                        <strong id="modalSpecId">#HW-0</strong>
                    </div>
                    <div class="spec-box">
                        <span>Seri Hot Wheels</span>
                        <strong id="modalSpecCategory">-</strong>
                    </div>
                    <div class="spec-box">
                        <span>Skala Diecast</span>
                        <strong id="modalSpecScale" style="font-family: 'JetBrains Mono', monospace;">-</strong>
                    </div>
                    <div class="spec-box">
                        <span>Stok ready kirim</span>
                        <strong id="modalSpecStock">0 unit</strong>
                    </div>
                    <div class="spec-box">
                        <span>Packing pengiriman</span>
                        <strong>Dus tebal dan bubble wrap</strong>
                    </div>
                </div>

                <div class="guarantee-box">
                    <strong>Packing pengiriman</strong>
                    Setiap unit dikirim dengan dus tebal dan bubble wrap. Hubungi toko lewat WhatsApp untuk memastikan kondisi card dan blister sebelum membeli.
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn-modal-close" type="button" onclick="closeDetailModal()">Tutup</button>
                <a href="https://wa.me/6281234567890" id="modalWaBtn" target="_blank" rel="noopener" class="btn-wa-order">Beli via WhatsApp</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} DnT STORE. Jual beli Hot Wheels original.</p>
    </footer>

    <script type="application/json" id="diecastDataJson">{!! json_encode($diecastJsonData) !!}</script>

    <script>
        const diecastData = JSON.parse(document.getElementById("diecastDataJson").textContent || "{}");
        let selectedCategory = "";
        let lastFocusedElement = null;

        // Set Progress Bars on Page Load
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".cat-progress-fill, .stock-bar-fill").forEach(function(el) {
                const percent = el.getAttribute("data-percent");
                if (percent) {
                    el.style.width = percent + "%";
                }
            });
        });

        // Switch View
        function switchView(mode) {
            const cardView = document.getElementById("cardViewContainer");
            const tableView = document.getElementById("tableViewContainer");
            const btnCard = document.getElementById("btnViewCard");
            const btnTable = document.getElementById("btnViewTable");

            const isCard = mode === "card";
            cardView.style.display = isCard ? "grid" : "none";
            tableView.style.display = isCard ? "none" : "block";
            btnCard.classList.toggle("active", isCard);
            btnTable.classList.toggle("active", !isCard);
            btnCard.setAttribute("aria-pressed", String(isCard));
            btnTable.setAttribute("aria-pressed", String(!isCard));
        }

        // Toggle Visualization
        function toggleVisualization() {
            const content = document.getElementById("visContent");
            const toggleBtn = document.getElementById("visToggleBtn");
            const toggleText = document.getElementById("visToggleText");
            const toggleIcon = document.getElementById("visToggleIcon");
            const expanded = toggleBtn.getAttribute("aria-expanded") === "true";

            content.style.display = expanded ? "none" : "grid";
            toggleBtn.setAttribute("aria-expanded", String(!expanded));
            toggleText.innerText = expanded ? "Tampilkan" : "Sembunyikan";
            toggleIcon.innerText = expanded ? "▼" : "▲";
        }

        // Select Category Pill
        function selectCategoryPill(category, element) {
            selectedCategory = category.toLowerCase();

            document.querySelectorAll(".cat-pill").forEach(function(p) {
                p.classList.remove("active");
            });
            if (element) {
                element.classList.add("active");
            }

            applyFilters();
        }

        // Apply Filters
        function applyFilters() {
            const searchVal = document.getElementById("searchInput").value.toLowerCase().trim();
            const scaleVal = document.getElementById("skalaFilter").value.toLowerCase().trim();
            const statusVal = document.getElementById("statusFilter").value.toLowerCase().trim();

            const cards = document.querySelectorAll(".diecast-card");
            const tableRows = document.querySelectorAll(".table-row-item");

            let visibleCount = 0;

            cards.forEach(function(card) {
                const name = card.dataset.name;
                const cat = card.dataset.category;
                const scale = card.dataset.scale.toLowerCase();
                const status = card.dataset.status.toLowerCase();

                const matchesSearch = !searchVal || name.includes(searchVal) || cat.includes(searchVal) || scale.includes(searchVal);
                const matchesCategory = !selectedCategory || cat.includes(selectedCategory);
                const matchesScale = !scaleVal || scale === scaleVal;
                const matchesStatus = !statusVal || status === statusVal;

                if (matchesSearch && matchesCategory && matchesScale && matchesStatus) {
                    card.style.display = "";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            tableRows.forEach(function(row) {
                const name = row.dataset.name;
                const cat = row.dataset.category;
                const scale = row.dataset.scale.toLowerCase();
                const status = row.dataset.status.toLowerCase();

                const matchesSearch = !searchVal || name.includes(searchVal) || cat.includes(searchVal) || scale.includes(searchVal);
                const matchesCategory = !selectedCategory || cat.includes(selectedCategory);
                const matchesScale = !scaleVal || scale === scaleVal;
                const matchesStatus = !statusVal || status === statusVal;

                if (matchesSearch && matchesCategory && matchesScale && matchesStatus) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });

            document.getElementById("visibleCount").innerText = visibleCount;

            const emptyState = document.getElementById("emptyStateBox");
            if (visibleCount === 0) {
                emptyState.style.display = "block";
            } else {
                emptyState.style.display = "none";
            }

            const isFiltered = searchVal || selectedCategory || scaleVal || statusVal;
            document.getElementById("activeFilterBadge").style.display = isFiltered ? "inline" : "none";
        }

        // Apply Sorting
        function applySorting() {
            const sortType = document.getElementById("sortFilter").value;
            const gridContainer = document.getElementById("cardViewContainer");
            const tableBody = document.querySelector("#diecastDataTable tbody");

            const cardElements = Array.from(gridContainer.children);
            const rowElements = Array.from(tableBody.children);

            const sortComparator = function(a, b) {
                const nameA = a.dataset.name;
                const nameB = b.dataset.name;
                const stockA = parseInt(a.dataset.stock, 10);
                const stockB = parseInt(b.dataset.stock, 10);
                const priceA = parseInt(a.dataset.price, 10);
                const priceB = parseInt(b.dataset.price, 10);
                const idA = parseInt(a.dataset.id, 10);
                const idB = parseInt(b.dataset.id, 10);

                if (sortType === "name-asc") return nameA.localeCompare(nameB);
                if (sortType === "name-desc") return nameB.localeCompare(nameA);
                if (sortType === "price-asc") return priceA - priceB;
                if (sortType === "price-desc") return priceB - priceA;
                if (sortType === "stock-desc") return stockB - stockA;
                return idA - idB;
            };

            cardElements.sort(sortComparator);
            rowElements.sort(sortComparator);

            cardElements.forEach(function(card) {
                gridContainer.appendChild(card);
            });
            rowElements.forEach(function(row) {
                tableBody.appendChild(row);
            });
        }

        // Reset Filters
        function resetAllFilters() {
            document.getElementById("searchInput").value = "";
            document.getElementById("skalaFilter").value = "";
            document.getElementById("statusFilter").value = "";
            document.getElementById("sortFilter").value = "id-asc";
            selectedCategory = "";

            document.querySelectorAll(".cat-pill").forEach(function(p, idx) {
                if (idx === 0) p.classList.add("active");
                else p.classList.remove("active");
            });

            applySorting();
            applyFilters();
        }

        // Trigger Detail from button click
        function openDetailFromBtn(btn) {
            const id = btn.getAttribute("data-id");
            if (id) {
                openDetailModal(id);
            }
        }

        // Open Modal
        function openDetailModal(id) {
            const item = diecastData[id];
            if (!item) return;

            document.getElementById("modalDiecastName").innerText = item.name;
            document.getElementById("modalCategoryScale").innerText = "Seri " + item.category + " • Skala " + item.scale;
            document.getElementById("modalPriceDisplay").innerText = item.priceFormatted;
            document.getElementById("modalSpecId").innerText = "#HW-" + String(item.id).padStart(3, "0");
            document.getElementById("modalSpecCategory").innerText = item.category;
            document.getElementById("modalSpecScale").innerText = item.scale;
            document.getElementById("modalSpecStock").innerText = item.stock + " Unit Ready";

            // Set Photo in Modal
            const modalImg = document.getElementById("modalCarImage");
            if (modalImg) {
                modalImg.src = item.image;
                modalImg.alt = item.name;
            }

            // WhatsApp link with prefilled message
            const message = encodeURIComponent(
                "Halo DnT STORE, saya tertarik membeli Hot Wheels:\n\n" +
                item.name + "\nSeri: " + item.category + "\nSkala: " + item.scale +
                "\nHarga: " + item.priceFormatted + "\n\nApakah unit ini masih ready?"
            );
            document.getElementById("modalWaBtn").href = "https://wa.me/6281234567890?text=" + message;

            const overlay = document.getElementById("detailModalOverlay");
            lastFocusedElement = document.activeElement;
            overlay.classList.add("open");
            document.body.style.overflow = "hidden";
            overlay.querySelector(".modal-close-btn").focus();
        }

        // Close Modal
        function closeDetailModal() {
            const overlay = document.getElementById("detailModalOverlay");
            if (!overlay.classList.contains("open")) return;
            overlay.classList.remove("open");
            document.body.style.overflow = "auto";
            if (lastFocusedElement) {
                lastFocusedElement.focus();
            }
        }

        function handleBackdropClick(event) {
            if (event.target.id === "detailModalOverlay") {
                closeDetailModal();
            }
        }

        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                closeDetailModal();
            }
        });
    </script>
</body>
</html>
