<template>

<PageHeader

title="Welcome Back 👋"

subtitle="Here's what's happening today."

/>

<div class="cards">

<StatCard title="Appointments" :value="124"/>

<StatCard title="Patients" :value="325"/>

<StatCard title="Doctors" :value="18"/>

<StatCard title="Success Rate" value="92%"/>

</div>

</template>

<script setup>

import PageHeader from "@/components/layout/PageHeader.vue"

import StatCard from "@/components/ui/StatCard.vue"

</script>

<style scoped>

.cards{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:20px;

}

</style>