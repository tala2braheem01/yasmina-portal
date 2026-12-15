<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { t } from '../languages.js';

import '../../css/components/policy-details.css';

const route = useRoute();
const router = useRouter();

const policy = ref(null);
const loading = ref(true);
const errorMessage = ref('');
// for bonuss
const selectedFile = ref(null);
const uploading = ref(false);
const uploadMessage = ref('');

async function fetchPolicy() {
    loading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.get(
            `/api/policies/${route.params.id}`
        );

        policy.value = response.data.data;
    } catch (error) {
       errorMessage.value =
            error.response?.data?.message ||
            t('policyDetailsError');
    } finally {
        loading.value = false;
    }
}

async function refreshPolicy() {
    loading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.post(
            `/api/policies/${route.params.id}/refresh`
        );

        policy.value = response.data.data;
    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            t('refreshPolicyError');
    } finally {
        loading.value = false;
    }
}


function selectFile(event) {
    selectedFile.value = event.target.files[0];
    uploadMessage.value = '';
}

async function uploadDocument() {
    if (!selectedFile.value) {
        uploadMessage.value = t('selectFileFirst');
        return;
    }

    uploading.value = true;
    uploadMessage.value = '';

    const formData = new FormData();
    formData.append('document', selectedFile.value);

    try {
        await axios.post(
            `/api/policies/${route.params.id}/documents`,
            formData
        );

        uploadMessage.value = t('documentUploadSuccess');
        selectedFile.value = null;

        await fetchPolicy();

    } catch (error) {
        uploadMessage.value =
            error.response?.data?.message ||
            t('documentUploadError');
    } finally {
        uploading.value = false;
    }
}


onMounted(fetchPolicy);
</script>


<template>
    <div class="policy-details-page">

       
        <section class="details-header">
            <div>
                <p class="details-sub">{{ t('insuranceManagement') }}</p>
                <h1>{{ t('policyDetails') }}</h1>
                <p>{{ t('policyDetailsDescription') }}</p>
            </div>
        </section>

        
        <div v-if="loading" class="details-loading">
            {{ t('loadingPolicyDetails') }}
        </div>

       
        <div v-if="errorMessage" class="details-error">
            {{ errorMessage }}
        </div>

        <div v-if="policy && !loading" class="details-content">

            
            <section class="details-card summary-card">

                <div class="summary-top">
                    <div>
                        <p class="card-label">{{ t('policyNumber') }}</p>
                        <h2>{{ policy.yasmina_policy_id || 'N/A' }}</h2>
                    </div>

                    <span
                        class="status-badge"
                        :class="`status-${policy.status}`"
                    >
                        {{ t(policy.status) }}
                    </span>
                </div>

                <div class="summary-bottom">
                    <div>
                        <span>{{ t('insuranceProvider') }}</span>
                        <strong>{{ policy.insurance_provider }}</strong>
                    </div>

                    <div>
                        <span>{{ t('premium') }}</span>
                        <strong>{{ policy.premium ?? 'N/A' }} SAR</strong>
                    </div>
                </div>

            </section>

          
            <section class="details-card">

                <h2>{{ t('customerInformation') }}</h2>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>{{ t('fullName') }}</span>
                        <strong>{{ policy.customer_name || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('emailAddress') }}</span>
                        <strong>{{ policy.customer_email || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('phoneNumber') }}</span>
                        <strong>{{ policy.customer_phone || 'N/A' }}</strong>
                    </div>
                </div>

            </section>

            <section class="details-card">

                <h2>{{ t('propertyInformation') }}</h2>

                <div class="details-grid">
                    <div class="detail-item">
                        <span>{{ t('propertyCost') }}</span>
                        <strong>{{ policy.property_cost ?? 'N/A' }} SAR</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('contentsCost') }}</span>
                        <strong>{{ policy.contents_cost ?? 'N/A' }} SAR</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('buildingAge') }}</span>
                        <strong>{{ policy.building_details?.building_age ?? 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('buildingType') }}</span>
                        <strong>{{ policy.building_details?.building_type ?? 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('apartmentSize') }}</span>
                        <strong>{{ policy.building_details?.apartment_size ?? 'N/A' }}</strong>
                    </div>
                </div>

            </section>

            <section class="details-card">

                <h2>{{ t('addressInformation') }}</h2>

                <div v-if="policy.address" class="details-grid">

                    <div class="detail-item">
                        <span>{{ t('streetName') }}</span>
                        <strong>{{ policy.address.street_name || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('buildingNumber') }}</span>
                        <strong>{{ policy.address.building_number || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('district') }}</span>
                        <strong>{{ policy.address.district_name || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('city') }}</span>
                        <strong>{{ policy.address.city_name || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('unitNumber') }}</span>
                        <strong>{{ policy.address.unit_number || 'N/A' }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>{{ t('postalCode') }}</span>
                        <strong>{{ policy.address.zip_code || 'N/A' }}</strong>
                    </div>

                </div>

                <p v-else class="no-data">
                    {{ t('noAddressInformation') }}
                </p>

            </section>

            <section class="details-card">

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
                        v-if="!policy.policy_url && !policy.invoice_url && !policy.documents?.length"                        class="no-data"
                    >
                        {{ t('noDocuments') }}
                    </p>
                    <div
                    v-for="(document, index) in policy.documents || []"
                    :key="index"
                    class="document-link"
                >
                    <span>▤ {{ document.original_name }}</span>
                </div>

                </div>

                <hr>

                <h3>{{ t('uploadSupportingDocument') }}</h3>

                <label for="document-upload" class="upload-file-button">
                    {{ t('chooseFile') }}
                </label>

                <input
                    id="document-upload"
                    type="file"
                    hidden
                    @change="selectFile"
                />

                <span v-if="selectedFile" class="selected-file">
                    {{ selectedFile.name }}
                </span>
                <button
                    class="btn-primary"
                    @click="uploadDocument"
                    :disabled="uploading"
                >
                    {{ uploading ? t('uploading') : t('uploadDocument') }}
                </button>

                <p v-if="uploadMessage" class="no-data">
                    {{ uploadMessage }}
                </p>

            </section>


            <div class="details-actions">

                <button
                    class="btn-secondary"
                    @click="router.push('/policies')"
                >
                    ← {{ t('backToPolicies') }}
                </button>

                <button
                    class="btn-primary"
                    @click="refreshPolicy"
                    :disabled="loading"
                >
                    {{ t('refreshPolicyStatus') }}
                </button>

            </div>

        </div>

    </div>
</template>

