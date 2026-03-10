<script setup>
import { RouterView } from 'vue-router';
</script>

<template>
    <main>
      <RouterView />
    </main>
</template>
<style scoped>
main{
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  height: 100vh;
  min-height: 100vh;
  width: 100%;
  background-color: #181818;
}
</style>
