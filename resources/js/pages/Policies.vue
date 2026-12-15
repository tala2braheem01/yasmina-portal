<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { t } from '../languages.js';
import '../../css/components/policies.css';

const router = useRouter();

const policies = ref([]);
const loading = ref(false);
const errorMessage = ref('');

const search = ref('');
const status = ref('');
const agentId = ref('');

const currentPage = ref(1);
const lastPage = ref(1);

const user = JSON.parse(localStorage.getItem('user') || '{}');
const isManager = user.role === 'manager';

async function fetchPolicies(page = 1) {
    loading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.get('/api/policies', {
            params: {
                page: page,
                search: search.value || undefined,
                status: status.value || undefined,
                ...(isManager && agentId.value
                    ? { agent_id: agentId.value }
                    : {})
            }
        });

        const pagination = response.data.data;

        policies.value = pagination.data;
        currentPage.value = pagination.current_page;
        lastPage.value = pagination.last_page;

    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            t('policiesError');
    } finally {
        loading.value = false;
    }
}

function searchPolicies() {
    fetchPolicies(1);
}

function changePage(page) {
    if (page >= 1 && page <= lastPage.value) {
        fetchPolicies(page);
    }
}

onMounted(() => {
    fetchPolicies();
});
</script>


<template>
    <div class="policies-page">

        <section class="policies-header">
            <div>
                <p class="policies-sub">{{ t('insuranceManagement') }}</p>

                <h1>{{ t('policies') }}</h1>

                <p>
                    {{ isManager
                        ? t('allAgencyPoliciesDescription')
                        : t('myPoliciesDescription')
                    }}
                </p>
            </div>
        </section>

        <section class="policies-content card">

            <div class="policies-title">
                <div>
                    <h2>
                        {{ isManager ? t('allAgencyPolicies') : t('myPolicies') }}
                    </h2>

                    <p>
                        {{ t('searchFilterDescription') }}
                    </p>
                </div>
            </div>

            <form class="filters-form" @submit.prevent="searchPolicies">

                <div class="filter-group search-group">
                    <label class="form-label">{{ t('search') }}</label>

                    <input
                        v-model="search"
                        class="form-input"
                        :placeholder="t('searchCustomerOrId')"
                    />
                </div>

                <div class="filter-group">
                    <label class="form-label">{{ t('status') }}</label>

                    <select v-model="status" class="form-input">
                        <option value="">{{ t('allStatuses') }}</option>
                        <option value="pending">{{ t('pending') }}</option>
                        <option value="active">{{ t('active') }}</option>
                    </select>
                </div>

                <div v-if="isManager" class="filter-group">
                    <label class="form-label">{{ t('agentId') }}</label>

                    <input
                        v-model="agentId"
                        type="number"
                        min="1"
                        class="form-input"
                        :placeholder="t('enterAgentId')"
                    />
                </div>

                <button
                    type="submit"
                    class="btn-primary search-btn"
                    :disabled="loading"
                >
                    {{ loading ? t('searching') : t('search') }}
                </button>

            </form>

            <p v-if="errorMessage" class="policies-error">
                {{ errorMessage }}
            </p>

            <div v-if="loading" class="policies-loading">
                {{ t('loadingPolicies') }}
            </div>

            <div
                v-else-if="policies.length > 0"
                class="table-container"
            >
                <table class="policies-table">

                    <thead>
                        <tr>
                            <th>{{ t('policyId') }}</th>
                            <th>{{ t('customer') }}</th>
                            <th>{{ t('provider') }}</th>
                            <th>{{ t('premium') }}</th>
                            <th>{{ t('status') }}</th>
                            <th>{{ t('createdAt') }}</th>
                            <th>{{ t('action') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="policy in policies"
                            :key="policy.id"
                        >
                            <td class="policy-id">
                                {{ policy.yasmina_policy_id || 'N/A' }}
                            </td>

                            <td class="customer-name">
                                {{ policy.customer_name }}
                            </td>

                            <td class="provider-name">
                                {{ policy.insurance_provider }}
                            </td>

                            <td class="premium-value">
                                {{ policy.premium ?? 'N/A' }} SAR
                            </td>

                            <td>
                                <span
                                    class="status-badge"
                                    :class="`status-${policy.status}`"
                                >
                                    {{ t(policy.status) }}
                                </span>
                            </td>

                            <td class="created-date">
                                {{ policy.created_at }}
                            </td>

                            <td>
                                <button
                                    class="view-btn"
                                    @click="router.push(`/policies/${policy.id}`)"
                                >
                                    {{ t('viewDetails') }} →
                                </button>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div
                v-else-if="!loading"
                class="empty-policies"
            >
                <div class="empty-icon">▤</div>

                <h3>{{ t('noPoliciesFound') }}</h3>

                <p>
                    {{ t('noPoliciesDescription') }}
                </p>
            </div>

            <div v-if="lastPage > 1 && !loading" class="pagination">

                <button
                    class="pagination-btn"
                    @click="changePage(currentPage - 1)"
                    :disabled="currentPage === 1"
                >
                    ← {{ t('previous') }}
                </button>

                <span class="page-info">
                    {{ t('page') }} {{ currentPage }} {{ t('of') }} {{ lastPage }}
                </span>

                <button
                    class="pagination-btn"
                    @click="changePage(currentPage + 1)"
                    :disabled="currentPage === lastPage"
                >
                    {{ t('next') }} →
                </button>

            </div>

        </section>

    </div>
</template>
