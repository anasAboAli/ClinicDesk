<template>

<div class="base-card">

<slot/>

</div>

</template>

<style scoped lang="scss">

@use "@/assets/scss/abstracts/variables" as *;

.base-card{

background:white;

border-radius:$radius-lg;

padding:24px;

box-shadow:$shadow;

transition:$transition;

}

.base-card:hover{

transform:translateY(-4px);

}

</style>