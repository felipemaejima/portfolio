<script setup>
import { ref } from 'vue'
import api from '../api/resources'

const loading = ref(false)
const error = ref(false)

async function download() {
    loading.value = true
    error.value = false
    try {
        const url = await api.cv()
        window.open(url, '_blank')
    } catch {
        error.value = true
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <button class="btn btn-primary btn-sm" :disabled="loading" @click="download">
        {{ loading ? 'Gerando…' : error ? 'Tentar de novo' : 'Baixar CV' }}
    </button>
</template>
