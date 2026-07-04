<template>
  <BaseCard>

    <div class="title">
      {{ title }}
    </div>

    <div class="value">
      {{ value }}
    </div>

  </BaseCard>
</template>

<script setup>
import BaseCard from './BaseCard.vue'

defineProps({
  title:String,
  value:[String,Number]
})
</script>

<style scoped>

.title{

color:#64748b;

margin-bottom:10px;

}

.value{

font-size:34px;

font-weight:bold;

}

</style>