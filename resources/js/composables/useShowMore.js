import { computed, ref, watch } from 'vue'

const PAGE_SIZE = 30

export function useShowMore(items) {
  const visibleCount = ref(PAGE_SIZE)
  const visibleItems = computed(() => (items.value || []).slice(0, visibleCount.value))
  const hasMore = computed(() => visibleItems.value.length < (items.value || []).length)

  const showMore = () => {
    visibleCount.value = Math.min(visibleCount.value + PAGE_SIZE, (items.value || []).length)
  }

  watch(items, () => {
    visibleCount.value = PAGE_SIZE
  })

  return { visibleItems, hasMore, showMore }
}
