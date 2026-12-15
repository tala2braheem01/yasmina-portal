<script setup>
import { language, setLanguage } from '../languages.js';

const toggleLanguage = () => {
    setLanguage(language.value === 'en' ? 'ar' : 'en');
};
</script>

<template>
    <button
        type="button"
        class="language-btn"
        @click="toggleLanguage"
    >
        {{ language === 'en' ? 'العربية' : 'English' }}
    </button>
</template>

<style scoped>
.language-btn {
    padding: 10px 14px;
    background-color: var(--color-surface);
    color: var(--yasmina-primary);
    border: 1px solid var(--color-border);
    border-radius: var(--radius);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.language-btn:hover {
    border-color: var(--yasmina-primary);
}
</style>
