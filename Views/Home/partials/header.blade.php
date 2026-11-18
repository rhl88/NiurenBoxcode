{{-- 盒码前台公共头部 partial：Logo / 导航 / 搜索 / 登录与账号下拉菜单 --}}
{{-- 用法：@include('niuren.boxcode::Home.partials.header') --}}
{{-- 可选参数：headerSearchKeyword（搜索关键词回填，默认取 request('q')） --}}
@php($headerUser = auth('web')->user())
<header class="header">
    <div class="header-inner">
        <a href="{{ boxcode_url() }}" class="header-logo">
            <i class="fa fa-cubes"></i>
            <span>{{ config('apps.niuren.boxcode.site_name', '盒码') }}</span>
        </a>
        <nav class="header-nav">
            <a href="{{ boxcode_url() }}" class="{{ boxcode_is_active('/') ? 'active' : '' }}"><i class="fa fa-home"></i> 首页</a>
            <a href="{{ boxcode_url('/pc') }}" class="{{ boxcode_is_active('/pc') ? 'active' : '' }}"><i class="fa fa-desktop"></i> PC端</a>
            <a href="{{ boxcode_url('/mobile') }}" class="{{ boxcode_is_active('/mobile') ? 'active' : '' }}"><i class="fa fa-mobile"></i> 移动端</a>
            <a href="{{ boxcode_url('/web') }}" class="{{ boxcode_is_active('/web') ? 'active' : '' }}"><i class="fa fa-globe"></i> Web类</a>
            <a href="{{ boxcode_url('/other') }}" class="{{ boxcode_is_active('/other') ? 'active' : '' }}"><i class="fa fa-ellipsis-h"></i> 其他</a>
        </nav>
        <div class="header-actions">
            <form class="header-search" id="headerSearchForm" action="{{ boxcode_url('/search') }}" method="GET">
                <i class="fa fa-search" style="color:var(--text-light, #94a3b8);"></i>
                <input type="text" name="q" placeholder="搜索软件..." aria-label="搜索" maxlength="50"
                       value="{{ $headerSearchKeyword ?? request('q') }}">
                <button type="submit" aria-label="搜索"><i class="fa fa-search"></i></button>
            </form>
            @if($headerUser)
                {{-- 已登录：头像 + 账号下拉菜单 --}}
                <div class="header-user" id="headerUser">
                    <button type="button" class="header-user-trigger" id="headerUserTrigger" aria-haspopup="true" aria-expanded="false">
                        <img class="header-user-avatar" src="{{ $headerUser->avatar ?: asset('Admin/images/avatar.png') }}" alt="{{ $headerUser->nickname ?: $headerUser->username }}">
                        <span class="header-user-name">{{ $headerUser->nickname ?: $headerUser->username }}</span>
                        <i class="fa fa-angle-down" aria-hidden="true"></i>
                    </button>
                    <div class="header-user-menu" id="headerUserMenu" role="menu">
                        <a href="{{ boxcode_url('/user/favorites') }}" role="menuitem"><i class="fa fa-star-o"></i> 我的收藏</a>
                        <a href="{{ boxcode_url('/user/comments') }}" role="menuitem"><i class="fa fa-comment-o"></i> 我的评论</a>
                        <a href="{{ boxcode_url('/user/notifications') }}" role="menuitem"><i class="fa fa-bell-o"></i> 通知中心</a>
                        <a href="{{ boxcode_url('/user/developer/apply') }}" role="menuitem"><i class="fa fa-id-card-o"></i> 开发者入驻</a>
                        <a href="{{ boxcode_url('/user/developer/dashboard') }}" role="menuitem"><i class="fa fa-dashboard"></i> 开发者中心</a>
                        <div class="header-user-divider"></div>
                        <button type="button" id="headerUserLogout" role="menuitem"><i class="fa fa-sign-out"></i> 退出登录</button>
                    </div>
                </div>
            @else
                {{-- 未登录：登录入口（框架前台登录页，登录后经 intended 回跳原页面） --}}
                <a href="{{ route('user.login') }}" class="header-login-btn"><i class="fa fa-user-circle-o"></i> 登录</a>
            @endif
        </div>
    </div>
</header>
<style>
    /* 以下样式仅作用于头部新增区域；搜索框/导航基础样式沿用各页面既有定义 */
    .header-actions { display: flex; align-items: center; gap: 12px; }
    .header-login-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 18px; border-radius: var(--radius-full, 999px);
        background: var(--primary, #2563eb); color: #fff;
        font-size: 14px; font-weight: 500; text-decoration: none; white-space: nowrap;
        transition: background var(--dur, .28s);
    }
    .header-login-btn:hover { background: var(--primary-dark, #1d4ed8); color: #fff; }
    .header-user { position: relative; }
    .header-user-trigger {
        display: flex; align-items: center; gap: 8px;
        background: transparent; border: none; cursor: pointer;
        padding: 4px 8px; border-radius: var(--radius-full, 999px);
        transition: background var(--dur, .28s);
    }
    .header-user-trigger:hover { background: var(--bg-muted, #f1f5f9); }
    .header-user-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .header-user-name {
        max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        font-size: 14px; font-weight: 500; color: var(--text, #0f172a);
    }
    .header-user-trigger .fa-angle-down { font-size: 14px; color: var(--text-light, #94a3b8); transition: transform var(--dur, .28s); }
    .header-user.open .header-user-trigger .fa-angle-down { transform: rotate(180deg); }
    .header-user-menu {
        display: none; position: absolute; top: calc(100% + 8px); right: 0; z-index: 1001;
        min-width: 180px; padding: 6px;
        background: var(--bg, #fff); border: 1px solid var(--border, #e2e8f0);
        border-radius: var(--radius, 10px);
        box-shadow: var(--shadow-lg, 0 10px 15px rgba(0,0,0,.1), 0 4px 6px rgba(0,0,0,.05));
    }
    .header-user.open .header-user-menu { display: block; }
    .header-user-menu a,
    .header-user-menu button {
        display: flex; align-items: center; gap: 10px; width: 100%;
        padding: 9px 12px; border: none; background: transparent; cursor: pointer;
        border-radius: var(--radius, 10px);
        font-size: 14px; color: var(--text, #0f172a); text-align: left; text-decoration: none;
        transition: background var(--dur, .28s);
    }
    .header-user-menu a:hover,
    .header-user-menu button:hover { background: var(--bg-muted, #f1f5f9); color: var(--primary, #2563eb); }
    .header-user-menu a i { width: 16px; text-align: center; color: var(--text-light, #94a3b8); font-size: 13px; }
    .header-user-menu button i { width: 16px; text-align: center; color: var(--danger, #dc2626); font-size: 13px; }
    .header-user-divider { height: 1px; margin: 6px 0; background: var(--border, #e2e8f0); }
    @media (max-width: 768px) {
        .header-user-name { display: none; }
        .header-login-btn { padding: 6px 14px; }
    }
    /* 键盘导航无障碍：覆盖各页面内联 outline:none，确保 :focus-visible 时可见 */
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible,
    button:focus-visible {
        outline: 2px solid var(--primary, #2563eb);
        outline-offset: 1px;
    }
</style>
<script>
    (function () {
        // 头部搜索校验兜底：各页面已定义 window.validateSearch 时接管校验，
        // 未定义（如法律页）时直接放行，不报错
        var searchForm = document.getElementById('headerSearchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function (e) {
                if (typeof window.validateSearch !== 'function') { return; }
                var input = searchForm.querySelector('input[name="q"]');
                if (input && window.validateSearch(searchForm, input) === false) { e.preventDefault(); }
            });
        }

        // 账号下拉菜单：点击展开/收起，点击外部或 Esc 关闭
        var userBox = document.getElementById('headerUser');
        var userTrigger = document.getElementById('headerUserTrigger');
        var closeUserMenu = function () {
            if (userBox) { userBox.classList.remove('open'); }
            if (userTrigger) { userTrigger.setAttribute('aria-expanded', 'false'); }
        };
        if (userBox && userTrigger) {
            userTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = userBox.classList.toggle('open');
                userTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            document.addEventListener('click', function (e) {
                if (!userBox.contains(e.target)) { closeUserMenu(); }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { closeUserMenu(); }
            });
        }

        // 退出登录：调框架登出接口，成功后整页跳回盒码首页
        // （登出接口会刷新 CSRF token，须整页跳转以获取新 token）
        var logoutBtn = document.getElementById('headerUserLogout');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function () {
                logoutBtn.disabled = true;
                fetch('/api/user/logout', { method: 'POST', headers: { 'Accept': 'application/json' } })
                    .then(function () { window.location.href = @json(boxcode_url()); })
                    .catch(function () { logoutBtn.disabled = false; });
            });
        }
    })();
</script>
