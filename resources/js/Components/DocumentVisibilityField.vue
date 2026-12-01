<template>
  <section class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700 dark:bg-gray-800/60">
    <div>
      <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Document visibility</h3>
      <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
        {{ modelValue
          ? 'Public documents can appear in public archive services.'
          : 'Private documents are hidden from public archive services.' }}
      </p>
    </div>

    <div class="flex shrink-0 items-center gap-3">
      <span class="min-w-14 text-right text-sm font-medium text-gray-700 dark:text-gray-200">
        {{ modelValue ? 'Public' : 'Private' }}
      </span>
      <button
        type="button"
        role="switch"
        :aria-checked="modelValue"
        :aria-label="modelValue ? 'Document is public. Click to make private.' : 'Document is private. Click to make public.'"
        @click="emit('update:modelValue', !modelValue)"
        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
        :class="modelValue ? 'bg-blue-600' : 'bg-gray-400 dark:bg-gray-600'"
      >
        <span
          aria-hidden="true"
          class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow ring-0 transition-transform"
          :class="modelValue ? 'translate-x-5' : 'translate-x-0'"
        />
      </button>
    </div>
  </section>
</template>

<script setup>
defineProps({
  modelValue: {
    type: Boolean,
    default: true,
  },
})

const emit = defineEmits(['update:modelValue'])
</script>
