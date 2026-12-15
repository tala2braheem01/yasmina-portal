<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { t } from '../languages.js';

import '../../css/components/payment-return.css';

const route = useRoute();
const router = useRouter();

const loading = ref(true);
const errorMessage = ref('');
const policy = ref(null);

async function fetchPaymentResult() {
    loading.value = true;
    errorMessage.value = '';
    policy.value = null;

    try {
        const yasminaPolicyId = route.query.yasmina_policy_id;

        if (!yasminaPolicyId) {
            errorMessage.value = t('policyIdNotFound');
            return;
        }

        let foundPolicy = null;
        let currentPage = 1;
        let lastPage = 1;

        do {
            const response = await axios.get('/api/policies', {
                params: { page: currentPage },
            });

            const paginator = response.data.data;

            foundPolicy = paginator.data.find(
                item =>
                    String(item.yasmina_policy_id) ===
                    String(yasminaPolicyId)
            );

            lastPage = paginator.last_page;
            currentPage++;

        } while (!foundPolicy && currentPage <= lastPage);

        if (!foundPolicy) {
            errorMessage.value = t('policyNotFound');
            return;
        }

        const refreshResponse = await axios.post(
            `/api/policies/${foundPolicy.id}/refresh`
        );

        policy.value = refreshResponse.data.data;

    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            t('paymentStatusError');
    } finally {
        loading.value = false;
    }
}

onMounted(fetchPaymentResult);
</script>


<template>
    <div class="payment-result-page">

       
        <section class="payment-header">
            <div>
                <p class="payment-sub">{{ t('insuranceManagement') }}</p>
                <h1>{{ t('paymentResult') }}</h1>
                <p>{{ t('paymentResultDescription') }}</p>
            </div>
        </section>

    
        <div v-if="loading" class="payment-loading">
            <div class="loading-icon">↻</div>
            <h2>{{ t('checkingPayment') }}</h2>
            <p>{{ t('retrievingPolicyInfo') }}</p>
        </div>

       
        <div v-else-if="errorMessage" class="payment-error">
            <h2>{{ t('unableToRetrievePayment') }}</h2>
            <p>{{ errorMessage }}</p>

            <div class="payment-actions">
                <button
                    class="btn-secondary"
                    @click="router.push('/dashboard')"
                >
                    {{ t('backToDashboard') }}
                </button>

                <button
                    class="btn-primary"
                    @click="fetchPaymentResult"
                >
                    {{ t('tryAgain') }}
                </button>
            </div>
        </div>

       
        <div v-else-if="policy" class="payment-content">

           
            <section
                class="payment-status-card"
                :class="policy.status === 'active'
                    ? 'payment-success'
                    : 'payment-pending'"
            >
                <div class="result-icon">
                    {{ policy.status === 'active' ? '✓' : '!' }}
                </div>

                <h2 v-if="policy.status === 'active'">
                    {{ t('paymentCompleted') }}
                </h2>

                <h2 v-else>
                    {{ t('paymentPending') }}
                </h2>

                <p v-if="policy.status === 'active'">
                    {{ t('policyActivated') }}
                </p>

                <p v-else>
                    {{ t('paymentNotConfirmed') }}
                </p>

                <span
                    class="status-badge"
                    :class="`status-${policy.status}`"
                >
                    {{ t(policy.status) }}
                </span>
            </section>

            <section class="payment-details-card">

                <h2>{{ t('policyDetails') }}</h2>

                <div class="payment-details-grid">

                    <div class="detail-item">
                        <span>{{ t('customerName') }}</span>
                        <strong>{{ policy.customer_name || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('policyId') }}</span>
                        <strong>{{ policy.yasmina_policy_id || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('insuranceProvider') }}</span>
                        <strong>{{ policy.insurance_provider || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('premium') }}</span>
                        <strong>{{ policy.premium ?? 'N/A' }} SAR</strong>
                    </div>

                </div>

            </section>

            <section class="payment-details-card">

                <h2>{{ t('documents') }}</h2>

                <div class="documents-list">

                    <a
                        v-if="policy.policy_url"
                        :href="policy.policy_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="document-link"
                    >
                        <span>▤ {{ t('policyDocument') }}</span>
                        <span>{{ t('download') }} →</span>
                    </a>

                    <a
                        v-if="policy.invoice_url"
                        :href="policy.invoice_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="document-link"
                    >
                        <span>▤ {{ t('invoice') }}</span>
                        <span>{{ t('download') }} →</span>
                    </a>

                    <p
                        v-if="!policy.policy_url && !policy.invoice_url"
                        class="no-documents"
                    >
                        {{ t('noDocuments') }}
                    </p>

                </div>

            </section>

        
            <div class="payment-actions">

                <button
                    class="btn-secondary"
                    @click="router.push('/dashboard')"
                >
                    ← {{ t('backToDashboard') }}
                </button>

                <button
                    v-if="policy.status !== 'active'"
                    class="btn-primary"
                    @click="fetchPaymentResult"
                >
                    {{ t('refreshPaymentStatus') }}
                </button>

                <button
                    v-else
                    class="btn-primary"
                    @click="router.push(`/policies/${policy.id}`)"
                >
                    {{ t('viewPolicyDetails') }} →
                </button>

            </div>

        </div>

    </div>
</template>

