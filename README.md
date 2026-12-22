# 盒码 应用文档

> 应用ID：`niuren.boxcode` | 文档版本：1.0.0 | 应用版本：1.0.0 | 依赖：PHP ≥ 8.3, CmsPro ≥ 5.0.0

- 官方地址：https://www.cmspro.cn/apps/niuren.boxcode
- 本应用盒码，基于 CMSPRO 运行，请先安装 [CMSPRO](https://www.cmspro.cn/help/2)

## 1. 应用概述

全平台软件分发系统，支持PC端、移动端、Web类等全平台软件成品与源码的收录、分类、搜索与下载，提供开发者入驻、版本管理、审核机制等完整功能

## 2. 目录结构

```
NiurenBoxcode/
├── Assets/                       # 前端静态资源
├── Config/                       # 默认配置值
├── Console/                      # 命令行命令
├── Controllers/                  # 控制器
├── doc/                          # 应用文档
├── Helpers/                      # 辅助函数
├── Jobs/                         # 队列任务
├── Mail/                         # 应用目录
├── Middleware/                   # 应用目录
├── Migrations/                   # 应用表迁移
├── Models/                       # 数据模型
├── Routes/                       # 路由（admin / home / user / 各 API）
├── Rules/                        # 应用目录
├── Services/                     # 业务层
├── Tests/                        # 应用功能测试
├── Views/                        # 视图
├── .exportignore                 # 应用文件
├── .gitignore                    # 应用文件
├── icon.svg                      # 应用图标
├── Install.php                   # 安装/卸载/升级逻辑
├── manifest.json                 # 应用元数据唯一声明源
└── ServiceProvider.php           # 路由/视图等注册
```

## 3. 应用文档

| 文档 | 说明 |
|------|------|
| [CmsPro-盒码-应用文档.md](doc/CmsPro-盒码-应用文档.md) | 应用文档 |
| [扩展指南.md](doc/扩展指南.md) | 应用文档 |
| [使用指南.md](doc/使用指南.md) | 应用文档 |
| [特性清单.md](doc/特性清单.md) | 应用文档 |