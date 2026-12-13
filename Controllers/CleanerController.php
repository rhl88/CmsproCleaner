<?php

namespace App\Apps\CmsproCleaner\Controllers;

use App\Apps\CmsproCleaner\Services\CleanerService;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class CleanerController extends Controller
{
    protected CleanerService $service;

    public function __construct(CleanerService $service)
    {
        $this->service = $service;
    }

    /**
     * 清理助手首页
     */
    public function index(Request $request)
    {
        $this->authorizePermission($request, 'cmspro.cleaner.manage');

        return view('cmspro.cleaner::Admin.index');
    }

    /**
     * 清理助手 · 移动端首页
     *
     * 页面只渲染 WebOS 移动端外壳（wm-* 组件），扫描 / 预览 / 清理全部复用本应用
     * 现有 /api/* 接口，权限口径与桌面版一致：页面需 manage，执行清理需 clean。
     */
    public function mobile(Request $request)
    {
        $this->authorizePermission($request, 'cmspro.cleaner.manage');

        $user = $request->user('admin');

        return view('cmspro.cleaner::Mobile.index', [
            'canClean' => (bool) ($user && $user->hasPermission('cmspro.cleaner.clean')),
        ]);
    }

    /**
     * API：扫描全部应用 runtime_files
     */
    public function apiScan(Request $request)
    {
        $this->authorizePermission($request, 'cmspro.cleaner.manage');

        $groups = $this->service->scanAll();

        // 计算汇总
        $totalItems = 0;
        $totalExists = 0;
        $totalSize = 0;
        foreach ($groups as $group) {
            foreach ($group['items'] as $item) {
                $totalItems++;
                if ($item['exists']) {
                    $totalExists++;
                    $totalSize += $item['size'];
                }
            }
        }

        return response()->json([
            'code' => 0,
            'message' => 'success',
            'data' => [
                'groups' => $groups,
                'summary' => [
                    'app_count' => count($groups),
                    'item_count' => $totalItems,
                    'exist_count' => $totalExists,
                    'total_size' => $totalSize,
                    'total_size_human' => $this->service->humanSize($totalSize),
                ],
            ],
        ]);
    }

    /**
     * API：预览指定 runtime_files 的可清理文件
     */
    public function apiPreview(Request $request)
    {
        $this->authorizePermission($request, 'cmspro.cleaner.clean');

        $request->validate([
            'dir' => 'required|string',
        ]);

        $rf = $this->buildRfFromRequest($request);
        // 支持直接传入绝对路径（用于未声明孤儿目录），否则按 dir 解析
        $absPath = (string) $request->input('path', '');
        if ($absPath === '') {
            $absPath = $this->service->resolvePath($rf['dir']);
        }

        if (! $absPath || (! is_dir($absPath) && ! is_file($absPath))) {
            return response()->json([
                'code' => 404,
                'message' => '目录或文件不存在',
                'data' => [],
            ], 404);
        }

        $candidates = $this->service->preview($rf, $absPath);

        $cleanableCount = 0;
        $cleanableSize = 0;
        foreach ($candidates as $c) {
            if ($c['cleanable']) {
                $cleanableCount++;
                $cleanableSize += $c['size'];
            }
        }

        return response()->json([
            'code' => 0,
            'message' => 'success',
            'data' => [
                'name' => $rf['name'] ?? $rf['dir'],
                'dir' => $rf['dir'],
                'path' => $absPath,
                'strategy' => $rf['strategy'] ?? 'manual',
                'candidates' => $candidates,
                'summary' => [
                    'total' => count($candidates),
                    'cleanable' => $cleanableCount,
                    'cleanable_size' => $cleanableSize,
                    'cleanable_size_human' => $this->service->humanSize($cleanableSize),
                ],
            ],
        ]);
    }

    /**
     * API：执行删除
     */
    public function apiClean(Request $request)
    {
        $this->authorizePermission($request, 'cmspro.cleaner.clean');

        $request->validate([
            'paths' => 'required|array',
            'dir' => 'required|string',
        ]);

        $paths = array_values(array_filter((array) $request->input('paths', [])));
        if (empty($paths)) {
            return response()->json([
                'code' => 400,
                'message' => '请选择要清理的文件',
            ], 400);
        }

        $rf = $this->buildRfFromRequest($request);

        $result = $this->service->delete($paths, $rf);
        $this->service->logClean($rf, $paths, $result['freed'], $result['deleted'] > 0 ? 'success' : 'fail', implode('; ', $result['failures']));

        return response()->json([
            'code' => 0,
            'message' => "清理完成：成功 {$result['deleted']} 项，释放 " . $this->service->humanSize($result['freed']) . (empty($result['failures']) ? '' : '，失败 ' . count($result['failures']) . ' 项'),
            'data' => $result,
        ]);
    }

    /**
     * 校验当前后台用户是否具备指定权限，无权限则抛出 403（无访问权限）
     */
    protected function authorizePermission(Request $request, string $permission): void
    {
        $user = $request->user('admin');
        if (! $user || ! $user->hasPermission($permission)) {
            throw new AuthorizationException('无访问权限');
        }
    }

    /**
     * 从请求参数组装 runtime_files 声明
     *
     * @return array<string, mixed>
     */
    protected function buildRfFromRequest(Request $request): array
    {
        return [
            'app_name' => (string) $request->input('app_name', ''),
            'key' => (string) $request->input('key', ''),
            'name' => (string) $request->input('name', ''),
            'dir' => (string) $request->input('dir', ''),
            'type' => (string) $request->input('type', 'other'),
            'description' => (string) $request->input('description', ''),
            'cleanable' => $request->boolean('cleanable'),
            'strategy' => (string) $request->input('strategy', 'manual'),
            'keep' => (int) $request->input('keep', 0),
            'ttl_days' => (int) $request->input('ttl_days', 0),
            'pattern' => (array) $request->input('pattern', []),
            'protected' => $request->boolean('protected'),
        ];
    }
}