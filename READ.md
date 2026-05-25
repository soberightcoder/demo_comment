# 文章评论系统 (Article Comment System)

## 项目概述

Laravel 11 构建的文章评论系统，采用前后端分离架构（ SPA ），支持楼中楼（嵌套）评论功能。

### 技术栈

- **后端框架**: Laravel 11
- **认证**: Laravel Sanctum (Token 认证)
- **前端**: Vue 3 (CDN 单文件应用)
- **数据库**: MySQL

## 项目结构

### 核心目录

```
comment_demo/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      # 登录/注册/登出
│   │   │   ├── ArticleController.php   # 文章 CRUD
│   │   │   ├── ArticleCommentController.php  # 文章评论
│   │   │   ├── CommentController.php   # 评论删除
│   │   │   └── CommentLikeController.php # 评论点赞
│   │   ├── Requests/
│   │   │   ├── StoreArticleRequest.php
│   │   │   ├── StoreCommentRequest.php
│   │   │   └── ...
│   │   └── Resources/
│   │       ├── ArticleResource.php
│   │       ├── ArticleListResource.php
│   │       ├── CommentResource.php
│   │       └── UserResource.php
│   ├── Models/
│   │   ├── Article.php
│   │   ├── Comment.php
│   │   ├── CommentLike.php
│   │   └── User.php
│   └── Services/
│       ├── ArticleService.php
│       └── CommentService.php
├── config/
│   └── sanctum.php
├── database/migrations/
│   ├── 2024_01_01_000001_create_articles_table.php
│   ├── 2024_01_01_000002_create_comments_table.php
│   └── 2024_01_01_000003_create_comment_likes_table.php
├── resources/views/
│   └── spa.blade.php   # Vue3 SPA 前端
└── routes/
    ├── api.php         # API 路由
    └── web.php         # SPA  catch-all 路由
```

## 数据库设计

### comments 表结构

| 字段 | 类型 | 说明 |
|------|------|------|
| id | bigint | 主键 |
| article_id | bigint | 关联文章 |
| user_id | bigint | 评论用户 |
| body | text | 评论内容 |
| parent_id | bigint/null | 父评论 ID（一级回复） |
| root_id | bigint/null | 根评论 ID（楼中楼） |
| reply_to_user_id | bigint/null | 回复目标用户 ID |
| created_at | timestamp | 创建时间 |

### 楼中楼实现原理

1. **parent_id**: 指向直接父评论（用于一级回复）
2. **root_id**: 指向顶级评论（所有楼中楼回复都指向同一个 root_id）
3. 所有同一 root_id 的评论形成"楼中楼"对话

## API 路由

### 公开路由（无需认证）

| 方法 | 路由 | 说明 |
|------|------|------|
| GET | /api/articles | 文章列表 |
| GET | /api/articles/{id} | 文章详情 |
| GET | /api/articles/{id}/comments | 文章顶级评论 |
| GET | /api/articles/{id}/comments/{root} | 楼中楼评论 |

### 认证路由（需要 Sanctum Token）

| 方法 | 路由 | 说明 |
|------|------|------|
| POST | /api/login | 登录 |
| POST | /api/register | 注册 |
| POST | /api/logout | 登出 |
| GET | /api/me | 当前用户信息 |
| POST | /api/articles | 创建文章 |
| PUT | /api/articles/{article} | 更新文章 |
| DELETE | /api/articles/{article} | 删除文章 |
| POST | /api/articles/{article}/comments | 发表一级评论 |
| POST | /api/comments/{comment}/like | 点赞 |
| DELETE | /api/comments/{comment}/like | 取消点赞 |
| DELETE | /api/comments/{comment} | 删除评论 |

## 核心功能

### 1. 认证系统

- ** Sanctum Token 认证**
- Token 存储在 `personal_access_tokens` 表
- 过期时间通过 `SANCTUM_EXPIRATION` 环境变量设置（默认 7 天）
- 前端通过 `Authorization: Bearer {token}` 头部传递 Token

### 2. 文章管理

- 创建/编辑/删除文章
- 文章列表包含评论数量统计

### 3. 楼中楼评论

**评论发布流程** (`ArticleCommentController@store`):
1. 验证评论内容
2. 如果有 `parent_id`，获取父评论
3. 设置 `root_id` 为父评论的 `root_id`（或父评论自身 id）
4. 设置 `reply_to_user_id` 为父评论的用户 id
5. 创建评论

**评论加载流程** (`ArticleCommentController@index`):
1. 只加载顶级评论（`parent_id` 为 null）
2. 每条评论通过 `replies_count` 显示回复数量
3. 前端点击"回复"后展开楼中楼内容

### 4. 评论点赞

- 每个用户只能点赞一次
- 通过 `comment_likes` 中间表记录

## 前端实现 (spa.blade.php)

- **Vue 3 CDN** 单文件应用
- **Tailwind CSS** 样式
- 路由通过 `window.location.pathname` 判断
- Token 存储在 `localStorage`

### 核心页面

1. **登录/注册**: 表单提交到 `/api/login` 或 `/api/register`
2. **文章列表**: 加载 `/api/articles`
3. **文章详情**: 加载文章和评论，显示楼中楼回复

## 环境配置

### .env 关键配置

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=123456

SANCTUM_EXPIRATION=10080  # 7 天过期
```

## 当前状态

### 已完成功能

- 用户注册/登录/登出
- 文章 CRUD
- 楼中楼评论（root_id 方案）
- 评论点赞
- SPA 前端路由

### 已知问题

- **楼中楼评论功能可能存在问题**（用户反馈）
- 需要验证 replies 是否正确加载

### 排查方向

1. 检查 `ArticleCommentController@show` 方法是否正确返回楼中楼评论
2. 检查前端 `submitReply` 函数传递的 `parent_id` 是否正确
3. 检查 `CommentService@createComment` 的 `root_id` 设置逻辑
4. 检查 `CommentResource` 是否正确返回 `replies` 嵌套数据

## 启动项目

```bash
# 安装依赖
composer install

# 运行迁移
php artisan migrate

# 启动开发服务器
php artisan serve
```

访问 `http://localhost:8000` 使用系统。