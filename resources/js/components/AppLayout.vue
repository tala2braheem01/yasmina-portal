<script setup>
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import LanguageSwitcher from './LanguageSwitcher.vue';
import { t } from '../languages.js';
import '../../css/components/app-layout.css';

const router = useRouter();
const route = useRoute();

const getUser = () => {
    try {
        return JSON.parse(localStorage.getItem('user') || 'null');
    } catch {
        return null;
    }
};

const user = ref(getUser());

const menuItems = [
    {
        key: 'dashboard',
        path: '/dashboard',
        icon: 'dashboard',
    },
    {
        key: 'comparePrices',
        path: '/compare-prices',
        icon: 'compare',
    },
    {
        key: 'policies',
        path: '/policies',
        icon: 'policy',
    },
];

const isActive = (path) => {
    return route.path === path || route.path.startsWith(path + '/');
};


const logout = async () => {
    try {
        await axios.post('/api/logout');
    } catch (error) {
        console.error('Logout request failed:', error);
    } finally {
        localStorage.removeItem('token');
        localStorage.removeItem('user');

        delete axios.defaults.headers.common['Authorization'];

        router.push('/signin');
    }
};
</script>

<template>
    <div class="app-layout">

        <header class="topbar">

            <router-link to="/dashboard" >
                <img
                    :src="'/images/logo.png'"
                    alt="Yasmina Logo"
                    class="brand-logo"
                />
            </router-link>

            <div class="user-area">

                <LanguageSwitcher />

                <div class="user-avatar">
                    {{ user?.name?.charAt(0).toUpperCase() }}
                </div>

                <div class="user-info">
                    <strong>{{ user?.name }}</strong>

                    <span class="user-role">
                        {{ user?.role }}
                    </span>
                </div>

                <button class="logout-btn" @click="logout">
                    {{ t('logout') }}
                </button>

            </div>
        </header>

        <nav class="navigation">

            <router-link
                v-for="item in menuItems"
                :key="item.path"
                :to="item.path"
                class="nav-link"
                :class="{ active: isActive(item.path) }"
            >

                <svg
                    v-if="item.icon === 'dashboard'"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="nav-icon"
                >
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>

                <svg
                    v-else-if="item.icon === 'compare'"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="nav-icon"
                >
                    <path d="M16 3h5v18h-5z" />
                    <path d="M8 7H3v14h5z" />
                    <path d="M12 3v18" />
                </svg>

                <svg
                    v-else-if="item.icon === 'policy'"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="nav-icon"
                >
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <path d="M8 8h8" />
                    <path d="M8 12h8" />
                    <path d="M8 16h5" />
                </svg>

                {{ t(item.key) }}

            </router-link>

            <router-link
                v-if="user?.role === 'manager'"
                to="/agency-report"
                class="nav-link"
                :class="{ active: isActive('/agency-report') }"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="nav-icon"
                >
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <path d="M8 8h8" />
                    <path d="M8 12h8" />
                    <path d="M8 16h5" />
                </svg>

                {{ t('agencyReport') }}

            </router-link>

        </nav>

        <main class="main-content">
            <slot />
        </main>

        <footer class="footer">
            {{ t('footer') }} © 2026
        </footer>

    </div>
</template>
