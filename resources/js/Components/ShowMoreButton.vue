<template>
  <div class="flex justify-center border-t border-gray-100 p-4 dark:border-gray-800">
    <button
      type="button"
      @click="$emit('show-more')"
      class="inline-flex items-center rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
    >
      Show more
    </button>
  </div>
</template>

<script setup>
defineEmits(['show-more'])
</script>
