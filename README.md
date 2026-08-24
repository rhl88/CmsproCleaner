# 清理助手 应用文档

> 应用ID：`cmspro.cleaner` | 文档版本：1.1.0 | 应用版本：1.1.0 | 依赖：PHP ≥ 8.3, CmsPro ≥ 5.1.1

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
│       ├── CleanerServiceTest.php     # 服务层核心逻辑测试（路径解析/策略判定/扫描）
│       └── CleanerControllerTest.php  # Controller 权限拦截/验证/清理测试
├── Views/
│   └── Admin/
│       └── index.blade.php            # 后台扫描清理界面
├── doc/                               # 应用文档（特性清单/使用指南/扩展指南）
├── .exportignore                      # 导出排除配置（含 .git/、Tests/）
├── Install.php                        # 安装/卸载/升级（无建表）
├── ServiceProvider.php                # 服务提供者（路由/视图注册）
└── manifest.json                      # 应用元数据唯一声明源
```

## 3. 应用文档

| 文档 | 说明 |
|------|------|
| `doc/CmsPro-清理助手-特性清单.md` | 应用信息文档：框架特性覆盖、权限、运行时文件声明字段规范 |
| `doc/CmsPro-清理助手-使用指南.md` | 应用使用文档：安装/配置/功能操作/注意事项 |
| `doc/CmsPro-清理助手-扩展指南.md` | 应用拓展文档：接入 runtime_files、Service/接口复用、安全边界 |
| `docs/CmsPro-v5-应用开发文档.md` | 运行时文件存储规范（豁免）与 `runtime_files` 字段规范 |

## 4. 权限

| 权限码 | 名称 | 控制范围 |
|--------|------|----------|
| `cmspro.cleaner.manage` | 清理助手管理 | 访问首页、执行扫描 |
| `cmspro.cleaner.clean` | 执行清理 | 查看文件、清理、快速清理 |

> 本应用自身不产生运行时技术文件（`runtime_files` 为空数组），仅作为清理引擎存在。