<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>清理助手</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        .cleaner-stat-card{display:inline-block;width:23%;margin-right:2%;padding:20px;background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.08);text-align:center;box-sizing:border-box;vertical-align:top;}
        .cleaner-stat-card:last-child{margin-right:0;}
        .cleaner-stat-card .stat-num{font-size:30px;font-weight:bold;color:#2563eb;}
        .cleaner-stat-card .stat-label{font-size:14px;color:#666;margin-top:8px;}
        .cleaner-toolbar{margin-bottom:15px;display:flex;align-items:center;justify-content:space-between;}
        .cleaner-toolbar .tips{font-size:12px;color:#999;}
        .rf-item{border:1px solid #eee;border-radius:6px;padding:14px 16px;margin-bottom:12px;background:#fafbfc;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
        .rf-item .rf-main{flex:1;min-width:260px;}
        .rf-item .rf-title{font-size:15px;font-weight:600;color:#1f2937;margin-bottom:4px;}
        .rf-item .rf-dir{font-size:12px;color:#64748b;font-family:Consolas,Monaco,monospace;word-break:break-all;}
        .rf-item .rf-desc{font-size:12px;color:#94a3b8;margin-top:3px;}
        .rf-item .rf-meta{display:flex;align-items:center;gap:8px;margin-top:8px;flex-wrap:wrap;}
        .rf-item .rf-ops{display:flex;gap:8px;flex-shrink:0;}
        .cleaner-tag{display:inline-block;padding:1px 8px;font-size:12px;border-radius:3px;border:1px solid #e2e8f0;color:#475569;background:#fff;}
        .cleaner-tag.danger{color:#dc2626;border-color:#fecaca;background:#fef2f2;}
        .cleaner-tag.ok{color:#16a34a;border-color:#bbf7d0;background:#f0fdf4;}
        .cleaner-tag.warn{color:#d97706;border-color:#fde68a;background:#fffbeb;}
.status-tag{position:relative;top:-2px;display:inline-block;padding:0 6px;font-size:11px;line-height:16px;border-radius:8px;color:#fff;font-weight:normal;vertical-align:middle;}
.status-tag.success{background:#16a34a;}
.status-tag.warning{background:#d97706;}
.status-tag.danger{background:#dc2626;}
        .strategy-map-label{color:#64748b;}
        .case-empty{text-align:center;padding:60px 0;color:#999;}
        .case-empty .case-icon{font-size:48px;color:#cbd5e1;margin-bottom:12px;}
        #previewTable{margin-top:5px;}
        #previewSummary{margin:10px 0;font-size:13px;color:#475569;}
        #previewSummary b{color:#dc2626;}
    </style>
</head>
<body>
<div class="pear-container">
    {{-- 统计卡片 --}}
    <div class="layui-card">
        <div class="layui-card-body">
            <div class="cleaner-stat-card">
                <div class="stat-num" id="statApp">0</div>
                <div class="stat-label">应用数</div>
            </div>
            <div class="cleaner-stat-card">
                <div class="stat-num" id="statItem">0</div>
                <div class="stat-label">声明项</div>
            </div>
            <div class="cleaner-stat-card">
                <div class="stat-num" id="statExist">0</div>
                <div class="stat-label">已存在项</div>
            </div>
            <div class="cleaner-stat-card">
                <div class="stat-num" id="statSize">0</div>
                <div class="stat-label">占用大小</div>
            </div>
        </div>
    </div>

    {{-- 工具栏 --}}
    <div class="layui-card" style="margin-top:15px;">
        <div class="layui-card-body">
            <div class="cleaner-toolbar">
                <div>
                    <button class="layui-btn layui-btn-normal" id="scanBtn"><i class="fa fa-search"></i> 重新扫描</button>
                    <span class="tips" style="margin-left:10px;">扫描各应用 manifest.json 声明的 runtime_files，计算可清理项。仅列出，不自动删除。</span>
                </div>
                <span class="tips" id="scanTime"></span>
            </div>
        </div>
    </div>

    {{-- 应用分组折叠面板 --}}
    <div class="layui-card" style="margin-top:15px;">
        <div class="layui-card-body">
            <div id="groupWrap"></div>
            <div class="case-empty" id="emptyBox" style="display:none;">
                <div class="case-icon"><i class="fa fa-trash-o"></i></div>
                <div>暂无运行时文件声明，或所有应用均未配置 runtime_files</div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['laytpl', 'layer', 'jquery', 'element'], function(){
    var laytpl = layui.laytpl;
    var layer = layui.layer;
    var element = layui.element;
    var $ = layui.jquery;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });

    var apiBase = '/admin/cmspro/cleaner/api';
    var strategyNames = {
        keep_latest: '保留最近N个',
        ttl: '按天数清理',
        manual: '人工清理',
        protected: '受保护'
    };

    // 页面加载即扫描
    doScan();

    function doScan(){
        $('#scanBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 扫描中...');
        $.post(apiBase + '/scan', function(res){
            $('#scanBtn').prop('disabled', false).html('<i class="fa fa-search"></i> 重新扫描');
            if(res.code !== 0){
                layer.msg(res.message || '扫描失败');
                return;
            }
            renderSummary(res.data.summary);
            renderGroups(res.data.groups);
            $('#scanTime').text('上次扫描：' + new Date().toLocaleString());
        }).fail(function(){
            $('#scanBtn').prop('disabled', false).html('<i class="fa fa-search"></i> 重新扫描');
            layer.msg('扫描请求失败，请检查网络');
        });
    }

    function renderSummary(s){
        $('#statApp').text(s.app_count);
        $('#statItem').text(s.item_count);
        $('#statExist').text(s.exist_count);
        $('#statSize').text(s.total_size_human || '0 B');
    }

    function formatBytes(b){
        if(!b || b <= 0) return '0 MB';
        var g = 1024*1024*1024, m = 1024*1024;
        if(b >= g) return (b/g).toFixed(2) + ' GB';
        if(b >= m) return (b/m).toFixed(1) + ' MB';
        return (b/1024).toFixed(0) + ' KB';
    }

    function summarizeItems(items){
        var files = 0, size = 0;
        (items || []).forEach(function(it){
            files += (it.file_count || 0);
            size += (it.size || 0);
        });
        return files + ' 个文件 · 共 ' + formatBytes(size);
    }

    function renderGroups(groups){
        var wrap = $('#groupWrap');
        wrap.empty();
        if(!groups || !groups.length){
            $('#emptyBox').show();
            element.render('collapse');
            return;
        }
        $('#emptyBox').hide();

        var html = '';
        groups.forEach(function(group){
            html += '<div class="layui-collapse" lay-accordion>';
            html += '<div class="layui-colla-item">';
            html += '<h2 class="layui-colla-title">';
            html += '<i class="fa fa-folder-open" style="margin-right:6px;color:#2563eb;"></i>';
            html += group.app_name;
            html += ' <span class="status-tag ' + (group.app_status_badge || '') + '" title="' + (group.app_status_label || '') + '">' + (group.app_status_label || group.app_status || '') + '</span>';
            html += ' <span style="font-size:12px;color:#999;">(' + group.app_id + ')' + (group.app_dir ? ' · ' + group.app_dir : '') + '</span>';
            html += '<span class="strategy-map-label" style="margin-left:10px;">' + group.items.length + ' 项 · ' + summarizeItems(group.items) + '</span>';
            html += '</h2>';
            html += '<div class="layui-colla-content">';

            group.items.forEach(function(item){
                html += renderItem(group, item);
            });

            html += '</div></div></div>';
        });
        wrap.html(html);
        element.render('collapse');
    }

    function renderItem(group, item){
        var existsTag = item.exists
            ? '<span class="cleaner-tag ok"><i class="fa fa-check-circle"></i> 存在</span>'
            : '<span class="cleaner-tag"><i class="fa fa-circle-o"></i> 不存在</span>';
        var strategy = item.strategy || 'manual';
        var strategyTag = '';
        if(item.protected || strategy === 'protected'){
            strategyTag = '<span class="cleaner-tag danger"><i class="fa fa-lock"></i> 受保护</span>';
        } else if(strategy === 'keep_latest'){
            strategyTag = '<span class="cleaner-tag warn"><i class="fa fa-history"></i> ' + strategyNames.keep_latest + (item.keep ? ' ' + item.keep : '') + '</span>';
        } else if(strategy === 'ttl'){
            strategyTag = '<span class="cleaner-tag warn"><i class="fa fa-clock-o"></i> ' + strategyNames.ttl + (item.ttl_days ? ' ' + item.ttl_days + '天' : '') + '</span>';
        } else {
            strategyTag = '<span class="cleaner-tag"><i class="fa fa-hand"></i> ' + strategyNames.manual + '</span>';
        }

        var descHtml = item.description ? '<div class="rf-desc">' + item.description + '</div>' : '';

        // 操作按钮：查看文件(存在时)、清理(非受保护)
        var ops = '';
        if(item.exists){
            ops += '<button class="layui-btn layui-btn-sm preview-btn" data-app="' + group.app_name + '" data-key="' + item.key + '" data-name="' + item.name + '" data-dir="' + item.dir + '" data-path="' + encodeURIComponent(item.path || '') + '" data-type="' + item.type + '" data-strategy="' + strategy + '" data-keep="' + item.keep + '" data-ttl="' + item.ttl_days + '" data-pattern="' + encodeURIComponent(JSON.stringify(item.pattern || [])) + '" data-protected="' + (item.protected ? 1 : 0) + '"><i class="fa fa-list"></i> 查看文件</button>';
        }
        // 未声明孤儿目录仅允许查看后勾选删除，不提供整目录清理
        if(group.app_status !== 'unmanaged'){
            ops += '<button class="layui-btn layui-btn-danger layui-btn-sm clean-btn" data-dir="' + item.dir + '" data-protected="' + (item.protected ? 1 : 0) + '" ' + (item.protected ? 'disabled' : '') + '><i class="fa fa-trash"></i> 清理</button>';
        }

        var html = '';
        html += '<div class="rf-item">';
        html += '<div class="rf-main">';
        html += '<div class="rf-title">' + (item.name || item.dir) + '</div>';
        html += '<div class="rf-dir">' + item.dir + '</div>';
        html += descHtml;
        html += '<div class="rf-meta">' + existsTag + ' ' + strategyTag;
        if(item.exists){
            html += '<span class="cleaner-tag">大小 ' + item.size_human + '</span>';
            html += '<span class="cleaner-tag">文件 ' + item.file_count + ' 个</span>';
        }
        html += '</div>';
        html += '</div>';
        html += '<div class="rf-ops">' + ops + '</div>';
        html += '</div>';

        return html;
    }

    // 清理按钮事件委托（委托到 body，避免 element.render 后失效）
    $(document).on('click', '.clean-btn', function(){
        if($(this).data('protected')){
            layer.msg('该目录受保护，禁止清理');
            return;
        }
        var dir = $(this).data('dir');
        var message = '确认清理目录「' + dir + '」下的全部文件吗？\n此操作将直接删除该目录内容，且不可恢复。';
        layer.confirm(message, {icon: 3, title: '清理确认', shade: [0.5, '#000'], shadeClose: 0, closeBtn: 1}, function(index){
            layer.close(index);
            doCleanDirect(dir);
        });
    });

    // 直接清理整个目录下的文件（后端按策略筛选可清理项）
    function doCleanDirect(dir){
        var load = layer.load(1, {shade: [0.3, '#000']});
        $.post(apiBase + '/preview', {
            app_name: '', key: '', name: dir, dir: dir,
            type: 'other', description: '', cleanable: 1,
            strategy: 'manual', keep: 0, ttl_days: 0, pattern: [], protected: 0
        }, function(res){
            layer.close(load);
            if(res.code !== 0){
                layer.msg(res.message || '预览失败');
                return;
            }
            openPreviewDialog(res.data, function(paths, rf){
                executeClean(paths, rf);
            }, dir);
        }).fail(function(){
            layer.close(load);
            layer.msg('预览请求失败');
        });
    }

    // 查看文件（打开预览弹层）
    $(document).on('click', '.preview-btn', function(){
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
            layer.msg('预览请求失败');
        });
    });

    var currentPreviewData = null;

    function openPreviewDialog(data, doneCallback, dir){
        currentPreviewData = data;
        var candidates = data.candidates || [];
        $("#previewWrap").remove();

        var bodyHtml = '';
        bodyHtml += '<div style="max-height:60vh;overflow:auto;padding:0 10px;box-sizing:border-box;">';
        bodyHtml += '<div id="previewSummary">共扫描 <b>' + data.summary.total + '</b> 个文件，可清理 <b>' + data.summary.cleanable + '</b> 个（' + data.summary.cleanable_size_human + '）</div>';
        bodyHtml += '<table class="layui-table" style="margin:0;">';
        bodyHtml += '<thead><tr><th style="width:50px;">清理</th><th>文件路径</th><th style="width:100px;">大小</th><th style="width:150px;">修改时间</th><th>清理依据</th></tr></thead>';
        bodyHtml += '<tbody>';
        if(!candidates.length){
            bodyHtml += '<tr><td colspan="5" style="text-align:center;color:#999;">目录不存在或无文件可清理</td></tr>';
        } else {
            candidates.forEach(function(c){
                var canClean = c.cleanable || false;
                var checked = canClean ? 'checked' : '';
                var disabledAttr = canClean ? '' : 'disabled';
                bodyHtml += '<tr>';
                bodyHtml += '<td><input type="checkbox" class="cleaner-file-cb" value="' + c.path.replace(/"/g, '&quot;') + '" data-path="' + c.path.replace(/"/g, '&quot;') + '" ' + checked + ' ' + disabledAttr + '></td>';
                bodyHtml += '<td style="word-break:break-all;font-size:12px;font-family:Consolas,Monaco,monospace;">' + c.display_path + '</td>';
                bodyHtml += '<td>' + c.size_human + '</td>';
                bodyHtml += '<td>' + (c.mtime_text || '-') + '</td>';
                bodyHtml += '<td>' + (c.reason || '-') + '</td>';
                bodyHtml += '</tr>';
            });
        }
        bodyHtml += '</tbody></table>';
        bodyHtml += '<div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center;">';
        bodyHtml += '<label style="font-size:13px;color:#475569;"><input type="checkbox" id="selectAllCb"> 全选可清理项</label>';
        bodyHtml += '<button class="layui-btn layui-btn-danger" id="execCleanBtn" style="margin:0;" ' + (data.summary.cleanable > 0 ? '' : 'disabled') + '><i class="fa fa-trash"></i> 执行清理</button>';
        bodyHtml += '</div>';
        bodyHtml += '</div>';

        var layerIndex = layer.open({
            type: 1,
            title: '文件预览：' + (data.name || dir),
            area: ['860px', '72%'],
            content: bodyHtml,
            shade: [0.5, '#000'],
            shadeClose: 0,
            closeBtn: 1,
            success: function(layero){
                // 全选/取消
                layero.find('#selectAllCb').on('change', function(){
                    var check = $(this).prop('checked');
                    layero.find('.cleaner-file-cb:not([disabled])').prop('checked', check);
                });
                // 执行清理
                layero.find('#execCleanBtn').on('click', function(){
                    var paths = [];
                    layero.find('.cleaner-file-cb:checked').each(function(){
                        paths.push($(this).data('path'));
                    });
                    if(!paths.length){
                        layer.msg('请勾选至少一个文件');
                        return;
                    }
                    layer.close(layerIndex);
                    doneCallback(paths);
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
            layer.msg(res.message, {icon: 1});
            doScan();
        }).fail(function(){
            layer.close(load);
            layer.msg('清理请求失败');
        });
    }

    // 重新扫描按钮
    $('#scanBtn').on('click', function(){
        doScan();
    });
});
</script>
</body>
</html>