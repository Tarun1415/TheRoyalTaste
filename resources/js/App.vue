<template>
    <RouterView />
</template>

<script setup>
import { useTheme } from './composables/useTheme';

// Ensure saved light/dark theme class is applied immediately on app boot
useTheme();
</script>
