<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { t } from '../languages.js';

import '../../css/components/agency-report.css';

const router = useRouter();

const agents = ref([]);
const loading = ref(false);
const errorMessage = ref('');

async function fetchReport() {
    loading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.get('/api/agency-report');
        agents.value = response.data.data;
    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            t('reportError');
    } finally {
        loading.value = false;
    }
}

onMounted(fetchReport);
</script>

<template>
    <div class="agency-report-page">

        <section class="report-header">
            <div>
                <p class="report-sub">{{ t('agencyManagement') }}</p>
                <h1>{{ t('agencyReport') }}</h1>
                <p>
                    {{ t('reportDescription') }}
                </p>
            </div>
        </section>

        <div v-if="loading" class="report-loading">
            {{ t('loadingReport') }}
        </div>

        <div v-if="errorMessage" class="report-error">
            {{ errorMessage }}
        </div>

        <section
            v-if="!loading && !errorMessage"
            class="report-content card"
        >

            <div class="report-title">
                <div>
                    <h2>{{ t('agentPerformance') }}</h2>
                    <p>
                        {{ t('performanceOverview') }}
                    </p>
                </div>

                <span class="agents-count">
                    {{ agents.length }} {{ t('agents') }}
                </span>
            </div>

            <div v-if="agents.length > 0" class="table-container">

                <table class="report-table">

                    <thead>
                        <tr>
                            <th>{{ t('agentName') }}</th>
                            <th>{{ t('email') }}</th>
                            <th>{{ t('totalPolicies') }}</th>
                            <th>{{ t('paidPolicies') }}</th>
                            <th>{{ t('totalPaidPremium') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="agent in agents"
                            :key="agent.id"
                        >
                            <td class="agent-name">
                                {{ agent.name }}
                            </td>

                            <td class="agent-email">
                                {{ agent.email }}
                            </td>

                            <td>
                                <span class="count-badge">
                                    {{ agent.policies_count }}
                                </span>
                            </td>

                            <td>
                                <span class="paid-badge">
                                    {{ agent.paid_policies_count }}
                                </span>
                            </td>

                            <td class="premium-total">
                                {{ Number(agent.paid_policies_total || 0).toFixed(2) }}
                                SAR
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

            <div v-else class="empty-report">
                <div class="empty-icon">▥</div>

                <h3>{{ t('noAgencyData') }}</h3>

                <p>
                    {{ t('noAgencyDataDescription') }}
                </p>
            </div>

        </section>

        <div class="report-actions">
            <button
                class="btn-secondary"
                @click="router.push('/dashboard')"
            >
                ← {{ t('backToDashboard') }}
            </button>
        </div>

    </div>
</template>
