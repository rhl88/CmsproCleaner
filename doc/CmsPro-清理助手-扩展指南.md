# CmsPro-清理助手-扩展指南

> 应用ID：`cmspro.cleaner` | 文档类型：应用拓展文档（扩展指南） | 应用版本：1.1.0

## 1. 扩展定位

清理助手是一个**消费型**应用：它不对外提供新增数据能力，而是**读取各应用在 `manifest.json` 中声明的 `runtime_files`**，据此计算并清理运行期技术文件。因此，各应用的扩展方式就是「正确地声明运行时可清理目录」。

本指南说明：其它应用 / 新应用如何接入清理助手，以及本应用对外可复用的服务能力。

## 2. 如何接入清理助手（供应用开发者）

在任意应用的 `manifest.json` 中声明 `runtime_files` 数组（与 `menus`、`permissions` 同级）即可被清理助手识别与处理：

```json
{
    "id": "myapp",
    "name": "示例应用",
    "runtime_files": [
        {
            "key": "download_cache",
            "name": "下载缓存目录",
            "dir": "app_versionsvr/tmp/download",
            "type": "cache",
            "description": "下载过程产生的临时文件，可清理",
            "cleanable": true,
            "strategy": "ttl",
            "ttl_days": 7,
            "pattern": ["*.zip", "*.tmp"]
        }
    ]
}
```

### 2.1 dir 路径取值规则

| 写法 | 解析目标 |
|------|----------|
| `uploads/xxx`、`public/xxx` | `public/` 下对应目录 |
| `app/Apps/xxx/...` | 项目根下对应目录 |
| `app/xxx` | 项目根下对应目录 |
| 其它相对值（如 `app_versionsvr/packages`） | `storage/` 下对应目录 |
| 绝对路径（`/tmp/xxx`、`C:\xxx`） | 直接使用 |

### 2.2 清理策略

| strategy | 行为 |
|----------|------|
| `ttl` | 文件最后修改超过 `ttl_days` 天即判定可清理 |
| `keep_latest` | 按修改时间取最近 `keep` 个保留，其余可清理 |
| `manual` | 默认可勾选删除（不入快速清理），仅人工选择 |
| `protected` | 只读展示，永不删除 |

> 有 `protected: true` 或 `strategy: 'protected'` 的项在任何情况下都不会被清理，适用于证书、密钥等必须保留的目录。

### 2.3 pattern 通配符

- 无模式时匹配目录下**全部文件**（递归）。
- 模式含 `/` 时按相对目录路径匹配（如 `sub/*.txt`），否则按文件名通配（如 `*.zip`）。
- 多个模式取并集；隐藏文件（以 `.` 开头）、`.tmp`/`~` 结尾临时文件自动排除。

## 3. 对外可复用能力

本应用不声明扩展点 / 钩子，但 `CleanerService` 可在 PHP 侧按需复用（同在框架进程内）：

```php
use App\Apps\CmsproCleaner\Services\CleanerService;

$service = app(CleanerService::class);

// 全量扫描各应用 runtime_files，返回分组结构
$groups = $service->scanAll();

// 解析 runtime_files.dir 为绝对路径
$abs = $service->resolvePath($rf['dir']);

// 计算某目录可清理文件（含策略判定）
$candidates = $service->preview($rf, $abs);

// 删除指定文件集合
$result = $service->delete($paths, $rf);

// 记录清理操作日志
$service->logClean($rf, $paths, $freed, 'success');
```

## 4. HTTP 接口（供前端 / 第三方后台对接）

所有接口位于 `/admin/cmspro/cleaner/api`，需后台登录（`auth:admin`）。

| 方法 | 路径 | 所需权限 | 参数 | 返回 |
|------|------|----------|------|------|
| POST | `/scan` | `cmspro.cleaner.manage` | — | `data.groups`、`data.summary` |
| POST | `/preview` | `cmspro.cleaner.clean` | `dir`(必填)、`path`、`strategy`、`keep`、`ttl_days`、`pattern`、`protected` 等 | `data.candidates`、`data.summary` |
| POST | `/clean` | `cmspro.cleaner.clean` | `paths`(必填数组)、`dir`(必填) 等 | `data.deleted`、`data.freed`、`data.failures` |

统一响应结构：`{ code, message, data }`，`code === 0` 表示成功；验证失败为 `4xx`，无权限为 `403`，未登录为 `401`。

## 5. 安全边界

删除路径必须通过 `CleanerService::isSafeToDelete` 校验：拒绝空/根路径、项目根、storage 根、public 根及**操作系统关键目录黑名单**（Windows：`C:\Windows`、`C:\Program Files` 等；Unix：`/etc`、`/usr`、`/bin` 等）。应用自有区域（项目根/storage/public）豁免此黑名单，避免项目部署在 `/var` 等父目录时被误拦截。

## 6. 版本兼容

- 当前版本 `1.1.0`，需要 CmsPro ≥ 5.1.1、PHP ≥ 8.3。
- `runtime_files` 字段规范见 `docs/CmsPro-v5-应用开发文档.md` 第六章；如升级导致字段变化，应同步回写本指南。