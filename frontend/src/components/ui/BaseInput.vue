<template>
  <div class="input-group-custom">
    <label v-if="label">{{ label }}</label>

    <input
      :type="type"
      :placeholder="placeholder"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <small v-if="error">{{ error }}</small>
  </div>
</template>

<script setup>
defineProps({
  modelValue: String,
  label: String,
  placeholder: String,
  error: String,
  type: {
    type: String,
    default: "text"
  }
})

defineEmits(["update:modelValue"])
</script>

<style scoped lang="scss">
@use "@/assets/scss/abstracts/variables" as *;

.input-group-custom{
    display:flex;
    flex-direction:column;
    gap:8px;
}

label{
    font-weight:600;
}

input{

    padding:14px 18px;

    border:1px solid $border;

    border-radius:$radius-md;

    transition:$transition;

    outline:none;

}

input:focus{

    border-color:$primary;

    box-shadow:0 0 0 4px rgba(79,70,229,.15);

}

small{

    color:$danger;

}
</style>