<template>
  <MainLayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="flex-1 min-w-0">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            My Exams
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            View your exam results and upcoming exams
          </p>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Exams</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ myExams.length }}</dd>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Completed</dt>
            <dd class="mt-1 text-3xl font-semibold text-green-600">{{ completedExams }}</dd>
          </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Average Score</dt>
            <dd class="mt-1 text-3xl font-semibold text-indigo-600">{{ averageScore }}</dd>
          </div>
        </div>
      </div>

      <!-- Exams List -->
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            Your Exam Records
          </h3>
        </div>

        <div v-if="loading" class="px-4 py-5 text-center text-gray-500">
          Loading your exams...
        </div>

        <div v-else-if="myExams.length === 0" class="px-4 py-8 text-center">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No exams</h3>
          <p class="mt-1 text-sm text-gray-500">You haven't been enrolled in any exams yet.</p>
        </div>

        <ul v-else class="divide-y divide-gray-200">
          <li v-for="exam in myExams" :key="exam.id" class="px-4 py-4 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="flex items-center justify-between">
                  <p class="text-sm font-medium text-indigo-600 truncate">
                    {{ exam.title }}
                  </p>
                  <div class="ml-2 flex-shrink-0 flex">
                    <span v-if="exam.vote !== null" :class="[
                      'px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full',
                      getScoreClass(exam.vote)
                    ]">
                      Score: {{ exam.vote }}
                    </span>
                    <span v-else class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                      Pending
                    </span>
                  </div>
                </div>
                <div class="mt-2 sm:flex sm:justify-between">
                  <div class="sm:flex">
                    <p class="flex items-center text-sm text-gray-500">
                      <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                      </svg>
                      {{ formatDate(exam.date) }}
                    </p>
                  </div>
                  <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                    </svg>
                    Enrolled: {{ formatDate(exam.enrolled_at) }}
                  </div>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { format } from 'date-fns'
import api from '../../services/api'
import MainLayout from '../../layouts/MainLayout.vue'

const loading = ref(false)
const myExams = ref([])

const completedExams = computed(() => {
  return myExams.value.filter(exam => exam.vote !== null).length
})

const averageScore = computed(() => {
  const examsWithScores = myExams.value.filter(exam => exam.vote !== null)
  if (examsWithScores.length === 0) return 'N/A'
  
  const sum = examsWithScores.reduce((acc, exam) => acc + parseFloat(exam.vote), 0)
  return (sum / examsWithScores.length).toFixed(1)
})

const formatDate = (date) => {
  return format(new Date(date), 'PP')
}

const getScoreClass = (score) => {
  const numScore = parseFloat(score)
  if (numScore >= 90) return 'bg-green-100 text-green-800'
  if (numScore >= 70) return 'bg-blue-100 text-blue-800'
  if (numScore >= 60) return 'bg-yellow-100 text-yellow-800'
  return 'bg-red-100 text-red-800'
}

const fetchMyExams = async () => {
  loading.value = true
  try {
    const response = await api.get('/user/exams')
    myExams.value = response.data.exams
  } catch (error) {
    console.error('Failed to fetch exams:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchMyExams()
})
</script>