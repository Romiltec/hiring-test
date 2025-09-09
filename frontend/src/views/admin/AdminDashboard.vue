<template>
  <MainLayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            Admin Dashboard
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Manage exams and view system statistics
          </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
          <button
            @click="showCreateModal = true"
            class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Create New Exam
          </button>
        </div>
      </div>

      <!-- Stats -->
      <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Exams</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ stats.totalExams }}</dd>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ stats.totalUsers }}</dd>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Upcoming Exams</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ stats.upcomingExams }}</dd>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Past Exams</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ stats.pastExams }}</dd>
          </div>
        </div>
      </div>

      <!-- Recent Exams -->
      <div class="mt-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
              Recent Exams
            </h3>
          </div>
          <div v-if="loading" class="px-4 py-5 text-center text-gray-500">
            Loading exams...
          </div>
          <ul v-else-if="exams.length > 0" class="divide-y divide-gray-200">
            <li v-for="exam in exams" :key="exam.id" class="px-4 py-4 sm:px-6">
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">{{ exam.title }}</p>
                    <p class="text-sm text-gray-500">{{ formatDate(exam.date) }}</p>
                  </div>
                </div>
                <div class="flex items-center space-x-2">
                  <span :class="[
                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                    isUpcoming(exam.date) ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                  ]">
                    {{ isUpcoming(exam.date) ? 'Upcoming' : 'Past' }}
                  </span>
                </div>
              </div>
            </li>
          </ul>
          <div v-else class="px-4 py-5 text-center text-gray-500">
            No exams found
          </div>
        </div>
      </div>

      <!-- Create Exam Modal -->
      <div v-if="showCreateModal" class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showCreateModal = false"></div>

          <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form @submit.prevent="createExam">
              <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                  Create New Exam
                </h3>
                
                <div v-if="createError" class="mb-4 rounded-md bg-red-50 p-4">
                  <div class="flex">
                    <div class="flex-shrink-0">
                      <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                      </svg>
                    </div>
                    <div class="ml-3">
                      <h3 class="text-sm font-medium text-red-800">{{ createError }}</h3>
                    </div>
                  </div>
                </div>

                <div class="space-y-4">
                  <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">
                      Exam Title
                    </label>
                    <input
                      id="title"
                      v-model="newExam.title"
                      type="text"
                      required
                      class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                      placeholder="Mathematics Final Exam"
                    />
                  </div>

                  <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">
                      Exam Date
                    </label>
                    <input
                      id="date"
                      v-model="newExam.date"
                      type="date"
                      required
                      class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    />
                  </div>
                </div>
              </div>

              <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button
                  type="submit"
                  :disabled="creating"
                  class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ creating ? 'Creating...' : 'Create Exam' }}
                </button>
                <button
                  type="button"
                  @click="showCreateModal = false"
                  class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { format } from 'date-fns'
import api from '../../services/api'
import MainLayout from '../../layouts/MainLayout.vue'

const loading = ref(false)
const exams = ref([])
const stats = ref({
  totalExams: 0,
  totalUsers: 0,
  upcomingExams: 0,
  pastExams: 0,
})

const showCreateModal = ref(false)
const creating = ref(false)
const createError = ref(null)
const newExam = ref({
  title: '',
  date: '',
})

const formatDate = (date) => {
  return format(new Date(date), 'PPP')
}

const isUpcoming = (date) => {
  return new Date(date) > new Date()
}

const fetchExams = async () => {
  loading.value = true
  try {
    const response = await api.get('/exams')
    exams.value = response.data.data
    
    // Calculate stats
    stats.value.totalExams = exams.value.length
    stats.value.upcomingExams = exams.value.filter(e => isUpcoming(e.date)).length
    stats.value.pastExams = exams.value.filter(e => !isUpcoming(e.date)).length
  } catch (error) {
    console.error('Failed to fetch exams:', error)
  } finally {
    loading.value = false
  }
}

const createExam = async () => {
  creating.value = true
  createError.value = null

  try {
    await api.post('/admin/exams', newExam.value)
    showCreateModal.value = false
    newExam.value = { title: '', date: '' }
    await fetchExams()
  } catch (error) {
    createError.value = error.response?.data?.message || 'Failed to create exam'
  } finally {
    creating.value = false
  }
}

onMounted(() => {
  fetchExams()
})
</script>