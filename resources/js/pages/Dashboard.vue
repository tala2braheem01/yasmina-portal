<script setup>
import { useRouter } from 'vue-router';
import { t } from '../languages.js';

import '../../css/components/dashboard.css';
import ActionCard from '../components/ActionCard.vue';

const router = useRouter();

let user = null;

try {
    user = JSON.parse(localStorage.getItem('user') || 'null');
} catch {
    user = null;
}

const actions = [
    {
        title: 'comparePrices',
        description: 'compareDescription',
        button: 'compareNow',
        path: '/compare-prices',
        icon: '/images/icons/compare.svg',
    },
    {
        title: 'policies',
        description: 'policiesDescription',
        button: 'viewPolicies',
        path: '/policies',
        icon: '/images/icons/policy.svg',
    },
    {
        title: 'agencyReport',
        description: 'reportDescription',
        button: 'viewReport',
        path: '/agency-report',
        icon: '/images/icons/report.svg',
        managerOnly: true,
    },
];

const navigateTo = (path) => {
    router.push(path);
};
</script>

<template>
    <div class="dashboard">

        <section class="welcome">
            <div>
                <p class="title">{{ t('dashboard') }}</p>

                <h1>{{ t('welcomeBack') }}, {{ user?.name }}!</h1>

                <p>
                    {{ t('dashboardDescription') }}
                </p>
            </div>

            <span class="role">
                {{ t(user?.role) }}
            </span>
        </section>

        <h2>{{ t('quickActions') }}</h2>

        <div class="action-grid">

            <ActionCard
                v-for="action in actions.filter(
                    item => !item.managerOnly || user?.role === 'manager'
                )"
                :key="action.path"
                :title="t(action.title)"
                :description="t(action.description)"
                :button="t(action.button)"
                :path="action.path"
                :icon="action.icon"
                @navigate="navigateTo"
            />

        </div>
    </div>
</template>
