<script setup>
import { onMounted, ref } from 'vue'
import admin from '../../api/admin'

const messages = ref([])
const loading = ref(true)

function fmt(d) {
    return new Date(d).toLocaleString('pt-BR')
}

onMounted(async () => {
    messages.value = await admin.messages()
    loading.value = false
})
</script>

<template>
    <section>
        <h2>Mensagens recebidas</h2>
        <div v-if="loading" class="loading"><span class="spinner" /></div>
        <p v-else-if="!messages.length" class="text-muted">Nenhuma mensagem ainda.</p>
        <div v-else class="messages">
            <article v-for="m in messages" :key="m.id" class="card">
                <div class="msg-head">
                    <strong>{{ m.name }}</strong>
                    <a :href="`mailto:${m.email}`">{{ m.email }}</a>
                    <span class="text-muted msg-date">{{ fmt(m.created_at) }}</span>
                </div>
                <p class="msg-body">{{ m.message }}</p>
            </article>
        </div>
    </section>
</template>

<style scoped>
.loading { padding: 40px; display: grid; place-items: center; }
.messages { display: flex; flex-direction: column; gap: 14px; }
.msg-head { display: flex; gap: 12px; align-items: baseline; flex-wrap: wrap; margin-bottom: 8px; }
.msg-date { margin-left: auto; font-size: 12px; }
.msg-body { margin: 0; white-space: pre-line; color: var(--color-neutral-300); }
</style>
