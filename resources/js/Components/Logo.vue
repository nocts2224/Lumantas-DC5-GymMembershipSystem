<script setup>
defineProps({
  size: {
    type: String,
    default: 'md', // sm, md, lg
  },
});

const sizeClasses = {
  sm: 'w-6 h-6',
  md: 'w-8 h-8',
  lg: 'w-12 h-12',
};
</script>

<template>
  <img
    :class="sizeClasses[size]"
    src="/images/exercise.png"
    alt="FitTrack"
    class="inline-block"
  />
</template>
