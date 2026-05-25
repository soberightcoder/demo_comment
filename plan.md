# Laravel 楼中楼评论系统实现计划

## 目标
实现 Bilibili 风格的「楼中楼」评论系统，支持：
- 文章的发布与查看
- 顶层评论与嵌套回复
- 每条评论知道直接回复的是谁（@某人）

---

## 一、数据模型设计

### 1.1 articles 表
```php
$table->id();
$table->foreignId('user_id')->constrained()->onDelete('cascade');
$table->string('title');
$table->text('body');
$table->timestamps();
```

### 1.2 comments 表
| 字段 | 类型 | 说明 |
|------|------|------|
| article_id | foreignId | 所属文章 |
| user_id | foreignId | 评论者 |
| body | text | 评论正文 |
| parent_id | nullable | 直接父评论；null = 顶层 |
| root_id | nullable | 根评论 id；顶层评论创建后设为自身 id |
| reply_to_user_id | nullable | 被回复用户（用于 @某人） |

**索引:**
- `(article_id, root_id, created_at)` - 按文章 + 某根楼拉取回复
- `(article_id, parent_id)` - 查顶层列表

### 1.3 模型关系
```
User
├── articles() → hasMany
└── comments() → hasMany

Article
├── user() → belongsTo
├── comments() → hasMany
└── topLevelComments() → hasMany (whereNull parent_id)

Comment
├── article() → belongsTo
├── user() → belongsTo
├── parent() → belongsTo (parent_id)
├── root() → belongsTo (root_id)
├── replyToUser() → belongsTo (reply_to_user_id)
└── children() → hasMany (parent_id)
```

---

## 二、API 设计

### 2.1 路由
| 方法 | 路径 | 保护 | 说明 |
|------|------|------|------|
| GET | `/api/articles` | - | 文章列表（分页） |
| GET | `/api/articles/{article}` | - | 文章详情 |
| POST | `/api/articles` | auth:sanctum | 创建文章 |
| GET | `/api/articles/{article}/comments` | - | 顶层评论列表 |
| GET | `/api/articles/{article}/comments/{root}` | - | 某根评论下的楼中楼 |
| POST | `/api/articles/{article}/comments` | auth:sanctum | 发评论 |
| DELETE | `/api/comments/{comment}` | auth:sanctum | 删除评论 |

### 2.2 评论写入逻辑
```php
if (无 parent_id) {
    // 顶层评论
    root_id = 创建后设为自身 id
} else {
    // 回复
    root_id = parent.root_id ?? parent.id  // 保持同一楼
    reply_to_user_id = parent.user_id      // @某人
}
```

### 2.3 JSON 结构
```json
{
  "id": 1,
  "user": { "id": 1, "name": "用户名" },
  "body": "评论内容",
  "parent_id": null,
  "reply_to_user": { "id": 2, "name": "@用户名" },
  "created_at": "2024-01-01T00:00:00+08:00",
  "replies_count": 5
}
```

---

## 三、已创建文件清单

### Migrations
- `database/migrations/2024_01_01_000001_create_articles_table.php`
- `database/migrations/2024_01_01_000002_create_comments_table.php`

### Models
- `app/Models/Article.php`
- `app/Models/Comment.php`
- `app/Models/User.php` (已更新)

### Controllers
- `app/Http/Controllers/ArticleController.php` (index/show/store)
- `app/Http/Controllers/ArticleCommentController.php` (index/show/store)
- `app/Http/Controllers/CommentController.php` (destroy)

### Resources
- `app/Http/Resources/UserResource.php`
- `app/Http/Resources/ArticleResource.php`
- `app/Http/Resources/CommentResource.php`

### 其他
- `app/Policies/CommentPolicy.php`
- `database/factories/ArticleFactory.php`
- `database/factories/CommentFactory.php`
- `database/seeders/DatabaseSeeder.php` (已更新)
- `routes/api.php` (已更新)

---

## 四、使用步骤

```bash
# 1. 执行迁移
php artisan migrate

# 2. 填充测试数据（可选）
php artisan db:seed

# 3. 测试 API
# 注册/登录获取 token
POST /api/register
POST /api/login

# 创建文章
POST /api/articles  (header: Authorization: Bearer {token})

# 发评论
POST /api/articles/1/comments
{
  "body": "顶层评论",
  "parent_id": null  // 可选，回复时填父评论 id
}
```

---

## 五、测试用例（可后续添加）

1. **创建顶层评论** → parent_id=null, root_id=自身
2. **回复顶层评论** → parent_id=根id, root_id=根id, reply_to_user_id=根作者
3. **嵌套回复** → parent_id=任意层, root_id=根id
4. **跨文章回复** → 应返回 422 错误
5. **删除评论** → 仅评论作者可删除

---

## 六、不包含的内容

- 任何 Blade/Vue 页面（纯 API）
- 无限嵌套 UI（Bilibili 通常限制 3 层）
- 评论编辑功能
- 点赞/踩功能