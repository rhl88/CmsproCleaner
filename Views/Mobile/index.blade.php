@php
    $icons = asset('apps/cmspro.webos/images/webos-mobile-icons.svg');
    /* 外壳运行时版本取文件 mtime：外壳修复后所有已适配应用立即拿到新脚本，不被浏览器缓存挡住 */
    $wmAsset = (string) (@filemtime(base_path('public/apps/cmspro.webos/js/webos-mobile.js')) ?: '2.3.85');
@endphp
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f4f7fa">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>清理助手 · CmsPro</title>
    {{-- 外壳主题参数优先：CSS 前应用主题色与浅/深色，避免 iframe 首屏闪烁 --}}
    <script src="{{ asset('apps/cmspro.webos/js/webos-theme-init.js') }}?v={{ $wmAsset }}"></script>
    <link rel="stylesheet" href="{{ asset('apps/cmspro.webos/css/webos-mobile.css') }}?v={{ $wmAsset }}">
    <style>
        html,body{margin:0;padding:0;min-height:100%;background:var(--wm-canvas);-webkit-font-smoothing:antialiased}
        [hidden]{display:none !important}
        /* 清理助手 · 移动端页面样式（只使用 wm-* 组件能力与设计令牌） */
        .clr-body{padding:12px 16px calc(var(--wm-safe-b) + 96px)}
        @media (min-width:768px){
            .clr-body{max-width:860px;margin:0 auto;padding:20px 24px calc(var(--wm-safe-b) + 100px)}
        }

        /* 顶部状态卡 */
        .clr-hero{
            position:relative;overflow:hidden;border-radius:22px;padding:15px 16px 16px;color:#e8f1fb;
            background:
                radial-gradient(125% 130% at 100% 0%,rgba(var(--wm-primary-rgb),.30),transparent 56%),
                linear-gradient(160deg,#0f2b45 0%,#0b1e33 58%,#081625 100%);
            box-shadow:0 22px 44px -34px rgba(8,22,36,.95),inset 0 1px 0 rgba(255,255,255,.06);
        }
        .clr-hero__glow{position:absolute;right:-64px;top:-74px;width:200px;height:200px;border-radius:50%;
            background:radial-gradient(circle,rgba(var(--wm-primary-rgb),.30),rgba(var(--wm-primary-rgb),0) 70%);pointer-events:none}
        .clr-hero__grid{position:absolute;inset:0;opacity:.10;pointer-events:none;
            background-image:linear-gradient(rgba(255,255,255,.10) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.10) 1px,transparent 1px);
            background-size:28px 28px;mask-image:linear-gradient(180deg,rgba(0,0,0,.75),transparent 76%)}
        .clr-hero__top{position:relative;display:flex;align-items:center;justify-content:space-between;gap:10px}
        .clr-hero__brand{display:inline-flex;align-items:center;gap:7px;font-size:9.5px;letter-spacing:.16em;
            text-transform:uppercase;color:rgba(203,224,246,.5);white-space:nowrap;overflow:hidden}
        .clr-hero__brand svg{width:14px;height:14px;color:var(--wm-primary-soft);flex:none}
        .clr-pill-dark{background:rgba(147,197,253,.12);color:#c5defc;border:1px solid rgba(147,197,253,.2);height:22px;font-size:10px}
        .clr-pill-dark.is-warn{background:rgba(251,146,60,.14);color:#fdba74;border-color:rgba(251,146,60,.22)}
        .clr-pill-dark.is-ok{background:rgba(52,211,153,.12);color:#6ee7b7;border-color:rgba(52,211,153,.22)}
        .clr-pill-dark.is-live i{animation:clr-blink 1.05s ease-in-out infinite}
        @keyframes clr-blink{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.3;transform:scale(.72)}}
        .clr-hero__label{position:relative;margin-top:18px;font-size:10.5px;letter-spacing:.06em;color:rgba(198,222,247,.55)}
        .clr-hero__free{position:relative;display:flex;align-items:flex-end;gap:9px;margin-top:5px}
        .clr-hero__free b{font-size:min(11vw,40px);line-height:.95;font-weight:600;letter-spacing:-.04em;
            font-variant-numeric:tabular-nums;color:#fff}
        .clr-hero__free em{font-style:normal;padding-bottom:4px;font-size:11px;color:rgba(198,222,247,.55);
            font-variant-numeric:tabular-nums;white-space:nowrap}
        .clr-hero__meta{position:relative;margin-top:9px;font-size:11px;line-height:1.55;color:rgba(198,222,247,.5)}
        .clr-hero__meta b{color:#cfe4fb;font-weight:600;font-variant-numeric:tabular-nums}
        .clr-hero__time{color:rgba(198,222,247,.38);font-variant-numeric:tabular-nums}
        .clr-hero__actions{position:relative;display:flex;gap:8px;margin-top:16px}
        .clr-hero__actions .wm-btn{height:42px;font-size:13px;border-radius:12px}
        .clr-btn-solid{flex:1.2;background:#f2f8ff;color:#0d2d4d;font-weight:600;box-shadow:0 8px 18px -12px rgba(0,0,0,.7)}
        .clr-btn-solid:active{background:#dfeeff}
        .clr-btn-glass{flex:1;background:rgba(255,255,255,.07);color:#dbebfc;border:1px solid rgba(255,255,255,.14)}
        .clr-btn-glass:active{background:rgba(255,255,255,.13)}
        .clr-btn-solid.is-loading svg{animation:clr-spin .9s linear infinite}
        @keyframes clr-spin{to{transform:rotate(360deg)}}
        @media (min-width:768px){
            .clr-hero__actions .wm-btn{flex:0 0 auto;padding:0 26px}
        }

        /* 指标条（单卡四列，细线分栏） */
        .clr-metrics{display:grid;grid-template-columns:repeat(4,1fr);margin-top:10px;padding:11px 2px 12px;
            background:#fff;border:1px solid var(--wm-line);border-radius:16px;box-shadow:var(--wm-shadow-1)}
        .clr-metric{position:relative;min-width:0;padding:0 6px;text-align:center}
        .clr-metric+.clr-metric::before{content:"";position:absolute;left:0;top:12px;bottom:12px;width:1px;background:var(--wm-line-2)}
        .clr-metric span{display:block;font-size:10px;color:var(--wm-muted);white-space:nowrap;letter-spacing:.01em}
        .clr-metric b{display:block;margin-top:5px;font-size:17px;line-height:1.1;font-weight:600;letter-spacing:-.02em;
            font-variant-numeric:tabular-nums;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-metric b.is-size{font-size:13px;padding-top:2px;letter-spacing:-.01em}
        .clr-metric.is-accent b{color:var(--wm-primary-ink)}
        @media (max-width:374px){
            .clr-metric span{font-size:9px}
            .clr-metric b{font-size:15px}
            .clr-metric b.is-size{font-size:12px}
        }

        /* 筛选行 */
        .clr-filter{display:flex;align-items:center;gap:8px;margin:14px 0 10px}
        .clr-filter .wm-chips{flex:1;min-width:0;gap:6px}
        .clr-filter .wm-chip{height:29px;padding:0 11px;font-size:11.5px;background:#fff;
            border:1px solid var(--wm-line);color:var(--wm-ink-3)}
        .clr-filter .wm-chip.is-active{background:var(--wm-primary-soft);border-color:transparent;
            color:var(--wm-primary-ink);font-weight:600}
        .clr-filter .wm-chip b{font-weight:600;opacity:.62}
        .clr-allcheck{display:inline-flex;align-items:center;gap:6px;flex:none;font-size:11px;
            color:var(--wm-ink-3);white-space:nowrap}

        /* 复选框（原生控件自定义外观，触控区 44×44） */
        .clr-cb{
            -webkit-appearance:none;appearance:none;width:20px;height:20px;margin:0;flex:none;border-radius:6px;
            border:1.5px solid #cfd8e3;background:#fff;position:relative;
            transition:background-color .16s var(--wm-ease),border-color .16s,box-shadow .16s;
        }
        .clr-cb:checked{background:var(--wm-primary);border-color:var(--wm-primary);
            box-shadow:0 3px 8px -3px rgba(var(--wm-primary-rgb),.7)}
        .clr-cb:checked::after{content:"";position:absolute;left:5.5px;top:1.5px;width:5px;height:10px;
            border:2px solid #fff;border-top:0;border-left:0;transform:rotate(40deg)}
        .clr-cb:disabled{opacity:.4;background:#f4f7fa}

        /* 应用卡片 */
        .clr-card{position:relative;background:#fff;border:1px solid var(--wm-line);border-radius:16px;
            box-shadow:0 1px 2px rgba(16,24,40,.03);overflow:hidden;transition:box-shadow .22s var(--wm-ease),border-color .22s}
        .clr-card+.clr-card{margin-top:10px}
        .clr-card.is-open{border-color:#dfe7f1;box-shadow:0 14px 30px -26px rgba(15,23,42,.55)}
        .clr-card__head{display:flex;align-items:center;gap:11px;width:100%;min-height:60px;padding:12px 13px;
            border:0;background:transparent;text-align:left;font-family:inherit;cursor:pointer}
        .clr-card__head:active{background:#fafcfe}
        .clr-icon{width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;
            flex:none;background:transparent;color:#94a3b8;overflow:hidden}
        .clr-icon.is-img{border-radius:10px}
        .clr-icon img{width:100%;height:100%;object-fit:cover;border-radius:10px}
        .clr-icon svg{width:20px;height:20px}
        .clr-card__name{flex:1;min-width:0}
        .clr-card__name b{display:block;font-size:14px;font-weight:600;letter-spacing:-.01em;
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-card__name span{display:block;margin-top:3px;font-size:10.5px;color:var(--wm-muted);
            font-variant-numeric:tabular-nums;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-card__name span i{font-style:normal;color:#c3cedb;margin:0 4px}
        .clr-badge{display:inline-flex;align-items:center;gap:4px;height:20px;padding:0 7px;border-radius:6px;
            flex:none;font-size:10px;font-weight:500;letter-spacing:.01em}
        .clr-badge::before{content:"";width:4px;height:4px;border-radius:50%;background:currentColor;opacity:.9}
        .clr-badge.is-ok{background:#effaf3;color:#0f8a56}
        .clr-badge.is-warn{background:#fff8ed;color:#b4530f}
        .clr-badge.is-danger{background:#fef2f2;color:#dc2626}
        .clr-badge.is-gray{background:#f6f8fb;color:#8290a3}
        .clr-chev{width:14px;height:14px;color:#c3cedb;flex:none;transition:transform .22s var(--wm-ease)}
        .clr-card.is-open .clr-chev{transform:rotate(90deg)}
        .clr-card__body{display:none;padding:0 13px}
        .clr-card.is-open .clr-card__body{display:block}
        .clr-sum{display:grid;grid-template-columns:repeat(3,1fr);padding:10px 0 11px;border-top:1px solid var(--wm-line-2)}
        .clr-sum div{min-width:0;padding:0 11px}
        .clr-sum div:first-child{padding-left:1px}
        .clr-sum div+div{border-left:1px solid var(--wm-line-2)}
        .clr-sum span{display:block;font-size:10px;color:var(--wm-muted)}
        .clr-sum b{display:block;margin-top:3px;font-size:14px;font-weight:600;letter-spacing:-.01em;
            font-variant-numeric:tabular-nums;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-sum b.is-blue{color:var(--wm-primary-ink)}

        /* 清理项 */
        .clr-item{display:flex;align-items:flex-start;gap:6px;padding:11px 0;border-top:1px solid var(--wm-line-2)}
        .clr-check{display:inline-flex;align-items:center;justify-content:center;width:30px;height:20px;
            flex:none;align-self:flex-start;margin-left:-6px;cursor:pointer}
        .clr-item__main{flex:1;min-width:0;display:block;padding:0;border:0;background:transparent;
            text-align:left;font-family:inherit;cursor:pointer}
        .clr-item__title{display:block;font-size:13px;font-weight:600;color:var(--wm-ink);letter-spacing:-.005em;
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-item__path{display:block;margin-top:2px;font-size:10px;line-height:1.5;color:#a9b6c6;
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
            font-family:ui-monospace,SFMono-Regular,Consolas,Monaco,monospace}
        .clr-item__meta{display:flex;align-items:center;flex-wrap:wrap;gap:4px 5px;margin-top:5px;
            font-size:10.5px;color:var(--wm-ink-3);font-variant-numeric:tabular-nums}
        .clr-item__meta i{font-style:normal;color:#cbd5e1}
        .clr-tag{display:inline-flex;align-items:center;height:18px;padding:0 6px;border-radius:5px;
            font-size:9.5px;font-weight:500;background:#f5f8fb;color:#6b7c90}
        .clr-tag.is-warn{background:#fff8ed;color:#b4530f}
        .clr-tag.is-lock{background:#f7f3ff;color:#7c3aed}
        .clr-item__more{width:16px;height:16px;margin-top:3px;flex:none;color:#c3cedb}
        .clr-item__more svg{width:16px;height:16px;display:block}

        /* 底部批量操作栏 */
        .clr-bar{position:fixed;left:0;right:0;bottom:0;z-index:60;display:flex;align-items:center;gap:12px;
            padding:10px 16px calc(10px + var(--wm-safe-b));background:rgba(255,255,255,.94);
            border-top:1px solid var(--wm-line-2);box-shadow:0 -12px 30px -26px rgba(15,23,42,.6);
            backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
        .clr-bar__text{flex:1;min-width:0;font-size:11px;color:var(--wm-ink-3);line-height:1.4}
        .clr-bar__text b{font-size:14px;color:var(--wm-ink);font-variant-numeric:tabular-nums;margin:0 2px}
        .clr-bar__text em{font-style:normal}
        .clr-bar .wm-btn{height:42px;padding:0 16px;font-size:13px;flex:none}

        /* 文件预览面板 */
        .clr-pv__sum{padding:11px 18px;font-size:11px;line-height:1.6;color:var(--wm-ink-3);background:#fff;
            border-bottom:1px solid var(--wm-line-2)}
        .clr-pv__sum b{color:var(--wm-ink);font-variant-numeric:tabular-nums}
        .clr-pv__all{display:flex;align-items:center;gap:8px;height:46px;padding:0 18px;background:#fbfcfe;
            border-bottom:1px solid var(--wm-line-2);font-size:12px;color:var(--wm-ink-2)}
        .clr-file{display:flex;align-items:flex-start;gap:10px;min-height:52px;padding:10px 18px;background:#fff;
            border-bottom:1px solid var(--wm-line-2)}
        .clr-file input{margin-top:1px}
        .clr-file__body{flex:1;min-width:0}
        .clr-file__body b{display:block;font-size:12.5px;font-weight:500;color:var(--wm-ink);line-height:1.5;word-break:break-all}
        .clr-file__body span{display:block;margin-top:2px;font-size:10px;color:#a9b6c6;line-height:1.5;word-break:break-all}
        .clr-file.is-off{opacity:.5}

        /* 批量清理进度 */
        .clr-prog{position:fixed;inset:0;z-index:150;display:flex;align-items:center;justify-content:center;padding:24px;
            background:rgba(5,14,24,.72);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
            opacity:0;visibility:hidden;transition:opacity .24s var(--wm-ease),visibility .24s}
        .clr-prog.is-open{opacity:1;visibility:visible}
        .clr-prog__card{width:100%;max-width:332px;padding:22px 18px 17px;border-radius:20px;background:#fff;
            box-shadow:0 30px 60px -30px rgba(0,0,0,.55);text-align:center}
        .clr-prog__ring{width:50px;height:50px;margin:0 auto 13px;border-radius:50%;display:flex;align-items:center;
            justify-content:center;background:var(--wm-primary-soft);color:var(--wm-primary-ink);position:relative}
        .clr-prog__ring svg{width:23px;height:23px}
        .clr-prog__ring::after{content:"";position:absolute;inset:-5px;border-radius:50%;
            border:2px solid rgba(var(--wm-primary-rgb),.16);border-top-color:var(--wm-primary);animation:clr-spin 1s linear infinite}
        .clr-prog.is-ok .clr-prog__ring{background:#ecfdf5;color:#047857}
        .clr-prog.is-fail .clr-prog__ring{background:var(--wm-danger-soft);color:#dc2626}
        .clr-prog.is-ok .clr-prog__ring::after,.clr-prog.is-fail .clr-prog__ring::after{display:none}
        .clr-prog__title{font-size:15px;font-weight:600;letter-spacing:-.01em}
        .clr-prog__sub{margin-top:4px;font-size:11px;color:var(--wm-muted);min-height:16px}
        .clr-prog__bar{height:6px;margin-top:15px;border-radius:99px;background:#eef2f6;overflow:hidden}
        .clr-prog__bar i{display:block;height:100%;width:0;border-radius:99px;
            background:linear-gradient(90deg,#60a5fa,#2563eb)}
        .clr-prog__pct{margin-top:7px;font-size:10.5px;color:var(--wm-muted);font-variant-numeric:tabular-nums}
        .clr-prog__log{margin-top:11px;padding:9px 10px;border-radius:10px;background:#f7f9fc;font-size:10px;
            line-height:1.65;color:var(--wm-ink-3);text-align:left;max-height:76px;overflow:auto;word-break:break-all}
        .clr-prog__hint{margin-top:10px;font-size:10px;color:#b45309;line-height:1.5}

        /* 扫描态：hero 底部流动条 + 列表忙碌 + 卡片入场 */
        .clr-scanline{position:relative;height:0;margin-top:0;overflow:hidden;border-radius:99px;
            background:rgba(147,197,253,.3);opacity:0;
            transition:height .2s var(--wm-ease),margin-top .2s var(--wm-ease),opacity .2s var(--wm-ease)}
        .clr-scanline.is-on{height:3px;margin-top:12px;opacity:1}
        .clr-scanline i{position:absolute;top:0;bottom:0;left:0;width:45%;
            background:linear-gradient(90deg,rgba(191,219,254,0),#e0efff 45%,#93c5fd 62%,rgba(191,219,254,0));
            animation:clr-sweep 1.15s cubic-bezier(.45,0,.3,1) infinite}
        @keyframes clr-sweep{from{transform:translateX(-120%)}to{transform:translateX(240%)}}
        .clr-hero__free b.is-scan{font-size:24px;letter-spacing:0;color:rgba(232,241,251,.9)}
        #list{transition:opacity .24s var(--wm-ease)}
        #list.is-busy{opacity:.55;pointer-events:none}
        .clr-metrics{transition:opacity .24s var(--wm-ease)}
        .clr-metrics.is-busy{opacity:.6}
        .clr-card{animation:clr-rise .3s var(--wm-ease) both}
        @keyframes clr-rise{from{opacity:0;transform:translateY(7px)}to{opacity:1;transform:none}}

        .clr-skeleton{display:flex;align-items:center;gap:12px;margin-top:10px;padding:14px;border-radius:16px;
            background:#fff;box-shadow:0 14px 28px -26px rgba(15,23,42,.55)}
        .clr-skeleton__ico{width:38px;height:38px;border-radius:11px;flex:none}
        .clr-skeleton__body{flex:1;min-width:0;display:grid;gap:8px}
        .clr-skeleton__t1{height:11px;width:52%;border-radius:6px}
        .clr-skeleton__t2{height:9px;width:78%;border-radius:6px}
        html[data-wm-scheme="dark"] .clr-skeleton{background:var(--wm-paper)}
        .clr-foot{margin:18px 0 0;text-align:center;font-size:10px;line-height:1.7;color:#b6c2d1}
        .clr-foot a{color:#94a3b8;text-decoration:none}

        /* 深色：跟随 WebOS 外壳（webos-theme-init.js 写入 data-wm-scheme） */
        html[data-wm-scheme="dark"],html[data-wm-scheme="dark"] body{background:var(--wm-canvas);color:var(--wm-ink)}
        html[data-wm-scheme="dark"] .clr-metrics,
        html[data-wm-scheme="dark"] .clr-filter .wm-chip,
        html[data-wm-scheme="dark"] .clr-cb,
        html[data-wm-scheme="dark"] .clr-card,
        html[data-wm-scheme="dark"] .clr-pv__sum,
        html[data-wm-scheme="dark"] .clr-pv__all,
        html[data-wm-scheme="dark"] .clr-file,
        html[data-wm-scheme="dark"] .clr-prog__card{background:var(--wm-paper);border-color:var(--wm-line);color:var(--wm-ink)}
        html[data-wm-scheme="dark"] .clr-card__head:active,
        html[data-wm-scheme="dark"] .clr-cb:disabled,
        html[data-wm-scheme="dark"] .clr-prog__bar,
        html[data-wm-scheme="dark"] .clr-prog__log{background:var(--wm-line-2)}
        html[data-wm-scheme="dark"] .clr-tag{background:var(--wm-line-2);color:var(--wm-ink-3)}
        html[data-wm-scheme="dark"] .clr-tag.is-warn,
        html[data-wm-scheme="dark"] .clr-badge.is-warn{background:#2a2116;color:#fbbf24}
        html[data-wm-scheme="dark"] .clr-card.is-open{border-color:var(--wm-line);box-shadow:0 14px 30px -26px rgba(0,0,0,.9)}
        html[data-wm-scheme="dark"] .clr-foot{color:var(--wm-muted)}
        html[data-wm-scheme="dark"] .clr-foot a{color:var(--wm-ink-3)}
    </style>
</head>
<body>
<div class="wm-page">
    <div class="wm-navbar">
        <button type="button" class="wm-navbar__btn" id="btnExit" aria-label="返回桌面">
            <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-back"/></svg>
        </button>
        <div class="wm-navbar__title">清理助手</div>
        <a class="wm-navbar__btn" href="{{ url('/admin/cmspro/cleaner') }}" target="_blank" rel="noopener" aria-label="桌面版">
            <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-monitor"/></svg>
        </a>
    </div>

    <div class="wm-page__body clr-body">
        <section class="clr-hero" aria-label="清理概览">
            <div class="clr-hero__glow"></div>
            <div class="clr-hero__grid"></div>
            <div class="clr-hero__top">
                <span class="clr-hero__brand">
                    <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-shield"/></svg>
                    CMS PRO · STORAGE CLEANER
                </span>
                <span class="wm-pill clr-pill-dark" id="heroPill"><i></i>待扫描</span>
            </div>
            <div class="clr-hero__label">可清理释放</div>
            <div class="clr-hero__free">
                <b id="heroFree">0 B</b>
                <em id="heroNote">共 0 项</em>
            </div>
            <div class="clr-hero__meta" id="heroMeta">点击扫描，检查各应用声明的运行时文件</div>
            <div class="clr-hero__actions">
                <button type="button" class="wm-btn clr-btn-solid" id="btnScan">
                    <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-refresh"/></svg>
                    <span>立即扫描</span>
                </button>
                <button type="button" class="wm-btn clr-btn-glass" id="btnQuick" hidden>
                    <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-spark"/></svg>
                    <span>快速清理</span>
                </button>
            </div>
            <div class="clr-scanline" id="heroScan" aria-hidden="true"><i></i></div>
        </section>

        <div class="clr-metrics" aria-label="清理统计">
            <div class="clr-metric"><span>扫描应用</span><b id="statApp">0</b></div>
            <div class="clr-metric"><span>声明项</span><b id="statItem">0</b></div>
            <div class="clr-metric"><span>已存在</span><b id="statExist">0</b></div>
            <div class="clr-metric is-accent"><span>可清理占用</span><b class="is-size" id="statSize">0 B</b></div>
        </div>

        <div class="clr-filter">
            <div class="wm-chips" id="chips">
                <button type="button" class="wm-chip is-active" data-filter="all">全部 <b>0</b></button>
                <button type="button" class="wm-chip" data-filter="risk">待清理 <b>0</b></button>
                <button type="button" class="wm-chip" data-filter="protected">受保护 <b>0</b></button>
            </div>
            <label class="clr-allcheck">
                <input type="checkbox" class="clr-cb" id="cbAllApp"> 全选可清理
            </label>
        </div>

        <div id="list">
            <div class="clr-skeleton">
                <span class="clr-skeleton__ico wm-skeleton"></span>
                <div class="clr-skeleton__body">
                    <span class="clr-skeleton__t1 wm-skeleton"></span>
                    <span class="clr-skeleton__t2 wm-skeleton"></span>
                </div>
            </div>
            <div class="clr-skeleton">
                <span class="clr-skeleton__ico wm-skeleton"></span>
                <div class="clr-skeleton__body">
                    <span class="clr-skeleton__t1 wm-skeleton"></span>
                    <span class="clr-skeleton__t2 wm-skeleton"></span>
                </div>
            </div>
            <div class="clr-skeleton">
                <span class="clr-skeleton__ico wm-skeleton"></span>
                <div class="clr-skeleton__body">
                    <span class="clr-skeleton__t1 wm-skeleton"></span>
                    <span class="clr-skeleton__t2 wm-skeleton"></span>
                </div>
            </div>
        </div>

        <div class="wm-empty" id="empty" hidden>
            <div class="wm-empty__icon">
                <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-check"/></svg>
            </div>
            <b>没有匹配的清理项</b>
            <p>暂无运行时文件声明，或当前筛选条件下没有内容。</p>
        </div>

        <p class="clr-foot">
            CmsPro Cleaner · 移动端<br>
            <a href="{{ url('/admin/cmspro/cleaner') }}">在桌面版打开清理助手</a>
        </p>
    </div>
</div>

<div class="clr-bar" id="selBar" hidden>
    <div class="clr-bar__text">
        已选 <b id="barCount">0</b> 项
        <em id="barSize">共 0 B</em>
    </div>
    <button type="button" class="wm-btn wm-btn--primary" id="btnBatch">
        <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-trash"/></svg>
        <span>清理选中</span>
    </button>
</div>

<script>window.WM_ASSETS = { icons: @json($icons) };</script>
<script src="{{ asset('apps/cmspro.webos/js/webos-mobile.js') }}?v={{ $wmAsset }}"></script>
<script>
(function () {
    var API = '/admin/cmspro/cleaner/api';
    var CAN_CLEAN = @json($canClean);
    var ICONS = window.WM_ASSETS.icons;
    var meta = document.querySelector('meta[name="csrf-token"]');
    var CSRF = meta ? meta.getAttribute('content') : '';

    var state = {
        groups: [],
        filter: 'all',
        open: {},
        items: {},
        selected: {},
        pv: null,
        pvSel: {},
        pvItem: null,
        scanning: false
    };

    var STRATEGY = {
        keep_latest: '保留最近',
        ttl: '按天数清理',
        manual: '人工清理',
        protected: '受保护'
    };

    function esc(s) { return WM.esc(s); }
    function $(id) { return document.getElementById(id); }
    function icon(name, cls) { return WM.icon(name, cls || 'wm-ico'); }

    /* ---------------- 请求 ---------------- */
    function req(path, data) {
        return fetch(API + path, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify(data || {}),
            credentials: 'same-origin',
            cache: 'no-store'
        }).then(function (response) {
            if (response.status === 419 || response.status === 401) {
                var auth = new Error('登录状态已失效，请刷新页面后重试');
                auth.fatal = true;
                throw auth;
            }
            return response.json().catch(function () {
                throw new Error('服务返回异常（HTTP ' + response.status + '）');
            });
        }).then(function (res) {
            if (!res || typeof res !== 'object') { throw new Error('服务返回异常'); }
            if (res.code !== 0) {
                var apiError = new Error(res.message || '操作失败');
                apiError.apiCode = res.code;
                throw apiError;
            }
            return res;
        });
    }

    /* ---------------- 工具函数 ---------------- */
    function fmtSize(b) {
        b = Number(b) || 0;
        if (b <= 0) { return '0 B'; }
        if (b >= 1073741824) { return parseFloat((b / 1073741824).toFixed(2)) + ' GB'; }
        if (b >= 1048576) { return parseFloat((b / 1048576).toFixed(2)) + ' MB'; }
        if (b >= 1024) { return parseFloat((b / 1024).toFixed(1)) + ' KB'; }
        return b + ' B';
    }

    function isProtected(item) { return !!item.protected || item.strategy === 'protected'; }
    function isCleanable(item) { return !!item.exists && !isProtected(item); }

    function appIcon(group) {
        if (group.app_icon_url) {
            return '<span class="clr-icon is-img"><img src="' + esc(group.app_icon_url) + '" alt="" data-fb="1"></span>';
        }
        var name = 'grid';
        if (group.app_dir === 'system') { name = 'gear'; }
        else if (group.app_dir === 'storage') { name = 'folder'; }
        return '<span class="clr-icon">' + icon(name) + '</span>';
    }

    function rf(item, extra) {
        var base = {
            app_name: item.app_name || '',
            key: item.key || '',
            name: item.name || '',
            dir: item.dir || '',
            type: item.type || 'other',
            description: item.description || '',
            cleanable: item.cleanable ? 1 : 0,
            strategy: item.strategy || 'manual',
            keep: item.keep || 0,
            ttl_days: item.ttl_days || 0,
            pattern: item.pattern || [],
            protected: item.protected ? 1 : 0
        };
        if (extra) { Object.keys(extra).forEach(function (k) { base[k] = extra[k]; }); }
        return base;
    }

    /* ---------------- 状态与指标 ---------------- */
    function setPill(text, tone) {
        var pill = $('heroPill');
        pill.className = 'wm-pill clr-pill-dark' + (tone === 'warn' ? ' is-warn' : (tone === 'ok' ? ' is-ok' : ''));
        pill.innerHTML = '<i></i>' + esc(text);
    }

    function summaryOf(groups) {
        var total = 0, exist = 0, cleanCount = 0, cleanSize = 0, allSize = 0;
        groups.forEach(function (g) {
            (g.items || []).forEach(function (item) {
                total++;
                if (item.exists) {
                    exist++;
                    allSize += item.size || 0;
                    if (isCleanable(item)) {
                        cleanCount++;
                        cleanSize += item.size || 0;
                    }
                }
            });
        });
        return { total: total, exist: exist, cleanCount: cleanCount, cleanSize: cleanSize, allSize: allSize };
    }

    function renderSummary() {
        var sum = summaryOf(state.groups);
        $('statApp').textContent = state.groups.length;
        $('statItem').textContent = sum.total;
        $('statExist').textContent = sum.exist;
        $('statSize').textContent = fmtSize(sum.cleanSize);
        $('heroFree').textContent = fmtSize(sum.cleanSize);
        $('heroFree').classList.remove('is-scan');
        $('heroNote').textContent = '共 ' + sum.cleanCount + ' 项';

        if (sum.cleanCount === 0) {
            setPill('系统干净', 'ok');
            $('heroMeta').innerHTML = '未发现需要清理的垃圾文件';
        } else {
            setPill(sum.cleanSize > 100 * 1024 * 1024 ? '建议清理' : '存在可清理项', 'warn');
            $('heroMeta').innerHTML = '共 <b>' + sum.cleanCount + '</b> 项可清理，涉及 ' + sum.exist + ' 个已存在目录';
        }
    }

    function renderChips() {
        var sum = summaryOf(state.groups);
        var protectedCount = 0;
        state.groups.forEach(function (g) {
            (g.items || []).forEach(function (item) { if (isProtected(item)) { protectedCount++; } });
        });
        var map = { all: sum.total, risk: sum.cleanCount, protected: protectedCount };
        Array.prototype.forEach.call($('chips').children, function (chip) {
            var key = chip.getAttribute('data-filter');
            chip.classList.toggle('is-active', key === state.filter);
            var b = chip.querySelector('b');
            if (b) { b.textContent = map[key] || 0; }
        });
    }

    /* ---------------- 列表渲染 ---------------- */
    function visibleItems(group) {
        return (group.items || []).filter(function (item) {
            if (state.filter === 'risk') { return isCleanable(item); }
            if (state.filter === 'protected') { return isProtected(item); }
            return true;
        });
    }

    function renderList() {
        var wrap = $('list');
        var groups = [];
        state.items = {};
        state.groups.forEach(function (group, idx) {
            (group.items || []).forEach(function (item) { state.items[item.dir] = item; });
            if (visibleItems(group).length) { groups.push({ group: group, idx: idx }); }
        });

        if (!groups.length) {
            wrap.innerHTML = '';
            $('empty').hidden = false;
            updateBar();
            return;
        }
        $('empty').hidden = true;

        if (Object.keys(state.open).length === 0) {
            for (var i = 0; i < groups.length; i++) {
                if (visibleItems(groups[i].group).some(isCleanable)) { state.open[groups[i].idx] = true; break; }
            }
        }

        wrap.innerHTML = groups.map(function (entry) { return cardHtml(entry.group, entry.idx); }).join('');

        Array.prototype.forEach.call(wrap.querySelectorAll('img[data-fb]'), function (img) {
            img.addEventListener('error', function () {
                var holder = img.parentNode;
                if (holder) { holder.innerHTML = icon('grid'); }
            });
        });

        updateBar();
    }

    function cardHtml(group, idx) {
        var items = visibleItems(group);
        var existCount = (group.items || []).filter(function (i) { return i.exists; }).length;
        var cleanSize = 0, cleanCount = 0;
        (group.items || []).forEach(function (i) {
            if (isCleanable(i)) { cleanCount++; cleanSize += i.size || 0; }
        });

        var hasDanger = (group.items || []).some(function (i) { return i.exists && !isProtected(i) && i.size > 10 * 1024 * 1024; });
        var hasClean = cleanCount > 0;
        var hasLock = (group.items || []).some(isProtected);
        var badge = '<span class="clr-badge is-ok">正常</span>';
        if (hasDanger) { badge = '<span class="clr-badge is-danger">需清理</span>'; }
        else if (hasClean) { badge = '<span class="clr-badge is-warn">可优化</span>'; }
        else if (hasLock) { badge = '<span class="clr-badge is-gray">受保护</span>'; }

        var html = '<article class="clr-card' + (state.open[idx] ? ' is-open' : '') + '" data-idx="' + idx + '">';
        html += '<button type="button" class="clr-card__head" data-toggle="1">';
        html += appIcon(group);
        html += '<span class="clr-card__name"><b>' + esc(group.app_name) + '</b>';
        html += '<span>' + esc(group.app_id || group.app_dir || '-') + '<i>·</i>已存在 ' + existCount + ' / ' + (group.items || []).length + ' 项</span></span>';
        html += badge;
        html += '<svg class="clr-chev wm-ico" aria-hidden="true"><use href="' + ICONS + '#wm-i-chev"/></svg>';
        html += '</button>';
        html += '<div class="clr-card__body">';
        html += '<div class="clr-sum">';
        html += '<div><span>声明项</span><b>' + (group.items || []).length + '</b></div>';
        html += '<div><span>可清理</span><b>' + cleanCount + '</b></div>';
        html += '<div><span>可清理占用</span><b class="is-blue">' + fmtSize(cleanSize) + '</b></div>';
        html += '</div>';
        html += items.map(function (item) { return itemHtml(item); }).join('');
        html += '</div></article>';
        return html;
    }

    function itemHtml(item) {
        // 体积与文件数合并为一行灰字，策略单独用小标签，减少彩色块堆叠
        var bits = [];
        if (item.exists) {
            if (item.size_human) { bits.push(esc(item.size_human)); }
            if (item.file_count) { bits.push(item.file_count + ' 个文件'); }
        } else {
            bits.push('未生成');
        }

        var tag = '';
        if (isProtected(item)) {
            tag = '<span class="clr-tag is-lock">受保护</span>';
        } else if (item.strategy === 'keep_latest') {
            tag = '<span class="clr-tag is-warn">' + STRATEGY.keep_latest + (item.keep ? ' ' + item.keep + ' 个' : '') + '</span>';
        } else if (item.strategy === 'ttl') {
            tag = '<span class="clr-tag is-warn">' + STRATEGY.ttl + (item.ttl_days ? ' ' + item.ttl_days + ' 天' : '') + '</span>';
        }

        var canSelect = isCleanable(item);
        var checked = canSelect && state.selected[item.dir] ? ' checked' : '';

        var html = '<div class="clr-item">';
        html += '<label class="clr-check" title="' + (canSelect ? '勾选后可批量清理' : '该项不可勾选清理') + '">';
        html += '<input type="checkbox" class="clr-cb" data-dir="' + esc(item.dir) + '"' + checked + (canSelect ? '' : ' disabled') + '>';
        html += '</label>';
        html += '<button type="button" class="clr-item__main" data-item="' + esc(item.dir) + '">';
        html += '<span class="clr-item__title">' + esc(item.name || item.dir) + '</span>';
        html += '<span class="clr-item__path">' + esc(item.dir) + '</span>';
        html += '<span class="clr-item__meta">' + bits.join('<i>·</i>') + tag + '</span>';
        html += '</button>';
        if (CAN_CLEAN) {
            html += '<span class="clr-item__more" aria-hidden="true"><svg class="wm-ico"><use href="' + ICONS + '#wm-i-more"/></svg></span>';
        }
        html += '</div>';
        return html;
    }

    /* ---------------- 勾选与批量条 ---------------- */
    function updateBar() {
        var count = 0, size = 0;
        Object.keys(state.selected).forEach(function (dir) {
            var item = state.selected[dir];
            if (item) { count++; size += item.size || 0; }
        });
        var bar = $('selBar');
        $('barCount').textContent = count;
        $('barSize').textContent = '共 ' + fmtSize(size);
        bar.hidden = count === 0 || !CAN_CLEAN;

        var selectable = 0, checked = 0;
        Object.keys(state.items).forEach(function (dir) {
            if (!isCleanable(state.items[dir])) { return; }
            selectable++;
            if (state.selected[dir]) { checked++; }
        });
        var all = $('cbAllApp');
        all.disabled = selectable === 0;
        all.checked = selectable > 0 && checked === selectable;
        all.indeterminate = checked > 0 && checked < selectable;
    }

    /* ---------------- 扫描 ---------------- */
    function scan() {
        if (state.scanning) { return; }
        state.scanning = true;
        var btn = $('btnScan');
        var listEl = $('list');
        var metricsEl = document.querySelector('.clr-metrics');
        btn.disabled = true;
        $('btnQuick').disabled = true;
        btn.classList.add('is-loading');
        btn.querySelector('span').textContent = '扫描中…';
        $('heroScan').classList.add('is-on');
        // 已有结果时整体压暗并禁止点击，首次进入则保持骨架屏脉冲
        if (listEl.querySelector('.clr-card')) {
            listEl.classList.add('is-busy');
            if (metricsEl) { metricsEl.classList.add('is-busy'); }
        }
        $('heroMeta').textContent = '正在扫描各应用声明的运行时文件…';
        $('heroFree').textContent = '正在扫描';
        $('heroFree').classList.add('is-scan');
        $('heroNote').textContent = '';
        setPill('扫描中');
        $('heroPill').classList.add('is-live');

        req('/scan').then(function (res) {
            var data = res.data || {};
            state.groups = data.groups || [];
            state.selected = {};
            state.open = {};
            renderSummary();
            renderChips();
            renderList();
            var now = new Date();
            var hh = ('0' + now.getHours()).slice(-2);
            var mm = ('0' + now.getMinutes()).slice(-2);
            $('heroMeta').innerHTML = $('heroMeta').innerHTML + '<span class="clr-hero__time"> · ' + hh + ':' + mm + ' 扫描</span>';
        }).catch(function (error) {
            setPill('扫描失败', 'warn');
            $('heroMeta').textContent = error.message || '扫描失败，请重试';
            $('heroFree').textContent = '0 B';
            $('heroFree').classList.remove('is-scan');
            $('heroNote').textContent = '共 0 项';
            WM.toast(error.message || '扫描失败');
            $('list').innerHTML = '';
            $('empty').hidden = false;
        }).then(function () {
            state.scanning = false;
            $('heroScan').classList.remove('is-on');
            listEl.classList.remove('is-busy');
            if (metricsEl) { metricsEl.classList.remove('is-busy'); }
            btn.disabled = false;
            $('btnQuick').disabled = false;
            btn.classList.remove('is-loading');
            btn.querySelector('span').textContent = '重新扫描';
        });
    }

    /* ---------------- 底部确认面板 ---------------- */
    function confirmSheet(options) {
        options = options || {};
        return new Promise(function (resolve) {
            var panel = WM.sheet({
                head: '<div class="wm-sheet__head"><div class="wm-sheet__head-text"><b>' +
                    esc(options.title || '请确认') + '</b><span>' + esc(options.subtitle || '') + '</span></div>' +
                    '<button type="button" class="wm-sheet__close" data-sheet-close>' + icon('x') + '</button></div>',
                body: '<div style="padding:14px 18px;font-size:13px;line-height:1.75;color:#475569">' +
                    esc(options.text || '') + '</div>',
                foot: '<div class="wm-sheet__foot wm-row" style="gap:8px">' +
                    '<button type="button" class="wm-btn wm-btn--ghost" style="flex:1" data-sheet-close>取消</button>' +
                    '<button type="button" class="wm-btn ' + (options.danger ? 'wm-btn--danger' : 'wm-btn--primary') +
                    '" style="flex:1.5" data-ok>' + esc(options.confirmText || '确定') + '</button></div>',
                onClose: function () { resolve(false); }
            });
            panel.addEventListener('click', function (event) {
                if (event.target.closest('[data-ok]')) {
                    resolve(true);
                    WM.closeSheet();
                }
            });
        });
    }

    /* ---------------- 文件预览 ---------------- */
    function baseName(path) {
        var parts = String(path || '').split(/[\\\/]+/);
        return parts[parts.length - 1] || path;
    }

    function openPreview(item) {
        req('/preview', rf(item, { path: item.path || '' })).then(function (res) {
            var data = res.data || {};
            var candidates = data.candidates || [];
            state.pvItem = item;
            state.pvSel = {};
            candidates.forEach(function (c) {
                if (c.cleanable && c.path) { state.pvSel[c.path] = true; }
            });

            var body = '<div class="clr-pv">';
            body += '<div class="clr-pv__sum">共扫描 <b>' + (data.summary ? data.summary.total : candidates.length) + '</b> 个文件，可清理 <b>' +
                (data.summary ? data.summary.cleanable : 0) + '</b> 个（' + (data.summary ? data.summary.cleanable_size_human : '0 B') + '）</div>';
            if (candidates.length) {
                body += '<label class="clr-pv__all"><input type="checkbox" class="clr-cb" id="pvAll"> 全选可清理文件</label>';
                body += candidates.map(function (c) { return fileHtml(c); }).join('');
            } else {
                body += '<div class="wm-empty" style="padding:36px 20px"><b>目录为空</b><p>没有可清理的文件。</p></div>';
            }
            body += '</div>';

            var panel = WM.sheet({
                head: '<div class="wm-sheet__head"><div class="wm-sheet__head-text"><b>文件预览 · ' +
                    esc(item.name || item.dir) + '</b><span>' + esc(data.dir || item.dir) + '</span></div>' +
                    '<button type="button" class="wm-sheet__close" data-sheet-close>' + icon('x') + '</button></div>',
                body: body,
                foot: '<div class="wm-sheet__foot"><button type="button" class="wm-btn wm-btn--primary wm-btn--block" id="pvClean">' +
                    icon('trash') + '<span>立即清理</span></button></div>'
            });

            bindPreview(panel, candidates);
        }).catch(function (error) {
            WM.toast(error.message || '预览失败');
        });
    }

    function fileHtml(c) {
        var sel = state.pvSel[c.path] ? ' checked' : '';
        var off = c.cleanable ? '' : ' is-off';
        // 元信息只展示目录前缀与体积、时间，文件名已单独成行，避免重复
        var segs = String(c.display_path || c.path || '').split(/[\\\/]+/).filter(Boolean);
        var dirText = segs.length > 1 ? segs.slice(0, -1).join('/') + '/' : '';
        var meta = [];
        if (dirText) { meta.push(dirText); }
        if (c.size_human) { meta.push(c.size_human); }
        if (c.mtime_text) { meta.push(c.mtime_text); }
        return '<label class="clr-file' + off + '">' +
            '<input type="checkbox" class="clr-cb" data-path="' + esc(c.path || '') + '"' + sel + (c.cleanable ? '' : ' disabled') + '>' +
            '<span class="clr-file__body"><b>' + esc(baseName(c.display_path || c.path)) + '</b>' +
            '<span>' + esc(meta.join(' · ') || '可清理') + '</span></span>' +
            '</label>';
    }

    function pvCount() {
        var n = 0;
        Object.keys(state.pvSel).forEach(function (p) { if (state.pvSel[p]) { n++; } });
        return n;
    }

    function syncPvAll(panel, candidates) {
        var cleanable = candidates.filter(function (c) { return c.cleanable && c.path; });
        var all = panel.querySelector('#pvAll');
        if (all) {
            var checked = cleanable.filter(function (c) { return state.pvSel[c.path]; }).length;
            all.checked = cleanable.length > 0 && checked === cleanable.length;
            all.indeterminate = checked > 0 && checked < cleanable.length;
        }
        var btn = panel.querySelector('#pvClean span');
        var n = pvCount();
        btn.textContent = n > 0 ? '清理 ' + n + ' 个文件' : '无可清理文件';
        panel.querySelector('#pvClean').disabled = n === 0;
    }

    function bindPreview(panel, candidates) {
        panel.addEventListener('change', function (event) {
            var cb = event.target;
            if (cb.id === 'pvAll') {
                candidates.forEach(function (c) {
                    if (c.cleanable && c.path) { state.pvSel[c.path] = cb.checked; }
                });
                Array.prototype.forEach.call(panel.querySelectorAll('.clr-file input'), function (input) {
                    if (input.disabled) { return; }
                    input.checked = !!state.pvSel[input.getAttribute('data-path')];
                });
            } else if (cb.hasAttribute('data-path')) {
                state.pvSel[cb.getAttribute('data-path')] = cb.checked;
            } else {
                return;
            }
            syncPvAll(panel, candidates);
        });

        panel.querySelector('#pvClean').addEventListener('click', function () {
            var paths = Object.keys(state.pvSel).filter(function (p) { return state.pvSel[p]; });
            if (!paths.length) { WM.toast('请勾选至少一个文件'); return; }
            var item = state.pvItem;
            confirmSheet({
                title: '清理确认',
                subtitle: item.name || item.dir,
                text: '将删除勾选的 ' + paths.length + ' 个文件，此操作不可恢复。',
                confirmText: '确认删除',
                danger: true
            }).then(function (ok) {
                if (!ok) { return; }
                WM.closeSheet();
                executeClean(item, paths);
            });
        });

        syncPvAll(panel, candidates);
    }

    /* ---------------- 执行清理 ---------------- */
    function executeClean(item, paths) {
        var overlay = progressPanel('正在清理');
        overlay.note(item.name || item.dir);
        // 单次清理请求没有真实进度，用缓动阶梯撑住进度条，避免 0% 直接跳满
        var step = 0;
        var ramp = window.setInterval(function () {
            step = Math.min(92, step + 6);
            overlay.setProgress(step);
        }, 120);
        req('/clean', rf(item, { paths: paths })).then(function (res) {
            window.clearInterval(ramp);
            overlay.finish(true, res.message || '清理完成');
            WM.toast(res.message || '清理完成');
            window.setTimeout(function () {
                overlay.close();
                scan();
            }, 900);
        }).catch(function (error) {
            window.clearInterval(ramp);
            overlay.finish(false, error.message || '清理失败');
        });
    }

    /* ---------------- 批量清理（快速清理 / 清理选中） ---------------- */
    function runBatch(items, title) {
        if (!items.length) { WM.toast('没有可清理的项'); return; }

        var overlay = progressPanel(title);
        var stat = { dirs: 0, deleted: 0, freed: 0, failures: 0 };
        var jobs = [];
        var totalFiles = 0;

        overlay.log('开始分析 ' + items.length + ' 个清理项…');
        analyze(0);

        function analyze(i) {
            if (i >= items.length) {
                if (!jobs.length) {
                    overlay.log('未发现可清理的文件');
                    finish();
                    return;
                }
                overlay.log('共 ' + totalFiles + ' 个可清理文件，开始执行清理…');
                overlay.note('正在清理文件');
                exec(0);
                return;
            }
            var item = items[i];
            // 分析阶段占 0%~10%，让进度条在请求返回前就开始走
            overlay.setProgress((i / Math.max(1, items.length)) * 10);
            overlay.log('分析：' + (item.name || item.dir));
            req('/preview', rf(item, { path: item.path || '' })).then(function (res) {
                var paths = ((res.data && res.data.candidates) || [])
                    .filter(function (c) { return c.cleanable; })
                    .map(function (c) { return c.path; });
                if (paths.length) {
                    jobs.push({ item: item, paths: paths });
                    totalFiles += paths.length;
                }
                analyze(i + 1);
            }).catch(function () { analyze(i + 1); });
        }

        function exec(j) {
            if (j >= jobs.length) { finish(); return; }
            var job = jobs[j];
            overlay.log('清理：' + (job.item.name || job.item.dir));
            req('/clean', rf(job.item, { paths: job.paths })).then(function (res) {
                var data = res.data || {};
                stat.dirs++;
                stat.deleted += Number(data.deleted) || 0;
                stat.freed += Number(data.freed) || 0;
                overlay.progress(stat.deleted, stat.freed, totalFiles, j + 1, jobs.length);
                exec(j + 1);
            }).catch(function (error) {
                stat.failures++;
                overlay.log('失败：' + (error.message || job.item.dir));
                exec(j + 1);
            });
        }

        function finish() {
            var msg = '处理 ' + stat.dirs + ' 个目录，删除 ' + stat.deleted + ' 个文件，释放 ' + fmtSize(stat.freed) +
                (stat.failures ? '，失败 ' + stat.failures + ' 项' : '');
            // 请求过快时面板刚出现就结束，至少停留 500ms 让进度条走一段
            window.setTimeout(function () {
                overlay.log('完成：' + msg);
                overlay.finish(true, msg);
                WM.toast('清理完成：' + msg, 2600);
                window.setTimeout(function () {
                    overlay.close();
                    scan();
                }, 1100);
            }, Math.max(0, 500 - overlay.elapsed()));
        }
    }

    /* ---------------- 进度遮罩 ---------------- */
    function progressPanel(title, options) {
        var opt = options || {};
        var node = document.createElement('div');
        node.className = 'clr-prog is-open';
        node.innerHTML = '<div class="clr-prog__card">' +
            '<div class="clr-prog__ring">' + icon(opt.icon || 'trash') + '</div>' +
            '<div class="clr-prog__title">' + esc(title || '正在清理') + '</div>' +
            '<div class="clr-prog__sub">请保持页面打开</div>' +
            '<div class="clr-prog__bar"><i></i></div>' +
            '<div class="clr-prog__pct">0%</div>' +
            (opt.log === false ? '' : '<div class="clr-prog__log">' + esc(opt.logText || '准备中…') + '</div>') +
            '<div class="clr-prog__hint">' + esc(opt.hint || '清理为不可恢复操作，完成前请不要关闭页面。') + '</div>' +
            '</div>';
        document.body.appendChild(node);

        var bar = node.querySelector('.clr-prog__bar i');
        var pct = node.querySelector('.clr-prog__pct');
        var log = node.querySelector('.clr-prog__log');
        var sub = node.querySelector('.clr-prog__sub');

        // 请求常在几十毫秒内返回，直接写百分比会 0% 后突然跳到 100%；改为平滑逼近目标值
        var createdAt = Date.now();
        var shown = 0;
        var target = 0;
        var suffix = '';
        var ticker = window.setInterval(function () {
            if (!node.isConnected) { window.clearInterval(ticker); return; }
            if (shown >= target) { return; }
            shown = Math.min(target, shown + Math.max(0.5, (target - shown) * 0.22));
            bar.style.width = shown.toFixed(2) + '%';
            pct.textContent = Math.round(shown) + '%' + suffix;
            if (target >= 100 && shown >= 99.5) {
                shown = 100;
                bar.style.width = '100%';
                pct.textContent = '100%' + suffix;
                window.clearInterval(ticker);
            }
        }, 40);

        return {
            note: function (text) { sub.textContent = text || ''; },
            elapsed: function () { return Date.now() - createdAt; },
            log: function (text) {
                if (!log) { return; }
                var line = document.createElement('div');
                line.textContent = text;
                log.appendChild(line);
                log.scrollTop = log.scrollHeight;
            },
            setProgress: function (frac) {
                target = Math.max(target, Math.min(96, Number(frac) || 0));
            },
            progress: function (deleted, freed, total, done, totalDirs) {
                suffix = ' · 删除 ' + deleted + ' 个 · 释放 ' + fmtSize(freed);
                var ratio = total > 0 ? Math.min(1, deleted / total) : Math.min(1, done / (totalDirs || 1));
                target = Math.max(target, Math.min(96, 12 + ratio * 84));
                pct.textContent = Math.round(shown) + '%' + suffix;
            },
            finish: function (ok, message, titleText) {
                node.classList.add(ok ? 'is-ok' : 'is-fail');
                node.querySelector('.clr-prog__ring').innerHTML = icon(ok ? 'check' : 'alert');
                node.querySelector('.clr-prog__title').textContent = titleText || (ok ? '清理完成' : '清理未完成');
                sub.textContent = message || '';
                if (ok) { target = 100; }
                if (!ok) {
                    window.clearInterval(ticker);
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'wm-btn wm-btn--ghost wm-btn--sm';
                    btn.style.marginTop = '10px';
                    btn.textContent = '关闭';
                    btn.addEventListener('click', function () { node.remove(); });
                    node.querySelector('.clr-prog__card').appendChild(btn);
                }
            },
            close: function () { window.clearInterval(ticker); node.remove(); }
        };
    }

    /* ---------------- 事件绑定 ---------------- */
    $('btnScan').addEventListener('click', scan);

    $('btnExit').addEventListener('click', function () {
        if (WM.shell) { WM.shell.exit('/admin/cmspro/webos/mobile'); return; }
        window.location.href = '/admin/cmspro/webos/mobile';
    });

    $('chips').addEventListener('click', function (event) {
        var chip = event.target.closest('[data-filter]');
        if (!chip) { return; }
        state.filter = chip.getAttribute('data-filter');
        state.open = {};
        renderChips();
        renderList();
    });

    $('cbAllApp').addEventListener('change', function () {
        var check = this.checked;
        state.selected = {};
        if (check) {
            Object.keys(state.items).forEach(function (dir) {
                if (isCleanable(state.items[dir])) { state.selected[dir] = state.items[dir]; }
            });
        }
        renderList();
    });

    $('list').addEventListener('click', function (event) {
        var head = event.target.closest('[data-toggle]');
        if (head) {
            var card = head.closest('.clr-card');
            var idx = card.getAttribute('data-idx');
            state.open[idx] = !state.open[idx];
            card.classList.toggle('is-open', !!state.open[idx]);
            return;
        }
        var main = event.target.closest('[data-item]');
        if (main) { openActions(state.items[main.getAttribute('data-item')]); }
    });

    $('list').addEventListener('change', function (event) {
        var cb = event.target.closest('input[data-dir]');
        if (!cb) { return; }
        var dir = cb.getAttribute('data-dir');
        if (!cb.checked || cb.disabled) { delete state.selected[dir]; }
        else { state.selected[dir] = state.items[dir]; }
        updateBar();
    });

    $('btnBatch').addEventListener('click', function () {
        if (!CAN_CLEAN) { WM.toast('无操作权限，请联系管理员'); return; }
        var items = Object.keys(state.selected).map(function (dir) { return state.selected[dir]; }).filter(Boolean);
        if (!items.length) { WM.toast('请先勾选需要清理的项'); return; }
        confirmSheet({
            title: '清理选中确认',
            subtitle: '共 ' + items.length + ' 个清理项',
            text: '将按各项目清理策略删除可清理文件，此操作不可恢复。',
            confirmText: '确认清理',
            danger: true
        }).then(function (ok) {
            if (!ok) { return; }
            runBatch(items, '清理选中');
        });
    });

    $('btnQuick').addEventListener('click', function () {
        if (!CAN_CLEAN) { WM.toast('无操作权限，请联系管理员'); return; }
        confirmSheet({
            title: '快速清理确认',
            subtitle: '按策略自动清理',
            text: '将自动清理按策略（保留最近 N 个 / 按天数）判定过期、且未受保护的文件；人工清理与受保护项不会处理。',
            confirmText: '开始清理',
            danger: true
        }).then(function (ok) {
            if (!ok) { return; }
            var btn = $('btnQuick');
            btn.disabled = true;
            // 扫描同样是单请求，用进度遮罩 + 缓动进度代替「点完没反应」
            var stage = progressPanel('正在扫描可清理项', {
                icon: 'search',
                log: false,
                hint: '扫描期间请保持页面打开，完成后会列出可自动清理的项。'
            });
            stage.note('读取各应用运行时文件声明');
            var step = 0;
            var ramp = window.setInterval(function () {
                step = Math.min(92, step + 5);
                stage.setProgress(step);
            }, 130);
            req('/scan').then(function (res) {
                window.clearInterval(ramp);
                var tasks = [];
                ((res.data && res.data.groups) || []).forEach(function (group) {
                    (group.items || []).forEach(function (item) {
                        if (isCleanable(item) && item.cleanable !== false &&
                            (item.strategy === 'ttl' || item.strategy === 'keep_latest')) {
                            tasks.push(item);
                        }
                    });
                });
                stage.finish(true, tasks.length ? '共 ' + tasks.length + ' 个清理项待处理' : '没有可自动清理的文件', '扫描完成');
                window.setTimeout(function () {
                    stage.close();
                    btn.disabled = false;
                    if (!tasks.length) { WM.toast('没有可自动快速清理的文件'); return; }
                    runBatch(tasks, '快速清理');
                }, 520);
            }).catch(function (error) {
                window.clearInterval(ramp);
                stage.finish(false, error.message || '扫描失败', '扫描失败');
                btn.disabled = false;
            });
        });
    });

    function openActions(item) {
        if (!item) { return; }
        var items = [];
        if (item.exists) {
            items.push({
                label: '查看文件', icon: 'file', action: 'view', hint: item.size_human || '',
                onClick: function () { openPreview(item); }
            });
        }
        if (CAN_CLEAN && item.dir && !isProtected(item)) {
            items.push({
                label: '按策略清理该目录', icon: 'trash', action: 'clean', danger: true,
                onClick: function () { cleanItemDirect(item); }
            });
        }
        // 取消按钮由 WM.actionSheet 统一追加，这里不再重复添加

        WM.actionSheet(items, {
            head: '<div class="wm-sheet__head"><div class="wm-sheet__head-text"><b>' +
                esc(item.name || item.dir) + '</b><span>' + esc(item.dir) + '</span></div>' +
                '<button type="button" class="wm-sheet__close" data-sheet-close>' + icon('x') + '</button></div>'
        });
    }

    /* 直接按策略清理单个目录：确认 → 读取可清理文件 → 执行 */
    function cleanItemDirect(item) {
        if (!CAN_CLEAN) { WM.toast('无操作权限，请联系管理员'); return; }
        if (!item.exists) { WM.toast('该目录不存在，无需清理'); return; }
        confirmSheet({
            title: '清理确认',
            subtitle: item.name || item.dir,
            text: '将按策略（' + (STRATEGY[item.strategy] || '人工清理') + '）清理该目录下的可清理文件，此操作不可恢复。',
            confirmText: '确认清理',
            danger: true
        }).then(function (ok) {
            if (!ok) { return; }
            req('/preview', rf(item, { path: item.path || '' })).then(function (res) {
                var paths = ((res.data && res.data.candidates) || [])
                    .filter(function (c) { return c.cleanable && c.path; })
                    .map(function (c) { return c.path; });
                if (!paths.length) { WM.toast('该目录没有可清理的文件'); return; }
                executeClean(item, paths);
            }).catch(function (error) {
                WM.toast(error.message || '读取目录失败');
            });
        });
    }

    /* ---------------- 初始化 ---------------- */
    if (!CAN_CLEAN) {
        $('btnQuick').hidden = true;
    } else {
        $('btnQuick').hidden = false;
    }

    // 移动壳在 PC 宽度下退出（iframe 内自动跳过）
    if (WM.viewportGuard) { WM.viewportGuard({ url: '{{ url('/admin/cmspro/cleaner') }}' }); }

    // 外壳内声明本页自带导航，外壳隐藏重复标题栏
    if (WM.shell && WM.shell.active()) {
        WM.shell.navbar(true, '清理助手');
        WM.shell.title('清理助手');
    }

    scan();
})();
</script>
</body>
</html>
