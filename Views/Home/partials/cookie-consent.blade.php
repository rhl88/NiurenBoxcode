{{-- 移动端触控优化(44x44px最低触控区域) --}}
<style>
@media (max-width: 1024px) {
    a, button, .btn, [role="button"], select, input[type="checkbox"], input[type="radio"],
    .version-dl-btn, .upload-btn, .tag-item, .filter-tag {
        min-height: 44px; min-width: 44px;
    }
    .header-nav a, .footer-links a {
        padding: 10px 12px; display: inline-flex; align-items: center;
    }
    .related-item { padding: 10px; }
}
</style>

{{-- Cookie同意弹窗 --}}
<div class="cookie-consent-bar" id="cookieConsent">
    <div class="cookie-consent-inner">
        <div class="cookie-consent-text">
            <i class="fa fa-cookie-bite"></i>
            本站使用 Cookie 来改善用户体验。继续使用即表示您同意我们的
            <a href="{{ url(boxcode_url('/legal/privacy')) }}">隐私政策</a>
            和
            <a href="{{ url(boxcode_url('/legal/terms')) }}">服务条款</a>。
        </div>
        <button class="cookie-consent-btn" onclick="acceptCookies()">我知道了</button>
    </div>
</div>

<style>
.cookie-consent-bar {
    display: none; position: fixed; bottom: 0; left: 0; right: 0;
    background: var(--bg); border-top: 1px solid var(--border);
    box-shadow: 0 -4px 20px rgba(0,0,0,.08); z-index: 9997;
    padding: 14px 0; animation: cookieSlideUp .3s var(--ease-out);
}
@keyframes cookieSlideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
.cookie-consent-inner {
    max-width: 1200px; margin: 0 auto; padding: 0 24px;
    display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
}
.cookie-consent-text {
    flex: 1; font-size: 13px; color: var(--text-secondary); line-height: 1.6;
    min-width: 200px;
}
.cookie-consent-text a { color: var(--primary); text-decoration: underline; }
.cookie-consent-btn {
    padding: 8px 24px; border-radius: var(--radius-full); font-size: 14px; font-weight: 500;
    background: var(--primary); color: #fff; border: none; cursor: pointer;
    white-space: nowrap; flex-shrink: 0;
}
.cookie-consent-btn:hover { opacity: .9; }
@media (max-width: 480px) {
    .cookie-consent-inner { padding: 0 16px; gap: 12px; }
    .cookie-consent-text { font-size: 12px; }
    .cookie-consent-btn { padding: 8px 20px; font-size: 13px; }
}
</style>

<script>
(function() {
    if (localStorage.getItem('cookie_consent') === 'accepted') return;
    document.getElementById('cookieConsent').style.display = 'block';

    window.acceptCookies = function() {
        localStorage.setItem('cookie_consent', 'accepted');
        var el = document.getElementById('cookieConsent');
        el.style.opacity = '0';
        el.style.transition = 'opacity .2s';
        setTimeout(function(){ el.style.display = 'none'; }, 200);
    };
})();
</script>