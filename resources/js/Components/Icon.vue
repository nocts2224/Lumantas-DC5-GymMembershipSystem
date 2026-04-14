<script setup>
defineProps({
  name: {
    type: String,
    required: true,
  },
  size: {
    type: String,
    default: 'md', // xs, sm, md, lg, xl, 2xl
  },
});

const sizeClasses = {
  xs: 'w-3 h-3',
  sm: 'w-4 h-4',
  md: 'w-6 h-6',
  lg: 'w-8 h-8',
  xl: 'w-10 h-10',
  '2xl': 'w-12 h-12',
};

const icons = {
  bicep: '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="3" r="1.5"/><path d="M11 5h2l-1 3h-1z"/><path d="M13.5 9l-.5 8h-2l-.5-8 1-1h1l1 1z"/><path d="M9 17c-1 0-1.5 1-1.5 2v2c0 1 .5 2 1.5 2h1c1 0 1.5-1 1.5-2v-2c0-1-.5-2-1.5-2z"/><path d="M15 17c1 0 1.5 1 1.5 2v2c0 1-.5 2-1.5 2h-1c-1 0-1.5-1-1.5-2v-2c0-1 .5-2 1.5-2z"/><path d="M7 10l-2.5 2c-.5.3-.5 1 0 1.5L9 16"/><path d="M17 10l2.5 2c.5.3.5 1 0 1.5L15 16"/></svg>',
  lifter: '<svg viewBox="0 0 24 24" fill="currentColor"><ellipse cx="12" cy="4" rx="2" ry="2"/><path d="M9 8h6v2h2v5h-2v5h-2v-5h-2v-5h-2V8z" fill="currentColor"/><rect x="6" y="17" width="12" height="2" fill="currentColor"/></svg>',
  creditCard: '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="4" width="20" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M2 8h20" stroke="currentColor" stroke-width="2"/><rect x="4" y="14" width="4" height="2" fill="currentColor"/></svg>',
  chartUp: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 13h2v8H3z"/><path d="M7 9h2v12H7z"/><path d="M11 5h2v16h-2z"/><path d="M15 8h2v13h-2z"/><path d="M3 3h18v2H3z"/></svg>',
  chart: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 9h4v12H3z"/><path d="M9 5h4v16H9z"/><path d="M15 7h4v14h-4z"/></svg>',
  people: '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="8" cy="8" r="2"/><path d="M8 10c-2.21 0-4 1.79-4 4v2h8v-2c0-2.21-1.79-4-4-4z"/><circle cx="16" cy="8" r="2"/><path d="M16 10c-2.21 0-4 1.79-4 4v2h8v-2c0-2.21-1.79-4-4-4z"/></svg>',
  checkmark: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>',
  clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
  thought: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/><circle cx="7" cy="20" r="1.5"/><circle cx="3" cy="20" r="1.5"/><circle cx="5" cy="24" r="1.5"/></svg>',
};
</script>

<template>
  <span :class="sizeClasses[size]" class="inline-block align-middle" v-html="icons[name]"></span>
</template>
