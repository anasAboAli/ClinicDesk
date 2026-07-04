<template>

<div class="page-header">

<div>

<h2>
{{ title }}
</h2>

<p>
{{ subtitle }}
</p>

</div>

<slot/>

</div>

</template>

<script setup>

defineProps({

title:String,

subtitle:String

})

</script>

<style scoped>

.page-header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:35px;

}

p{

color:#64748b;

margin-top:8px;

}

</style>