<template>
  <div class="min-h-screen bg-gray-50/50 font-sans text-slate-800 selection:bg-primary-500 selection:text-white">
    <Navbar />
    <main>
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </main>
    

  </div>
</template>

<script setup>
import Navbar from '../components/Navbar.vue';
</script>

<style>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
