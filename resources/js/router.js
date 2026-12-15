
import { createRouter, createWebHistory } from 'vue-router';

import Login from './pages/Login.vue';
import Dashboard from './pages/Dashboard.vue';
import ComparePrices from './pages/ComparePrices.vue';
import PolicyForm from './pages/PolicyForm.vue';
import PaymentReturn from './pages/PaymentReturn.vue';
import Policies from './pages/Policies.vue';
import PolicyDetails from './pages/PolicyDetails.vue';
import AgencyReport from './pages/AgencyReport.vue';

const routes = [
    {
        path: '/signin',
        component: Login,
    },
    {
        path: '/dashboard',
        component: Dashboard,
        meta: { requiresAuth: true },
    },
    {
        path: '/',
        redirect: '/signin',
    },
    {
        path: '/compare-prices',
        component: ComparePrices,
        meta: { requiresAuth: true },
    },
    {
        path: '/policy-form',
        component: PolicyForm,
        meta: { requiresAuth: true }
    },
    {
        path: '/payment-return',
        name: 'PaymentReturn',
        component: PaymentReturn,
        meta: { requiresAuth: true },
    },
    {
        path: '/policies',
        component: Policies,
        meta: { requiresAuth: true }
    },
    {
        path: '/policies/:id',
        component: PolicyDetails,
        meta: { requiresAuth: true }
    },
    {
        path: '/agency-report',
        component: AgencyReport,
        meta: { requiresAuth: true }
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('token');

    if (to.meta.requiresAuth && !token) {
        next('/signin');
    } else {
        next();
    }
});

export default router;
