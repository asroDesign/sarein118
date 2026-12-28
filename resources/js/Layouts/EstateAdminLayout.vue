<template>
    <div class="estate-panel admin-spa-panel" @keydown.esc="menuOpen=false; notificationsOpen=false" dir="rtl">
        <a class="skip" href="#admin-spa-main">رفتن به محتوای پنل</a>
        <aside id="admin-spa-sidebar" class="panel-sidebar" :class="{'is-open': menuOpen}">
            <a class="panel-brand" href="/"><svg class="p-icon"><use href="/estate/solar.svg#i-home"/></svg>{{ brand }}</a>
            <nav aria-label="منوی پنل مدیریت">
                <template v-for="item in links" :key="item.href">
                    <div v-if="item.group" class="workspace-label">{{ item.group }}</div>
                    <a :href="item.href" :aria-current="item.label === currentLabel ? 'page' : null">
                        <svg class="p-icon"><use :href="`/estate/solar.svg#i-${item.icon}`"/></svg>{{ item.label }}
                    </a>
                </template>
            </nav>
            <form @submit.prevent="logout"><button type="submit" class="logout-button"><svg class="p-icon"><use href="/estate/solar.svg#i-logout"/></svg>خروج از حساب</button></form>
        </aside>
        <button v-if="menuOpen" class="fixed inset-0 z-40 bg-black/20" aria-label="بستن منو" @click="menuOpen=false"></button>
        <div class="panel-workspace">
            <header class="panel-topbar">
                <button class="nav-toggle" @click="menuOpen=!menuOpen" :aria-expanded="menuOpen" aria-controls="admin-spa-sidebar" aria-label="منو"><svg class="p-icon"><use href="/estate/solar.svg#i-menu"/></svg></button>
                <form class="panel-search" action="/dashboard/ads">
                    <svg class="p-icon"><use href="/estate/solar.svg#i-search"/></svg>
                    <input type="search" name="q" maxlength="120" aria-label="جستجوی ملک" placeholder="جستجو در آگهی‌ها…">
                </form>
                <div class="topbar-actions">
                    <a href="/user/dashboard" class="switch-panel">پنل کاربری</a>
                    <div class="admin-spa-notifications">
                        <button class="notification-button" type="button" @click="notificationsOpen = !notificationsOpen" :aria-expanded="notificationsOpen" aria-label="اعلان‌ها">
                            <svg class="p-icon"><use href="/estate/solar.svg#i-bell"/></svg>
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
                    <a class="avatar" href="/user/profile">{{ initials }}</a>
                    <div class="account-name"><b>{{ fullName }}</b><small>مدیر سامانه</small></div>
                </div>
            </header>
            <main id="admin-spa-main" class="panel-main admin-spa-main">
                <div v-if="$page.props.success" class="notice" role="status">{{ $page.props.success }}</div>
                <div v-if="$page.props.error" class="notice form-errors" role="alert">{{ $page.props.error }}</div>
                <div class="admin-spa-content space-y-6">
                    <div class="page-title admin-spa-page-heading"><div><h1>{{ currentLabel }}</h1></div></div>
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>

<script>
import { Inertia } from '@inertiajs/inertia';
import links from '../../ui/navigation.json';

export default {
    name: 'EstateAdminLayout',

    data() {
        return {
            menuOpen: false,
            notificationsOpen: false,
            messages: [],
            refreshTimer: null,
            links,
        };
    },
    computed: {
        user() { return this.$page.props.user || {}; },
        brand() { return this.$page.props.brand || this.$page.props.configs?.companyName || 'خانه‌نو'; },
        fullName() { return `${this.user.first_name || ''} ${this.user.last_name || ''}`.trim() || 'مدیر'; },
        initials() { return (this.user.first_name || 'م').slice(0, 1); },
        unreadCount() { return this.messages.filter((message) => !message.is_read).length; },
        currentLabel() {
            return [...this.links].reverse().find((item) => this.isActive(item))?.label || 'مدیریت سامانه';
        },
    },
    mounted() {
        document.title = `${this.currentLabel} | ${this.brand}`;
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
            const path = this.$page.url.split('?')[0].replace(/\/$/, '') || '/';
            return item.href === '/dashboard' ? path === item.href : (path === item.href || path.startsWith(`${item.href}/`));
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
