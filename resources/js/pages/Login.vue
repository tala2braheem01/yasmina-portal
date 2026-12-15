
<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { t } from '../languages.js';
import LanguageSwitcher from '../components/LanguageSwitcher.vue';

import '../../css/components/login.css';

const router = useRouter();

const email = ref('');
const password = ref('');
const errorMessage = ref('');
const loading = ref(false);

const login = async () => {
    errorMessage.value = '';
    loading.value = true;

    try {
        const response = await axios.post('/api/signin', {
            email: email.value,
            password: password.value,
        });

        localStorage.setItem('token', response.data.token);
        localStorage.setItem('user', JSON.stringify(response.data.user));

        axios.defaults.headers.common['Authorization'] =
            `Bearer ${response.data.token}`;

        router.push('/dashboard');

    } catch (error) {
        errorMessage.value =
            error.response?.data?.message ||
            t('loginError');
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="login-page">

        <div class="login-card">

            <div class="login-language">
                <LanguageSwitcher />
            </div>


            <div class="login-brand">
                <img
                    :src="'/images/logo.png'"
                    alt="Yasmina Logo"
                    class="login-logo"
                />

                <p>{{ t('portalTitle') }}</p>
            </div>

            <div class="login-heading">
                <h1>{{ t('welcomeBack') }}</h1>
                <p>{{ t('signInDescription') }}</p>
            </div>

            <form @submit.prevent="login">

                <div class="login-field">
                    <label>{{ t('emailAddress') }}</label>

                    <input
                        v-model="email"
                        type="email"
                        class="form-input"
                        :placeholder="t('enterEmail')"
                        autocomplete="username"
                        required
                    />
                </div>

                <div class="login-field">
                    <label>{{ t('password') }}</label>

                    <input
                        v-model="password"
                        type="password"
                        class="form-input"
                        :placeholder="t('enterPassword')"
                        autocomplete="current-password"
                        required
                    />
                </div>

                <p v-if="errorMessage" class="login-error">
                    {{ errorMessage }}
                </p>

                <button
                    type="submit"
                    class="btn-primary login-btn"
                    :disabled="loading"
                >
                    {{ loading ? t('signingIn') : t('signIn') }}
                </button>

            </form>

            <footer class="footer">
                {{ t('footer') }} © 2026
            </footer>

        </div>

    </div>
</template>
