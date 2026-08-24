<?php

namespace App\Apps\CmsproCleaner\Tests\Feature;

use App\Apps\CmsproCleaner\Services\CleanerService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class CleanerServiceTest extends TestCase
{
    protected CleanerService $service;

    /** @var string 临时测试目录 */
    protected string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CleanerService::class);
        $this->tempDir = storage_path('app/cleaner_test_' . uniqid());
    }

    protected function tearDown(): void
    {
        if (is_dir($this->tempDir)) {
            File::deleteDirectory($this->tempDir);
        }
        parent::tearDown();
    }

    public function test_resolvePath_public前缀解析到public目录(): void
    {
        $path = $this->service->resolvePath('public/robots.txt');
        $this->assertEquals(public_path('robots.txt'), $path);
    }

    public function test_resolvePath_public_uploads前缀解析到public目录(): void
    {
        $path = $this->service->resolvePath('public/uploads/demo/file.txt');
        $this->assertEquals(public_path('uploads/demo/file.txt'), $path);
    }

    public function test_resolvePath_app_Apps前缀解析到项目根(): void
    {
        $path = $this->service->resolvePath('app/Apps/CmsproDemo/private/tmp');
        $this->assertEquals(base_path('app/Apps/CmsproDemo/private/tmp'), $path);
    }

    public function test_resolvePath_相对路径解析到storage根(): void
    {
        $path = $this->service->resolvePath('app_versionsvr/packages');
        $this->assertEquals(storage_path('app_versionsvr/packages'), $path);
    }

    public function test_preview_ttl策略标记超期文件可清理(): void
    {
        $dir = $this->tempDir . '/old';
        File::makeDirectory($dir, 0755, true);
        $oldFile = $dir . '/backup-2020.zip';
        $newFile = $dir . '/backup-latest.zip';

        file_put_contents($oldFile, 'x');
        file_put_contents($newFile, 'y');
        touch($oldFile, time() - 40 * 86400); // 40 天前
        touch($newFile, time());                 // 刚修改

        $rf = [
            'strategy' => 'ttl',
            'ttl_days' => 30,
            'pattern' => ['*.zip'],
        ];

        $candidates = $this->service->computeCandidates($dir, $rf);

        $cleanable = array_filter($candidates, fn ($c) => $c['cleanable']);
        $keeper = array_values(array_filter($candidates, fn ($c) => str_contains($c['path'], 'backup-latest.zip')))[0];

        $this->assertCount(1, $cleanable);
        $this->assertTrue(str_contains($keeper['path'], 'backup-latest.zip'));
        $this->assertFalse($keeper['cleanable']);
    }

    public function test_preview_keepLatest策略保留最近N个(): void
    {
        $dir = $this->tempDir . '/pkg';
        File::makeDirectory($dir, 0755, true);

        // 创建 5 个包，mtime 依次递减
        for ($i = 0; $i < 5; $i++) {
            $f = $dir . '/pkg-' . $i . '.zip';
            file_put_contents($f, 'x');
            touch($f, time() - $i * 86400); // i 越小越新
        }

        $rf = [
            'strategy' => 'keep_latest',
            'keep' => 2,
            'pattern' => ['*.zip'],
        ];

        $candidates = $this->service->preview($rf, $dir);

        $cleanable = array_filter($candidates, fn ($c) => $c['cleanable']);
        $this->assertCount(3, $cleanable); // 保留最近 2 个，清理 3 个
    }

    public function test_preview_protected策略不产生可清理项(): void
    {
        $dir = $this->tempDir . '/prot';
        File::makeDirectory($dir, 0755, true);
        file_put_contents($dir . '/a.txt', 'x');
        touch($dir . '/a.txt', time() - 50 * 86400);

        $rf = [
            'strategy' => 'protected',
            'protected' => true,
        ];

        $candidates = $this->service->computeCandidates($dir, $rf);
        $this->assertCount(0, $candidates);
    }

    public function test_scanAll识别未声明的storage目录为孤儿组(): void
    {
        // 在真实 storage/app 下创建临时目录，模拟未声明孤儿
        $dir = storage_path('app/cleaner_orphan_' . uniqid());
        File::makeDirectory($dir, 0755, true);
        file_put_contents($dir . '/t.txt', 'x');

        try {
            $groups = $this->service->scanAll();
            $orphan = null;
            foreach ($groups as $group) {
                if (($group['app_status'] ?? '') === 'unmanaged') {
                    $orphan = $group;
                    break;
                }
            }

            $this->assertNotNull($orphan, '应存在未声明孤儿分组');
            $this->assertSame('未声明', $orphan['app_status_label']);
            $dirs = array_column($orphan['items'], 'dir');
            $target = 'app/' . basename($dir);
            $this->assertContains($target, $dirs);

            $found = null;
            foreach ($orphan['items'] as $item) {
                if ($item['dir'] === $target) {
                    $found = $item;
                }
            }
            $this->assertNotNull($found);
            $this->assertTrue($found['exists']);
        } finally {
            if (is_dir($dir)) {
                File::deleteDirectory($dir);
            }
        }
    }

    public function test_collectFiles匹配子目录pattern(): void
    {
        $base = storage_path('app/cleaner_sub_' . uniqid());
        File::makeDirectory($base . '/sub', 0755, true);
        file_put_contents($base . '/a.txt', 'a');
        file_put_contents($base . '/sub/b.txt', 'b');

        try {
            $rf = [
                'dir' => $base,
                'strategy' => 'manual',
                'keep' => 0,
                'ttl_days' => 0,
                'pattern' => ['sub/*.txt'],
                'protected' => false,
            ];
            $c = $this->service->computeCandidates($base, $rf);
            $names = array_map(fn ($x) => basename($x['path']), $c);
            // 仅子目录 sub/b.txt 命中，顶层 a.txt 不匹配
            $this->assertSame(['b.txt'], $names);
        } finally {
            File::deleteDirectory($base);
        }
    }

    public function test_scanAll包含系统级清理分组(): void
    {
        $groups = $this->service->scanAll();
        $found = null;
        foreach ($groups as $group) {
            if (($group['app_status'] ?? '') === 'system') {
                $found = $group;
                break;
            }
        }

        $this->assertNotNull($found, '应存在系统级清理分组');
        $this->assertSame('系统级清理', $found['app_name']);
        $this->assertNotEmpty($found['items']);
    }

    public function test_scanAll仅返回含有runtime_files声明的应用(): void
    {
        // 使用真实应用清单扫描：只要不抛异常且返回数组即可
        $groups = $this->service->scanAll();
        $this->assertIsArray($groups);
        foreach ($groups as $group) {
            $this->assertArrayHasKey('app_name', $group);
            $this->assertArrayHasKey('app_dir', $group);
            $this->assertArrayHasKey('app_id', $group);
            $this->assertArrayHasKey('app_status', $group);
            $this->assertArrayHasKey('app_status_label', $group);
            $this->assertNotEmpty($group['items']);
            foreach ($group['items'] as $item) {
                $this->assertArrayHasKey('path', $item);
                $this->assertArrayHasKey('strategy', $item);
            }
        }
    }
}