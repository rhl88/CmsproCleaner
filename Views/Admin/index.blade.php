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
            max-width: 1280px;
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

        /* 批量清理进度弹窗 */
        .qc-panel {
            padding: 8px 4px 0;
        }
        .qc-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #4b5563;
            padding-bottom: 8px;
        }
        .qc-head i {
            color: #4f46e5;
        }
        .qc-counts {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 12px;
            color: #6b7280;
            padding-bottom: 8px;
            flex-wrap: wrap;
        }
        .qc-bar {
            height: 8px;
            background: #eef0f4;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .qc-bar i {
            display: block;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 4px;
            transition: width .25s ease;
        }
        .qc-log {
            height: 300px;
            overflow-y: auto;
            background: #f9fafb;
            border: 1px solid #eef0f4;
            border-radius: 8px;
            padding: 8px 10px;
            font-family: Consolas, Monaco, monospace;
            font-size: 12px;
            line-height: 1.8;
        }
        .qc-log-line {
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }
        .qc-log-line i {
            width: 14px;
            margin-top: 3px;
            flex-shrink: 0;
        }
        .qc-log-line .qc-log-text {
            color: #374151;
            word-break: break-all;
        }
        .qc-log-line i.fa-check-circle { color: #16a34a; }
        .qc-log-line i.fa-times-circle { color: #dc2626; }
        .qc-log-line i.fa-exclamation-triangle { color: #d97706; }
        .qc-log-line i.fa-search, .qc-log-line i.fa-folder-open-o { color: #4f46e5; }
        .qc-log-line i.fa-trash-o { color: #dc2626; }
        .qc-log-line i.fa-circle-o { color: #9ca3af; }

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
        .app-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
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
        var load = layer.load(1, {shade: [0.3, '#000']});
        $.post(apiBase + '/preview', {
            app_name: rf.app_name, key: rf.key, name: rf.name, dir: rf.dir,
            type: rf.type, description: rf.description, cleanable: rf.cleanable ? 1 : 0,
            strategy: rf.strategy, keep: rf.keep, ttl_days: rf.ttl_days, pattern: rf.pattern, protected: rf.protected ? 1 : 0
        }, function(res){
            layer.close(load);
            if(res.code !== 0){
                layer.msg(res.message || '预览失败', {icon: 2});
                return;
            }
            openPreviewDialog(res.data, function(paths){
                executeClean(paths, rf);
            }, dir);
        }).fail(function(){
            layer.close(load);
            layer.msg('预览请求失败', {icon: 2});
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
        var load = layer.load(1, {shade: [0.3, '#000']});
        $.post(apiBase + '/preview', rf, function(res){
            layer.close(load);
            if(res.code !== 0){
                layer.msg(res.message || '预览失败');
                return;
            }
            openPreviewDialog(res.data, function(paths){
                executeClean(paths, rf);
            }, rf.dir);
        }).fail(function(){
            layer.close(load);
            layer.msg('预览请求失败', {icon: 2});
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
                    layer.confirm('确认删除勾选的 <b>' + paths.length + '</b> 个文件吗？<br>此操作不可恢复。', {
                        icon: 3,
                        title: '清理确认',
                        shade: [0.5, '#000'],
                        shadeClose: 0,
                        closeBtn: 1,
                        btn: ['确认删除', '取消'],
                        btnAlign: 'r'
                    }, function(ci){
                        layer.close(ci);
                        layer.close(layerIndex);
                        doneCallback(paths);
                    });
                });
            }
        });
    }

    function executeClean(paths, rf){
        var load = layer.load(1, {shade: [0.3, '#000']});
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
            layer.close(load);
            if(res.code !== 0){
                layer.msg(res.message || '清理失败');
                return;
            }
            // 成功动画提示
            layer.msg(res.message, {icon: 1, time: 2500});
            doScan();
        }).fail(function(){
            layer.close(load);
            layer.msg('清理请求失败', {icon: 2});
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
        layer.confirm('快速清理将自动清理各应用按策略（保留最近 N 个 / 按天数 TTL）判定过期、且未受保护的可清理文件。<br>人工清理、受保护项及敏感目录不会自动处理。是否继续？', {
            icon: 3,
            title: '快速清理确认',
            btn: ['确认清理', '取消'],
            btnAlign: 'r',
            shade: [0.5, '#000'],
            shadeClose: 0,
            closeBtn: 1
        }, function(index){
            layer.close(index);
            runQuickClean();
        });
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
        layer.confirm('确认清理选中的 <b>' + items.length + '</b> 个清理项吗？<br>将删除各目录下按策略判定的可清理文件，此操作不可恢复。', {
            icon: 3,
            title: '清理选中确认',
            btn: ['确认清理', '取消'],
            btnAlign: 'r',
            shade: [0.5, '#000'],
            shadeClose: 0,
            closeBtn: 1
        }, function(ci){
            layer.close(ci);
            runBatchClean(items, '清理选中');
        });
    });

    // ---- 快速清理：扫描 → 收集按策略自动清理项 → 交予批量执行器 ----
    function runQuickClean(){
        var loadTmp = layer.load(1, {shade: [0.3, '#000'], shadeClose: 0});
        $.post(apiBase + '/scan', function(res){
            layer.close(loadTmp);
            if(res.code !== 0){
                layer.msg(res.message || '扫描失败', {icon: 2});
                return;
            }
            // 仅收集按策略自动清理的项（排除人工/受保护及敏感的系统目录）
            var quickTasks = [];
            res.data.groups.forEach(function(g){
                g.items.forEach(function(item){
                    if(item.exists && !item.protected && item.strategy !== 'protected'
                        && (item.strategy === 'ttl' || item.strategy === 'keep_latest')
                        && item.cleanable !== false){
                        quickTasks.push(item);
                    }
                });
            });
            if(!quickTasks.length){
                layer.msg('没有可自动快速清理的文件', {icon: 6});
                return;
            }
            runBatchClean(quickTasks, '快速清理');
        }).fail(function(){
            layer.close(loadTmp);
            layer.msg('扫描请求失败，请检查网络', {icon: 2});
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

    // 进度弹窗当前句柄
    var qcEl = null;
    // 打开批量清理进度弹窗（进度条 + 实时文件日志）
    function openCleanProgressPanel(title){
        var html = '<div class="qc-panel">'
            + '<div class="qc-head"><i class="fa fa-refresh fa-spin"></i> <span id="qcStat">正在分析清理项...</span></div>'
            + '<div class="qc-counts"><span id="qcDirCount">已处理 0 项</span><span id="qcFileCount">删除 0 个文件 · 释放 0 B</span></div>'
            + '<div class="qc-bar"><i id="qcBarFill"></i></div>'
            + '<div class="qc-log" id="qcLog"></div>'
            + '</div>';
        var index = layer.open({
            type: 1,
            title: '<i class="fa fa-trash"></i> ' + title,
            area: ['720px', '460px'],
            content: html,
            shade: [0.5, '#000'],
            shadeClose: 0,
            closeBtn: 1,
            skin: 'qc-dialog',
            success: function(layero){
                qcEl = {
                    stat: layero.find('#qcStat'),
                    dirCount: layero.find('#qcDirCount'),
                    fileCount: layero.find('#qcFileCount'),
                    barFill: layero.find('#qcBarFill'),
                    log: layero.find('#qcLog')
                };
            }
        });
        return {
            log: function(msg, type){
                if(!qcEl || !qcEl.log) return;
                var cls = type || 'info';
                var icon = '<i class="fa fa-circle-o"></i>';
                if(cls === 'done') icon = '<i class="fa fa-check-circle"></i>';
                else if(cls === 'error') icon = '<i class="fa fa-times-circle"></i>';
                else if(cls === 'warn') icon = '<i class="fa fa-exclamation-triangle"></i>';
                else if(cls === 'analyze') icon = '<i class="fa fa-search"></i>';
                else if(cls === 'dir') icon = '<i class="fa fa-folder-open-o"></i>';
                else if(cls === 'file') icon = '<i class="fa fa-trash-o"></i>';
                var line = $('<div class="qc-log-line"></div>').html(icon + '<span class="qc-log-text">' + esc(msg) + '</span>');
                qcEl.log.append(line);
                qcEl.log.scrollTop(qcEl.log[0].scrollHeight);
            },
            setStat: function(t){ if(qcEl && qcEl.stat) qcEl.stat.text(t); },
            setDir: function(cur, total){ if(qcEl && qcEl.dirCount) qcEl.dirCount.text('已处理 ' + cur + ' / ' + total + ' 项'); },
            setFile: function(deleted, freed, total){
                if(!qcEl) return;
                if(qcEl.fileCount) qcEl.fileCount.text('删除 ' + deleted + ' 个文件 · 释放 ' + formatBytes(freed));
                var pct = total > 0 ? Math.min(100, Math.round((deleted / total) * 100)) : 0;
                if(qcEl.barFill) qcEl.barFill.css('width', pct + '%');
                if(qcEl.log) qcEl.log.scrollTop(qcEl.log[0].scrollHeight);
            },
            done: function(msg){
                setTimeout(function(){
                    layer.close(index);
                    layer.msg(msg, {icon: 1, time: 3500});
                }, 400);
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
                exec(0);
                return;
            }
            var item = tasks[i];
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
            panel.log('完成：处理 ' + stat.dirs + ' 个目录，删除 ' + stat.deleted + ' 个文件，释放 ' + formatBytes(stat.freed) + (stat.failures ? '，失败 ' + stat.failures + ' 项' : ''), 'done');
            panel.done('清理完成：处理 ' + stat.dirs + ' 个目录，删除 ' + stat.deleted + ' 个文件，释放 ' + formatBytes(stat.freed) + (stat.failures ? '，失败 ' + stat.failures + ' 项' : ''));
            doScan();
        }
    }
});
</script>
</body>
</html>
