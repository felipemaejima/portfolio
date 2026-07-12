<script setup>
import { RouterLink, RouterView, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const nav = [
    ['admin.profile', 'Perfil'],
    ['admin.projects', 'Projetos'],
    ['admin.skills', 'Habilidades'],
    ['admin.experience', 'Experiência'],
    ['admin.education', 'Formação'],
    ['admin.services', 'Serviços'],
    ['admin.contact', 'Contato'],
    ['admin.messages', 'Mensagens'],
]

async function logout() {
    await auth.logout()
    router.push({ name: 'login' })
}
</script>

<template>
    <div class="admin">
        <aside class="sidebar">
            <div class="sidebar-brand">Admin</div>
            <nav class="sidebar-nav">
                <RouterLink v-for="[name, label] in nav" :key="name" :to="{ name }">{{ label }}</RouterLink>
            </nav>
            <div class="sidebar-foot">
                <RouterLink :to="{ name: 'home' }" class="foot-link">Ver site</RouterLink>
                <button class="btn btn-secondary btn-sm btn-block" @click="logout">Sair</button>
            </div>
        </aside>
        <main class="admin-main">
            <RouterView />
        </main>
    </div>
</template>

<style scoped>
.admin { display: grid; grid-template-columns: 220px 1fr; min-height: 100vh; }
.sidebar {
    display: flex; flex-direction: column; gap: 8px; padding: 24px 16px;
    background: var(--color-surface); border-right: 1px solid var(--color-divider);
}
.sidebar-brand { font-family: var(--font-heading); font-weight: 600; font-size: 18px; margin-bottom: 12px; }
.sidebar-nav { display: flex; flex-direction: column; gap: 2px; flex: 1; }
.sidebar-nav a {
    color: var(--color-text); font-size: 14px; padding: 8px 10px; border-radius: 8px;
}
.sidebar-nav a:hover { background: color-mix(in srgb, var(--color-text) 6%, transparent); }
.sidebar-nav a.router-link-active { color: var(--color-accent); background: color-mix(in srgb, var(--color-accent) 12%, transparent); }
.sidebar-foot { display: flex; flex-direction: column; gap: 10px; }
.foot-link { font-size: 13px; }
.admin-main { padding: 32px 40px; max-width: 1000px; }
@media (max-width: 720px) {
    .admin { grid-template-columns: 1fr; }
    .sidebar { flex-direction: row; flex-wrap: wrap; align-items: center; }
    .sidebar-nav { flex-direction: row; flex-wrap: wrap; }
}
</style>
