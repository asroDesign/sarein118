<template>
    <div class="estate-panel admin-spa-panel" dir="rtl">
        <a class="skip" href="#admin-spa-main">رفتن به محتوای پنل</a>
        <div class="panel-mobile-top">
            <a class="admin-spa-brand" href="/"><span class="brand-mark">⌂</span>{{ brand }}</a>
            <button type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen" aria-controls="admin-spa-sidebar">☰ منو</button>
        </div>
        <aside id="admin-spa-sidebar" class="panel-sidebar" :class="{'is-open': menuOpen}">
            <a class="admin-spa-brand" href="/"><span class="brand-mark">⌂</span><span>{{ brand }}<small>مدیریت سامانهٔ املاک</small></span></a>
            <div class="workspace-label">میز کار مدیریت <span>●</span></div>
            <nav aria-label="منوی پنل مدیریت">
                <Link v-for="item in links" :key="item.href" :href="item.href"
                      :class="{'selected': isActive(item)}" :aria-current="isActive(item) ? 'page' : null">
                    <span class="material-icons admin-spa-icon" aria-hidden="true">{{ item.icon }}</span>
                    {{ item.label }}
                    <span v-if="isActive(item)" class="nav-dot" aria-hidden="true">●</span>
                </Link>
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-tip"><strong>مدیریت روشن، تجربه بهتر</strong><p>اطلاعات به‌روز، پایهٔ اعتماد کاربران است.</p><a href="/">مشاهده وب‌سایت ←</a></div>
                <form @submit.prevent="logout"><button type="submit" class="logout-button">خروج از حساب ↗</button></form>
            </div>
        </aside>
        <div class="panel-workspace">
            <header class="panel-topbar">
                <div><span class="p-muted">پنل مدیریت</span><span class="crumb-divider">/</span><strong>{{ currentLabel }}</strong></div>
                <div class="topbar-actions">
                    <a href="/user/dashboard" class="switch-panel">پنل کاربری</a>
                    <div class="admin-spa-notifications">
                        <button class="notification-button" type="button" @click="notificationsOpen = !notificationsOpen" :aria-expanded="notificationsOpen" aria-label="اعلان‌ها">
                            <span class="material-icons" aria-hidden="true">notifications_none</span>
                            <span v-if="unreadCount" class="notification-count">{{ unreadCount }}</span>
                        </button>
                        <div v-if="notificationsOpen" class="notification-popover">
                            <strong>اعلان‌های اخیر</strong>
                            <button v-for="message in messages" :key="message.id" type="button" class="notification-item" @click="readNotification(message)">
                                <b>{{ message.subject }}</b><span>{{ plainText(message.value) }}</span>
                            </button>
                            <p v-if="!messages.length" class="p-muted">اعلان تازه‌ای ندارید.</p>
                        </div>
                    </div>
                    <span class="avatar">{{ initials }}</span>
                    <div class="account-name"><b>{{ fullName }}</b><small>مدیر سامانه</small></div>
                </div>
            </header>
            <main id="admin-spa-main" class="panel-main admin-spa-main">
                <div v-if="$page.props.success" class="notice" role="status">{{ $page.props.success }}</div>
                <div v-if="$page.props.error" class="notice form-errors" role="alert">{{ $page.props.error }}</div>
                <div class="admin-spa-content">
                    <div class="page-title admin-spa-page-heading"><div><p class="overline">بخش مدیریت</p><h1>{{ currentLabel }}</h1><p>اطلاعات و تنظیمات این بخش را مدیریت کنید.</p></div></div>
                    <slot />
                </div>
            </main>
            <div class="panel-copyright">{{ brand }} · فضایی برای انتخاب بهتر</div>
        </div>
        <div v-if="loading" class="admin-spa-progress" aria-label="در حال بارگذاری"></div>
    </div>
</template>

<script>
import { Inertia } from '@inertiajs/inertia';
import { Link } from '@inertiajs/inertia-vue3';

export default {
    name: 'EstateAdminLayout',
    components: { Link },
    data() {
        return {
            menuOpen: false,
            notificationsOpen: false,
            loading: false,
            messages: [],
            refreshTimer: null,
            links: [
                { href: '/dashboard', label: 'نمای کلی', icon: 'grid_view', exact: true },
                { href: '/dashboard/ads', label: 'مدیریت آگهی‌ها', icon: 'home_work' },
                { href: '/dashboard/packages', label: 'بسته‌های آگهی', icon: 'inventory_2' },
                { href: '/dashboard/referrals', label: 'مشتریان معرفی‌شده', icon: 'group_add' },
                { href: '/dashboard/users', label: 'کاربران', icon: 'groups' },
                { href: '/dashboard/tickets', label: 'پشتیبانی', icon: 'forum' },
                { href: '/dashboard/categories', label: 'دسته‌بندی املاک', icon: 'category' },
                { href: '/dashboard/types', label: 'انواع معامله', icon: 'swap_horiz' },
                { href: '/dashboard/properties', label: 'ویژگی‌های ملک', icon: 'tune' },
                { href: '/dashboard/forms', label: 'فرم‌ها و فیلدها', icon: 'fact_check' },
                { href: '/dashboard/setting/main', label: 'تنظیمات عمومی', icon: 'settings' },
                { href: '/dashboard/setting/system', label: 'تنظیمات سامانه', icon: 'settings_suggest' },
                { href: '/dashboard/seo', label: 'مدیریت سئو', icon: 'travel_explore' },
                { href: '/dashboard/sms', label: 'پیامک‌ها', icon: 'sms' },
                { href: '/dashboard/sms/contacts', label: 'مخاطبان پیامکی', icon: 'contacts' },
                { href: '/dashboard/blogs', label: 'مطالب و مجله', icon: 'article' },
                { href: '/dashboard/blogs/category', label: 'دسته‌های مجله', icon: 'folder' },
                { href: '/dashboard/faq', label: 'پرسش‌های متداول', icon: 'quiz' },
                { href: '/dashboard/faq-category', label: 'دسته‌های پرسش‌ها', icon: 'folder_special' },
            ],
        };
    },
    computed: {
        user() { return this.$page.props.user || {}; },
        brand() { return this.$page.props.brand || 'خانه‌نو'; },
        fullName() { return `${this.user.first_name || ''} ${this.user.last_name || ''}`.trim() || 'مدیر'; },
        initials() { return (this.user.first_name || 'م').slice(0, 1); },
        unreadCount() { return this.messages.filter((message) => !message.is_read).length; },
        currentLabel() {
            return [...this.links].reverse().find((item) => this.isActive(item))?.label || 'مدیریت سامانه';
        },
    },
    mounted() {
        document.title = `${this.currentLabel} | ${this.brand}`;
        Inertia.on('start', () => { this.loading = true; });
        Inertia.on('finish', () => { this.loading = false; this.menuOpen = false; });
        this.loadNotifications();
        this.refreshTimer = window.setInterval(this.loadNotifications, 60000);
    },
    beforeUnmount() {
        if (this.refreshTimer) window.clearInterval(this.refreshTimer);
    },
    watch: {
        currentLabel() { document.title = `${this.currentLabel} | ${this.brand}`; },
    },
    methods: {
        isActive(item) {
            const path = window.location.pathname.replace(/\/$/, '') || '/';
            return item.exact ? path === item.href : (path === item.href || path.startsWith(`${item.href}/`));
        },
        logout() { Inertia.post(route('logout')); },
        loadNotifications() {
            if (!this.user.id) return;
            axios.get(route('dashboard.message.get_my_notifications')).then(({ data }) => {
                this.messages = Array.isArray(data) ? data : [];
            }).catch(() => {});
        },
        readNotification(message) {
            if (!message.is_read) {
                axios.post(route('dashboard.message.show.read'), { id: message.id }).then(() => {
                    message.is_read = 1;
                }).catch(() => {});
            }
            this.notificationsOpen = false;
        },
        plainText(value) {
            const node = document.createElement('div');
            node.innerHTML = value || '';
            return (node.textContent || '').trim().slice(0, 150);
        },
    },
};
</script>
