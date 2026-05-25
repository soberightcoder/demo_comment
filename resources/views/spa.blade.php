<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文章评论系统</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .user-name { color: #00a1d6; font-weight: 500; }
        .reply-to { color: #999; }
        .reply-btn { color: #00a1d6; cursor: pointer; }
        .reply-btn:hover { color: #00b5e9; }
        [v-cloak] { display: none; }
    </style>
</head>
<body class="bg-gray-100">
    <div id="app">
        <!-- 导航 -->
        <nav class="bg-white shadow mb-8">
            <div class="container mx-auto px-4 py-4 flex justify-between items-center">
                <a href="/" class="text-xl font-bold">文章评论系统</a>
                <div v-if="user">
                    <span class="mr-4">@{{ user.name }}</span>
                    <button @click="logout" class="text-red-500">退出</button>
                </div>
                <div v-else>
                    <a href="/login" class="mr-4">登录</a>
                    <a href="/register">注册</a>
                </div>
            </div>
        </nav>

        <!-- 内容 -->
        <main class="container mx-auto px-4">
            <!-- 登录/注册表单 -->
            <div v-if="!user && currentPage === 'login'" class="max-w-md mx-auto bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-2xl font-bold mb-4">登录</h2>
                <form @submit.prevent="handleLogin">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">邮箱</label>
                        <input v-model="loginForm.email" type="email" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">密码</label>
                        <input v-model="loginForm.password" type="password" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded">登录</button>
                </form>
                <p class="mt-4 text-center">
                    还没有账号？<a href="/register" class="text-blue-500">注册</a>
                </p>
            </div>

            <div v-if="!user && currentPage === 'register'" class="max-w-md mx-auto bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-2xl font-bold mb-4">注册</h2>
                <form @submit.prevent="handleRegister">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">名称</label>
                        <input v-model="registerForm.name" type="text" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">邮箱</label>
                        <input v-model="registerForm.email" type="email" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">密码</label>
                        <input v-model="registerForm.password" type="password" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">确认密码</label>
                        <input v-model="registerForm.password_confirmation" type="password" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded">注册</button>
                </form>
                <p class="mt-4 text-center">
                    已有账号？<a href="/login" class="text-blue-500">登录</a>
                </p>
            </div>

            <!-- 文章列表 -->
            <div v-if="currentPage === 'home' || currentPage === 'articles'">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-bold">文章列表</h1>
                    <button v-if="user" @click="currentPage = 'createArticle'" class="bg-blue-500 text-white px-4 py-2 rounded">
                        发布文章
                    </button>
                </div>
                <div class="space-y-4">
                    <div v-for="article in articles" :key="article.id"
                         class="bg-white rounded-lg shadow-sm p-6 cursor-pointer"
                         @click="viewArticle(article.id)">
                        <h2 class="text-xl font-bold">@{{ article.title }}</h2>
                        <p class="text-gray-500 text-sm mt-2">
                            <span class="user-name">@{{ article.user?.name }}</span> ·
                            @{{ article.created_at }}
                        </p>
                        <p class="text-gray-700 mt-2">@{{ article.body }}</p>
                        <p class="text-gray-400 text-sm mt-2">@{{ article.comments_count || 0 }} 评论</p>
                    </div>
                </div>
            </div>

            <!-- 创建文章 -->
            <div v-if="user && currentPage === 'createArticle'" class="max-w-2xl mx-auto bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-2xl font-bold mb-4">发布文章</h2>
                <form @submit.prevent="handleCreateArticle">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">标题</label>
                        <input v-model="articleForm.title" type="text" required
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">内容</label>
                        <textarea v-model="articleForm.body" rows="5" required
                                  class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
                    </div>
                    <div class="flex justify-between">
                        <button type="button" @click="currentPage = 'articles'" class="text-gray-600">取消</button>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">发布</button>
                    </div>
                </form>
            </div>

            <!-- 文章详情 + 评论 -->
            <div v-if="currentPage === 'articleDetail' && currentArticle" class="max-w-4xl mx-auto">
                <div class="bg-white rounded-lg shadow-sm p-6 mb-4">
                    <h1 class="text-2xl font-bold">@{{ currentArticle.title }}</h1>
                    <p class="text-gray-500 text-sm mt-2">
                        <span class="user-name">@{{ currentArticle.user?.name }}</span> ·
                        @{{ currentArticle.created_at }}
                    </p>
                    <p class="mt-4 whitespace-pre-wrap">@{{ currentArticle.body }}</p>
                </div>

                <!-- 发表评论 -->
                <div v-if="user" class="bg-white rounded-lg shadow-sm p-6 mb-4">
                    <h3 class="font-bold mb-4">发表评论</h3>
                    <textarea v-model="commentForm.body" rows="3" placeholder="发一条友善的评论..."
                              class="w-full border border-gray-300 rounded px-3 py-2 mb-2"></textarea>
                    <div class="text-right">
                        <button @click="submitComment" class="bg-blue-500 text-white px-6 py-2 rounded">发布</button>
                    </div>
                </div>

                <!-- 评论列表 -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-bold mb-4">评论 (@{{ comments.length }})</h3>
                    <div class="space-y-4">
                        <div v-for="comment in comments" :key="comment.id" class="border-b pb-4">
                            <div class="flex">
                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold mr-3">
                                    @{{ comment.user?.name?.substring(0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="text-sm">
                                        <span class="user-name">@{{ comment.user?.name }}</span>
                                        <span class="text-gray-400 ml-2">@{{ comment.created_at }}</span>
                                    </div>
                                    <p class="mt-1">@{{ comment.body }}</p>
                                    <div class="mt-1">
                                        <button v-if="user" @click="toggleReplyBox(comment.id)" class="reply-btn text-sm">回复</button>
                                    </div>

                                    <!-- 回复框 -->
                                    <div v-if="replyBoxes[comment.id]" class="mt-2">
                                        <textarea v-model="replyForms[comment.id]" rows="2"
                                                  class="w-full border border-gray-300 rounded px-2 py-1 text-sm"></textarea>
                                        <div class="text-right mt-1">
                                            <button @click="replyBoxes[comment.id] = false" class="text-gray-400 text-sm">取消</button>
                                            <button @click="submitReply(comment.id)" class="bg-blue-500 text-white text-sm px-3 py-1 rounded ml-2">回复</button>
                                        </div>
                                    </div>

                                    <!-- 子评论 -->
                                    <div v-if="comment.replies && comment.replies.length > 0" class="mt-3 bg-gray-50 rounded p-3">
                                        <div v-for="reply in buildReplyTree(comment.replies, comment.id, collapsedReplies)" :key="reply.id">
                                            <!-- 折叠提示 -->
                                            <div v-if="reply.hasMore && isCollapsed(reply.id, collapsedReplies)"
                                                 :style="{ marginLeft: (reply.depth * 16) + 'px' }"
                                                 class="py-2">
                                                <button @click="toggleCollapse(reply.id)" class="text-blue-500 text-sm">
                                                    展开 @{{ reply.hiddenCount }} 条回复
                                                </button>
                                            </div>
                                            <!-- 回复项 -->
                                            <div v-else :style="{ marginLeft: (reply.depth * 16) + 'px' }" class="py-2 border-t border-gray-200">
                                                <div class="flex">
                                                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold mr-2 text-sm flex-shrink-0">
                                                        @{{ reply.user?.name?.substring(0, 1) }}
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <div class="text-sm">
                                                            <span class="user-name">@{{ reply.user?.name }}</span>
                                                            <span v-if="reply.reply_to_user" class="reply-to"> 回复 </span>
                                                            <span v-if="reply.reply_to_user" class="user-name">@{{ reply.reply_to_user?.name }}</span>
                                                            <span class="text-gray-400 ml-2">@{{ reply.created_at }}</span>
                                                        </div>
                                                        <p class="mt-1 text-sm break-words">@{{ reply.body }}</p>
                                                        <div class="flex items-center gap-2 mt-1">
                                                            <button v-if="user" @click="toggleReplyBox(reply.id, comment.id)" class="reply-btn text-xs">回复</button>
                                                            <button v-if="reply.hasMore" @click="toggleCollapse(reply.id)" class="text-blue-500 text-xs">收起</button>
                                                        </div>

                                                        <!-- 回复框 -->
                                                        <div v-if="replyBoxes[reply.id]" class="mt-2">
                                                            <textarea v-model="replyForms[reply.id]" rows="2"
                                                                      class="w-full border border-gray-300 rounded px-2 py-1 text-sm"></textarea>
                                                            <div class="text-right mt-1">
                                                                <button @click="replyBoxes[reply.id] = false" class="text-gray-400 text-sm">取消</button>
                                                                <button @click="submitReply(reply.id, comment.id)" class="bg-blue-500 text-white text-sm px-3 py-1 rounded ml-2">回复</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp, ref, onMounted } = Vue;

        createApp({
            setup() {
                const apiBase = '/api';

                const user = ref(null);
                const token = ref(localStorage.getItem('token'));
                const currentPage = ref('home');
                const articles = ref([]);
                const currentArticle = ref(null);
                const comments = ref([]);

                const loginForm = ref({ email: '', password: '' });
                const registerForm = ref({ name: '', email: '', password: '', password_confirmation: '' });
                const articleForm = ref({ title: '', body: '' });
                const commentForm = ref({ body: '' });
                const replyBoxes = ref({});
                const replyForms = ref({});
                const collapsedReplies = ref(new Set());

                const authHeaders = () => ({
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token.value}`
                });

                const handleLogin = async () => {
                    try {
                        const res = await fetch(`${apiBase}/login`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(loginForm.value)
                        });
                        const data = await res.json();
                        if (res.ok) {
                            token.value = data.token;
                            localStorage.setItem('token', data.token);
                            user.value = data.user;
                            currentPage.value = 'articles';
                            loadArticles();
                        } else {
                            alert(data.message || '登录失败');
                        }
                    } catch (e) {
                        alert('登录失败');
                    }
                };

                const handleRegister = async () => {
                    try {
                        const res = await fetch(`${apiBase}/register`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(registerForm.value)
                        });
                        const data = await res.json();
                        if (res.ok) {
                            token.value = data.token;
                            localStorage.setItem('token', data.token);
                            user.value = data.user;
                            currentPage.value = 'articles';
                            loadArticles();
                        } else {
                            alert(data.message || '注册失败');
                        }
                    } catch (e) {
                        alert('注册失败');
                    }
                };

                const logout = async () => {
                    await fetch(`${apiBase}/logout`, {
                        method: 'POST',
                        headers: authHeaders()
                    });
                    token.value = null;
                    localStorage.removeItem('token');
                    user.value = null;
                    currentPage.value = 'home';
                };

                const loadArticles = async () => {
                    const res = await fetch(`${apiBase}/articles`);
                    const data = await res.json();
                    articles.value = data.data || data;
                };

                const viewArticle = async (id) => {
                    const res = await fetch(`${apiBase}/articles/${id}`);
                    const data = await res.json();
                    currentArticle.value = data.data || data;

                    // 加载评论
                    const commentsRes = await fetch(`${apiBase}/articles/${id}/comments`);
                    const commentsData = await commentsRes.json();
                    comments.value = commentsData.data || commentsData;

                    currentPage.value = 'articleDetail';
                };

                const handleCreateArticle = async () => {
                    const res = await fetch(`${apiBase}/articles`, {
                        method: 'POST',
                        headers: authHeaders(),
                        body: JSON.stringify(articleForm.value)
                    });
                    if (res.ok) {
                        articleForm.value = { title: '', body: '' };
                        currentPage.value = 'articles';
                        loadArticles();
                    }
                };

                const submitComment = async () => {
                    if (!commentForm.value.body.trim()) return;
                    const res = await fetch(`${apiBase}/articles/${currentArticle.value.id}/comments`, {
                        method: 'POST',
                        headers: authHeaders(),
                        body: JSON.stringify({ body: commentForm.value.body })
                    });
                    if (res.ok) {
                        commentForm.value.body = '';
                        viewArticle(currentArticle.value.id);
                    }
                };

                const toggleReplyBox = (commentId, parentCommentId) => {
                    replyBoxes.value[commentId] = !replyBoxes.value[commentId];
                    if (replyBoxes.value[commentId] && !replyForms.value[commentId]) {
                        replyForms.value[commentId] = '';
                    }
                };

                // 检查回复是否折叠
                const isCollapsed = (replyId, collapsedSet) => {
                    return collapsedSet.has(replyId);
                };

                // 切换折叠状态
                const toggleCollapse = (replyId) => {
                    const newSet = new Set(collapsedReplies.value);
                    if (newSet.has(replyId)) {
                        newSet.delete(replyId);
                    } else {
                        newSet.add(replyId);
                    }
                    collapsedReplies.value = newSet;
                };

                // 构建回复树（扁平化带层级），超过3条子回复时折叠
                const buildReplyTree = (replies, topCommentId, collapsedSet) => {
                    if (!replies || replies.length === 0) return [];

                    // 按 parent_id 分组
                    const byParent = {};
                    replies.forEach(r => {
                        const pid = r.parent_id;
                        if (!byParent[pid]) byParent[pid] = [];
                        byParent[pid].push({ ...r });
                    });

                    const result = [];

                    const build = (parentId, depth) => {
                        const children = byParent[parentId] || [];
                        children.forEach(child => {
                            child.depth = depth;
                            const grandChildren = byParent[child.id] || [];

                            if (grandChildren.length > 3) {
                                // 有超过3条子回复，标记并可折叠
                                child.hasMore = true;
                                child.hiddenCount = grandChildren.length;
                                result.push(child);
                                // 如果没有折叠，递归添加子回复
                                if (!collapsedSet.has(child.id)) {
                                    build(child.id, depth + 1);
                                }
                            } else {
                                child.hasMore = false;
                                result.push(child);
                                build(child.id, depth + 1);
                            }
                        });
                    };

                    build(topCommentId, 1);
                    return result;
                };

                const submitReply = async (commentId, parentCommentId) => {
                    const body = replyForms.value[commentId];
                    if (!body?.trim()) return;

                    await fetch(`${apiBase}/articles/${currentArticle.value.id}/comments`, {
                        method: 'POST',
                        headers: authHeaders(),
                        body: JSON.stringify({ body, parent_id: commentId })
                    });

                    replyBoxes.value[commentId] = false;
                    replyForms.value[commentId] = '';
                    viewArticle(currentArticle.value.id);
                };

                onMounted(async () => {
                    // 检查登录状态
                    if (token.value) {
                        try {
                            const res = await fetch(`${apiBase}/me`, {
                                headers: authHeaders()
                            });
                            if (res.ok) {
                                const data = await res.json();
                                user.value = data;
                            } else {
                                token.value = null;
                                localStorage.removeItem('token');
                            }
                        } catch (e) {
                            token.value = null;
                        }
                    }

                    // 根据路径判断页面
                    const path = window.location.pathname;
                    if (path === '/login') currentPage.value = 'login';
                    else if (path === '/register') currentPage.value = 'register';
                    else currentPage.value = 'articles';

                    loadArticles();
                });

                return {
                    user, token, currentPage, articles, currentArticle, comments,
                    loginForm, registerForm, articleForm, commentForm,
                    replyBoxes, replyForms, collapsedReplies,
                    handleLogin, handleRegister, logout, loadArticles, viewArticle,
                    handleCreateArticle, submitComment, toggleReplyBox, submitReply,
                    buildReplyTree, isCollapsed, toggleCollapse
                };
            }
        }).mount('#app');
    </script>
</body>
</html>