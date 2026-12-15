
import { ref, computed } from 'vue';
import { translations } from './translation.js';

const savedLanguage = localStorage.getItem('language');

const language = ref(
    savedLanguage === 'ar' || savedLanguage === 'en'
        ? savedLanguage
        : 'en'
);

const isArabic = computed(() => language.value === 'ar');

const t = (key) => {
    return translations[language.value][key] || key;
};

const setLanguage = (newLanguage) => {
    language.value = newLanguage;
    localStorage.setItem('language', newLanguage);

    document.documentElement.lang = newLanguage;
    document.documentElement.dir = isArabic.value ? 'rtl' : 'ltr';
};

document.documentElement.lang = language.value;
document.documentElement.dir = language.value === 'ar' ? 'rtl' : 'ltr';

export { language, isArabic, t, setLanguage };
