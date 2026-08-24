<?php

namespace App\Apps\CmsproCleaner\Services;

use App\Models\OperationLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

/**
 * 清理助手核心服务
 *
 * 直接扫描 app/Apps/ 下各应用的 manifest.json，读取 runtime_files 声明，
 * 收集运行时目录清单，依据 strategy（keep_latest / ttl / manual / protected）
 * 计算可清理文件。不依赖数据库建表。
 */
class CleanerService
{
    /**
     * 应用根目录
     */
    protected string $appsPath;

    /**
     * storage 绝对路径
     */
    protected string $storagePath;

    public function __construct()
    {
        $this->appsPath = config('apps.path', base_path('app/Apps'));
        $this->storagePath = storage_path();
    }

    /**
     * 扫描全部应用 manifest.json，聚合运行时文件声明与目录实际状态
     *
     * @return array<int, array<string, mixed>> 每个应用一个分组
     */
    public function scanAll(): array
    {
        $result = [];

        // 预加载当前已安装应用（app_id -> AppModel），用于区分已卸载残留
        $installedApps = $this->loadInstalledApps();

        // 收集所有被应用声明的 storage 相对目录，用于识别未声明孤儿目录
        $declaredStorageRel = [];

        $dirs = glob($this->appsPath . '/*', GLOB_ONLYDIR);
        sort($dirs);

        foreach ($dirs as $dir) {
            $manifestPath = $dir . '/manifest.json';
            if (! is_file($manifestPath)) {
                continue;
            }

            $manifest = json_decode((string) file_get_contents($manifestPath), true);
            if (! is_array($manifest)) {
                continue;
            }

            $runtimeFiles = $manifest['runtime_files'] ?? [];
            if (! is_array($runtimeFiles)) {
                $runtimeFiles = [];
            }

            // 收集所有声明的 storage 相对目录（供未声明目录判定）
            foreach ($runtimeFiles as $rf) {
                if (! is_array($rf)) {
                    continue;
                }
                $rel = $this->storageRelOfDir((string) ($rf['dir'] ?? ''));
                if ($rel !== null) {
                    $declaredStorageRel[] = $rel;
                }
            }

            // 空目录时跳过（无运行时文件声明）
            if (empty($runtimeFiles)) {
                continue;
            }

            $appId = $manifest['id'] ?? basename($dir);
            $appName = (string) ($manifest['name'] ?? basename($dir));
            $appIcon = (string) ($manifest['icon'] ?? 'fa fa-cube');
            $appStatus = $this->resolveAppStatus($installedApps, $appId);

            $items = [];
            foreach ($runtimeFiles as $rf) {
                if (! is_array($rf) || empty($rf['dir'])) {
                    continue;
                }
                $item = $this->buildItem($appName, $appId, $rf);
                if ($item['path']) {
                    $item['exists'] = is_dir($item['path']) || is_file($item['path']);
                    $item['size'] = $item['exists'] ? $this->dirSize($item['path']) : 0;
                    $item['size_human'] = $item['exists'] ? $this->humanSize($item['size']) : '-';
                    $item['file_count'] = $item['exists'] ? $this->fileCount($item['path']) : 0;
                    $items[] = $item;
                }
            }

            if (! empty($items)) {
                $result[] = [
                    'app_name' => $appName,
                    'app_dir' => basename($dir),
                    'app_id' => $appId,
                    'app_icon' => $appIcon,
                    'app_icon_url' => $appId ? url('/api/app/' . $appId . '/icon') : '',
                    'app_status' => $appStatus['code'],
                    'app_status_label' => $appStatus['label'],
                    'app_status_badge' => $appStatus['badge'],
                    'items' => $items,
                ];
            }
        }

        // 系统级清理项（框架缓存、日志、临时文件等）
        $systemItems = $this->scanSystemItems();
        if (! empty($systemItems)) {
            $result[] = [
                'app_name' => '系统级清理',
                'app_dir' => 'system',
                'app_id' => '',
                'app_icon' => 'fa fa-cogs',
                'app_icon_url' => '',
                'app_status' => 'system',
                'app_status_label' => '系统级',
                'app_status_badge' => 'primary',
                'items' => $systemItems,
            ];
        }

        // 末位展示 storage 中未被任何应用声明的目录（孤儿），供确认清理
        $unmanaged = $this->scanUnmanagedStorageDirs($declaredStorageRel);
        if (! empty($unmanaged)) {
            $result[] = [
                'app_name' => 'storage 未声明目录',
                'app_dir' => 'storage',
                'app_id' => '',
                'app_icon' => 'fa fa-folder-open',
                'app_icon_url' => '',
                'app_status' => 'unmanaged',
                'app_status_label' => '未声明',
                'app_status_badge' => 'warning',
                'items' => $unmanaged,
            ];
        }

        return $result;
    }

    /**
     * 提取 dir 的 storage 相对路径表示（非 storage 范围返回 null）
     *
     * public/uploads、public/、app/Apps、绝对路径均不属 storage 相对目录；
     * 其余（如 app_versionsvr/private、app/ipdb、upgrades）视为 storage 相对路径。
     */
    protected function storageRelOfDir(string $dir): ?string
    {
        $dir = trim($dir);
        if ($dir === '') {
            return null;
        }
        if ($this->isAbsolutePath($dir)) {
            return null;
        }
        $normalized = str_replace('\\', '/', $dir);
        if (str_starts_with($normalized, 'public/')) {
            return null;
        }
        if (str_starts_with($normalized, 'app/Apps')) {
            return null;
        }

        return $normalized;
    }

    /**
     * 扫描 storage 中未被任何应用 runtime_files 声明的目录
     *
     * 特征识别参考 CmsproMigrator\Support\StorageDataCatalog：
     * 扫描 storage/app 一级子目录 + storage/app/private、public 二级子目录，
     * 排除框架/运行容器目录。未被声明覆盖的即为孤儿目录，供人工确认清理。
     *
     * @param array<int, string> $declaredStorageRel 已声明的 storage 相对目录
     * @return array<int, array<string, mixed>>
     */
    protected function scanUnmanagedStorageDirs(array $declaredStorageRel): array
    {
        $candidates = [];
        $appBase = $this->storagePath . DIRECTORY_SEPARATOR . 'app';

        foreach ($this->childDirs($appBase) as $name) {
            $candidates[] = 'app/' . $name;
        }
        foreach (['app/private', 'app/public'] as $parent) {
            foreach ($this->childDirs($this->storagePath . DIRECTORY_SEPARATOR . $parent) as $name) {
                $candidates[] = $parent . '/' . $name;
            }
        }

        // 框架/运行容器目录，不作为孤儿展示
        $never = ['app/private', 'app/public', 'app/tmp', 'app_migrator', 'framework'];

        $result = [];
        foreach ($candidates as $rel) {
            if (in_array($rel, $never, true)) {
                continue;
            }
            if ($this->isDeclaredStorageDir($rel, $declaredStorageRel)) {
                continue;
            }

            $absPath = $this->storagePath . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $rel), DIRECTORY_SEPARATOR);
            $exists = is_dir($absPath);
            $size = $exists ? $this->dirSize($absPath) : 0;

            $result[] = [
                'app_name' => 'storage',
                'app_dir' => 'storage',
                'app_id' => '',
                'key' => 'storage_unmanaged_' . preg_replace('/[^a-z0-9]+/i', '_', str_replace('/', '-', $rel)),
                'name' => basename($rel),
                'dir' => $rel,
                'path' => $absPath,
                'type' => 'other',
                'description' => '未在各应用 manifest runtime_files 中声明的 storage 目录，请确认内容后再决定是否清理',
                'cleanable' => true,
                'strategy' => 'manual',
                'keep' => 0,
                'ttl_days' => 0,
                'pattern' => [],
                'protected' => false,
                'exists' => $exists,
                'size' => $size,
                'size_human' => $exists ? $this->humanSize($size) : '-',
                'file_count' => $exists ? $this->fileCount($absPath) : 0,
                'candidates' => [],
            ];
        }

        usort($result, fn ($a, $b) => strcmp($a['dir'], $b['dir']));

        return $result;
    }

    /**
     * 系统级清理项清单（框架缓存、日志、临时文件等）
     *
     * 所有 dir 均为 storage 相对路径；删除后可自动重建或由 TTL 判定可清理。
     */
    protected function systemRuntimeItems(): array
    {
        return [
            [
                'key' => 'view_compiled',
                'name' => '视图编译缓存',
                'dir' => 'framework/views',
                'type' => 'cache',
                'description' => 'Blade 编译后的视图缓存，删除后访问页面会自动重新编译',
                'cleanable' => true,
                'strategy' => 'manual',
                'pattern' => [],
                'protected' => false,
            ],
            [
                'key' => 'file_cache',
                'name' => '框架文件缓存',
                'dir' => 'framework/cache/data',
                'type' => 'cache',
                'description' => '文件缓存数据（Cache 驱动的落盘文件），删除后自动重建',
                'cleanable' => true,
                'strategy' => 'manual',
                'pattern' => [],
                'protected' => false,
            ],
            [
                'key' => 'system_logs',
                'name' => '日志文件',
                'dir' => 'logs',
                'type' => 'log',
                'description' => '应用日志，超过 7 天自动标记可清理',
                'cleanable' => true,
                'strategy' => 'ttl',
                'ttl_days' => 7,
                'pattern' => ['*.log'],
                'protected' => false,
            ],
            [
                'key' => 'sessions',
                'name' => '会话文件',
                'dir' => 'framework/sessions',
                'type' => 'temp',
                'description' => '会话文件，删除会导致所有当前登录用户被登出，请谨慎',
                'cleanable' => true,
                'strategy' => 'manual',
                'pattern' => [],
                'protected' => false,
            ],
            [
                'key' => 'testing_tmp',
                'name' => '测试临时文件',
                'dir' => 'framework/testing',
                'type' => 'temp',
                'description' => '运行测试时生成的临时文件',
                'cleanable' => true,
                'strategy' => 'manual',
                'pattern' => [],
                'protected' => false,
            ],
        ];
    }

    /**
     * 扫描系统级清理项，返回与运行时项相同的 item 结构
     *
     * @return array<int, array<string, mixed>>
     */
    protected function scanSystemItems(): array
    {
        $items = [];
        foreach ($this->systemRuntimeItems() as $rf) {
            $item = $this->buildItem('system', 'system', $rf);
            if (empty($item['path'])) {
                continue;
            }
            $item['app_name'] = 'system';
            $item['exists'] = is_dir($item['path']) || is_file($item['path']);
            $item['size'] = $item['exists'] ? $this->dirSize($item['path']) : 0;
            $item['size_human'] = $item['exists'] ? $this->humanSize($item['size']) : '-';
            $item['file_count'] = $item['exists'] ? $this->fileCount($item['path']) : 0;
            $items[] = $item;
        }

        return $items;
    }

    /**
     * 判断相对 storage 目录是否已被任何应用声明覆盖（精确或前缀）
     *
     * @param array<int, string> $declaredStorageRel
     */
    protected function isDeclaredStorageDir(string $rel, array $declaredStorageRel): bool
    {
        foreach ($declaredStorageRel as $declared) {
            if ($rel === $declared) {
                return true;
            }
            // 声明是当前目录的子路径（如声明 filters 覆盖更深处），视为已覆盖
            if (str_starts_with($rel, $declared . '/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * 列出目录的一级子目录名（目录不存在返回空数组）
     *
     * @return array<int, string>
     */
    protected function childDirs(string $absPath): array
    {
        if (! is_dir($absPath)) {
            return [];
        }

        $names = [];
        foreach (scandir($absPath) ?: [] as $name) {
            if ($name !== '.' && $name !== '..' && is_dir($absPath . DIRECTORY_SEPARATOR . $name)) {
                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * 加载当前已安装应用（app_id => AppModel）
     *
     * @return \App\Models\AppModel[]
     */
    protected function loadInstalledApps(): array
    {
        try {
            return \App\Models\AppModel::all()->keyBy('app_id')->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * 解析应用的安装状态（enabled/installed/disabled/uninstalled）
     *
     * @param \App\Models\AppModel[] $installedApps
     * @return array{code: string, label: string, badge: string}
     */
    protected function resolveAppStatus(array $installedApps, string $appId): array
    {
        $model = $installedApps[$appId] ?? null;
        if ($model === null) {
            return ['code' => 'uninstalled', 'label' => '已卸载', 'badge' => 'danger'];
        }

        return match ($model->status->value ?? null) {
            \App\Enums\AppStatus::ENABLED->value => ['code' => 'enabled', 'label' => '已启用', 'badge' => 'success'],
            \App\Enums\AppStatus::DISABLED->value => ['code' => 'disabled', 'label' => '已禁用', 'badge' => 'warning'],
            default => ['code' => 'installed', 'label' => '已安装', 'badge' => 'warning'],
        };
    }

    /**
     * 计算单个 runtime_files 声明的绝对路径与基础信息
     *
     * @return array<string, mixed>
     */
    protected function buildItem(string $appName, string $appId, array $rf): array
    {
        $dir = trim((string) ($rf['dir'] ?? ''));

        // 解析绝对路径
        $absPath = $this->resolvePath($dir);

        return [
            'app_name' => $appName,
            'app_id' => $appId,
            'key' => $rf['key'] ?? '',
            'name' => $rf['name'] ?? $dir,
            'dir' => $dir,
            'path' => $absPath,
            'type' => $rf['type'] ?? 'other',
            'description' => $rf['description'] ?? '',
            'cleanable' => (bool) ($rf['cleanable'] ?? true),
            'strategy' => $rf['strategy'] ?? 'manual',
            'keep' => (int) ($rf['keep'] ?? 0),
            'ttl_days' => (int) ($rf['ttl_days'] ?? 0),
            'pattern' => $rf['pattern'] ?? [],
            'protected' => (bool) ($rf['protected'] ?? false),
            'exists' => false,
            'size' => 0,
            'size_human' => '-',
            'file_count' => 0,
            'candidates' => [],
        ];
    }

    /**
     * 解析 runtime_files.dir 为绝对路径
     *
     * 依据开发文档：
     * - 相对 storage/ 根：如 app_versionsvr/packages → storage/app_versionsvr/packages
     * - public/uploads/ 前缀：uploads/xxx → public/uploads/xxx
     * - public/ 前缀：public/xxx → public/xxx
     * - app/Apps/ 前缀或应用内目录：解析到项目根
     * - 绝对路径：直接使用
     *
     * @return string 解析后的绝对路径，无法解析返回空串
     */
    public function resolvePath(string $dir): string
    {
        $dir = trim($dir);
        if ($dir === '' || $dir === 'sys_get_temp_dir()') {
            return '';
        }

        // 绝对路径直接使用（如 /tmp/xxx 或 Windows C:\xxx）
        if ($this->isAbsolutePath($dir)) {
            return $dir;
        }

        $normalized = str_replace('\\', '/', $dir);
        // public/uploads 前缀：相对 public/
        if (str_starts_with($normalized, 'public/uploads')) {
            return public_path(substr($normalized, strlen('public/')));
        }
        // public 前缀：相对 public/
        if (str_starts_with($normalized, 'public/')) {
            return public_path(substr($normalized, strlen('public/')));
        }
        // app/Apps 前缀：相对项目根
        if (str_starts_with($normalized, 'app/Apps')) {
            return base_path($normalized);
        }
        // 应用内目录（如 app/ipdb、app/private/mddoc）：相对项目根
        if (str_starts_with($normalized, 'app/')) {
            return base_path($normalized);
        }

        // 其余相对 storage/ 根
        return $this->storagePath . DIRECTORY_SEPARATOR . $normalized;
    }

    protected function isAbsolutePath(string $path): bool
    {
        // Unix 绝对路径
        if (str_starts_with($path, '/')) {
            return true;
        }
        // Windows 绝对路径（盘符）
        if (preg_match('/^[A-Za-z]:[\\\\\/]/', $path)) {
            return true;
        }
        // Windows UNC
        if (str_starts_with($path, '\\\\')) {
            return true;
        }
        return false;
    }

    /**
     * 计算某一路径下所有可清理文件
     *
     * @return array<int, array<string, mixed>>
     */
    public function computeCandidates(string $absPath, array $rf): array
    {
        if (! is_dir($absPath)) {
            return [];
        }

        $strategy = $rf['strategy'] ?? 'manual';
        // protected 策略：永不产生可清理项
        if ($strategy === 'protected' || ! empty($rf['protected'])) {
            return [];
        }

        $candidates = [];
        $pattern = $rf['pattern'] ?? [];

        // 收集目标文件
        if (is_file($absPath)) {
            $files = [$absPath];
        } else {
            $files = $this->collectFiles($absPath, $pattern);
        }

        if (empty($files)) {
            return [];
        }

        // 计算每个文件的清理依据，并打上可清理标记
        foreach ($files as $file) {
            $mtime = (int) @filemtime($file);
            $ageDays = $mtime > 0 ? max(0, (time() - $mtime) / 86400) : 0;
            $size = (int) @filesize($file);

            $entry = [
                'path' => $file,
                'display_path' => $this->shortPath($file),
                'size' => $size,
                'size_human' => $this->humanSize($size),
                'mtime' => $mtime,
                'mtime_text' => $mtime > 0 ? date('Y-m-d H:i:s', $mtime) : '-',
                'age_days' => round($ageDays, 1),
                'cleanable' => false,
                'reason' => '',
            ];

            $entry = $this->judgeCleanable($entry, $strategy, $rf, $ageDays);
            $candidates[] = $entry;
        }

        return $candidates;
    }

    /**
     * 按策略判定某个文件是否可清理，并给出原因
     *
     * @return array<string, mixed>
     */
    protected function judgeCleanable(array $entry, string $strategy, array $rf, float $ageDays): array
    {
        switch ($strategy) {
            case 'ttl':
                $ttl = (int) ($rf['ttl_days'] ?? 30);
                if ($ttl > 0 && $ageDays > $ttl) {
                    $entry['cleanable'] = true;
                    $entry['reason'] = "超过 {$ttl} 天未修改";
                }
                break;

            case 'keep_latest':
                $keep = (int) ($rf['keep'] ?? 5);
                // 需要排序后保留最近 N 个；此处先记录原始信息，由上层做整体排序判断
                $entry['keep_count'] = $keep;
                break;

            case 'manual':
                // 仅人工：默认不可自动清理，但标记为可选删除
                $entry['cleanable'] = false;
                $entry['reason'] = '仅人工清理';
                break;

            default:
                // protected 或未知策略
                $entry['cleanable'] = false;
                $entry['reason'] = '受保护，禁止清理';
                break;
        }

        return $entry;
    }

    /**
     * 对 keep_latest 策略应用「保留最近 N 个」规则
     */
    protected function applyKeepLatest(array $candidates, int $keep): array
    {
        // 按 mtime 降序（新的在前）
        usort($candidates, fn ($a, $b) => ($b['mtime'] ?? 0) <=> ($a['mtime'] ?? 0));

        $total = count($candidates);
        foreach ($candidates as $i => &$entry) {
            if ($i < $keep) {
                $entry['cleanable'] = false;
                $entry['reason'] = "保留最近 {$keep} 个";
            } else {
                $entry['cleanable'] = true;
                $entry['reason'] = "超出保留最近 {$keep} 个（共 {$total} 个）";
            }
        }
        unset($entry);

        return $candidates;
    }

    /**
     * 收集目录下匹配 pattern 的文件（递归，忽略子目录名与隐藏文件控制）
     *
     * @param array<string> $pattern 通配符数组，如 ["*.zip"]
     * @return array<string> 绝对路径数组
     */
    protected function collectFiles(string $dir, array $pattern): array
    {
        $files = [];
        $pattern = array_filter($pattern, fn ($p) => trim((string) $p) !== '');
        $dir = rtrim($dir, '/\\');

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            $name = $file->getFilename();
            // 跳过隐藏文件与临时文件
            if (str_starts_with($name, '.') || str_ends_with($name, '.tmp') || str_ends_with($name, '~')) {
                continue;
            }
            $abs = $file->getPathname();
            if (empty($pattern)) {
                $files[] = $abs;
                continue;
            }
            // 相对 dir 的路径（统一为 '/'），用于匹配含目录分隔符的模式
            $rel = ltrim(str_replace('\\', '/', substr($abs, strlen($dir))), '/');
            foreach ($pattern as $p) {
                $p = trim((string) $p);
                if ($p === '') {
                    continue;
                }
                // 含目录分隔符的模式按相对路径匹配，否则按文件名匹配（兼容两种声明方式）
                $target = (strpos($p, '/') !== false || strpos($p, '\\') !== false) ? $rel : $name;
                if (fnmatch($p, $target)) {
                    $files[] = $abs;
                    break;
                }
            }
        }

        // 排序便于展示稳定
        sort($files);
        return $files;
    }

    /**
     * 计算目录/文件大小
     */
    protected function dirSize(string $path): int
    {
        if (is_file($path)) {
            return (int) @filesize($path);
        }
        if (! is_dir($path)) {
            return 0;
        }
        $size = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $size += (int) @filesize($file->getPathname());
            }
        }
        return $size;
    }

    /**
     * 统计目录下文件个数
     */
    protected function fileCount(string $path): int
    {
        if (is_file($path)) {
            return 1;
        }
        if (! is_dir($path)) {
            return 0;
        }
        $count = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * 计算预览结果（对外 API 使用）：
     * 返回路径的处理结果，包含是否可批量清理及明细。
     *
     * @return array<int, array<string, mixed>>
     */
    public function preview(array $rf, string $absPath): array
    {
        $candidates = $this->computeCandidates($absPath, $rf);

        // keep_latest 策略在 computeCandidates 中未整体排序，这里补做
        if (($rf['strategy'] ?? 'manual') === 'keep_latest') {
            $keep = (int) ($rf['keep'] ?? 5);
            $candidates = $this->applyKeepLatest($candidates, $keep);
        }

        // manual: 标记为可人工选择删除（非 protected 时）
        if (($rf['strategy'] ?? 'manual') === 'manual' && empty($rf['protected'])) {
            foreach ($candidates as &$entry) {
                $entry['cleanable'] = true;
                $entry['reason'] = '人工清理';
            }
            unset($entry);
        }

        return $candidates;
    }

    /**
     * 执行删除一组文件，返回统计
     *
     * @param array<string> $paths 待删除的绝对路径
     * @param array<string, mixed> $rf runtime_files 声明
     * @return array<string, mixed> [deleted, freed, failures]
     */
    public function delete(array $paths, array $rf): array
    {
        $deleted = 0;
        $freed = 0;
        $failures = [];

        foreach ($paths as $idx => $path) {
            // 基本安全校验：拒绝空路径、根路径、站点关键目录
            if (! $this->isSafeToDelete($path)) {
                $failures[$idx] = '路径非法，已跳过：' . $this->shortPath($path);
                continue;
            }

            // 若为目录，则整目录删除（对 runtime_files 顶层路径删除）
            try {
                if (is_dir($path)) {
                    $size = $this->dirSize($path);
                    if (@File::deleteDirectory($path)) {
                        $deleted++;
                        $freed += $size;
                        Log::info('清理助手删除目录', ['path' => $path]);
                    } else {
                        $failures[$idx] = '目录删除失败：' . $this->shortPath($path);
                    }
                } elseif (is_file($path)) {
                    $size = (int) @filesize($path);
                    if (@unlink($path)) {
                        $deleted++;
                        $freed += $size;
                        Log::info('清理助手删除文件', ['path' => $path]);
                    } else {
                        $failures[$idx] = '文件删除失败：' . $this->shortPath($path);
                    }
                } else {
                    $failures[$idx] = '路径不存在：' . $this->shortPath($path);
                }
            } catch (\Throwable $e) {
                $failures[$idx] = '删除异常：' . $e->getMessage();
            }
        }

        return [
            'deleted' => $deleted,
            'freed' => $freed,
            'failures' => $failures,
        ];
    }

    /**
     * 记录清理操作日志到 admin_operation_logs
     */
    public function logClean(array $rf, array $paths, int $freed, string $result, string $errorMessage = ''): void
    {
        try {
            if (! class_exists(OperationLog::class)) {
                return;
            }
            $user = auth('admin')->user();
            OperationLog::create([
                'user_id' => $user->id ?? 0,
                'module' => 'cmspro.cleaner',
                'action' => 'clean',
                'method' => 'POST',
                'path' => '/admin/cmspro/cleaner/api/clean',
                'params' => [
                    'app' => $rf['app_name'] ?? '',
                    'key' => $rf['key'] ?? '',
                    'name' => $rf['name'] ?? '',
                    'dir' => $rf['dir'] ?? '',
                    'cleaned' => count($paths),
                    'freed' => $freed,
                    'result' => $result,
                ],
                'ip' => request()->ip() ?? '',
                'user_agent' => request()->userAgent() ?? '',
                'status' => 1,
                'error_message' => $errorMessage ?: null,
            ]);
        } catch (\Throwable $e) {
            Log::error('清理操作日志记录失败', ['error' => $e->getMessage()]);
        }
    }

    /**
     * 删除安全校验：防止误删系统关键目录/项目根
     */
    protected function isSafeToDelete(string $path): bool
    {
        if ($path === '' || $path === DIRECTORY_SEPARATOR) {
            return false;
        }
        // 项目根与 storage 根受保护
        $root = rtrim(base_path(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (str_starts_with($path, $root) && rtrim($path, DIRECTORY_SEPARATOR) === rtrim(base_path(), DIRECTORY_SEPARATOR)) {
            return false;
        }
        $storageRoot = rtrim($this->storagePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (rtrim($path, DIRECTORY_SEPARATOR) === rtrim($this->storagePath, DIRECTORY_SEPARATOR)) {
            return false;
        }
        // 禁止删除 public 根
        $publicRoot = rtrim(public_path(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (rtrim($path, DIRECTORY_SEPARATOR) === rtrim(public_path(), DIRECTORY_SEPARATOR)) {
            return false;
        }
        // 禁止删除操作系统关键目录（应用自有区域豁免，避免项目部署在 /var 等父目录时被误拦截）
        if ($this->isOsCriticalPath($path)) {
            return false;
        }
        return true;
    }

    /**
     * 判断路径是否落在操作系统关键目录内（非应用自有区域时）
     */
    protected function isOsCriticalPath(string $path): bool
    {
        $normalized = $this->normalizePointer($path);

        // 应用自有区域（项目根/storage/public）豁免
        foreach ([base_path(), $this->storagePath, public_path()] as $ownRoot) {
            $own = $this->normalizePointer($ownRoot);
            if ($normalized === $own || str_starts_with($normalized, $own . '/')) {
                return false;
            }
        }

        foreach ($this->osCriticalDirs() as $critical) {
            $base = $this->normalizePointer($critical);
            if ($normalized === $base || str_starts_with($normalized, $base . '/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * 操作系统关键目录黑名单（Windows / Unix）
     *
     * @return array<int, string>
     */
    protected function osCriticalDirs(): array
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            return [
                'C:\\Windows',
                'C:\\Windows\\System32',
                'C:\\Windows\\SysWOW64',
                'C:\\Program Files',
                'C:\\Program Files (x86)',
                'C:\\ProgramData',
                'C:\\System Volume Information',
            ];
        }

        return [
            '/etc',
            '/usr',
            '/bin',
            '/sbin',
            '/boot',
            '/dev',
            '/proc',
            '/sys',
            '/lib',
            '/lib64',
            '/root',
            '/var',
        ];
    }

    /**
     * 归一化路径用于黑名单比对：统一分隔符、转小写、去末尾分隔符
     */
    protected function normalizePointer(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = strtolower(rtrim($path, '/'));
        return $path;
    }

    /**
     * 缩短路径展示：相对项目根
     */
    protected function shortPath(string $path): string
    {
        $base = base_path();
        if (str_starts_with($path, $base)) {
            return '...' . substr($path, strlen($base));
        }
        return $path;
    }

    public function humanSize(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}