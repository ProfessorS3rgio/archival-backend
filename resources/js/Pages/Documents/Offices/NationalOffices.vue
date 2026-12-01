<template>
  <AdminLayout title="National Office Communications">
    <nav class="flex" aria-label="Breadcrumb">
  <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
    <li class="inline-flex items-center">
      <Link href="/dashboard" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
        <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
          <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
        </svg>
        Home
      </Link>
    </li>
    <li aria-current="page">
      <div class="flex items-center">
        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
        </svg>
        <span class="ms-1 text-sm font-medium text-gray-500 md:ms-2 dark:text-gray-400">National Office Communications</span>
      </div>
    </li>
  </ol>
</nav>

    <div class="document-page space-y-6">
      <!-- Header Section -->
      <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">National Office Communications</h1>
          <p class="text-gray-600 dark:text-gray-400">Manage and view all national office communications in the system</p>
        </div>
        <div class="flex gap-3" v-if="!isLegislator">
          <Link
            href="/national-office-communications/create"
            class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors"
          >
            <PlusIcon class="w-4 h-4 mr-2" />
            New National Office Communication
          </Link>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="document-stats grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Total Communications</p>
              <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.total }}</p>
            </div>
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-green-50 dark:bg-green-900/20 rounded-xl flex items-center justify-center">
                <Message2Line class="w-6 h-6 text-green-600 dark:text-green-400" />
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">This Month</p>
              <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.thisMonth }}</p>
            </div>
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 rounded-xl flex items-center justify-center">
                <CalenderIcon class="w-6 h-6 text-blue-600 dark:text-blue-400" />
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">This Year</p>
              <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.thisYear }}</p>
            </div>
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-purple-50 dark:bg-purple-900/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] hover:shadow-lg transition-shadow duration-200">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Active</p>
              <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ communications.filter(c => c.is_visible).length }}</p>
            </div>
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-green-50 dark:bg-green-900/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- National Offices Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800">
          <div class="flex flex-col flex-wrap gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
              <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">All National Office Communications</h3>
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Showing {{ visibleCommunications.length }} of {{ filteredCommunications.length }} communication{{ filteredCommunications.length !== 1 ? 's' : '' }}
              </p>
            </div>
            <div class="flex min-w-0 flex-col flex-wrap sm:flex-row gap-3 w-full xl:w-auto">
              <!-- Search Bar -->
              <div class="w-full sm:w-auto sm:min-w-[280px]">
                <SearchBar
                  v-model="searchInput"
                  placeholder="Search by keyword or content..."
                  :results-count="searchQuery ? filteredCommunications.length : null"
                  :is-loading="isSearching"
                />
              </div>

              <!-- Filters -->
              <div class="flex min-w-0 flex-col flex-wrap sm:flex-row gap-2 w-full xl:w-auto">
                <div class="flex min-w-0 flex-wrap gap-2 w-full sm:w-auto">
                  <!-- Office Filter -->
                  <select
                    v-model="selectedOffice"
                    class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 min-w-0 basis-28 flex-1 sm:w-40"
                  >
                    <option value="">All Offices</option>
                    <option v-for="office in filters.offices" :key="office" :value="office">
                      {{ office }}
                    </option>
                  </select>

                  <!-- Year Filter -->
                  <select
                    v-model="selectedYear"
                    class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 min-w-0 basis-28 flex-1 sm:w-24"
                  >
                    <option value="">All Years</option>
                    <option v-for="year in filters.years" :key="year" :value="year.toString()">
                      {{ year }}
                    </option>
                  </select>
                </div>

                <!-- Clear Filters Button -->
                <button
                  v-if="searchQuery || selectedOffice || selectedYear"
                  @click="clearFilters"
                  class="px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-300 rounded-lg transition-colors whitespace-nowrap"
                  title="Clear all filters"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="mobile-records overflow-x-auto">
          <table role="table" class="mobile-record-table w-full">
            <thead role="rowgroup" class="bg-gray-50 dark:bg-gray-800/50">
              <tr role="row">
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">National Office Communications</th>
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date Received</th>
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Year</th>
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">File</th>
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th role="columnheader" scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody role="rowgroup" class="divide-y divide-gray-200 dark:divide-gray-700">
              <tr role="row"
                v-for="communication in visibleCommunications"
                :key="communication.national_offices_id"
                class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
              >
                <td role="cell" data-label="National Office Communications" data-field="identifier" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                  <span v-html="highlightMatch(communication.subject || 'N/A', searchQuery)"></span>
                </td>
                <td role="cell" data-label="Title" data-field="title" class="px-6 py-4 text-sm text-gray-900 dark:text-white max-w-xs truncate">
                  <div class="record-card-title">
                    <span v-html="highlightMatch(communication.title, searchQuery)"></span>
                  </div>
                </td>
                <td role="cell" data-label="Date Received" data-field="detail" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ formatDate(communication.date_received) }}
                </td>
                <td role="cell" data-label="Year" data-field="detail" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ communication.year || 'N/A' }}
                </td>
                <td role="cell" data-label="File" data-field="files" class="px-6 py-4 whitespace-nowrap text-sm">
                  <a
                    v-if="communication.file_url"
                    :href="`/serve-file/${communication.file_url}`"
                    target="_blank"
                    class="inline-flex items-center px-2 py-1 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900/20 dark:hover:bg-blue-900/40 text-blue-700 dark:text-blue-400 rounded text-xs font-medium transition-colors"
                    :title="communication.file_name"
                  >
                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                    {{ communication.file_name || 'View File' }}
                  </a>
                  <span v-else class="text-gray-400 dark:text-gray-600 text-xs">No file</span>
                </td>
                <td role="cell" data-label="Status" data-field="status" class="px-6 py-4 whitespace-nowrap">
                  <span
                    :class="[
                      'inline-flex px-2 py-1 text-xs font-medium rounded-full',
                      communication.is_visible ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' :
                      'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                    ]"
                  >
                    {{ communication.is_visible ? 'visible' : 'hidden' }}
                  </span>
                </td>
                <td role="cell" data-label="Actions" data-field="actions" class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex items-center space-x-2">
                    <Link
                      :href="`/national-office-communications/${communication.national_offices_id}`"
                      class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300"
                    >
                      View
                    </Link>
                    <Link
                      v-if="currentUser.role === 'admin' || communication.added_by === currentUser.id"
                      :href="`/national-office-communications/${communication.national_offices_id}/edit`"
                      class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300"
                    >
                      Edit
                    </Link>
                    <button
                      @click="deleteNationalOffice(communication.national_offices_id)"
                      class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                      title="Delete Communication"
                      v-if="canDeleteDocument(currentUser, communication)"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <ShowMoreButton v-if="hasMoreCommunications" @show-more="showMoreCommunications" />
        <div v-if="filteredCommunications.length === 0" class="text-center py-12">
          <Message2Line class="w-16 h-16 text-gray-300 mx-auto mb-4" />
          <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
            {{ (searchQuery || selectedOffice || selectedYear) ? 'No communications match your filters' : 'No national office communications found' }}
          </h3>
          <p class="text-gray-500 dark:text-gray-400 mb-4">
            {{ (searchQuery || selectedOffice || selectedYear) ? 'Try adjusting your search terms or filters.' : 'Get started by creating your first national office communication.' }}
          </p>
          <div v-if="!searchQuery && !isLegislator" class="flex justify-center">
            <Link
              href="/national-office-communications/create"
              class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors"
            >
              <PlusIcon class="w-4 h-4 mr-2" />
              Create Communication
            </Link>
          </div>
          <div v-else class="flex justify-center">
            <button
              @click="clearFilters"
              class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors"
            >
              Clear Filters
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>

  <!-- Floating Developer Footer -->
  <FloatingFooter />
</template>

<script setup>
import { canDeleteDocument } from '@/utils/documentPermissions'
import { ref, computed, watch } from 'vue'
import { useShowMore } from '@/composables/useShowMore'
import ShowMoreButton from '@/Components/ShowMoreButton.vue'
import FloatingFooter from '@/Components/FloatingFooter.vue'
import { Link } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'
import { usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import SearchBar from '@/Components/SearchBar.vue'
import { Message2Line, PlusIcon, CalenderIcon } from '@/icons'
import Swal from 'sweetalert2'

const props = defineProps({
  communications: Array,
  stats: Object,
  filters: Object,
  searchQuery: String,
})

const currentUser = computed(() => usePage().props.auth.user)
const isLegislator = computed(() => (currentUser.value?.role ?? '').toString().trim().toLowerCase() === 'legislator')

// Search functionality
const searchQuery = ref(props.searchQuery || '')
const searchInput = ref(props.searchQuery || '')
const isSearching = ref(false)

// Filter functionality
const selectedOffice = ref('')
const selectedYear = ref('')

// Debounce search input and trigger server-side search
let searchTimeout = null
watch(searchInput, (newValue) => {
  isSearching.value = true
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    searchQuery.value = newValue
    isSearching.value = false

    // Trigger server-side search
    router.get('/national-office-communications',
      {
        search: newValue || undefined,
        office: selectedOffice.value || undefined,
        year: selectedYear.value || undefined
      },
      {
        preserveState: true,
        preserveScroll: true,
        only: ['communications', 'searchQuery', 'stats', 'filters']
      }
    )
  }, 500)
})

// Watch for filter changes and trigger server-side filtering
watch(selectedOffice, () => {
  router.get('/national-office-communications',
    {
      search: searchQuery.value || undefined,
      office: selectedOffice.value || undefined,
      year: selectedYear.value || undefined
    },
    {
      preserveState: true,
      preserveScroll: true,
      only: ['communications', 'searchQuery', 'stats', 'filters']
    }
  )
})

watch(selectedYear, () => {
  router.get('/national-office-communications',
    {
      search: searchQuery.value || undefined,
      office: selectedOffice.value || undefined,
      year: selectedYear.value || undefined
    },
    {
      preserveState: true,
      preserveScroll: true,
      only: ['communications', 'searchQuery', 'stats', 'filters']
    }
  )
})

const filteredCommunications = computed(() => {
  // All filtering is now done server-side, just return the communications
  return props.communications
})

const { visibleItems: visibleCommunications, hasMore: hasMoreCommunications, showMore: showMoreCommunications } = useShowMore(filteredCommunications)

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  })
}

const highlightMatch = (text, query) => {
  if (!query || !text) return text

  const regex = new RegExp(`(${query})`, 'gi')
  return text.replace(regex, '<mark class="bg-yellow-200 dark:bg-yellow-500/30 text-gray-900 dark:text-white px-0.5 rounded">$1</mark>')
}

const clearFilters = () => {
  searchInput.value = ''
  searchQuery.value = ''
  selectedOffice.value = ''
  selectedYear.value = ''
  
  // Trigger server-side request to reset all filters
  router.get('/national-office-communications', {}, {
    preserveState: true,
    preserveScroll: true,
    only: ['communications', 'searchQuery', 'stats', 'filters']
  })
}

const deleteNationalOffice = (nationalOfficeId) => {
  Swal.fire({
    title: 'Are you sure?',
    text: 'You won\'t be able to revert this!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Yes, delete it!',
    background: 'var(--swal-background, #ffffff)',
    color: 'var(--swal-text-color, #374151)',
    customClass: {
      popup: 'dark:bg-gray-800 dark:text-white',
      confirmButton: 'dark:bg-red-600 dark:hover:bg-red-700',
      cancelButton: 'dark:bg-gray-600 dark:hover:bg-gray-700'
    }
  }).then((result) => {
    if (result.isConfirmed) {
      router.delete(`/national-office-communications/${nationalOfficeId}`, {
        onSuccess: (page) => {
          // Success message will be shown via flash message in AdminLayout
        },
        onError: () => {
          Swal.fire({
            title: 'Error!',
            text: 'Failed to delete communication. Please try again.',
            icon: 'error',
            background: 'var(--swal-background, #ffffff)',
            color: 'var(--swal-text-color, #374151)',
            customClass: {
              popup: 'dark:bg-gray-800 dark:text-white'
            }
          })
        }
      })
    }
  })
}
</script>
