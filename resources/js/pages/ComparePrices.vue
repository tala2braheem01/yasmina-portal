<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { t, language } from '../languages.js';
import '../../css/components/compare-prices.css';

const router = useRouter();

const propertyCost = ref('');
const contentsCost = ref('');

const prices = ref([]);
const loading = ref(false);
const errorMessage = ref('');

const comparePrices = async () => {
    errorMessage.value = '';
    prices.value = [];

    if (!propertyCost.value && !contentsCost.value) {
        errorMessage.value = t('enterCostError');
        return;
    }

    loading.value = true;

    try {
        const response = await axios.post('/api/prices/compare', {
            property_cost: propertyCost.value || null,
            contents_cost: contentsCost.value || null,
        });

        prices.value = Object.entries(response.data.data).map(
            ([provider, details]) => ({
                provider,
                ...details,
            })
        );
        // console.log('Insurance Offers:', prices.value);
    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            t('pricesError');

    } finally {
        loading.value = false;
    }
};

const formatBenefit = (benefit) => {
    return benefit
        .replaceAll('_', ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};


const selectOffer = (offer) => {
    router.push({
        path: '/policy-form',
        query: {
            provider: offer.provider,
            premium: offer.price,
            property_cost: propertyCost.value || '',
            contents_cost: contentsCost.value || '',
        },
    });
};
</script>

<template>
    <div class="compare-page">

        <section class="compare-header">
            <div>
                <p class="compare-sub">{{ t('insuranceServices') }}</p>
                <h1>{{ t('comparePrices') }}</h1>
                <p>
                    {{ t('comparePageDescription') }}
                </p>
            </div>
        </section>

        <section class="compare-form card">
            <h2>{{ t('propertyInformation') }}</h2>
            <p class="section-description">
                {{ t('enterCostDescription') }}
            </p>

            <form @submit.prevent="comparePrices">

                <div class="form-fields">

                    <div class="form-group">
                        <label class="form-label">{{ t('propertyCost') }}</label>
                        <input
                            v-model="propertyCost"
                            type="number"
                            min="1"
                            step="any"
                            class="form-input"
                            :placeholder="t('enterPropertyValue')"
                        />
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ t('contentsCost') }}</label>
                        <input
                            v-model="contentsCost"
                            type="number"
                            min="1"
                            class="form-input"
                            :placeholder="t('enterContentsValue')"
                        />
                    </div>

                </div>

                <button
                    type="submit"
                    class="btn-primary compare-btn"
                    :disabled="loading"
                >
                    {{ loading ? t('comparing') : t('comparePrices') }}
                </button>

            </form>
        </section>

        <p v-if="errorMessage" class="compare-error">
            {{ errorMessage }}
        </p>

        <section v-if="prices.length" class="offers-section">

            <div class="offers-header">
                <div>
                    <h2>{{ t('availableOffers') }}</h2>
                    <p>{{ t('chooseOfferDescription') }}</p>
                </div>
                <span class="offers-count">
                    {{ prices.length }} {{ t('offers') }}
                </span>
            </div>

            <div class="offers-list">

                <div
                    v-for="(offer, index) in prices"
                    :key="offer.provider"
                    class="offer-card"
                >
                    <div class="offer-info">

                        <img
                            :src="offer.logo"
                            :alt="offer.name + ' logo'"
                            class="provider-logo"
                        />

                        <div>
                            <h3>{{ language === 'ar' ? offer.name_ar : offer.name }}</h3>

                            <span v-if="index === 0" class="cheapest-label">
                                {{ t('cheapestOffer') }}
                            </span>
                        </div>

                    </div>

                    <div class="offer-price">
                        <span>{{ t('insurancePrice') }}</span>
                        <strong>{{ Number(offer.price).toFixed(2) }}</strong>                    </div>

                    <div class="offer-deductible">
                        <span>{{ t('deductible') }}</span>
                        <small>{{ t('minimum') }}: {{ offer.minimum_deductible }}</small>
                        
                    </div>

                    <div class="offer-benefits">
                        <h4>{{ t('coveredBenefits') }}</h4>

                        <div class="benefits-list">
                            <span
                                v-for="benefit in offer.benefits"
                                :key="benefit"
                                class="benefit-tag"
                            >
                                {{ t(benefit) }}
                            </span>
                        </div>
                    </div>

                    <button
                        class="btn-primary select-btn"
                        @click="selectOffer(offer)"
                    >
                        {{ t('selectOffer') }}
                    </button>

                </div>

            </div>
        </section>

    </div>
</template>
