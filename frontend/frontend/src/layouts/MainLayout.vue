<template>
  <div class="layout">

    <Sidebar />

    <div class="main-content">

      <Navbar />

      <div class="page-content">

        <RouterView />

      </div>

    </div>

  </div>
</template>

<script setup>
import Sidebar from '@/components/layout/Sidebar.vue'
import Navbar from '@/components/layout/Navbar.vue'
import { RouterView } from 'vue-router'
</script>

<style scoped>
.layout{
    display:flex;
    min-height:100vh;
    background:#f8fafc;
}

.main-content{
    flex:1;
}

.page-content{
    padding:30px;
}
</style>