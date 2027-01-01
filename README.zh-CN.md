# NUTS WCP — 网站管理面板

[English](README.md) · [Русский](README.ru.md) · [简体中文](README.zh-CN.md)

**面向网站所有者、内容团队、开发者和网站建设机构的现代 WordPress 网站管理层。**

NUTS WCP（俄文名称：NUTS ПУС）是由 [NUTS.studio](https://nuts.studio) 开发的开源 WordPress 插件。它将常用网站管理工具整合到独立的工作空间，同时保留原生 WordPress 核心、身份验证、用户角色、REST API、主题和更新机制。它不是 WordPress 的分支，也不替代 WordPress 核心。

**当前文档对应版本：** 1.9.0 · **许可证：** GPL-2.0-or-later · **运行要求：** WordPress 6.6+、PHP 8.0+

[下载发布版本](https://github.com/Leonrdo1/NUTS-WCP/releases) · [更新日志](CHANGELOG.md) · [报告问题](https://github.com/Leonrdo1/NUTS-WCP/issues)

## 为什么选择 NUTS WCP？

管理 WordPress 网站通常需要在多个设置页面、插件和管理界面之间切换。NUTS WCP 旨在简化日常工作流程，将常用功能集中到统一界面，并将内容管理与技术管理分开。

- 在统一工作空间中管理内容、设计和网站设置。
- 两种界面模式：**用户模式**用于日常管理，**开发者模式**用于技术操作。
- 内置工具可在已支持的使用场景中减少对独立插件的依赖。
- 保留原生 WordPress 功能，包括标准后台管理界面。
- 支持自行托管：插件在您自己的 WordPress 网站内运行。

## 功能

| 模块 | 已实现的功能 |
| --- | --- |
| 仪表盘 | 网站概览、统计计数、事件、反馈及上线检查清单 |
| 内容 | 页面管理、创建草稿、重命名、原生编辑器和媒体库 |
| 目录 | 商品、服务、组合方案、自定义目录栏目及分类 |
| 网站设置 | 网站标识、首页、评论、联系信息和 favicon |
| 外观 | 后台配色、设计系统示例及原生主题编辑器入口 |
| SEO | 首页及内容页面的基本标题和元描述设置 |
| 重定向 | HTTP 301、302、307 和 308 重定向管理 |
| 维护模式 | 为未登录访客提供可配置的 HTTP 503 维护页面 |
| 反馈 | 反馈表单、提交记录及电子邮件副本 |
| 媒体工具 | 文件替换、可能未使用的图片列表、本地用户头像 |
| 登录与权限 | 自定义登录路径 `/cabinet/`，保留原生 WordPress 角色和权限 |
| 管理工具 | 设置导入导出、诊断、有限的错误日志和通知 |
| 部署 | 在空白主机环境中生成单文件初始安装程序 |
| 更新 | 通过原生 WordPress 更新机制集成 GitHub Releases |

可通过短代码 `[nuts_contacts]` 显示联系信息，使用 `[nuts_form]` 添加反馈表单。

## 安装

1. 备份网站文件和数据库，先在测试环境中验证安装。
2. 从 [Releases](https://github.com/Leonrdo1/NUTS-WCP/releases) 下载最新插件压缩包 `NUTS-PUS-Nx.y.z.zip`。
3. 在 WordPress 后台打开 **插件 → 安装插件 → 上传插件**，上传 ZIP 文件并启用。
4. 打开 `/wp-admin/admin.php?page=nuts-cms`，使用现有 WordPress 账号登录。
5. 自定义登录页面位于 `/cabinet/`。正式部署前，请验证登录、权限、原生后台和网站前端。

也可以将 `nuts-admin/` 文件夹解压到 `wp-content/plugins/` 后按常规方式启用。保留现有主题和内容。不要将包含多个组件的完整安装包作为单个插件上传。

## 更新

通过面板中的更新管理模块检查新版本。可使用 WordPress 原生更新机制启用自动更新。主机文件权限、网络连接和计划任务必须满足更新要求。更新前请备份；当前版本不提供自动回滚。

## 技术架构

插件位于 `nuts-admin/` 目录，使用 PHP 和 JavaScript 开发。通过 WordPress 的 `wp.element` 使用 React，并通过 `wp.apiFetch` 发起请求；当前 JavaScript 无需单独的 npm 构建流程。自定义 REST API 命名空间为 `nuts/v1`。原生 WordPress 后台页面可通过同源 iframe 嵌入，标准后台仍然可访问。

| 路径 | 职责 |
| --- | --- |
| `nuts-admin/nuts-admin.php` | 插件初始化、配置、管理面板入口和模块注册 |
| `nuts-admin/includes/` | PHP 模块：目录、设置、身份验证、媒体、SEO、更新等 |
| `nuts-admin/assets/` | JavaScript 工作空间、样式、图标和界面资源 |

系统保留原生身份验证及权限检查。用户模式与开发者模式的切换只是界面偏好设置，不是权限隔离机制。

## 兼容性与当前限制

- 不修改 WordPress 核心文件，不主动覆盖现有主题和第三方插件。
- 内置目录不是完整的电子商务系统，不包含购物车、支付和订单处理；已安装的 WooCommerce 独立处理相关功能。
- 部分第三方后台界面可能需要额外适配；尚未确认与所有插件和主机环境兼容。
- 当前版本不包含自有可视化页面构建器、Figma 导入、区块集合和连接器。
- 诊断功能取决于可获取的服务器数据；通知功能不能替代完整监控系统。
- 不包含内置自动备份、自动回滚或有保证的更新后验证功能。

## 开发与贡献

请在 NUTS 插件内进行修改，不要修改 WordPress 核心或第三方插件。保留原生权限检查、REST nonce、输入验证和输出转义。保持插件标识 `nuts-admin` 不变，并确保插件头部版本号与 `NutsCMS\VERSION` 一致。

报告错误时请提供 WordPress/PHP 版本、复现步骤、预期行为和实际行为。请勿公开密码、访问令牌或个人数据。Pull Request 应聚焦于具体改动，并包含相关测试或手动验证步骤。

请参阅 [CONTRIBUTING.md](CONTRIBUTING.md) 和 [CHANGELOG.md](CHANGELOG.md)。

## 许可证

NUTS WCP 插件头部声明使用 GPL-2.0-or-later 许可证。GPL 第 2 版全文请参阅 [LICENSE](LICENSE)。WordPress 和第三方组件仍适用各自的许可证。

## 相关链接

- 代码仓库：[Leonrdo1/NUTS-WCP](https://github.com/Leonrdo1/NUTS-WCP)
- 开发工作室：[NUTS.studio](https://nuts.studio)

NUTS WCP 是独立项目，并非 WordPress 官方产品。
