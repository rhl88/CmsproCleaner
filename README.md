# 清理助手 应用文档

> 应用ID：`cmspro.cleaner` | 文档版本：1.0.0 | 应用版本：1.0.0 | 依赖：PHP ≥ 8.3, CmsPro ≥ 5.0.0

- 官方地址：https://www.cmspro.cn/apps/cmspro.cleaner
- 本应用基于 CMSPRO 运行，请先安装 [CMSPRO](https://www.cmspro.cn/help/2)

## 1. 应用概述

清理助手用于统一管理各应用运行期产生的**运行时技术文件**（豁免附件规范的目录），避免垃圾文件堆积。

- **直接扫描**：读取 `app/Apps/` 下各应用 `manifest.json` 的 `runtime_files` 声明，聚合运行时目录清单，**不建表、不依赖数据库**；
- **清理策略**：依据声明中的 `strategy`（`keep_latest` / `ttl` / `manual` / `protected`）自动计算可清理项，受保护目录（证书、密钥等）只读展示、禁止删除；
- **先预览后删除**：删除前弹层展示可清理文件清单，人工勾选确认后执行；
- **操作留痕**：每次清理写入 `admin_operation_logs` 操作日志。

配套规范见 `docs/CmsPro-v5-应用开发文档.md` 第六章【运行时文件存储规范（豁免）】。

## 2. 目录结构

```
CmsproCleaner/
├── Controllers/
│   └── CleanerController.php          # HTTP 入口（首页/扫描/预览/清理）
├── Routes/
│   └── web.php                        # 后台页面 + API 路由（/admin/cmspro/cleaner）
├── Services/
│   └── CleanerService.php             # 扫描 manifest、路径解析、计算可清理项、执行删除、记录日志
├── Tests/
│   └── Feature/
│       └── CleanerServiceTest.php     # 核心逻辑测试（路径解析/策略判定/扫描）
├── Views/
│   └── Admin/
│       └── index.blade.php            # 后台扫描清理界面
├── Install.php                        # 安装/卸载/升级（无建表）
├── ServiceProvider.php                # 服务提供者（路由/视图注册）
└── manifest.json                      # 应用元数据唯一声明源
```

## 3. 应用文档

| 文档 | 说明 |
|------|------|
| `docs/CmsPro-v5-应用开发文档.md` | 运行时文件存储规范（豁免）与 `runtime_files` 字段规范 |

> 本应用自身不产生运行时技术文件（`runtime_files` 为空数组），仅作为清理引擎存在。