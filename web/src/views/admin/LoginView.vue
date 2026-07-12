<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const form = reactive({ email: '', password: '' })
const error = ref('')
const loading = ref(false)

async function submit() {
    loading.value = true
    error.value = ''
    try {
        await auth.login(form.email, form.password)
        router.push(route.query.redirect || { name: 'admin.profile' })
    } catch (e) {
        error.value = e.response?.status === 422 ? 'Credenciais inválidas.' : 'Não foi possível entrar.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="login">
        <form class="card elev-md login-card" @submit.prevent="submit">
            <h3>Área administrativa</h3>
            <p class="text-muted login-sub">Entre para gerenciar o conteúdo do portfólio.</p>
            <div class="field">
                <label for="email">E-mail</label>
                <input id="email" v-model="form.email" class="input" type="email" required autofocus>
            </div>
            <div class="field">
                <label for="password">Senha</label>
                <input id="password" v-model="form.password" class="input" type="password" required>
            </div>
            <p v-if="error" class="form-error">{{ error }}</p>
            <button class="btn btn-primary btn-block" type="submit" :disabled="loading">
                {{ loading ? 'Entrando…' : 'Entrar' }}
            </button>
            <RouterLink :to="{ name: 'home' }" class="back">← Voltar ao site</RouterLink>
        </form>
    </div>
</template>

<style scoped>
.login { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
.login-card { width: min(400px, 100%); gap: 4px; }
.login-sub { margin-bottom: 16px; font-size: 13px; }
.back { display: block; text-align: center; margin-top: 16px; font-size: 13px; }
</style>
