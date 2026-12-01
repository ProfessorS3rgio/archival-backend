<template>
  <div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Visibility Status</label>
    <span
      class="mt-1 inline-flex rounded-full px-2 py-1 text-xs font-medium"
      :class="isVisible
        ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
        : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'"
    >
      {{ isVisible ? 'Public' : 'Private' }}
    </span>
  </div>
</template>

<script setup>
defineProps({
  isVisible: {
    type: Boolean,
    default: true,
  },
})
</script>
