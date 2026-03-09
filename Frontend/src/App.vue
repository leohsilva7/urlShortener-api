<script setup>
import { RouterView } from 'vue-router';
</script>

<template>
  <main class="app-layout">
    <RouterView />
  </main>
</template>

<style scoped>
.app-layout {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  background-color: var(--color-background);
}
</style>
