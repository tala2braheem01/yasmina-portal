
<script setup>
defineProps({
    title: String,
    description: String,
    button: String,
    path: String,
    icon: String,
});

const emit = defineEmits(['navigate']);
</script>

<template>
    <div class="action-card">

        <div class="action-icon">
            <img :src="icon" :alt="title" />
        </div>

        <h3>{{ title }}</h3>

        <p>{{ description }}</p>

        <button @click="emit('navigate', path)">
            {{ button }}
            <img
                :src="'/images/icons/arrow-right.svg'"
                alt=""
                class="button-arrow"
            />
        </button>

    </div>
</template>
