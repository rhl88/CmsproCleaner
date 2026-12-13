# CmsPro-清理助手-特性清单

> 应用ID：`cmspro.cleaner` | 文档类型：应用信息文档（特性清单） | 应用版本：1.2.0

## 1. 应用定位

清理助手是 CMSPRO 的后台运维工具类应用，用于统一管理系统内各应用运行期产生的**运行时技术文件**（豁免附件规范的目录，见 `docs/CmsPro-v5-应用开发文档.md` 第六章），防止垃圾文件堆积。

核心设计原则：**不建表、不依赖数据库**，直接读取 `app/Apps/` 下各应用的 `manifest.json` 中 `runtime_files` 声明，依据声明策略计算可清理项，先预览后删除，删除留痕。

## 2. 框架特性覆盖

以下列举本应用覆盖的 CMSPRO 框架特性及对应实现位置：

| 框架特性 | 应用实现位置 | 说明 |
|----------|--------------|------|
| 应用清单（manifest.json） | `manifest.json` | 声明 id/name/version/菜单/权限/运行时文件声明 |
| 服务提供者（ServiceProvider） | `ServiceProvider.php` | 注册路由（`web` + `auth:admin` 中间件）与视图命名空间 |
| 后台页面路由 | `Routes/web.php`、`Controllers/CleanerController.php::index` | `/admin/cmspro/cleaner`，需 `cmspro.cleaner.manage` 权限 |
| 移动端适配 | `Routes/web.php`、`CleanerController::mobile`、`Views/Mobile/index.blade.php`、`manifest.json` 的 `mobile` 声明 | `/admin/cmspro/cleaner/mobile`，接入 WebOS 移动桌面（`wm-*` 组件规范） |
| API 路由 | `Routes/web.php`、`CleanerController` | `/admin/cmspro/cleaner/api/*` |
| RBAC 权限控制 | `CleanerController::authorizePermission` + 前端权限脚本 | `cmspro.cleaner.manage` / `cmspro.cleaner.clean` |
| 后台登录认证 | `ServiceProvider.php` 路由中间件 | `auth:admin` Guard |
| 操作日志留痕 | `Services/CleanerService::logClean` | 写入 `admin_operation_logs` |
| 配置读取 | `Services/CleanerService` 构造器 | `config('apps.path')` |
| 视图 | `Views/Admin/index.blade.php` | Pear Admin + Layui + FA 4.7 图标 |
| 安装/卸载/升级 | `Install.php` | 无建表，空实现 |

## 3. 权限说明

| 权限码 | 名称 | 控制范围 |
|--------|------|----------|
| `cmspro.cleaner.manage` | 清理助手管理 | 访问首页、执行扫描 |
| `cmspro.cleaner.clean` | 执行清理 | 预览清理项、执行删除、快速清理、清理选中 |

权限在后端 Controller 层强制校验（`authorizePermission`），前端通过 `admin.partials.permission-script` 注入的 `hasPermission` 做界面级显隐与点击拦截，前后端双重保障。

## 4. 运行时文件声明字段规范

本应用消费 `manifest.json` 的 `runtime_files`（数组），逐项字段说明：

| 字段 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `key` | string | `''` | 唯一标识 |
| `name` | string | dir | 展示名称 |
| `dir` | string | 必填 | 目录位置（相对 storage 根 / public / 项目根或绝对路径） |
| `type` | string | `other` | 类型标签 |
| `description` | string | `''` | 用途说明 |
| `cleanable` | bool | `true` | 是否参与清理 |
| `strategy` | string | `manual` | 清理策略：`keep_latest` / `ttl` / `manual` / `protected` |
| `keep` | int | `0` | keep_latest 保留最近 N 个 |
| `ttl_days` | int | `0` | ttl 超期天数 |
| `pattern` | array | `[]` | 文件通配符（如 `["*.zip"]`、`["sub/*.txt"]`） |
| `protected` | bool | `false` | 受保护，只读展示、禁止删除 |

## 5. 目录结构

```
CmsproCleaner/
├── Controllers/
│   └── CleanerController.php        # HTTP 入口（首页/扫描/预览/清理）
├── Routes/
│   └── web.php                      # 后台页面 + API 路由
├── Services/
│   └── CleanerService.php           # 扫描、路径解析、策略计算、删除、日志
├── Tests/
│   └── Feature/
│       ├── CleanerServiceTest.php   # 服务层逻辑测试
│       └── CleanerControllerTest.php# Controller 权限/验证/清理测试
├── Views/
│   ├── Admin/
│   │   └── index.blade.php          # 后台扫描清理界面
│   └── Mobile/
│       └── index.blade.php          # WebOS 移动端界面（wm-* 组件）
├── doc/                             # 应用文档（本清单所在目录随附三类文档）
├── .exportignore                    # 导出排除配置
├── Install.php                      # 安装/卸载/升级（无建表）
├── ServiceProvider.php              # 服务提供者
├── manifest.json                    # 应用元数据
└── README.md                        # 应用概述与文档索引
```

## 6. 版本历史

| 版本 | 变更说明 |
|------|----------|
| 1.2.0 | 新增 WebOS 移动端页面 `/admin/cmspro/cleaner/mobile`：按移动端组件规范用 `wm-*` 实现状态卡、指标卡、筛选 chips、折叠卡片、动作菜单、文件预览底部面板、批量与快速清理进度遮罩；manifest 增加 `mobile` 声明；桌面卡片头部新增「可清理占用」；补齐移动端权限与视口守卫测试 |
| 1.1.0 | 后端权限强制细化（manage/clean 分离）；删除 OS 关键目录黑名单；前端 401 处理、transition 细化、layer.msg 图标、prefers-reduced-motion、SVG 无障碍、快速清理真实功能；补齐 doc 文档、.exportignore、Controller 测试 |
| 1.0.0 | 初始版本：扫描 runtime_files、策略计算、预览删除、操作留痕 |