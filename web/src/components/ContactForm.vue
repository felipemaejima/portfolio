<script setup>
import { reactive, ref } from 'vue'
import api from '../api/resources'

const form = reactive({ name: '', email: '', message: '' })
const errors = ref({})
const sending = ref(false)
const sent = ref(false)

async function submit() {
    sending.value = true
    errors.value = {}
    sent.value = false
    try {
        await api.sendMessage({ ...form })
        sent.value = true
        form.name = ''
        form.email = ''
        form.message = ''
    } catch (e) {
        if (e.response?.status === 422) {
            errors.value = e.response.data.errors || {}
        } else {
            errors.value = { general: ['Não foi possível enviar. Tente novamente.'] }
        }
    } finally {
        sending.value = false
    }
}
</script>

<template>
    <form class="stack" @submit.prevent="submit">
        <div class="field">
            <label for="cf-name">Nome</label>
            <input id="cf-name" v-model="form.name" class="input" type="text" required>
            <p v-if="errors.name" class="form-error">{{ errors.name[0] }}</p>
        </div>
        <div class="field">
            <label for="cf-email">E-mail</label>
            <input id="cf-email" v-model="form.email" class="input" type="email" required>
            <p v-if="errors.email" class="form-error">{{ errors.email[0] }}</p>
        </div>
        <div class="field">
            <label for="cf-message">Mensagem</label>
            <textarea id="cf-message" v-model="form.message" class="input" required></textarea>
            <p v-if="errors.message" class="form-error">{{ errors.message[0] }}</p>
        </div>
        <p v-if="errors.general" class="form-error">{{ errors.general[0] }}</p>
        <p v-if="sent" class="sent">Mensagem enviada. Obrigado pelo contato!</p>
        <button class="btn btn-primary" type="submit" :disabled="sending" style="width:fit-content">
            {{ sending ? 'Enviando…' : 'Enviar mensagem' }}
        </button>
    </form>
</template>

<style scoped>
.sent { color: var(--color-accent-300); font-size: 13px; }
</style>
