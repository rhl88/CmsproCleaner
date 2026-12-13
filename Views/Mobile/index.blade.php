@php
    $icons = asset('apps/cmspro.webos/images/webos-mobile-icons.svg');
    $wmAsset = '20261213';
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
    <link rel="stylesheet" href="{{ asset('apps/cmspro.webos/css/webos-mobile.css') }}?v={{ $wmAsset }}">
    <style>
        html,body{margin:0;padding:0;min-height:100%;background:var(--wm-canvas)}
        [hidden]{display:none !important}
        /* 清理助手 · 移动端页面样式（只使用 wm-* 组件能力与设计令牌） */
        .clr-body{padding:14px 16px calc(var(--wm-safe-b) + 104px)}
        @media (min-width:768px){
            .clr-body{max-width:860px;margin:0 auto;padding:18px 24px calc(var(--wm-safe-b) + 108px)}
        }

        /* 顶部状态卡 */
        .clr-hero{
            position:relative;overflow:hidden;border-radius:20px;padding:16px 18px 17px;color:#e8f1fb;
            background:
                radial-gradient(120% 120% at 100% 0%,rgba(59,130,246,.34),transparent 58%),
                linear-gradient(155deg,#102a43 0%,#0b1c2e 58%,#081624 100%);
            box-shadow:0 18px 36px -24px rgba(8,22,36,.85),inset 0 1px 0 rgba(255,255,255,.08);
        }
        .clr-hero__glow{position:absolute;right:-56px;top:-66px;width:190px;height:190px;border-radius:50%;
            background:radial-gradient(circle,rgba(96,165,250,.38),rgba(96,165,250,0) 68%);pointer-events:none}
        .clr-hero__grid{position:absolute;inset:0;opacity:.15;pointer-events:none;
            background-image:linear-gradient(rgba(255,255,255,.10) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.10) 1px,transparent 1px);
            background-size:26px 26px;mask-image:linear-gradient(180deg,rgba(0,0,0,.7),transparent 78%)}
        .clr-hero__top{position:relative;display:flex;align-items:center;justify-content:space-between;gap:10px}
        .clr-hero__brand{display:inline-flex;align-items:center;gap:7px;font-size:10px;letter-spacing:.12em;
            text-transform:uppercase;color:rgba(226,240,255,.55);white-space:nowrap;overflow:hidden}
        .clr-hero__brand svg{width:15px;height:15px;color:#93c5fd;flex:none}
        .clr-pill-dark{background:rgba(147,197,253,.14);color:#bfdbfe;border:1px solid rgba(147,197,253,.22)}
        .clr-pill-dark.is-warn{background:rgba(251,146,60,.16);color:#fdba74;border-color:rgba(251,146,60,.24)}
        .clr-pill-dark.is-ok{background:rgba(52,211,153,.14);color:#6ee7b7;border-color:rgba(52,211,153,.24)}
        .clr-hero__free{position:relative;display:flex;align-items:baseline;gap:8px;margin-top:14px}
        .clr-hero__free b{font-size:38px;line-height:1;font-weight:650;letter-spacing:-.03em;font-variant-numeric:tabular-nums}
        .clr-hero__free span{font-size:11px;color:rgba(214,232,248,.6)}
        .clr-hero__meta{position:relative;margin-top:9px;font-size:11px;line-height:1.55;color:rgba(214,232,248,.58)}
        .clr-hero__meta b{color:#bfdbfe;font-weight:600;font-variant-numeric:tabular-nums}
        .clr-hero__actions{position:relative;display:flex;gap:8px;margin-top:15px}
        .clr-hero__actions .wm-btn{height:40px;padding:0 14px;font-size:12.5px;border-radius:11px}
        .clr-btn-glass{background:rgba(255,255,255,.10);color:#eaf5ff;border:1px solid rgba(255,255,255,.16);
            box-shadow:inset 0 1px 0 rgba(255,255,255,.10);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px)}
        .clr-btn-glass:active{background:rgba(255,255,255,.16)}
        .clr-btn-glass.is-loading svg{animation:clr-spin .9s linear infinite}
        @keyframes clr-spin{to{transform:rotate(360deg)}}

        /* 指标卡 */
        .clr-stats{margin-top:12px}
        .clr-stat-size b{font-size:14px}

        /* 筛选行 */
        .clr-filter{display:flex;align-items:center;gap:10px;margin:16px 2px 8px}
        .clr-filter .wm-chips{flex:1;min-width:0}
        .clr-allcheck{display:inline-flex;align-items:center;gap:6px;flex:none;font-size:11px;color:var(--wm-ink-3);white-space:nowrap}

        /* 复选框（原生控件自定义外观，触控区 44×44） */
        .clr-cb{
            -webkit-appearance:none;appearance:none;width:21px;height:21px;margin:0;flex:none;border-radius:7px;
            border:1.5px solid #cbd5e1;background:#fff;position:relative;transition:background-color .16s var(--wm-ease),border-color .16s;
        }
        .clr-cb:checked{background:var(--wm-primary);border-color:var(--wm-primary)}
        .clr-cb:checked::after{content:"";position:absolute;left:6px;top:2px;width:6px;height:11px;
            border:2px solid #fff;border-top:0;border-left:0;transform:rotate(40deg)}
        .clr-cb:disabled{opacity:.42;background:#f1f5f9}

        /* 应用卡片 */
        .clr-card{background:#fff;border:1px solid var(--wm-line);border-radius:14px;box-shadow:var(--wm-shadow-1);overflow:hidden}
        .clr-card+.clr-card{margin-top:9px}
        .clr-card__head{display:flex;align-items:center;gap:10px;width:100%;min-height:60px;padding:12px 13px;
            border:0;background:transparent;text-align:left;font-family:inherit;cursor:pointer}
        .clr-card__head:active{background:#f8fafc}
        .clr-icon{width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;
            flex:none;background:#f1f5f9;color:#94a3b8;overflow:hidden}
        .clr-icon img{width:100%;height:100%;object-fit:cover;border-radius:11px}
        .clr-icon svg{width:19px;height:19px}
        .clr-card__name{flex:1;min-width:0}
        .clr-card__name b{display:block;font-size:14px;font-weight:600;letter-spacing:-.005em;
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-card__name span{display:block;margin-top:3px;font-size:10.5px;color:var(--wm-muted);
            font-variant-numeric:tabular-nums;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-chev{width:15px;height:15px;color:#cbd5e1;flex:none;transition:transform .22s var(--wm-ease)}
        .clr-card.is-open .clr-chev{transform:rotate(180deg)}
        .clr-card__body{display:none;padding:0 13px 12px;border-top:1px solid var(--wm-line-2)}
        .clr-card.is-open .clr-card__body{display:block}
        .clr-sum{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;padding:10px 0}
        .clr-sum div{background:#f8fafc;border-radius:10px;padding:7px 9px;min-width:0}
        .clr-sum span{display:block;font-size:9.5px;color:var(--wm-muted)}
        .clr-sum b{display:block;margin-top:2px;font-size:13px;font-weight:600;font-variant-numeric:tabular-nums;
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-sum b.is-blue{color:var(--wm-primary-ink)}

        /* 清理项 */
        .clr-item{display:flex;align-items:center;gap:6px;min-height:56px;padding:5px 0;border-top:1px solid #f5f8fb}
        .clr-item:first-child{border-top:0}
        .clr-check{display:flex;align-items:center;justify-content:center;width:44px;height:44px;flex:none;margin-left:-11px;cursor:pointer}
        .clr-item__main{flex:1;min-width:0;display:block;padding:6px 0;border:0;background:transparent;
            text-align:left;font-family:inherit;cursor:pointer}
        .clr-item__title{display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--wm-ink);
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clr-item__path{display:block;margin-top:2px;font-size:10.5px;color:var(--wm-muted);line-height:1.5;
            word-break:break-all;font-family:Consolas,Monaco,monospace}
        .clr-item__meta{display:flex;flex-wrap:wrap;gap:4px 6px;margin-top:5px}
        .clr-tag{display:inline-flex;align-items:center;gap:4px;padding:1px 7px;font-size:10px;border-radius:5px;
            background:#f1f5f9;color:#64748b;border:1px solid #e9eef4}
        .clr-tag.is-ok{background:#ecfdf5;color:#047857;border-color:#d1fae5}
        .clr-tag.is-warn{background:#fff7ed;color:#c2410c;border-color:#ffedd5}
        .clr-tag.is-lock{background:#faf5ff;color:#7e22ce;border-color:#f3e8ff}
        .clr-item__more{width:26px;height:44px;display:inline-flex;align-items:center;justify-content:center;flex:none;color:#cbd5e1}
        .clr-item__more svg{width:16px;height:16px}

        /* 底部批量操作栏 */
        .clr-bar{position:fixed;left:0;right:0;bottom:0;z-index:60;display:flex;align-items:center;gap:12px;
            padding:10px 16px calc(10px + var(--wm-safe-b));background:rgba(255,255,255,.96);
            border-top:1px solid var(--wm-line);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
        .clr-bar__text{flex:1;min-width:0;font-size:11px;color:var(--wm-ink-3);line-height:1.4}
        .clr-bar__text b{font-size:15px;color:var(--wm-ink);font-variant-numeric:tabular-nums;margin:0 2px}
        .clr-bar__text em{font-style:normal}
        .clr-bar .wm-btn{height:42px;padding:0 16px;font-size:13px;flex:none}

        /* 文件预览面板 */
        .clr-pv__sum{padding:11px 18px;font-size:11px;line-height:1.6;color:var(--wm-ink-3);background:#fff;
            border-bottom:1px solid var(--wm-line-2)}
        .clr-pv__sum b{color:var(--wm-ink);font-variant-numeric:tabular-nums}
        .clr-pv__all{display:flex;align-items:center;gap:8px;height:48px;padding:0 18px;background:#fff;
            border-bottom:1px solid var(--wm-line-2);font-size:12.5px;color:var(--wm-ink-2)}
        .clr-file{display:flex;align-items:flex-start;gap:10px;min-height:52px;padding:10px 18px;background:#fff;
            border-bottom:1px solid #f5f8fb}
        .clr-file input{margin-top:2px}
        .clr-file__body{flex:1;min-width:0}
        .clr-file__body b{display:block;font-size:12.5px;font-weight:500;color:var(--wm-ink);line-height:1.5;word-break:break-all}
        .clr-file__body span{display:block;margin-top:2px;font-size:10.5px;color:var(--wm-muted);line-height:1.5;word-break:break-all}
        .clr-file.is-off{opacity:.5}

        /* 批量清理进度 */
        .clr-prog{position:fixed;inset:0;z-index:150;display:flex;align-items:center;justify-content:center;padding:24px;
            background:rgba(5,14,24,.76);backdrop-filter:blur(7px);-webkit-backdrop-filter:blur(7px);
            opacity:0;visibility:hidden;transition:opacity .24s var(--wm-ease),visibility .24s}
        .clr-prog.is-open{opacity:1;visibility:visible}
        .clr-prog__card{width:100%;max-width:332px;padding:20px 18px 16px;border-radius:20px;background:#fff;
            box-shadow:0 30px 60px -30px rgba(0,0,0,.55);text-align:center}
        .clr-prog__ring{width:52px;height:52px;margin:0 auto 12px;border-radius:50%;display:flex;align-items:center;
            justify-content:center;background:var(--wm-primary-soft);color:var(--wm-primary-ink);position:relative}
        .clr-prog__ring svg{width:25px;height:25px}
        .clr-prog__ring::after{content:"";position:absolute;inset:-5px;border-radius:50%;
            border:2px solid rgba(37,99,235,.18);border-top-color:var(--wm-primary);animation:clr-spin 1s linear infinite}
        .clr-prog.is-ok .clr-prog__ring{background:#ecfdf5;color:#047857}
        .clr-prog.is-fail .clr-prog__ring{background:var(--wm-danger-soft);color:#dc2626}
        .clr-prog.is-ok .clr-prog__ring::after,.clr-prog.is-fail .clr-prog__ring::after{display:none}
        .clr-prog__title{font-size:15px;font-weight:600}
        .clr-prog__sub{margin-top:4px;font-size:11px;color:var(--wm-muted);min-height:16px}
        .clr-prog__bar{height:7px;margin-top:14px;border-radius:99px;background:#eef2f6;overflow:hidden}
        .clr-prog__bar i{display:block;height:100%;width:0;border-radius:99px;
            background:linear-gradient(90deg,#3b82f6,#1d4ed8);transition:width .4s var(--wm-ease)}
        .clr-prog__pct{margin-top:6px;font-size:10.5px;color:var(--wm-muted);font-variant-numeric:tabular-nums}
        .clr-prog__log{margin-top:10px;padding:8px 10px;border-radius:9px;background:#f8fafc;font-size:10px;
            line-height:1.6;color:var(--wm-ink-3);text-align:left;max-height:76px;overflow:auto;word-break:break-all}
        .clr-prog__hint{margin-top:10px;font-size:10px;color:#b45309;line-height:1.5}

        .clr-skeleton{height:66px;margin-top:9px;border-radius:14px}
        .clr-foot{margin-top:20px;text-align:center;font-size:10px;color:#b6c2d1;line-height:1.7}
        .clr-foot a{color:#94a3b8;text-decoration:none}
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
            <div class="clr-hero__free">
                <b id="heroFree">0 B</b>
                <span>可清理释放</span>
            </div>
            <div class="clr-hero__meta" id="heroMeta">点击扫描，检查各应用声明的运行时文件</div>
            <div class="clr-hero__actions">
                <button type="button" class="wm-btn clr-btn-glass" id="btnScan">
                    <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-refresh"/></svg>
                    <span>立即扫描</span>
                </button>
                <button type="button" class="wm-btn clr-btn-glass" id="btnQuick" hidden>
                    <svg class="wm-ico" aria-hidden="true"><use href="{{ $icons }}#wm-i-spark"/></svg>
                    <span>快速清理</span>
                </button>
            </div>
        </section>

        <div class="wm-stats clr-stats">
            <div class="wm-stat"><span>扫描应用</span><b id="statApp">0</b></div>
            <div class="wm-stat"><span>声明项</span><b id="statItem">0</b></div>
            <div class="wm-stat"><span>已存在</span><b id="statExist">0</b></div>
            <div class="wm-stat clr-stat-size"><span>可清理占用</span><b id="statSize">0 B</b></div>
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
            <div class="clr-skeleton wm-skeleton"></div>
            <div class="clr-skeleton wm-skeleton"></div>
            <div class="clr-skeleton wm-skeleton"></div>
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
            return '<span class="clr-icon"><img src="' + esc(group.app_icon_url) + '" alt="" data-fb="1"></span>';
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

        if (sum.cleanCount === 0) {
            setPill('系统干净', 'ok');
            $('heroMeta').innerHTML = '未发现需要清理的垃圾文件';
        } else {
            setPill(sum.cleanSize > 100 * 1024 * 1024 ? '建议清理' : '存在可清理项', 'warn');
            $('heroMeta').innerHTML = '共 <b>' + sum.cleanCount + '</b> 项可清理，预计释放 <b>' + fmtSize(sum.cleanSize) + '</b>';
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
        var pill = '<span class="wm-pill wm-pill--ok"><i></i>正常</span>';
        if (hasDanger) { pill = '<span class="wm-pill wm-pill--danger"><i></i>需清理</span>'; }
        else if (hasClean) { pill = '<span class="wm-pill wm-pill--warn"><i></i>可优化</span>'; }
        else if (hasLock) { pill = '<span class="wm-pill wm-pill--gray"><i></i>受保护</span>'; }

        var html = '<article class="clr-card' + (state.open[idx] ? ' is-open' : '') + '" data-idx="' + idx + '">';
        html += '<button type="button" class="clr-card__head" data-toggle="1">';
        html += appIcon(group);
        html += '<span class="clr-card__name"><b>' + esc(group.app_name) + '</b>';
        html += '<span>' + esc(group.app_id || group.app_dir || '-') + ' · 已存在 ' + existCount + ' / ' + (group.items || []).length + ' 项</span></span>';
        html += pill;
        html += '<svg class="clr-chev" aria-hidden="true"><use href="' + ICONS + '#wm-i-chev"/></svg>';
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
        var tags = '';
        if (item.exists) {
            tags += '<span class="clr-tag is-ok">存在</span>';
            if (item.size_human) { tags += '<span class="clr-tag">' + esc(item.size_human) + '</span>'; }
            if (item.file_count) { tags += '<span class="clr-tag">' + item.file_count + ' 个文件</span>'; }
        } else {
            tags += '<span class="clr-tag">不存在</span>';
        }
        if (isProtected(item)) {
            tags += '<span class="clr-tag is-lock">受保护</span>';
        } else if (item.strategy === 'keep_latest') {
            tags += '<span class="clr-tag is-warn">' + STRATEGY.keep_latest + (item.keep ? ' ' + item.keep + ' 个' : '') + '</span>';
        } else if (item.strategy === 'ttl') {
            tags += '<span class="clr-tag is-warn">' + STRATEGY.ttl + (item.ttl_days ? ' ' + item.ttl_days + ' 天' : '') + '</span>';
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
        html += '<span class="clr-item__meta">' + tags + '</span>';
        html += '</button>';
        if (CAN_CLEAN) {
            html += '<span class="clr-item__more"><svg aria-hidden="true"><use href="' + ICONS + '#wm-i-more"/></svg></span>';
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
        btn.disabled = true;
        btn.classList.add('is-loading');
        btn.querySelector('span').textContent = '扫描中';
        $('heroMeta').textContent = '正在扫描各应用声明的运行时文件…';
        setPill('扫描中');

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
            $('heroMeta').innerHTML = $('heroMeta').innerHTML + ' <span style="opacity:.7">· ' + hh + ':' + mm + ' 扫描</span>';
        }).catch(function (error) {
            setPill('扫描失败', 'warn');
            $('heroMeta').textContent = error.message || '扫描失败，请重试';
            WM.toast(error.message || '扫描失败');
            $('list').innerHTML = '';
            $('empty').hidden = false;
        }).then(function () {
            state.scanning = false;
            btn.disabled = false;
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
        req('/clean', rf(item, { paths: paths })).then(function (res) {
            overlay.finish(true, res.message || '清理完成');
            WM.toast(res.message || '清理完成');
            window.setTimeout(function () {
                overlay.close();
                scan();
            }, 900);
        }).catch(function (error) {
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
            overlay.log('完成：' + msg);
            overlay.finish(true, msg);
            WM.toast('清理完成：' + msg, 2600);
            window.setTimeout(function () {
                overlay.close();
                scan();
            }, 1100);
        }
    }

    /* ---------------- 进度遮罩 ---------------- */
    function progressPanel(title) {
        var node = document.createElement('div');
        node.className = 'clr-prog is-open';
        node.innerHTML = '<div class="clr-prog__card">' +
            '<div class="clr-prog__ring">' + icon('trash') + '</div>' +
            '<div class="clr-prog__title">' + esc(title || '正在清理') + '</div>' +
            '<div class="clr-prog__sub">请保持页面打开</div>' +
            '<div class="clr-prog__bar"><i></i></div>' +
            '<div class="clr-prog__pct">0%</div>' +
            '<div class="clr-prog__log">准备中…</div>' +
            '<div class="clr-prog__hint">清理为不可恢复操作，完成前请不要关闭页面。</div>' +
            '</div>';
        document.body.appendChild(node);

        var bar = node.querySelector('.clr-prog__bar i');
        var pct = node.querySelector('.clr-prog__pct');
        var log = node.querySelector('.clr-prog__log');
        var sub = node.querySelector('.clr-prog__sub');

        return {
            note: function (text) { sub.textContent = text || ''; },
            log: function (text) {
                var line = document.createElement('div');
                line.textContent = text;
                log.appendChild(line);
                log.scrollTop = log.scrollHeight;
            },
            progress: function (deleted, freed, total, done, totalDirs) {
                var p = total > 0 ? Math.min(100, Math.round((deleted / total) * 100)) : Math.round((done / (totalDirs || 1)) * 100);
                bar.style.width = p + '%';
                pct.textContent = p + '% · 删除 ' + deleted + ' 个 · 释放 ' + fmtSize(freed);
            },
            finish: function (ok, message) {
                node.classList.add(ok ? 'is-ok' : 'is-fail');
                node.querySelector('.clr-prog__ring').innerHTML = icon(ok ? 'check' : 'alert');
                node.querySelector('.clr-prog__title').textContent = ok ? '清理完成' : '清理未完成';
                sub.textContent = message || '';
                bar.style.width = ok ? '100%' : bar.style.width;
                if (!ok) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'wm-btn wm-btn--ghost wm-btn--sm';
                    btn.style.marginTop = '10px';
                    btn.textContent = '关闭';
                    btn.addEventListener('click', function () { node.remove(); });
                    node.querySelector('.clr-prog__card').appendChild(btn);
                }
            },
            close: function () { node.remove(); }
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
            req('/scan').then(function (res) {
                var tasks = [];
                ((res.data && res.data.groups) || []).forEach(function (group) {
                    (group.items || []).forEach(function (item) {
                        if (isCleanable(item) && item.cleanable !== false &&
                            (item.strategy === 'ttl' || item.strategy === 'keep_latest')) {
                            tasks.push(item);
                        }
                    });
                });
                if (!tasks.length) { WM.toast('没有可自动快速清理的文件'); return; }
                runBatch(tasks, '快速清理');
            }).catch(function (error) {
                WM.toast(error.message || '扫描失败');
            }).then(function () { btn.disabled = false; });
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
