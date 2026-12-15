<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import '../../css/components/policy-form.css';
import { t } from '../languages.js';

const route = useRoute();
const router = useRouter();


const provider = ref(route.query.provider || '');
const premium = ref(route.query.premium || '');
const propertyCost = ref(route.query.property_cost || '');
const contentsCost = ref(route.query.contents_cost || '');


const personal = ref({
    name: '',
    name_ar: '',
    gender: '',
    email: '',
    phone_number: '',
    birthdate: '',
    nationality: 'JO',
    nationality_id: '',
});


const building = ref({
    building_age: '',
    building_type: '',
    apartment_size: '',
});


const shortAddress = ref('');

const address = ref({
    street_name: '',
    building_number: '',
    district_name: '',
    city_name: '',
    additional_number: '',
    zip_code: '',
    unit_number: '',
});

const iban = ref('');
const startDate = ref('');
const agreed = ref(false);

const lookupLoading = ref(false);
const submitLoading = ref(false);

const errorMessage = ref('');
const addressError = ref('');
const errors = ref({});

const getTomorrowDate = () => {
    const date = new Date();
    date.setDate(date.getDate() + 1);

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};

const tomorrow = getTomorrowDate();

const today = new Date().toISOString().split('T')[0];


const validateForm = () => {
    errors.value = {};

    if (!personal.value.name.trim()) {
        errors.value.name = t('englishNameRequired');
    } else if (/[\u0600-\u06FF]/.test(personal.value.name)) {
        errors.value.name = t('enterNameInEnglish');
    } else if (personal.value.name.length > 255) {
        errors.value.name = t('maximum255Characters');
    }

    if (!personal.value.name_ar.trim()) {
        errors.value.name_ar = t('arabicNameRequired');
    } else if (personal.value.name_ar.length > 255) {
        errors.value.name_ar = t('maximum255Characters');
    }

    if (!['M', 'F'].includes(personal.value.gender)) {
        errors.value.gender = t('validGenderRequired');
    }

    if (!personal.value.email.trim()) {
        errors.value.email = t('emailRequired');
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(personal.value.email)) {
        errors.value.email = t('validEmailRequired');
    } else if (personal.value.email.length > 255) {
        errors.value.email = t('maximum255Characters');
    }

    if (!/^\+\d{10,15}$/.test(personal.value.phone_number)) {
        errors.value.phone_number = t('internationalPhoneFormat');
    }

    if (!personal.value.birthdate) {
        errors.value.birthdate = t('birthdateRequired');
    } else if (personal.value.birthdate >= today) {
        errors.value.birthdate = t('birthdateMustBePast');
    }

    if (!/^[A-Z]{2}$/.test(personal.value.nationality)) {
        errors.value.nationality = t('twoLetterCountryCode');
    }

    if (!personal.value.nationality_id.trim()) {
        errors.value.nationality_id = t('nationalIdRequired');
    } else if (personal.value.nationality_id.length > 20) {
        errors.value.nationality_id = t('maximum20Characters');
    }

    if (
        building.value.building_age === '' ||
        !Number.isInteger(Number(building.value.building_age)) ||
        Number(building.value.building_age) < 0
    ) {
        errors.value.building_age = t('buildingAgeInvalid');
    }

    if (
        !['apartment', 'villa', 'private_accommodation'].includes(
            building.value.building_type
        )
    ) {
        errors.value.building_type = t('validBuildingTypeRequired');
    }

    if (
        building.value.apartment_size === '' ||
        !Number.isInteger(Number(building.value.apartment_size)) ||
        Number(building.value.apartment_size) < 0
    ) {
        errors.value.apartment_size = t('apartmentSizeInvalid');
    }

    Object.entries(address.value).forEach(([field, value]) => {
        if (!String(value || '').trim()) {
            errors.value[field] = t('fieldRequired');
        }
    });

    if (!propertyCost.value && !contentsCost.value) {
        errors.value.cost = t('propertyOrContentsCostRequired');
    }

    if (
        propertyCost.value &&
        (!Number.isFinite(Number(propertyCost.value)) ||
            Number(propertyCost.value) <= 0)
    ) {
        errors.value.property_cost = t('propertyCostMustBePositive');
    }

    if (
        contentsCost.value &&
        (!Number.isFinite(Number(contentsCost.value)) ||
            Number(contentsCost.value) <= 0)
    ) {
        errors.value.contents_cost = t('contentsCostMustBePositive');
    }

    if (!/^SA[A-Z0-9]{22}$/i.test(iban.value.trim())) {
        errors.value.iban = t('validSaudiIbanRequired');
    }

    if (!startDate.value) {
        errors.value.start_date = t('policyStartDateRequired');
    } else if (startDate.value < tomorrow) {
        errors.value.start_date = t('policyStartDateMustBeTomorrow');
    }

    if (!agreed.value) {
        errors.value.agreed = t('termsAcceptanceRequired');
    }

    return Object.keys(errors.value).length === 0;
};


const lookupAddress = async () => {
    addressError.value = '';

    if (!shortAddress.value.trim()) {
        addressError.value = t('shortAddressRequired');
        return;
    }

    lookupLoading.value = true;

    try {
        const response = await axios.get('/api/addresses/lookup', {
            params: {
                short_address: shortAddress.value,
            },
        });

        Object.assign(address.value, response.data.data);

        [
            'street_name',
            'building_number',
            'district_name',
            'city_name',
            'additional_number',
            'zip_code',
        ].forEach((field) => {
            delete errors.value[field];
        });

    } catch (error) {
        addressError.value =
            error.response?.data?.message || t('addressNotFound');
    } finally {
        lookupLoading.value = false;
    }
};


const submitPolicy = async () => {
    errorMessage.value = '';

    if (!validateForm()) {
        return;
    }

    submitLoading.value = true;

    try {
        const response = await axios.post('/api/policies', {
            insurance_provider: provider.value,

            personal_details: personal.value,

            building_details: {
                ...building.value,
                building_age: Number(building.value.building_age),
                apartment_size: Number(building.value.apartment_size),
            },

            address: address.value,

            property_cost: propertyCost.value || null,
            contents_cost: contentsCost.value || null,

            iban: iban.value.trim().toUpperCase(),
            start_date: startDate.value,

            has_agreed_to_terms_and_conditions: agreed.value,

            redirect_url: `${window.location.origin}/payment-return?yasmina_policy_id=policyID`,
        });

        window.location.href = response.data.data.payment_link;

    } catch (error) {
        if (error.response?.status === 422) {
            const serverErrors = error.response.data.errors || {};

            Object.entries(serverErrors).forEach(([field, messages]) => {
                const cleanField = field
                    .replace('personal_details.', '')
                    .replace('building_details.', '')
                    .replace('address.', '');

                errors.value[cleanField] = Array.isArray(messages)
                    ? messages[0]
                    : messages;
            });

            errorMessage.value =t('correctHighlightedFields');
        } else {
            errorMessage.value =
                error.response?.data?.message ||t('unableToIssuePolicy');
        }
    } finally {
        submitLoading.value = false;
    }
};
</script>



<template>
    <div class="policy-form-page">

        <section class="policy-form-header">
            <div>
                <p class="page-subtitle">{{ t('insuranceApplication') }}</p>
                <h1>{{ t('policyApplicationForm') }}</h1>
                <p>{{ t('completePolicyInformation') }}</p>
            </div>
        </section>

      
        <section class="form-section selected-offer">
            <div class="section-heading">
                <div>
                    <h2>{{ t('selectedInsuranceOffer') }}</h2>
                    <p>{{ t('selectedOfferDescription') }}</p>
                </div>
                <span class="offer-label">{{ t('selectedOffer') }}</span>
            </div>

            <div class="offer-summary">
                <div>
                    <span>{{ t('provider') }}</span>
                    <strong>{{ provider }}</strong>
                </div>

                <div>
                    <span>{{ t('premium') }}</span>
                    <strong>{{ premium }} SAR</strong>
                </div>

                <div>
                    <span>{{ t('propertyCost') }}</span>
                    <strong>{{ propertyCost || 'N/A' }} SAR</strong>
                </div>

                <div>
                    <span>{{ t('contentsCost') }}</span>
                    <strong>{{ contentsCost || 'N/A' }} SAR</strong>
                </div>
            </div>
        </section>

        <form @submit.prevent="submitPolicy" novalidate>

          
            <section class="form-section">
                <div class="section-heading">
                    <div>
                        <h2>{{ t('personalDetails') }}</h2>
                        <p>{{ t('personalDetailsDescription') }}</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-field">
                        <label>{{ t('fullNameEnglish') }}</label>
                        <input
                            v-model="personal.name"
                            type="text"
                            maxlength="255"
                            class="form-input"
                            :placeholder="t('fullNameEnglishPlaceholder')"
                        />
                        <p v-if="errors.name" class="field-error">
                            {{ errors.name }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('fullNameArabic') }}</label>
                        <input
                            v-model="personal.name_ar"
                            type="text"
                            maxlength="255"
                            class="form-input"
                            :placeholder="t('fullNameArabicPlaceholder')"
                        />
                        <p v-if="errors.name_ar" class="field-error">
                            {{ errors.name_ar }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('gender') }}</label>
                        <select v-model="personal.gender" class="form-input">
                            <option value="">{{ t('selectGender') }}</option>
                            <option value="M">{{ t('male') }}</option>
                            <option value="F">{{ t('female') }}</option>
                        </select>
                        <p v-if="errors.gender" class="field-error">
                            {{ errors.gender }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('emailAddress') }}</label>
                        <input
                            v-model="personal.email"
                            type="email"
                            class="form-input"
                            :placeholder="t('emailAddressPlaceholder')"
                        />
                        <p v-if="errors.email" class="field-error">
                            {{ errors.email }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('phoneNumber') }}</label>
                        <input
                            v-model="personal.phone_number"
                            type="tel"
                            class="form-input"
                            placeholder="+962791234567"
                        />
                        <p v-if="errors.phone_number" class="field-error">
                            {{ errors.phone_number }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('dateOfBirth') }}</label>
                        <input
                            v-model="personal.birthdate"
                            type="date"
                            :max="today"
                            class="form-input"
                        />
                        <p v-if="errors.birthdate" class="field-error">
                            {{ errors.birthdate }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('nationalityCode') }}</label>
                        <input
                            v-model="personal.nationality"
                            type="text"
                            maxlength="2"
                            class="form-input"
                            :placeholder="t('nationalityPlaceholder')"
                        />
                        <p v-if="errors.nationality" class="field-error">
                            {{ errors.nationality }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('nationalIdPassport') }}</label>
                        <input
                            v-model="personal.nationality_id"
                            type="text"
                            maxlength="20"
                            class="form-input"
                            :placeholder="t('nationalIdPlaceholder')"
                        />
                        <p v-if="errors.nationality_id" class="field-error">
                            {{ errors.nationality_id }}
                        </p>
                    </div>

                </div>
            </section>

           
            <section class="form-section">
                <div class="section-heading">
                    <div>
                        <h2>{{ t('buildingDetails') }}</h2>
                        <p>{{ t('buildingDetailsDescription') }}</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-field">
                        <label>{{ t('buildingAge') }}</label>
                        <input
                            v-model="building.building_age"
                            type="number"
                            min="0"
                            step="1"
                            class="form-input"
                            :placeholder="t('buildingAgePlaceholder')"
                        />
                        <p v-if="errors.building_age" class="field-error">
                            {{ errors.building_age }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('buildingType') }}</label>
                        <select
                            v-model="building.building_type"
                            class="form-input"
                        >
                            <option value="">{{ t('selectBuildingType') }}</option>
                            <option value="apartment">{{ t('apartment') }}</option>
                            <option value="villa">{{ t('villa') }}</option>
                            <option value="private_accommodation">
                                {{ t('privateAccommodation') }}
                            </option>
                        </select>
                        <p v-if="errors.building_type" class="field-error">
                            {{ errors.building_type }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('apartmentSize') }} (m²)</label>
                        <input
                            v-model="building.apartment_size"
                            type="number"
                            min="0"
                            step="1"
                            class="form-input"
                            :placeholder="t('apartmentSizePlaceholder')"
                        />
                        <p v-if="errors.apartment_size" class="field-error">
                            {{ errors.apartment_size }}
                        </p>
                    </div>

                </div>
            </section>

            <section class="form-section">
                <div class="section-heading">
                    <div>
                        <h2>{{ t('propertyAddress') }}</h2>
                        <p>{{ t('propertyAddressDescription') }}</p>
                    </div>
                </div>

                <div class="address-lookup">
                    <div class="form-field">
                        <label>{{ t('shortAddressCode') }}</label>
                        <input
                            v-model="shortAddress"
                            type="text"
                            class="form-input"
                            :placeholder="t('shortAddressPlaceholder')"
                        />
                    </div>

                    <button
                        type="button"
                        class="btn-primary lookup-btn"
                        @click="lookupAddress"
                        :disabled="lookupLoading"
                    >
                        {{ lookupLoading ? t('lookingUp') : t('lookupAddress') }}
                    </button>
                </div>

                <p v-if="addressError" class="field-error address-error">
                    {{ addressError }}
                </p>

                <div class="form-grid address-fields">

                    <div class="form-field">
                        <label>{{ t('streetName') }}</label>
                        <input
                            v-model="address.street_name"
                            class="form-input"
                            :placeholder="t('streetNamePlaceholder')"
                        />
                        <p v-if="errors.street_name" class="field-error">
                            {{ errors.street_name }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('buildingNumber') }}</label>
                        <input
                            v-model="address.building_number"
                            class="form-input"
                            :placeholder="t('buildingNumberPlaceholder')"
                        />
                        <p v-if="errors.building_number" class="field-error">
                            {{ errors.building_number }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('districtName') }}</label>
                        <input
                            v-model="address.district_name"
                            class="form-input"
                            :placeholder="t('districtNamePlaceholder')"
                        />
                        <p v-if="errors.district_name" class="field-error">
                            {{ errors.district_name }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('cityName') }}</label>
                        <input
                            v-model="address.city_name"
                            class="form-input"
                            :placeholder="t('cityNamePlaceholder')"
                        />
                        <p v-if="errors.city_name" class="field-error">
                            {{ errors.city_name }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('additionalNumber') }}</label>
                        <input
                            v-model="address.additional_number"
                            class="form-input"
                            :placeholder="t('additionalNumberPlaceholder')"
                        />
                        <p v-if="errors.additional_number" class="field-error">
                            {{ errors.additional_number }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('zipCode') }}</label>
                        <input
                            v-model="address.zip_code"
                            class="form-input"
                            :placeholder="t('zipCodePlaceholder')"
                        />
                        <p v-if="errors.zip_code" class="field-error">
                            {{ errors.zip_code }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('unitApartmentNumber') }}</label>
                        <input
                            v-model="address.unit_number"
                            class="form-input"
                            :placeholder="t('unitNumberPlaceholder')"
                        />
                        <p v-if="errors.unit_number" class="field-error">
                            {{ errors.unit_number }}
                        </p>
                    </div>

                </div>
            </section>

            <section class="form-section">
                <div class="section-heading">
                    <div>
                        <h2>{{ t('paymentPolicyDetails') }}</h2>
                        <p>{{ t('paymentPolicyDescription') }}</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-field">
                        <label>{{ t('saudiIban') }}</label>
                        <input
                            v-model="iban"
                            type="text"
                            maxlength="24"
                            class="form-input"
                            placeholder="SA..."
                        />
                        <p v-if="errors.iban" class="field-error">
                            {{ errors.iban }}
                        </p>
                    </div>

                    <div class="form-field">
                        <label>{{ t('policyStartDate') }}</label>
                        <input
                            v-model="startDate"
                            type="date"
                            :min="tomorrow"
                            class="form-input"
                        />
                        <p v-if="errors.start_date" class="field-error">
                            {{ errors.start_date }}
                        </p>
                    </div>

                </div>

                <div class="cost-errors">
                    <p v-if="errors.cost" class="field-error">
                        {{ errors.cost }}
                    </p>
                    <p v-if="errors.property_cost" class="field-error">
                        {{ errors.property_cost }}
                    </p>
                    <p v-if="errors.contents_cost" class="field-error">
                        {{ errors.contents_cost }}
                    </p>
                </div>

                <div class="terms-group">
                    <label class="terms-label">
                        <input v-model="agreed" type="checkbox" />
                        <span>{{ t('agreeToTerms') }}</span>
                    </label>

                    <p v-if="errors.agreed" class="field-error">
                        {{ errors.agreed }}
                    </p>
                </div>

            </section>

           
            <div v-if="errorMessage" class="form-error">
                {{ errorMessage }}
            </div>

            <div class="form-actions">

                <button
                    type="button"
                    class="btn-secondary"
                    @click="router.back()"
                >
                    ← {{ t('backToPrices') }}
                </button>

                <button
                    type="submit"
                    class="btn-primary submit-btn"
                    :disabled="submitLoading"
                >
                    {{ submitLoading ? t('submitting') : t('submitPolicy') }}
                </button>

            </div>

        </form>

    </div>
</template>


