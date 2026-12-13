<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>清理助手 - 系统垃圾清理</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        /* ========== 全局重置与基础样式 ========== */
        body {
            background: #f0f2f5;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .pear-container {
            padding: 20px;
            margin: 0 auto;
        }

        /* ========== 主视觉扫描区 ========== */
        .cleaner-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 40px 50px;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .cleaner-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .cleaner-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: 10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }
        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
        }
        .hero-left {
            display: flex;
            align-items: center;
            gap: 30px;
        }
        .shield-icon {
            width: 120px;
            height: 120px;
            position: relative;
            flex-shrink: 0;
        }
        .shield-icon svg {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 8px 24px rgba(0,0,0,0.2));
        }
        .shield-icon.scanning::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            animation: shield-pulse 1.5s ease-out infinite;
        }
        .shield-icon.scanning::after {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: -20px;
            bottom: -20px;
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 50%;
            animation: shield-pulse 1.5s ease-out infinite 0.5s;
        }
        @keyframes shield-pulse {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.2); opacity: 0; }
        }
        .hero-status {
            color: #fff;
        }
        .hero-status h2 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .hero-status h2 .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 12px #4ade80;
            animation: status-blink 2s ease-in-out infinite;
        }
        .hero-status h2 .status-dot.warning {
            background: #fbbf24;
            box-shadow: 0 0 12px #fbbf24;
        }
        .hero-status h2 .status-dot.danger {
            background: #f87171;
            box-shadow: 0 0 12px #f87171;
        }
        @keyframes status-blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }
        .hero-status p {
            font-size: 14px;
            opacity: 0.85;
            margin: 0 0 4px 0;
            line-height: 1.6;
        }
        .hero-status .last-scan {
            font-size: 12px;
            opacity: 0.7;
            margin-top: 10px;
        }
        .hero-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }
        .scan-btn-main {
            background: #fff;
            color: #667eea;
            border: none;
            padding: 16px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: transform .3s ease, box-shadow .3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .scan-btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
        .scan-btn-main:active {
            transform: translateY(0);
        }
        .scan-btn-main:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        .scan-btn-main .fa-spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .quick-actions {
            display: flex;
            gap: 10px;
        }
        .quick-action-btn {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 8px 18px;
            font-size: 13px;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color .2s ease;
        }
        .quick-action-btn:hover {
            background: rgba(255,255,255,0.25);
        }

        /* 扫描进度条 */
        .scan-progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255,255,255,0.1);
            overflow: hidden;
        }
        .scan-progress-bar .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4ade80, #22d3ee);
            width: 0%;
            transition: width 0.3s ease;
            position: relative;
        }
        .scan-progress-bar .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 30px;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
            animation: progress-shine 1.5s ease-in-out infinite;
        }
        @keyframes progress-shine {
            0% { transform: translateX(-30px); }
            100% { transform: translateX(30px); }
        }

        /* ========== 统计卡片区 ========== */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: transform .3s ease, box-shadow .3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        .stat-card.apps::before { background: linear-gradient(180deg, #667eea, #764ba2); }
        .stat-card.items::before { background: linear-gradient(180deg, #f59e0b, #ef4444); }
        .stat-card.exists::before { background: linear-gradient(180deg, #10b981, #059669); }
        .stat-card.size::before { background: linear-gradient(180deg, #3b82f6, #1d4ed8); }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 12px;
        }
        .stat-card.apps .stat-icon { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5; }
        .stat-card.items .stat-icon { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .stat-card.exists .stat-icon { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669; }
        .stat-card.size .stat-icon { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb; }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.2;
            margin-bottom: 4px;
        }
        .stat-card .stat-label {
            font-size: 13px;
            color: #6b7280;
        }
        .stat-card .stat-trend {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 10px;
        }
        .stat-card .stat-trend.up {
            background: #fef2f2;
            color: #dc2626;
        }
        .stat-card .stat-trend.down {
            background: #f0fdf4;
            color: #16a34a;
        }

        /* ========== 结果区 - 应用卡片 ========== */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-title .icon {
            width: 6px;
            height: 20px;
            background: linear-gradient(180deg, #667eea, #764ba2);
            border-radius: 3px;
        }
        .section-actions {
            display: flex;
            gap: 8px;
        }
        .filter-tab {
            padding: 6px 16px;
            font-size: 13px;
            border-radius: 16px;
            cursor: pointer;
            color: #6b7280;
            transition: color .2s ease, background-color .2s ease, border-color .2s ease;
            border: 1px solid transparent;
        }
        .filter-tab:hover {
            color: #374151;
            background: #f3f4f6;
        }
        .filter-tab.active {
            color: #4f46e5;
            background: #eef2ff;
            border-color: #c7d2fe;
        }
        .clean-selected-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 6px;
            border: none;
            background: #dc2626;
            color: #fff;
            cursor: pointer;
            transition: background-color .2s ease, transform .1s ease;
        }
        .clean-selected-btn:hover {
            background: #b91c1c;
        }
        .clean-selected-btn:active {
            transform: scale(0.97);
        }

        /* 清理项勾选框 */
        .clean-item-check {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            cursor: pointer;
        }
        .clean-item-check.disabled {
            cursor: not-allowed;
            opacity: 0.4;
        }
        .clean-item-check input[type="checkbox"] {
            width: 15px;
            height: 15px;
            cursor: inherit;
            accent-color: #4f46e5;
        }

        /* 应用卡片父级勾选框 */
        .clean-parent-check {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 44px;
            flex-shrink: 0;
            cursor: pointer;
        }
        .clean-parent-check input[type="checkbox"] {
            width: 15px;
            height: 15px;
            cursor: pointer;
            accent-color: #4f46e5;
        }

        /* ===== 清理流程：扫描进度 / 二次确认 / 批量清理进度 ===== */
        @keyframes qc-spin { to { transform: rotate(360deg); } }

        .qc-stage, .qc-confirm, .qc-run {
            position: fixed;
            inset: 0;
            z-index: 19910000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(15, 23, 42, .45);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .2s ease, visibility .2s;
        }
        .qc-confirm { z-index: 19920000; background: rgba(15, 23, 42, .5); }
        .qc-stage.is-open, .qc-confirm.is-open, .qc-run.is-open { opacity: 1; visibility: visible; }

        /* 扫描进度卡 */
        .qc-stage__card {
            width: 100%;
            max-width: 380px;
            padding: 26px 24px 22px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 30px 70px -30px rgba(15, 23, 42, .55);
            text-align: center;
            transform: translateY(10px) scale(.98);
            transition: transform .26s cubic-bezier(.22, .61, .36, 1);
        }
        .qc-stage.is-open .qc-stage__card { transform: none; }
        .qc-stage__ico {
            position: relative;
            width: 52px;
            height: 52px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            color: #4f46e5;
            font-size: 21px;
        }
        .qc-stage__ico::after {
            content: "";
            position: absolute;
            inset: -5px;
            border-radius: 50%;
            border: 1.5px solid rgba(79, 70, 229, .16);
            border-top-color: #4f46e5;
            animation: qc-spin 1s linear infinite;
        }
        .qc-stage.is-done .qc-stage__ico { background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #059669; }
        .qc-stage.is-fail .qc-stage__ico { background: linear-gradient(135deg, #fef2f2, #fee2e2); color: #dc2626; }
        .qc-stage.is-done .qc-stage__ico::after,
        .qc-stage.is-fail .qc-stage__ico::after { display: none; }
        .qc-stage__title { font-size: 15px; font-weight: 600; color: #111827; letter-spacing: -.01em; }
        .qc-stage__sub { margin-top: 5px; min-height: 18px; font-size: 12px; line-height: 1.6; color: #6b7280; }
        .qc-stage__bar { height: 6px; margin-top: 16px; border-radius: 99px; background: #eef2f7; overflow: hidden; }
        .qc-stage__bar i {
            display: block;
            height: 100%;
            width: 0;
            border-radius: 99px;
            background: linear-gradient(90deg, #818cf8, #4f46e5);
        }
        .qc-stage__pct { margin-top: 7px; font-size: 11px; color: #9ca3af; font-variant-numeric: tabular-nums; }

        /* 二次确认弹窗 */
        .qc-confirm__card {
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 40px 90px -40px rgba(15, 23, 42, .6);
            transform: translateY(12px) scale(.98);
            transition: transform .26s cubic-bezier(.22, .61, .36, 1);
        }
        .qc-confirm.is-open .qc-confirm__card { transform: none; }
        .qc-confirm__head { display: flex; align-items: center; gap: 12px; padding: 20px 22px 16px; }
        .qc-confirm__ico {
            width: 40px;
            height: 40px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-size: 17px;
            box-shadow: 0 10px 20px -12px rgba(102, 126, 234, .95);
        }
        .qc-confirm__title b { display: block; font-size: 16px; font-weight: 600; color: #111827; letter-spacing: -.01em; }
        .qc-confirm__title span { display: block; margin-top: 2px; font-size: 11.5px; color: #6b7280; }
        .qc-confirm__stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            margin: 0 22px;
            padding: 12px 0;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .qc-confirm__stats div { position: relative; min-width: 0; padding: 0 12px; }
        .qc-confirm__stats div:first-child { padding-left: 0; }
        .qc-confirm__stats div + div { border-left: 1px solid #f1f5f9; }
        .qc-confirm__stats span { display: block; font-size: 10.5px; color: #9ca3af; }
        .qc-confirm__stats b {
            display: block;
            margin-top: 3px;
            font-size: 15px;
            font-weight: 600;
            color: #111827;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .qc-confirm__stats b.is-accent { color: #4f46e5; }
        .qc-confirm__list { list-style: none; margin: 14px 22px 0; padding: 0; display: grid; gap: 8px; }
        .qc-confirm__list li { display: flex; align-items: flex-start; gap: 8px; font-size: 12.5px; line-height: 1.6; color: #4b5563; }
        .qc-confirm__list li b { color: #1f2937; font-weight: 600; }
        .qc-confirm__list i {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 8px;
        }
        .qc-confirm__list li.is-yes i { background: #ecfdf5; color: #059669; }
        .qc-confirm__list li.is-no i { background: #f3f4f6; color: #9ca3af; }
        .qc-confirm__note {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 14px 22px 0;
            padding: 10px 12px;
            border-radius: 10px;
            background: #fffbeb;
            color: #b45309;
            font-size: 11.5px;
            line-height: 1.6;
        }
        .qc-confirm__note i { margin-top: 2px; }
        .qc-confirm__foot { display: flex; gap: 10px; padding: 18px 22px 20px; }
        .qc-confirm__foot button {
            flex: 1 1 0;
            height: 40px;
            border: 0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color .16s, filter .16s, box-shadow .16s;
        }
        .qc-btn-cancel { background: #f3f4f6; color: #4b5563; }
        .qc-btn-cancel:hover { background: #e9ecf1; }
        .qc-btn-ok {
            flex: 1.4 1 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            box-shadow: 0 12px 22px -14px rgba(102, 126, 234, 1);
        }
        .qc-btn-ok:hover { filter: brightness(1.05); }
        .qc-btn-ok.is-danger {
            background: linear-gradient(135deg, #f97316, #ef4444);
            box-shadow: 0 12px 22px -14px rgba(239, 68, 68, .95);
        }
        .qc-btn-ok:disabled { opacity: .72; cursor: default; }

        /* 批量清理进度卡 */
        .qc-run__card {
            width: 100%;
            max-width: 620px;
            max-height: calc(100vh - 64px);
            display: flex;
            flex-direction: column;
            padding: 20px 22px 18px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 40px 90px -40px rgba(15, 23, 42, .6);
            transform: translateY(12px) scale(.98);
            transition: transform .26s cubic-bezier(.22, .61, .36, 1);
        }
        .qc-run.is-open .qc-run__card { transform: none; }
        .qc-run__head { display: flex; align-items: center; gap: 12px; }
        .qc-run__ico {
            position: relative;
            width: 40px;
            height: 40px;
            flex: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            color: #4f46e5;
            font-size: 17px;
        }
        .qc-run__ico::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 1.5px solid rgba(79, 70, 229, .16);
            border-top-color: #4f46e5;
            animation: qc-spin 1s linear infinite;
        }
        .qc-run.is-done .qc-run__ico { background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #059669; }
        .qc-run.is-done .qc-run__ico::after { display: none; }
        .qc-run__title { flex: 1; min-width: 0; }
        .qc-run__title b { display: block; font-size: 15px; font-weight: 600; color: #111827; letter-spacing: -.01em; }
        .qc-run__title span { display: block; margin-top: 2px; font-size: 11px; color: #9ca3af; }
        .qc-run__pct {
            flex: none;
            font-size: 19px;
            font-weight: 600;
            color: #4f46e5;
            font-variant-numeric: tabular-nums;
            letter-spacing: -.02em;
        }
        .qc-run__stats {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            margin-top: 16px;
            padding: 11px 0;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .qc-run__stats div { position: relative; min-width: 0; padding: 0 14px; }
        .qc-run__stats div:first-child { padding-left: 0; }
        .qc-run__stats div + div { border-left: 1px solid #f1f5f9; }
        .qc-run__stats span { display: block; font-size: 10px; color: #9ca3af; }
        .qc-run__stats b {
            display: block;
            margin-top: 3px;
            font-size: 13px;
            font-weight: 600;
            color: #111827;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .qc-run__bar { height: 6px; margin-top: 14px; border-radius: 99px; background: #eef2f7; overflow: hidden; }
        .qc-run__bar i {
            display: block;
            height: 100%;
            width: 0;
            border-radius: 99px;
            background: linear-gradient(90deg, #818cf8, #4f46e5);
        }
        .qc-run__log {
            margin-top: 12px;
            padding: 9px 11px;
            flex: 1;
            min-height: 120px;
            max-height: 236px;
            overflow-y: auto;
            border: 1px solid #eef1f5;
            border-radius: 10px;
            background: #fbfcfe;
            font-family: Consolas, Monaco, monospace;
            font-size: 11.5px;
            line-height: 1.75;
        }
        .qc-run__log:empty { display: none; }
        .qc-log-line { display: flex; align-items: flex-start; gap: 6px; }
        .qc-log-line i { width: 13px; margin-top: 3px; flex-shrink: 0; font-size: 11px; }
        .qc-log-line .qc-log-text { color: #4b5563; word-break: break-all; }
        .qc-log-line i.fa-check-circle { color: #16a34a; }
        .qc-log-line i.fa-times-circle { color: #dc2626; }
        .qc-log-line i.fa-exclamation-triangle { color: #d97706; }
        .qc-log-line i.fa-search, .qc-log-line i.fa-folder-open-o { color: #6366f1; }
        .qc-log-line i.fa-trash-o { color: #ef4444; }
        .qc-log-line i.fa-circle-o { color: #cbd5e1; }
        .qc-run__foot { display: flex; justify-content: flex-end; margin-top: 14px; }
        .qc-run__foot .qc-btn-cancel { padding: 0 18px; height: 36px; }

        /* 应用卡片列表 */
        .apps-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .app-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            overflow: hidden;
            transition: box-shadow .3s ease;
        }
        .app-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .app-card-header {
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: background 0.2s ease;
            border-bottom: 1px solid transparent;
        }
        .app-card-header:hover {
            background: #fafafa;
        }
        .app-card.open .app-card-header {
            border-bottom-color: #f3f4f6;
        }
        .app-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        /* 图标容器不加底色：图片图标直接透出原图，字体图标用中性灰保证白底可见 */
        .app-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            overflow: hidden;
        }
        .app-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        /* SVG/PNG 图标多为透明背景，底色改用白色以保证图标清晰 */
        .app-icon img.light-bg {
            background: #fff;
        }
        .app-meta h3 {
            font-size: 15px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 4px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .app-meta .app-id {
            font-size: 12px;
            color: #9ca3af;
            font-family: Consolas, Monaco, monospace;
        }
        .app-badges {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .risk-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 10px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 10px;
        }
        .risk-badge.high {
            background: #fef2f2;
            color: #dc2626;
        }
        .risk-badge.medium {
            background: #fffbeb;
            color: #d97706;
        }
        .risk-badge.low {
            background: #f0fdf4;
            color: #16a34a;
        }
        .risk-badge.info {
            background: #eff6ff;
            color: #2563eb;
        }
        .risk-badge.protected {
            background: #faf5ff;
            color: #9333ea;
        }

        .app-summary {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .app-summary-item {
            text-align: right;
        }
        .app-summary-item .num {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
        }
        .app-summary-item .label {
            font-size: 11px;
            color: #9ca3af;
        }
        /* 可清理占用：体积文案较长，字号与颜色单独弱化，避免撑乱头部 */
        .app-summary-item.size .num {
            font-size: 15px;
            color: #2563eb;
            white-space: nowrap;
        }
        .app-summary-item.size .num.empty {
            color: #c7cbd1;
            font-weight: 500;
        }
        .app-expand-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #f3f4f6;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color .3s ease, color .3s ease, transform .3s ease;
            margin-left: 10px;
        }
        .app-card.open .app-expand-icon {
            transform: rotate(180deg);
            background: #eef2ff;
            color: #4f46e5;
        }

        .app-card-body {
            display: none;
            padding: 0 24px 20px;
        }
        .app-card.open .app-card-body {
            display: block;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 清理项条目 */
        .clean-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: #f9fafb;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px solid #f3f4f6;
            transition: background-color .2s ease, border-color .2s ease;
            flex-wrap: wrap;
            gap: 12px;
        }
        .clean-item:hover {
            background: #f3f4f6;
            border-color: #e5e7eb;
        }
        .clean-item-info {
            flex: 1;
            min-width: 280px;
        }
        .clean-item-title {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .clean-item-path {
            font-size: 12px;
            color: #6b7280;
            font-family: Consolas, Monaco, monospace;
            word-break: break-all;
        }
        .clean-item-desc {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }
        .clean-item-tags {
            display: flex;
            gap: 6px;
            margin-top: 8px;
            flex-wrap: wrap;
        }
        .clean-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            font-size: 11px;
            border-radius: 4px;
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #6b7280;
        }
        .clean-tag.danger {
            color: #dc2626;
            border-color: #fecaca;
            background: #fef2f2;
        }
        .clean-tag.success {
            color: #16a34a;
            border-color: #bbf7d0;
            background: #f0fdf4;
        }
        .clean-tag.warning {
            color: #d97706;
            border-color: #fde68a;
            background: #fffbeb;
        }
        .clean-tag.primary {
            color: #2563eb;
            border-color: #bfdbfe;
            background: #eff6ff;
        }

        .clean-item-actions {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }
        .btn-view {
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #374151;
            cursor: pointer;
            transition: border-color .2s ease, background-color .2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-view:hover {
            border-color: #9ca3af;
            background: #f9fafb;
        }
        .btn-clean {
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 6px;
            border: none;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            cursor: pointer;
            transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-clean:hover {
            background: linear-gradient(135deg, #f87171, #ef4444);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }
        .btn-clean:disabled {
            background: #d1d5db;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* 空状态 */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: #fff;
            border-radius: 12px;
        }
        .empty-state .empty-icon {
            font-size: 64px;
            color: #e5e7eb;
            margin-bottom: 16px;
        }
        .empty-state .empty-text {
            font-size: 14px;
            color: #9ca3af;
        }

        /* ========== 文件预览弹窗 ========== */
        .preview-dialog .layui-layer-title {
            background: linear-gradient(135deg, #667eea, #764ba2) !important;
            color: #fff !important;
            border-bottom: none !important;
            font-weight: 600 !important;
        }
        .preview-dialog .layui-layer-setwin .layui-layer-close1 {
            background-position: 0 -40px !important;
        }
        .preview-header {
            padding: 16px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #f3f4f6;
        }
        .preview-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .preview-summary .count-info {
            font-size: 13px;
            color: #4b5563;
        }
        .preview-summary .count-info b {
            color: #dc2626;
            font-size: 16px;
        }
        .preview-summary .count-info .size-info {
            color: #16a34a;
            font-weight: 600;
        }
        .preview-toolbar {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .preview-toolbar .btn-mini {
            padding: 4px 12px;
            font-size: 12px;
            border-radius: 4px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #374151;
            cursor: pointer;
            transition: border-color .2s ease, background-color .2s ease;
        }
        .preview-toolbar .btn-mini:hover {
            border-color: #9ca3af;
        }
        .preview-toolbar .btn-mini.primary {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #4f46e5;
        }
        .preview-toolbar .btn-mini.primary:hover {
            background: #e0e7ff;
        }

        .preview-tree-wrap {
            max-height: 55vh;
            overflow-y: auto;
            padding: 10px 16px;
        }

        /* 树形结构优化 */
        .cleaner-tree {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .ct-dir>.ct-children>.cleaner-tree {
            margin-left: 24px;
            border-left: 1px dashed #e5e7eb;
            padding-left: 12px;
        }
        .ct-row {
            display: flex;
            align-items: center;
            line-height: 32px;
            cursor: pointer;
            border-radius: 6px;
            padding: 0 8px;
            transition: background 0.15s ease;
        }
        .ct-row:hover {
            background: #f3f4f6;
        }
        .ct-tw {
            width: 18px;
            height: 18px;
            flex: none;
            position: relative;
            margin-right: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .ct-tw:after {
            content: '\f0da';
            font-family: FontAwesome;
            color: #9ca3af;
            font-size: 12px;
            transition: transform .15s;
        }
        .ct-tw[data-exp="1"]:after {
            transform: rotate(90deg);
        }
        .ct-label {
            display: flex;
            align-items: center;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            flex: 1;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
        .ct-label input[type="checkbox"] {
            margin: 0 8px 0 2px;
            cursor: pointer;
            accent-color: #4f46e5;
        }
        .ct-name {
            color: #1f2937;
            font-weight: 500;
        }
        .ct-file .ct-name {
            color: #4b5563;
            font-weight: normal;
        }
        .ct-icon {
            margin-right: 6px;
            font-size: 14px;
        }
        .ct-dir .ct-icon { color: #f59e0b; }
        .ct-file .ct-icon { color: #9ca3af; }
        .ct-meta {
            color: #9ca3af;
            font-size: 12px;
            margin-left: 12px;
            font-weight: normal;
            flex-shrink: 0;
        }
        .ct-badge {
            display: inline-block;
            min-width: 18px;
            padding: 0 6px;
            font-size: 11px;
            line-height: 18px;
            text-align: center;
            border-radius: 9px;
            color: #fff;
            background: #f97316;
            margin-left: 8px;
            font-weight: 500;
        }
        .ct-badge.success {
            background: #10b981;
        }
        .ct-badge.danger {
            background: #ef4444;
        }
        .ct-children {
            display: none;
        }

        .preview-footer {
            position: sticky;
            bottom: 0;
            background: #fff;
            padding: 14px 20px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .preview-footer .select-all-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #4b5563;
            cursor: pointer;
        }
        .preview-footer .select-all-wrap input {
            cursor: pointer;
            accent-color: #4f46e5;
        }
        .preview-footer .btn-exec-clean {
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .preview-footer .btn-exec-clean:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
        }
        .preview-footer .btn-exec-clean:disabled {
            background: #d1d5db;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* ========== 扫描中动画 ========== */
        .scanning-text {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .scanning-dots::after {
            content: '';
            animation: dots 1.5s steps(4, end) infinite;
        }
        @keyframes dots {
            0%, 20% { content: ''; }
            40% { content: '.'; }
            60% { content: '..'; }
            80%, 100% { content: '...'; }
        }

        /* 扫描结果数字动画 */
        @keyframes countUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .stat-value.animate {
            animation: countUp 0.6s ease-out;
        }

        /* ========== 无障碍：减弱动效 ========== */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.001s !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001s !important;
                scroll-behavior: auto !important;
            }
        }

        /* ========== 响应式 ========== */
        @media (max-width: 900px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }
            .hero-content {
                flex-direction: column;
                align-items: flex-start;
            }
            .hero-right {
                align-items: flex-start;
            }
            .cleaner-hero {
                padding: 30px 25px;
            }
        }
        @media (max-width: 600px) {
            .stats-row {
                grid-template-columns: 1fr;
            }
            /* 窄屏下三个汇总项压缩间距，防止与标题挤压换行 */
            .app-summary {
                gap: 10px;
            }
            .app-summary-item .num,
            .app-summary-item.size .num {
                font-size: 14px;
            }
            .shield-icon {
                width: 80px;
                height: 80px;
            }
            .hero-status h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
<div class="pear-container">
    {{-- 主视觉扫描区 --}}
    <div class="cleaner-hero">
        <div class="hero-content">
            <div class="hero-left">
                <div class="shield-icon" id="shieldIcon">
                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M60 8L16 24V60C16 85.98 34.48 108.72 60 116C85.52 108.72 104 85.98 104 60V24L60 8Z" fill="white" fill-opacity="0.2"/>
                        <path d="M60 16L22 30V60C22 81.64 37.6 100.24 60 106.8C82.4 100.24 98 81.64 98 60V30L60 16Z" fill="white" fill-opacity="0.3"/>
                        <path d="M60 24L28 36V60C28 78.2 41.4 93.8 60 99.6C78.6 93.8 92 78.2 92 60V36L60 24Z" fill="white" fill-opacity="0.5"/>
                        <path d="M54 60L46 52L40.4 57.6L54 71.2L80.6 44.6L75 39L54 60Z" fill="#4ade80"/>
                    </svg>
                </div>
                <div class="hero-status">
                    <h2>
                        <span class="status-dot" id="statusDot"></span>
                        <span id="statusText">系统状态良好</span>
                    </h2>
                    <p id="statusDesc">未发现需要清理的垃圾文件</p>
                    <div class="last-scan" id="scanTime">点击按钮开始扫描</div>
                </div>
            </div>
            <div class="hero-right">
                <button class="scan-btn-main" id="scanBtn">
                    <i class="fa fa-search"></i>
                    <span>立即扫描</span>
                </button>
                <div class="quick-actions">
                    <button class="quick-action-btn" id="quickCleanBtn">
                        <i class="fa fa-bolt"></i> 快速清理
                    </button>
                </div>
            </div>
        </div>
        <div class="scan-progress-bar" id="scanProgressBar" style="display:none;">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </div>

    {{-- 统计卡片 --}}
    <div class="stats-row">
        <div class="stat-card apps">
            <div class="stat-icon"><i class="fa fa-th-large"></i></div>
            <div class="stat-value" id="statApp">0</div>
            <div class="stat-label">扫描应用数</div>
        </div>
        <div class="stat-card items">
            <div class="stat-icon"><i class="fa fa-file-text-o"></i></div>
            <div class="stat-value" id="statItem">0</div>
            <div class="stat-label">声明项数</div>
        </div>
        <div class="stat-card exists">
            <div class="stat-icon"><i class="fa fa-folder-open"></i></div>
            <div class="stat-value" id="statExist">0</div>
            <div class="stat-label">已存在项</div>
        </div>
        <div class="stat-card size">
            <div class="stat-icon"><i class="fa fa-database"></i></div>
            <div class="stat-value" id="statSize">0 B</div>
            <div class="stat-label">占用空间</div>
        </div>
    </div>

    {{-- 结果列表区 --}}
    <div class="layui-card" style="border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
        <div class="layui-card-body" style="padding:24px;">
            <div class="section-header">
                <div class="section-title">
                    <span class="icon"></span>
                    <span>清理项列表</span>
                </div>
                <div class="section-actions">
                    <button class="clean-selected-btn" id="cleanSelectedBtn" style="display:none;" type="button">
                        <i class="fa fa-trash"></i> 清理选中(<span class="count">0</span>)
                    </button>
                    <span class="filter-tab active" data-filter="all">全部</span>
                    <span class="filter-tab" data-filter="risk">待清理</span>
                    <span class="filter-tab" data-filter="protected">受保护</span>
                </div>
            </div>

            <div id="groupWrap" class="apps-grid"></div>
            <div class="empty-state" id="emptyBox" style="display:none;">
                <div class="empty-icon"><i class="fa fa-check-circle"></i></div>
                <div class="empty-text">暂无运行时文件声明，或所有应用均未配置 runtime_files</div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
@include('admin.partials.permission-script')
<script>
layui.use(['laytpl', 'layer', 'jquery', 'element'], function(){
    var laytpl = layui.laytpl;
    var layer = layui.layer;
    var element = layui.element;
    var $ = layui.jquery;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        statusCode: {
            401: function() {
                // 登录超时：统一跳转登录页
                if (location.pathname !== '/admin/login') {
                    location.href = '/admin/login';
                }
            }
        }
    });

    var apiBase = '/admin/cmspro/cleaner/api';
    var strategyNames = {
        keep_latest: '保留最近N个',
        ttl: '按天数清理',
        manual: '人工清理',
        protected: '受保护'
    };
    var currentFilter = 'all';
    var currentGroups = [];

    // 权限守卫：无权限时提示并阻止操作（后端仍会强制校验）
    function needPerm(code){
        var ok = typeof window.hasPermission === 'function' && window.hasPermission(code);
        if(!ok){ layer.msg('无操作权限，请联系管理员', {icon: 2}); return false; }
        return true;
    }

    // 渲染应用图标：优先使用 icon_url 图片，其次用字体图标；SVG/PNG 格式图标底色用白色
    function renderAppIcon(icon, iconUrl) {
        // 判断图标地址是否为 SVG/PNG（允许携带 ?查询参数 或 #锚点）
        var isLight = function (src) {
            return /\.(svg|png)([?#].*)?$/i.test(src || '');
        };
        if (iconUrl) {
            return '<img' + (isLight(iconUrl) ? ' class="light-bg"' : '') + ' src="' + iconUrl + '" onerror="this.style.display=\'none\';this.parentNode.innerHTML=\'<i class=\\\'fa fa-puzzle-piece\\\'></i>\';">';
        }
        if (!icon) {
            return '<i class="fa fa-puzzle-piece"></i>';
        }
        if (/^(fa |layui-icon)/.test(icon)) {
            return '<i class="' + icon + '"></i>';
        }
        return '<img' + (isLight(icon) ? ' class="light-bg"' : '') + ' src="' + icon + '" onerror="this.style.display=\'none\';this.parentNode.innerHTML=\'<i class=\\\'fa fa-puzzle-piece\\\'></i>\';">';
    }

    // 页面加载即扫描
    doScan();

    function doScan(){
        var $btn = $('#scanBtn');
        var $shield = $('#shieldIcon');
        var $progressBar = $('#scanProgressBar');
        var $progressFill = $('#progressFill');

        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <span>扫描中</span><span class="scanning-dots"></span>');
        $shield.addClass('scanning');
        $progressBar.show();
        $progressFill.css('width', '0%');

        // 模拟进度动画
        var progress = 0;
        var progressTimer = setInterval(function(){
            progress += Math.random() * 15;
            if(progress > 90) progress = 90;
            $progressFill.css('width', progress + '%');
        }, 200);

        $.post(apiBase + '/scan', function(res){
            clearInterval(progressTimer);
            $progressFill.css('width', '100%');

            setTimeout(function(){
                $btn.prop('disabled', false).html('<i class="fa fa-search"></i> <span>重新扫描</span>');
                $shield.removeClass('scanning');
                $progressBar.hide();
                $progressFill.css('width', '0%');
            }, 300);

            if(res.code !== 0){
                layer.msg(res.message || '扫描失败', {icon: 2});
                updateStatus('error', '扫描失败', '请检查网络连接后重试');
                return;
            }
            currentGroups = res.data.groups;
            renderSummary(res.data.summary);
            // 重扫/清理完成后重置列表多选状态
            selectedCleanItems = {};
            selectedItemMap = {};
            updateCleanSelectedBtn();
            renderGroups(currentGroups);
            updateStatusByData(res.data.summary);
            $('#scanTime').text('上次扫描：' + new Date().toLocaleString());
        }).fail(function(){
            clearInterval(progressTimer);
            $btn.prop('disabled', false).html('<i class="fa fa-search"></i> <span>立即扫描</span>');
            $shield.removeClass('scanning');
            $progressBar.hide();
            layer.msg('扫描请求失败，请检查网络', {icon: 2});
            updateStatus('error', '连接异常', '无法连接到扫描服务');
        });
    }

    function updateStatus(type, title, desc){
        var $dot = $('#statusDot');
        var $text = $('#statusText');
        var $desc = $('#statusDesc');

        $dot.removeClass('warning danger');
        if(type === 'warning'){
            $dot.addClass('warning');
        } else if(type === 'danger'){
            $dot.addClass('danger');
        } else if(type === 'error'){
            $dot.addClass('danger');
        }
        $text.text(title);
        $desc.text(desc);
    }

    function updateStatusByData(summary){
        if(summary.exist_count === 0){
            updateStatus('good', '系统状态良好', '未发现需要清理的垃圾文件');
        } else if(summary.total_size > 100 * 1024 * 1024){ // 大于100MB
            updateStatus('danger', '发现大量垃圾文件', '共 ' + summary.exist_count + ' 项可清理，释放 ' + summary.total_size_human + ' 空间');
        } else {
            updateStatus('warning', '发现可清理项', '共 ' + summary.exist_count + ' 项可清理，释放 ' + summary.total_size_human + ' 空间');
        }
    }

    function animateNumber($el, targetValue, formatter){
        $el.addClass('animate');
        var start = 0;
        var duration = 600;
        var startTime = null;

        function step(timestamp){
            if(!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var current = Math.floor(progress * targetValue);
            if(formatter){
                $el.text(formatter(current));
            } else {
                $el.text(current);
            }
            if(progress < 1){
                requestAnimationFrame(step);
            } else {
                if(formatter){
                    $el.text(formatter(targetValue));
                } else {
                    $el.text(targetValue);
                }
            }
        }
        requestAnimationFrame(step);
        setTimeout(function(){ $el.removeClass('animate'); }, duration);
    }

    function renderSummary(s){
        animateNumber($('#statApp'), s.app_count);
        animateNumber($('#statItem'), s.item_count);
        animateNumber($('#statExist'), s.exist_count);
        $('#statSize').text(s.total_size_human || '0 B').addClass('animate');
        setTimeout(function(){ $('#statSize').removeClass('animate'); }, 600);
    }

    // 字节格式化：与后端 humanSize() 口径一致（GB/MB 保留 2 位并去掉多余的 0），支持 B 级
    function formatBytes(b){
        b = b || 0;
        if(b <= 0) return '0 B';
        var g = 1024*1024*1024, m = 1024*1024, k = 1024;
        if(b >= g) return parseFloat((b/g).toFixed(2)) + ' GB';
        if(b >= m) return parseFloat((b/m).toFixed(2)) + ' MB';
        if(b >= k) return parseFloat((b/k).toFixed(1)) + ' KB';
        return b + ' B';
    }

    function summarizeItems(items){
        var files = 0, size = 0;
        (items || []).forEach(function(it){
            files += (it.file_count || 0);
            size += (it.size || 0);
        });
        return files + ' 个文件 · 共 ' + formatBytes(size);
    }

    // 过滤标签切换
    $(document).on('click', '.filter-tab', function(){
        $('.filter-tab').removeClass('active');
        $(this).addClass('active');
        currentFilter = $(this).data('filter');
        renderGroups(currentGroups);
    });

    function filterGroups(groups){
        if(currentFilter === 'all') return groups;
        return groups.map(function(g){
            var filtered = g.items.filter(function(item){
                if(currentFilter === 'risk'){
                    return item.exists && !item.protected && item.strategy !== 'protected';
                } else if(currentFilter === 'protected'){
                    return item.protected || item.strategy === 'protected';
                }
                return true;
            });
            return Object.assign({}, g, { items: filtered });
        }).filter(function(g){ return g.items.length > 0; });
    }

    function renderGroups(groups){
        var wrap = $('#groupWrap');
        wrap.empty();

        var filteredGroups = filterGroups(groups || []);

        if(!filteredGroups.length){
            $('#emptyBox').show();
            return;
        }
        $('#emptyBox').hide();

        var html = '';
        var canCleanHead = typeof window.hasPermission === 'function' && window.hasPermission('cmspro.cleaner.clean');
        filteredGroups.forEach(function(group, gIdx){
            // 计算风险等级
            var riskLevel = 'low';
            var hasDanger = group.items.some(function(i){ return i.exists && !i.protected && i.size > 10*1024*1024; });
            var hasMedium = group.items.some(function(i){ return i.exists && !i.protected; });
            var hasProtected = group.items.some(function(i){ return i.protected || i.strategy === 'protected'; });
            if(hasDanger) riskLevel = 'high';
            else if(hasMedium) riskLevel = 'medium';
            else if(hasProtected) riskLevel = 'protected';

            var riskLabels = {
                high: { text: '需清理', cls: 'high', icon: 'fa-exclamation-triangle' },
                medium: { text: '可优化', cls: 'medium', icon: 'fa-info-circle' },
                low: { text: '正常', cls: 'low', icon: 'fa-check-circle' },
                protected: { text: '含受保护项', cls: 'protected', icon: 'fa-lock' }
            };
            var risk = riskLabels[riskLevel];

            html += '<div class="app-card' + (gIdx === 0 ? ' open' : '') + '">';
            html += '<div class="app-card-header" onclick="toggleAppCard(this,event)">';
            html += '<div class="app-info">';
            if(canCleanHead){
                html += '<label class="clean-parent-check" title="选择/取消该应用下所有可清理项">';
                html += '<input type="checkbox" class="clean-parent-cb">';
                html += '</label>';
            }
            html += '<div class="app-icon">' + renderAppIcon(group.app_icon, group.app_icon_url) + '</div>';
            html += '<div class="app-meta">';
            html += '<h3>' + group.app_name;
            html += ' <span class="risk-badge ' + risk.cls + '"><i class="fa ' + risk.icon + '"></i> ' + risk.text + '</span>';
            html += '</h3>';
            html += '<div class="app-id">' + group.app_id + (group.app_dir ? ' · ' + group.app_dir : '') + '</div>';
            html += '</div></div>';
            html += '<div class="app-summary">';
            html += '<div class="app-summary-item"><div class="num">' + group.items.length + '</div><div class="label">声明项</div></div>';
            var existCount = group.items.filter(function(i){ return i.exists; }).length;
            html += '<div class="app-summary-item"><div class="num">' + existCount + '</div><div class="label">已存在</div></div>';
            // 可清理占用：仅统计「存在且非受保护」的声明项，即本次真正可释放的空间
            var cleanCount = 0, cleanSize = 0;
            group.items.forEach(function(i){
                if(i.exists && !i.protected && i.strategy !== 'protected'){
                    cleanCount++;
                    cleanSize += (i.size || 0);
                }
            });
            html += '<div class="app-summary-item size" title="' + cleanCount + ' 项可清理，共占用 ' + formatBytes(cleanSize) + '">';
            html += '<div class="num' + (cleanSize > 0 ? '' : ' empty') + '">' + formatBytes(cleanSize) + '</div>';
            html += '<div class="label">可清理占用</div></div>';
            html += '<div class="app-expand-icon"><i class="fa fa-chevron-down"></i></div>';
            html += '</div></div>';
            html += '<div class="app-card-body">';

            group.items.forEach(function(item){
                html += renderItem(group, item);
            });

            html += '</div></div>';
        });
        wrap.html(html);
        refreshParentStates(wrap);
    }

    // 全局暴露给 onclick 使用
    window.toggleAppCard = function(el, e){
        // 点击父级勾选框时不折叠卡片
        if(e && $(e.target).closest('.clean-parent-cb').length){ return; }
        $(el).closest('.app-card').toggleClass('open');
    };

    function renderItem(group, item){
        var existsTag = item.exists
            ? '<span class="clean-tag success"><i class="fa fa-check-circle"></i> 存在</span>'
            : '<span class="clean-tag"><i class="fa fa-circle-o"></i> 不存在</span>';
        var strategy = item.strategy || 'manual';
        var strategyTag = '';
        if(item.protected || strategy === 'protected'){
            strategyTag = '<span class="clean-tag danger"><i class="fa fa-lock"></i> 受保护</span>';
        } else if(strategy === 'keep_latest'){
            strategyTag = '<span class="clean-tag warning"><i class="fa fa-history"></i> ' + strategyNames.keep_latest + (item.keep ? ' ' + item.keep : '') + '</span>';
        } else if(strategy === 'ttl'){
            strategyTag = '<span class="clean-tag warning"><i class="fa fa-clock-o"></i> ' + strategyNames.ttl + (item.ttl_days ? ' ' + item.ttl_days + '天' : '') + '</span>';
        } else {
            strategyTag = '<span class="clean-tag primary"><i class="fa fa-hand-pointer-o"></i> ' + strategyNames.manual + '</span>';
        }

        var descHtml = item.description ? '<div class="clean-item-desc">' + item.description + '</div>' : '';

        // 操作按钮（查看文件/清理均需「执行清理」权限，后端亦强制校验）
        var canClean = typeof window.hasPermission === 'function' && window.hasPermission('cmspro.cleaner.clean');
        var ops = '';
        if(item.exists){
            if(canClean){
                ops += '<button class="btn-view preview-btn" data-app="' + group.app_name + '" data-key="' + item.key + '" data-name="' + item.name + '" data-dir="' + item.dir + '" data-path="' + encodeURIComponent(item.path || '') + '" data-type="' + item.type + '" data-strategy="' + strategy + '" data-keep="' + item.keep + '" data-ttl="' + item.ttl_days + '" data-pattern="' + encodeURIComponent(JSON.stringify(item.pattern || [])) + '" data-protected="' + (item.protected ? 1 : 0) + '"><i class="fa fa-list"></i> 查看文件</button>';
            }
        }
        if(group.app_status !== 'unmanaged' && canClean){
            ops += '<button class="btn-clean clean-btn" data-dir="' + item.dir + '" data-protected="' + (item.protected ? 1 : 0) + '" ' + (item.protected ? 'disabled' : '') + '><i class="fa fa-trash"></i> 清理</button>';
        }

        // 是否可勾选清理：存在且非受保护（含未声明目录，便于选择清理）
        var canSelect = !!item.exists && !item.protected;
        if(canSelect && item.dir){ selectedItemMap[item.dir] = item; }

        var html = '';
        html += '<div class="clean-item">';
        html += '<label class="clean-item-check' + (canSelect ? '' : ' disabled') + '" title="' + (canSelect ? '勾选后可在顶部清理选中中一并清理' : '该项不可选择清理') + '">';
        html += '<input type="checkbox" class="clean-select-cb" data-dir="' + esc(item.dir) + '"'
            + ' ' + (canSelect ? '' : 'disabled')
            + ' ' + (canSelect && selectedCleanItems[item.dir] ? 'checked' : '') + '>';
        html += '</label>';
        html += '<div class="clean-item-info">';
        html += '<div class="clean-item-title">' + (item.name || item.dir) + '</div>';
        html += '<div class="clean-item-path">' + item.dir + '</div>';
        html += descHtml;
        html += '<div class="clean-item-tags">' + existsTag + ' ' + strategyTag;
        if(item.exists){
            html += '<span class="clean-tag"><i class="fa fa-database"></i> 大小 ' + item.size_human + '</span>';
            html += '<span class="clean-tag"><i class="fa fa-file-o"></i> 文件 ' + item.file_count + ' 个</span>';
        }
        html += '</div>';
        html += '</div>';
        html += '<div class="clean-item-actions">' + ops + '</div>';
        html += '</div>';

        return html;
    }

    // 清理按钮：进入预览确认（与「查看文件」一致，须勾选后二次确认，杜绝直接执行清理）
    $(document).on('click', '.clean-btn', function(){
        if(!needPerm('cmspro.cleaner.clean')) return;
        if($(this).data('protected')){
            layer.msg('该目录受保护，禁止清理', {icon: 0});
            return;
        }
        var dir = $(this).data('dir');
        var rf = {
            app_name: '', key: '', name: dir, dir: dir,
            type: 'other', description: '', cleanable: true,
            strategy: 'manual', keep: 0, ttl_days: 0, pattern: [], protected: 0
        };
        var stage = openStageProgress('正在读取目录文件', dir);
        $.post(apiBase + '/preview', {
            app_name: rf.app_name, key: rf.key, name: rf.name, dir: rf.dir,
            type: rf.type, description: rf.description, cleanable: rf.cleanable ? 1 : 0,
            strategy: rf.strategy, keep: rf.keep, ttl_days: rf.ttl_days, pattern: rf.pattern, protected: rf.protected ? 1 : 0
        }, function(res){
            if(res.code !== 0){
                stage.finish(false, res.message || '预览失败');
                setTimeout(function(){ stage.close(); layer.msg(res.message || '预览失败', {icon: 2}); }, 800);
                return;
            }
            stage.finish(true, '读取完成');
            setTimeout(function(){
                stage.close();
                openPreviewDialog(res.data, function(paths){
                    executeClean(paths, rf);
                }, dir);
            }, 220);
        }).fail(function(){
            stage.finish(false, '预览请求失败');
            setTimeout(function(){ stage.close(); layer.msg('预览请求失败', {icon: 2}); }, 800);
        });
    });

    // 查看文件（打开预览弹层）
    $(document).on('click', '.preview-btn', function(){
        if(!needPerm('cmspro.cleaner.clean')) return;
        var $this = $(this);
        var rf = {
            app_name: $this.data('app'),
            key: $this.data('key'),
            name: $this.data('name'),
            dir: $this.data('dir'),
            type: $this.data('type'),
            description: '',
            cleanable: 1,
            strategy: $this.data('strategy'),
            keep: $this.data('keep'),
            ttl_days: $this.data('ttl'),
            pattern: JSON.parse(decodeURIComponent($this.data('pattern')) || '[]'),
            protected: $this.data('protected')
        };
        var absPath = $this.data('path') || '';
        if(absPath){ rf.path = decodeURIComponent(absPath); }
        var stage = openStageProgress('正在读取目录文件', rf.name || rf.dir);
        $.post(apiBase + '/preview', rf, function(res){
            if(res.code !== 0){
                stage.finish(false, res.message || '预览失败');
                setTimeout(function(){ stage.close(); layer.msg(res.message || '预览失败'); }, 800);
                return;
            }
            stage.finish(true, '读取完成');
            setTimeout(function(){
                stage.close();
                openPreviewDialog(res.data, function(paths){
                    executeClean(paths, rf);
                }, rf.dir);
            }, 220);
        }).fail(function(){
            stage.finish(false, '预览请求失败');
            setTimeout(function(){ stage.close(); layer.msg('预览请求失败', {icon: 2}); }, 800);
        });
    });

    var currentPreviewData = null;
    // 当前预览弹窗已勾选文件路径集合（数据驱动选择，避免依赖懒渲染 DOM 的 checkbox 状态）
    var previewSelection = null;

    // 清理项列表多选：dir -> item 完整数据（用于清理选中）/ dir -> true 表示已勾选
    var selectedItemMap = {};
    var selectedCleanItems = {};

    // ---------- 文件预览树 ----------
    function esc(s){
        return String(s==null?'':s).replace(/[&<>"']/g, function(m){
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
        });
    }
    function splitPath(p){
        return String(p||'').replace(/^\s*\.\.\.[\\\/]*/,'').replace(/^[\\\/]+/,'').split(/[\\\/]+/).filter(function(s){ return s; });
    }
    function buildFileTree(cands){
        var root = { name:'', isDir:true, children:{} };
        cands.forEach(function(c){
            var segs = splitPath(c.display_path);
            var cur = root, rel = [];
            segs.forEach(function(seg, idx){
                var isLast = idx === segs.length-1;
                rel = rel.concat(seg);
                if(!cur.children[seg]){
                    cur.children[seg] = { name: seg, isDir: !isLast, rel: rel.slice(), children:{}, file: isLast ? c : null, subtreeCleanable:0, subtreeTotal:0, subtreeFiles:[] };
                } else if(isLast){
                    cur.children[seg].file = c;
                }
                cur = cur.children[seg];
            });
        });
        function finalize(node, out){
            if(!node.isDir){
                node.subtreeCleanable = (node.file && node.file.cleanable) ? 1 : 0;
                node.subtreeTotal = 1;
                node.subtreeFiles = (node.file && node.file.cleanable && node.file.path) ? [node.file.path] : [];
                if(out && out !== node){ out.push(node); }
                return;
            }
            var arr = Object.keys(node.children).map(function(k){ return node.children[k]; });
            arr.forEach(function(c){ finalize(c, c); });
            arr.sort(function(a,b){
                if(a.isDir !== b.isDir) return a.isDir ? -1 : 1;
                return a.name < b.name ? -1 : (a.name > b.name ? 1 : 0);
            });
            var sc = 0, st = 0, sf = [];
            arr.forEach(function(c){
                sc += c.subtreeCleanable;
                st += c.subtreeTotal;
                sf = sf.concat(c.subtreeFiles);
            });
            node.childrenArr = arr;
            node.subtreeCleanable = sc;
            node.subtreeTotal = st;
            node.subtreeFiles = sf;
            if(out && out !== node){ out.push(node); }
        }
        var outArr = [];
        finalize(root, outArr);
        return root.childrenArr;
    }
    var treeSeq = 0;
    function renderTree(nodes, map){
        var html = '';
        (nodes||[]).forEach(function(n){
            var id = 'n' + (++treeSeq);
            map[id] = n;
            if(n.isDir){
                var can = n.subtreeCleanable;
                html += '<li class="ct-dir" data-id="' + id + '"><div class="ct-row">';
                html += '<span class="ct-tw" data-exp="0"></span>';
                html += '<label class="ct-label">';
                html += '<input type="checkbox" class="ct-dir-cb" ' + (can>0?'':'disabled') + '>';
                html += '<i class="fa fa-folder ct-icon"></i>';
                html += '<span class="ct-name">' + esc(n.name) + '</span>';
                if(can > 0){
                    html += ' <span class="ct-badge">' + can + '</span>';
                }
                html += '</label>';
                html += '</div><div class="ct-children"></div></li>';
            } else {
                var f = n.file, can = !!(f && f.cleanable);
                var sel = previewSelection && previewSelection[f.path] ? 'checked' : '';
                html += '<li class="ct-file" data-id="' + id + '"><div class="ct-row"><label class="ct-label">';
                html += '<input type="checkbox" class="cleaner-file-cb" value="' + esc(f.path) + '" data-path="' + esc(f.path) + '" ' + sel + ' ' + (can?'':'disabled') + '>';
                html += '<i class="fa fa-file-o ct-icon"></i>';
                html += '<span class="ct-name">' + esc(n.name) + '</span>';
                html += '<span class="ct-meta">' + esc(f.size_human||'') + '</span>';
                html += '<span class="ct-meta">' + esc(f.mtime_text||'') + '</span>';
                html += '</label></div></li>';
            }
        });
        return html;
    }
    function renderFileTree(nodes, map){
        return '<ul class="cleaner-tree">' + renderTree(nodes || [], map) + '</ul>';
    }
    function expandTreeNode(li, map){
        var area = li.children('.ct-children');
        if(!area.children().length){
            var node = map[li.attr('data-id')];
            area.html('<ul class="cleaner-tree">' + renderTree(node ? (node.childrenArr || []) : [], map) + '</ul>');
        }
        area.show();
        li.find(':first-child > .ct-tw').attr('data-exp', '1');
    }
    function expandTreeAll(container, map){
        container.find('> ul > li.ct-dir').each(function(){
            expandTreeNode($(this), map);
            expandTreeAll($(this).children('.ct-children'), map);
        });
    }

    function openPreviewDialog(data, doneCallback, dir){
        currentPreviewData = data;
        var candidates = data.candidates || [];
        // 数据驱动的选择集合：默认勾选全部可清理项
        previewSelection = {};
        candidates.forEach(function(c){ if(c.cleanable && c.path){ previewSelection[c.path] = true; } });
        $("#previewWrap").remove();

        var bodyHtml = '';
        bodyHtml += '<div class="preview-dialog-content">';
        bodyHtml += '<div class="preview-header">';
        bodyHtml += '<div class="preview-summary">';
        bodyHtml += '<div class="count-info">';
        bodyHtml += '共扫描 <b>' + data.summary.total + '</b> 个文件';
        bodyHtml += '，可清理 <b>' + data.summary.cleanable + '</b> 个';
        bodyHtml += ' <span class="size-info">（' + data.summary.cleanable_size_human + '）</span>';
        bodyHtml += '</div>';
        bodyHtml += '<div class="preview-toolbar">';
        bodyHtml += '<button class="btn-mini primary" id="expandAllBtn" type="button"><i class="fa fa-plus-square-o"></i> 全部展开</button>';
        bodyHtml += '<button class="btn-mini" id="collapseAllBtn" type="button"><i class="fa fa-minus-square-o"></i> 全部折叠</button>';
        bodyHtml += '</div></div>';
        bodyHtml += '<div style="font-size:12px;color:#9ca3af;">勾选需要清理的文件，确认后执行删除操作</div>';
        bodyHtml += '</div>';

        bodyHtml += '<div class="preview-tree-wrap">';
        if(!candidates.length){
            bodyHtml += '<div style="color:#9ca3af;padding:40px;text-align:center;"><i class="fa fa-folder-open-o" style="font-size:48px;margin-bottom:12px;opacity:0.5;"></i><br>目录不存在或无文件可清理</div>';
        } else {
            var nodeMap = {};
            treeSeq = 0;
            bodyHtml += '<div id="previewTree">' + renderFileTree(buildFileTree(candidates), nodeMap) + '</div>';
        }
        bodyHtml += '</div>';

        bodyHtml += '<div class="preview-footer">';
        bodyHtml += '<label class="select-all-wrap"><input type="checkbox" id="selectAllCb"> 全选可清理项</label>';
        bodyHtml += '<button class="btn-exec-clean" id="execCleanBtn" ' + (data.summary.cleanable > 0 ? '' : 'disabled') + '><i class="fa fa-trash"></i> 立即清理</button>';
        bodyHtml += '</div>';
        bodyHtml += '</div>';

        var layerIndex = layer.open({
            type: 1,
            title: '文件预览：' + (data.name || dir),
            area: ['860px', '75%'],
            content: bodyHtml,
            shade: [0.5, '#000'],
            shadeClose: 0,
            closeBtn: 1,
            skin: 'preview-dialog',
            success: function(layero){
                // 同步勾选显示，使 DOM checkbox 与 previewSelection 一致
                function syncTreeCheckboxes(scope){
                    scope.find('.cleaner-file-cb').each(function(){
                        if(this.disabled) return;
                        this.checked = !!previewSelection[this.getAttribute('data-path')];
                    });
                    scope.find('.ct-dir-cb').each(function(){
                        var n = nodeMap[$(this).closest('.ct-dir').attr('data-id')];
                        this.checked = !!(n && n.subtreeFiles && n.subtreeFiles.length
                            && n.subtreeFiles.every(function(p){ return previewSelection[p]; }));
                    });
                    var all = (data.candidates || []).filter(function(c){ return c.cleanable && c.path; });
                    layero.find('#selectAllCb').prop('checked', all.length > 0 && all.every(function(c){ return previewSelection[c.path]; }));
                }
                // 目录节点展开/折叠
                layero.find('#previewTree').on('click', '.ct-tw, .ct-name, .ct-icon', function(e){
                    e.stopPropagation();
                    var row = $(this).closest('.ct-dir');
                    var rowTw = row.find(':first-child > .ct-tw');
                    if(rowTw.attr('data-exp') === '1'){
                        row.children('.ct-children').hide();
                        rowTw.attr('data-exp', '0');
                    } else {
                        expandTreeNode(row, nodeMap);
                    }
                });
                // 勾选目录 -> 选中/取消该目录下所有可清理文件（数据驱动，不受懒渲染影响）
                layero.find('#previewTree').on('change', '.ct-dir-cb', function(){
                    var check = $(this).prop('checked');
                    var n = nodeMap[$(this).closest('.ct-dir').attr('data-id')];
                    (n && n.subtreeFiles || []).forEach(function(p){
                        previewSelection[p] = check;
                    });
                    syncTreeCheckboxes(layero.find('#previewTree'));
                });
                // 勾选单个文件
                layero.find('#previewTree').on('change', '.cleaner-file-cb', function(){
                    previewSelection[this.getAttribute('data-path')] = this.checked;
                    syncTreeCheckboxes(layero.find('#previewTree'));
                });
                // 全部展开 / 全部折叠
                layero.find('#expandAllBtn').on('click', function(){
                    expandTreeAll(layero.find('#previewTree'), nodeMap);
                });
                layero.find('#collapseAllBtn').on('click', function(){
                    layero.find('#previewTree .ct-children').hide();
                    layero.find('#previewTree .ct-tw').attr('data-exp', '0');
                });
                // 全选/取消
                layero.find('#selectAllCb').on('change', function(){
                    var check = $(this).prop('checked');
                    (data.candidates || []).forEach(function(c){
                        if(c.cleanable && c.path){ previewSelection[c.path] = check; }
                    });
                    syncTreeCheckboxes(layero.find('#previewTree'));
                });
                // 默认勾选所有可清理项并同步显示
                syncTreeCheckboxes(layero.find('#previewTree'));
                // 执行清理（数据驱动收集 + 二次确认，未勾选明确提示）
                layero.find('#execCleanBtn').on('click', function(){
                    var paths = [];
                    for(var p in previewSelection){
                        if(previewSelection[p]){ paths.push(p); }
                    }
                    if(!paths.length){
                        layer.msg('请勾选至少一个文件', {icon: 0});
                        return;
                    }
                    var fileSize = 0;
                    (data.candidates || []).forEach(function(c){
                        if(c.path && previewSelection[c.path]){ fileSize += Number(c.size) || 0; }
                    });
                    openCleanConfirm({
                        icon: 'fa-trash-o',
                        title: '删除文件',
                        subtitle: data.name || data.dir || '',
                        stats: [
                            { label: '文件数', value: paths.length + ' 个' },
                            { label: '合计体积', value: formatBytes(fileSize), accent: true },
                            { label: '目录', value: data.dir || '-' }
                        ],
                        notes: [
                            { ok: true, text: '仅删除上方已勾选且可清理的文件' }
                        ],
                        warn: '删除后文件不可恢复，请确认无需保留。',
                        confirmText: '确认删除',
                        danger: true
                    }).then(function(ok){
                        if(!ok){ return; }
                        layer.close(layerIndex);
                        doneCallback(paths);
                    });
                });
            }
        });
    }

    function executeClean(paths, rf){
        var stage = openStageProgress('正在清理文件', '删除 ' + paths.length + ' 个文件，请稍候');
        $.post(apiBase + '/clean', {
            paths: paths,
            dir: rf.dir || '',
            app_name: rf.app_name || '',
            key: rf.key || '',
            name: rf.name || '',
            type: rf.type || 'other',
            description: rf.description || '',
            cleanable: rf.cleanable ? 1 : 0,
            strategy: rf.strategy || 'manual',
            keep: rf.keep || 0,
            ttl_days: rf.ttl_days || 0,
            pattern: rf.pattern || [],
            protected: rf.protected ? 1 : 0
        }, function(res){
            if(res.code !== 0){
                stage.finish(false, res.message || '清理失败');
                setTimeout(function(){ stage.close(); layer.msg(res.message || '清理失败'); }, 900);
                return;
            }
            stage.finish(true, res.message || '清理完成');
            setTimeout(function(){
                stage.close();
                layer.msg(res.message, {icon: 1, time: 2500});
                doScan();
            }, 700);
        }).fail(function(){
            stage.finish(false, '清理请求失败');
            setTimeout(function(){ stage.close(); layer.msg('清理请求失败', {icon: 2}); }, 900);
        });
    }

    // 重新扫描按钮
    $('#scanBtn').on('click', function(){
        doScan();
    });

    // 快速清理按钮（需执行清理权限，管理页本身需管理权限）
    if(!window.hasPermission || !window.hasPermission('cmspro.cleaner.clean')){ $('#quickCleanBtn').hide(); }
    $('#quickCleanBtn').on('click', function(){
        if(!needPerm('cmspro.cleaner.clean')) return;
        if($(this).data('busy')) return;
        runQuickClean($(this));
    });

    // ---- 清理项列表多选：勾选维护 + 「清理选中」按钮 ----
    function updateCleanSelectedBtn(){
        if(!window.hasPermission || !window.hasPermission('cmspro.cleaner.clean')){ $('#cleanSelectedBtn').hide(); return; }
        var n = 0;
        for(var d in selectedCleanItems){ if(selectedCleanItems[d]) n++; }
        var $btn = $('#cleanSelectedBtn');
        $btn.find('.count').text(n);
        if(n > 0){ $btn.show(); } else { $btn.hide(); }
    }
    // 刷新单个卡片父级勾选框的选中/半选/禁用状态
    function refreshParentState($card){
        var $parent = $card.find('.clean-parent-cb');
        if(!$parent.length){
            return;
        }
        var $cbs = $card.find('.clean-select-cb').not(':disabled');
        var total = $cbs.length;
        var checked = $cbs.filter(function(){ return this.checked; }).length;
        if(!total){
            $parent.prop('disabled', true).prop('checked', false).prop('indeterminate', false);
            return;
        }
        $parent.prop('disabled', false).prop('indeterminate', false);
        if(checked === 0){ $parent.prop('checked', false); }
        else if(checked === total){ $parent.prop('checked', true); }
        else { $parent.prop('checked', false).prop('indeterminate', true); }
    }
    // 刷新范围内所有卡片父级勾选框状态
    function refreshParentStates($scope){
        (($scope && $scope.length ? $scope : $('#groupWrap'))).find('.app-card').each(function(){
            refreshParentState($(this));
        });
    }
    // 勾选/取消勾选清理项（事件委托，应对过滤/重扫后的重渲染）
    $(document).on('change', '.clean-select-cb', function(){
        if(this.disabled){ this.checked = false; return; }
        var dir = $(this).data('dir');
        if(this.checked){ selectedCleanItems[dir] = true; }
        else { delete selectedCleanItems[dir]; }
        updateCleanSelectedBtn();
        refreshParentState($(this).closest('.app-card'));
    });
    // 父级选中框：联动其下所有可清理子项（点击不折叠卡片由 toggleAppCard 判断处理）
    $(document).on('change', '.clean-parent-cb', function(){
        var $card = $(this).closest('.app-card');
        var check = this.checked;
        this.indeterminate = false;
        $card.find('.clean-select-cb').not(':disabled').each(function(){
            this.checked = check;
            var dir = $(this).data('dir');
            if(check){ selectedCleanItems[dir] = true; }
            else { delete selectedCleanItems[dir]; }
        });
        refreshParentState($card);
        updateCleanSelectedBtn();
    });
    $('#cleanSelectedBtn').on('click', function(){
        if(!needPerm('cmspro.cleaner.clean')) return;
        var items = [];
        for(var dir in selectedCleanItems){
            if(selectedCleanItems[dir] && selectedItemMap[dir]) items.push(selectedItemMap[dir]);
        }
        if(!items.length){ layer.msg('请先勾选需要清理的清理项', {icon: 0}); return; }
        var selSize = 0;
        items.forEach(function(it){ selSize += Number(it.size) || 0; });
        openCleanConfirm({
            icon: 'fa-trash-o',
            title: '清理选中项',
            subtitle: '按各项目清理策略删除可清理文件',
            stats: [
                { label: '清理项', value: items.length + ' 项' },
                { label: '涉及占用', value: formatBytes(selSize), accent: true },
                { label: '处理方式', value: '按策略' }
            ],
            notes: [
                { ok: true, text: '按每项的保留数量 / TTL 策略判定可删除文件' },
                { ok: false, text: '受保护项与不可清理项会跳过' }
            ],
            warn: '清理后的文件不可恢复，请确认无需保留。',
            confirmText: '确认清理',
            danger: true
        }).then(function(ok){
            if(ok){ runBatchClean(items, '清理选中'); }
        });
    });

    // ---- 轻量扫描进度卡：带进度条，替代 layui 的转圈 load ----
    // 先插入再补 is-open，强制一次回流让遮罩淡入、卡片上浮的过渡真正播放
    function qcMount(node){
        $('body').append(node);
        void node[0].offsetWidth;
        node.addClass('is-open');
    }

    function openStageProgress(title, sub){
        var node = $('<div class="qc-stage">'
            + '<div class="qc-stage__card" role="status" aria-live="polite">'
            + '<div class="qc-stage__ico"><i class="fa fa-search"></i></div>'
            + '<div class="qc-stage__title"></div>'
            + '<div class="qc-stage__sub"></div>'
            + '<div class="qc-stage__bar"><i></i></div>'
            + '<div class="qc-stage__pct">0%</div>'
            + '</div></div>');
        node.find('.qc-stage__title').text(title || '正在处理');
        node.find('.qc-stage__sub').text(sub || '');
        qcMount(node);

        var bar = node.find('.qc-stage__bar i');
        var pct = node.find('.qc-stage__pct');
        var startAt = Date.now();
        // 单次请求拿不到真实进度：按时间做指数缓动，60ms 刷一次，肉眼可见连续爬升
        var timer = setInterval(function(){
            var t = Date.now() - startAt;
            var v = Math.min(92, 92 * (1 - Math.exp(-t / 620)));
            v = Math.max(4, Math.round(v));
            bar.css('width', v + '%');
            pct.text(v + '%');
        }, 60);

        return {
            setSub: function(t){ node.find('.qc-stage__sub').text(t || ''); },
            elapsed: function(){ return Date.now() - startAt; },
            finish: function(ok, msg){
                clearInterval(timer);
                bar.css('width', '100%');
                pct.text('100%');
                node.toggleClass('is-done', !!ok).toggleClass('is-fail', !ok);
                node.find('.qc-stage__ico').html('<i class="fa ' + (ok ? 'fa-check' : 'fa-times') + '"></i>');
                if(msg){ node.find('.qc-stage__sub').text(msg); }
            },
            close: function(){
                clearInterval(timer);
                node.removeClass('is-open');
                setTimeout(function(){ node.remove(); }, 220);
            }
        };
    }

    // ---- 统一二次确认弹窗（替代 layer.confirm，Promise 化） ----
    function openCleanConfirm(opts){
        opts = opts || {};
        return new Promise(function(resolve){
            var stats = (opts.stats || []).map(function(s){
                return '<div><span>' + esc(s.label) + '</span><b class="' + (s.accent ? 'is-accent' : '')
                    + '" title="' + esc(String(s.value)) + '">' + esc(String(s.value)) + '</b></div>';
            }).join('');
            var list = (opts.notes || []).map(function(n){
                return '<li class="' + (n.ok ? 'is-yes' : 'is-no') + '"><i class="fa '
                    + (n.ok ? 'fa-check' : 'fa-minus') + '"></i><span>' + n.text + '</span></li>';
            }).join('');

            var node = $('<div class="qc-confirm">'
                + '<div class="qc-confirm__card" role="dialog" aria-modal="true">'
                + '<div class="qc-confirm__head">'
                + '<span class="qc-confirm__ico"><i class="fa ' + (opts.icon || 'fa-bolt') + '"></i></span>'
                + '<div class="qc-confirm__title"><b></b><span></span></div>'
                + '</div>'
                + (stats ? '<div class="qc-confirm__stats">' + stats + '</div>' : '')
                + (list ? '<ul class="qc-confirm__list">' + list + '</ul>' : '')
                + (opts.warn ? '<div class="qc-confirm__note"><i class="fa fa-exclamation-triangle"></i><span></span></div>' : '')
                + '<div class="qc-confirm__foot">'
                + '<button type="button" class="qc-btn-cancel">取消</button>'
                + '<button type="button" class="qc-btn-ok' + (opts.danger ? ' is-danger' : '') + '"></button>'
                + '</div></div></div>');
            node.find('.qc-confirm__title b').text(opts.title || '请确认');
            node.find('.qc-confirm__title span').text(opts.subtitle || '');
            node.find('.qc-btn-ok').text(opts.confirmText || '确认执行');
            if(opts.warn){ node.find('.qc-confirm__note span').html(opts.warn); }
            qcMount(node);

            var settled = false;
            function close(ok){
                if(settled){ return; }
                settled = true;
                $(document).off('keydown.qcConfirm');
                node.removeClass('is-open');
                setTimeout(function(){ node.remove(); }, 240);
                resolve(ok);
            }
            node.on('click', function(e){ if(e.target === node[0]){ close(false); } });
            node.find('.qc-btn-cancel').on('click', function(){ close(false); });
            node.find('.qc-btn-ok').on('click', function(){ close(true); });
            $(document).on('keydown.qcConfirm', function(e){ if(e.key === 'Escape'){ close(false); } });
            setTimeout(function(){ node.find('.qc-btn-ok').trigger('focus'); }, 60);
        });
    }

    // ---- 快速清理：进度条扫描 → 数据化确认 → 批量执行 ----
    function runQuickClean($btn){
        $btn.data('busy', true).prop('disabled', true);
        var stage = openStageProgress('正在扫描可清理项', '读取各应用运行时文件声明，请稍候');
        $.post(apiBase + '/scan', function(res){
            if(res.code !== 0){
                stage.finish(false, res.message || '扫描失败');
                setTimeout(function(){ stage.close(); layer.msg(res.message || '扫描失败', {icon: 2}); }, 900);
                $btn.data('busy', false).prop('disabled', false);
                return;
            }
            // 仅收集按策略自动清理的项（排除人工/受保护及敏感的系统目录）
            var quickTasks = [];
            var quickApps = {};
            var quickSize = 0;
            (res.data.groups || []).forEach(function(g){
                (g.items || []).forEach(function(item){
                    if(item.exists && !item.protected && item.strategy !== 'protected'
                        && (item.strategy === 'ttl' || item.strategy === 'keep_latest')
                        && item.cleanable !== false){
                        quickTasks.push(item);
                        quickSize += Number(item.size) || 0;
                        quickApps[g.app_name || g.app_id || g.app_dir || '-'] = true;
                    }
                });
            });
            stage.setSub('扫描完成，正在整理清理项…');
            // 本地扫描常在 100ms 内返回，至少让进度条走 700ms 再补满，避免 0% 直接跳 100%
            var hold = Math.max(0, 700 - stage.elapsed());
            setTimeout(function(){
                stage.finish(true, '扫描完成');
                setTimeout(function(){
                    stage.close();
                    $btn.data('busy', false).prop('disabled', false);
                    if(!quickTasks.length){
                        layer.msg('没有可自动快速清理的文件', {icon: 6});
                        return;
                    }
                    openCleanConfirm({
                    icon: 'fa-bolt',
                    title: '快速清理',
                    subtitle: '按策略自动清理过期文件',
                    stats: [
                        { label: '清理项', value: quickTasks.length + ' 项' },
                        { label: '可清理占用', value: formatBytes(quickSize), accent: true },
                        { label: '涉及应用', value: Object.keys(quickApps).length + ' 个' }
                    ],
                    notes: [
                        { ok: true, text: '<b>保留最近 N 个</b>、<b>按天数 TTL</b> 判定为过期的文件' },
                        { ok: false, text: '人工清理、受保护项与敏感系统目录不会被处理' }
                    ],
                    warn: '清理后的文件不可恢复，请确认这些文件无需保留。',
                    confirmText: '开始清理',
                    danger: true
                    }).then(function(ok){
                        if(ok){ runBatchClean(quickTasks, '快速清理'); }
                    });
                }, 380);
            }, hold);
        }).fail(function(){
            stage.finish(false, '扫描请求失败，请检查网络');
            setTimeout(function(){ stage.close(); layer.msg('扫描请求失败，请检查网络', {icon: 2}); }, 900);
            $btn.data('busy', false).prop('disabled', false);
        });
    }

    // 组装流水线（preview/clean）公共请求载荷
    function rfPayload(item, extra){
        return $.extend({
            app_name: item.app_name || '',
            key: item.key || '',
            name: item.name || '',
            dir: item.dir,
            type: item.type || 'other',
            description: item.description || '',
            cleanable: item.cleanable ? 1 : 0,
            strategy: item.strategy || 'manual',
            keep: item.keep || 0,
            ttl_days: item.ttl_days || 0,
            pattern: item.pattern || [],
            protected: item.protected ? 1 : 0
        }, extra || {});
    }

    // 打开批量清理进度卡（自绘浮层：进度条 + 统计 + 实时日志）
    function openCleanProgressPanel(title){
        var node = $('<div class="qc-run">'
            + '<div class="qc-run__card" role="dialog" aria-modal="true" aria-live="polite">'
            + '<div class="qc-run__head">'
            + '<span class="qc-run__ico"><i class="fa fa-trash-o"></i></span>'
            + '<div class="qc-run__title"><b></b><span>请保持页面打开，清理完成前不要关闭</span></div>'
            + '<span class="qc-run__pct">0%</span>'
            + '</div>'
            + '<div class="qc-run__stats">'
            + '<div><span>进度</span><b class="qc-run__stat">正在分析清理项…</b></div>'
            + '<div><span>已删除文件</span><b class="qc-run__files">0</b></div>'
            + '<div><span>已释放</span><b class="qc-run__free">0 B</b></div>'
            + '</div>'
            + '<div class="qc-run__bar"><i></i></div>'
            + '<div class="qc-run__log"></div>'
            + '<div class="qc-run__foot"><button type="button" class="qc-btn-cancel qc-run__close" hidden>关闭</button></div>'
            + '</div></div>');
        node.find('.qc-run__title b').text(title || '正在清理');
        qcMount(node);

        var el = {
            node: node,
            barFill: node.find('.qc-run__bar i'),
            pct: node.find('.qc-run__pct'),
            stat: node.find('.qc-run__stat'),
            files: node.find('.qc-run__files'),
            free: node.find('.qc-run__free'),
            log: node.find('.qc-run__log')
        };
        node.find('.qc-run__close').on('click', function(){ clearInterval(ticker); node.remove(); });

        var createdAt = Date.now();
        // 进度条按目标值平滑逼近：真实请求常常几十毫秒就返回，直接写百分比会 0% 后突然跳 100%
        var shown = 0;
        var target = 0;
        var ticker = setInterval(function(){
            if(!node.closest('body').length){ clearInterval(ticker); return; }
            if(shown >= target){ return; }
            shown = Math.min(target, shown + Math.max(0.5, (target - shown) * 0.22));
            el.barFill.css('width', shown.toFixed(2) + '%');
            el.pct.text(Math.round(shown) + '%');
            if(target >= 100 && shown >= 99.5){
                shown = 100;
                el.barFill.css('width', '100%');
                el.pct.text('100%');
                clearInterval(ticker);
            }
        }, 40);

        return {
            log: function(msg, type){
                var cls = type || 'info';
                var icon = '<i class="fa fa-circle-o"></i>';
                if(cls === 'done') icon = '<i class="fa fa-check-circle"></i>';
                else if(cls === 'error') icon = '<i class="fa fa-times-circle"></i>';
                else if(cls === 'warn') icon = '<i class="fa fa-exclamation-triangle"></i>';
                else if(cls === 'analyze') icon = '<i class="fa fa-search"></i>';
                else if(cls === 'dir') icon = '<i class="fa fa-folder-open-o"></i>';
                else if(cls === 'file') icon = '<i class="fa fa-trash-o"></i>';
                el.log.append($('<div class="qc-log-line"></div>').html(icon + '<span class="qc-log-text">' + esc(msg) + '</span>'));
                el.log.scrollTop(el.log[0].scrollHeight);
            },
            setStat: function(t){ el.stat.text(t); },
            elapsed: function(){ return Date.now() - createdAt; },
            setProgress: function(frac){ target = Math.max(target, Math.min(96, Number(frac) || 0)); },
            setDir: function(cur, total){ el.stat.text('已处理 ' + cur + ' / ' + total + ' 项'); },
            setFile: function(deleted, freed, total){
                el.files.text(deleted + ' 个');
                el.free.text(formatBytes(freed));
                // 执行阶段占 12%~96%，由 ticker 平滑推进，不直接写宽度
                var ratio = total > 0 ? Math.min(1, deleted / total) : 0;
                target = Math.max(target, Math.min(96, 12 + ratio * 84));
                el.log.scrollTop(el.log[0].scrollHeight);
            },
            done: function(msg, titleText, isSuccess){
                // 交给 ticker 平滑推到 100%，避免收尾瞬间跳变
                target = 100;
                node.addClass('is-done');
                node.find('.qc-run__ico').html('<i class="fa ' + (isSuccess === false ? 'fa-info' : 'fa-check') + '"></i>');
                node.find('.qc-run__title b').text(titleText || '清理完成');
                node.find('.qc-run__title span').text('可关闭窗口或稍候自动收起');
                el.stat.text(msg || '清理完成');
                node.find('.qc-run__close').prop('hidden', false);
                setTimeout(function(){
                    if(node.closest('body').length){ node.remove(); }
                    layer.msg(msg, {icon: isSuccess === false ? 0 : 1, time: 3500});
                }, 1400);
            }
        };
    }

    // 通用批量清理执行器（快速清理 / 清理选中共用）：
    // 阶段一顺序 preview 收集可清理文件；阶段二逐个 clean，实时刷新进度与文件日志
    function runBatchClean(tasks, title){
        tasks = tasks || [];
        if(!tasks.length){
            layer.msg('没有可清理的项', {icon: 6});
            return;
        }
        var panel = openCleanProgressPanel(title);
        var stat = { dirs: 0, deleted: 0, freed: 0, failures: 0 };
        var jobs = [];
        var totalFiles = 0;

        panel.log('开始分析 ' + tasks.length + ' 个清理项...', 'info');
        analyze(0);

        function analyze(i){
            if(i >= tasks.length){
                if(!jobs.length){
                    panel.log('未发现可清理的文件', 'warn');
                    finish();
                    return;
                }
                panel.log('分析完成，共 ' + totalFiles + ' 个可清理文件，开始执行清理...', 'info');
                panel.setStat('正在清理...');
                panel.setProgress(12);
                exec(0);
                return;
            }
            var item = tasks[i];
            // 分析阶段占 0%~10%，让进度条在请求前就开始走
            panel.setProgress((i / Math.max(1, tasks.length)) * 10);
            panel.log('分析：' + (item.name || item.dir), 'analyze');
            panel.setDir(i + 1, tasks.length);
            $.post(apiBase + '/preview', rfPayload(item, { path: item.path || '' }), function(res){
                if(res.code === 0){
                    var paths = (res.data.candidates || [])
                        .filter(function(c){ return c.cleanable; })
                        .map(function(c){ return c.path; });
                    if(paths.length){
                        jobs.push({ item: item, paths: paths });
                        totalFiles += paths.length;
                    }
                }
                analyze(i + 1);
            }).fail(function(){ analyze(i + 1); });
        }

        function exec(j){
            if(j >= jobs.length){ finish(); return; }
            var job = jobs[j];
            panel.log('清理目录：' + (job.item.name || job.item.dir), 'dir');
            $.post(apiBase + '/clean', rfPayload(job.item, { paths: job.paths }), function(res){
                if(res.code === 0){
                    stat.dirs++;
                    var d = res.data.deleted || 0;
                    var f = res.data.freed || 0;
                    stat.deleted += d;
                    stat.freed += f;
                    // 逐文件日志（最多展示实际删除数量的路径）
                    (job.paths || []).slice(0, d || job.paths.length).forEach(function(p){
                        panel.log('已清理：' + p, 'file');
                    });
                    panel.setFile(stat.deleted, stat.freed, totalFiles);
                } else {
                    stat.failures++;
                    panel.log('清理失败：' + (res.message || job.item.dir), 'error');
                }
                exec(j + 1);
            }).fail(function(){
                stat.failures++;
                panel.log('清理请求失败：' + (job.item.name || job.item.dir), 'error');
                exec(j + 1);
            });
        }

        function finish(){
            var summary = '处理 ' + stat.dirs + ' 个目录，删除 ' + stat.deleted + ' 个文件，释放 ' + formatBytes(stat.freed) + (stat.failures ? '，失败 ' + stat.failures + ' 项' : '');
            var empty = stat.dirs === 0 && stat.deleted === 0 && !stat.failures;
            panel.log('完成：' + summary, 'done');
            // 请求过快时窗口刚出现就结束，至少停留 500ms 让进度条走一段
            setTimeout(function(){
                panel.done(empty ? '没有找到可清理的文件' : '清理完成：' + summary, empty ? '无可清理文件' : '清理完成', !empty);
                doScan();
            }, Math.max(0, 500 - panel.elapsed()));
        }
    }
});
</script>
</body>
</html>
