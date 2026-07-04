<template>
  <button
    class="base-btn"
    :class="[`base-btn--${variant}`, { 'is-loading': loading }]"
    :disabled="loading || disabled"
  >
    <i v-if="icon" :class="icon"></i>

    <span v-if="!loading">
      <slot />
    </span>

    <span v-else>
      <span
      class="spinner-border spinner-border-sm"
      role="status">
      </span>
    </span>
  </button>
</template>

<script setup>
defineProps({
  variant: {
    type: String,
    default: "primary",
  },

  icon: String,

  loading: Boolean,

  disabled: Boolean,
})
</script>

<style scoped lang="scss">
@use "@/assets/scss/abstracts/variables" as *;

.base-btn {

  display:flex;

  align-items:center;

  justify-content:center;

  gap:10px;

  border:none;

  border-radius:$radius-md;

  padding:12px 22px;

  cursor:pointer;

  transition:$transition;

  font-weight:600;

}

.base-btn:hover{

transform:translateY(-2px);

}

.base-btn--primary{

background:$primary;

color:white;

}

.base-btn--secondary{

background:#EEF2FF;

color:$primary;

}

.base-btn--danger{

background:$danger;

color:white;

}

.base-btn--success{

background:$success;

color:white;

}

.base-btn:disabled{

opacity:.6;

cursor:not-allowed;

}
</style>