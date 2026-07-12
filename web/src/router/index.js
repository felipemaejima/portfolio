import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
    { path: '/', name: 'home', component: () => import('../views/public/HomeView.vue') },
    { path: '/projetos/:slug', name: 'project', component: () => import('../views/public/ProjectView.vue') },
    { path: '/admin/login', name: 'login', component: () => import('../views/admin/LoginView.vue') },
    {
        path: '/admin',
        component: () => import('../views/admin/AdminLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            { path: '', redirect: { name: 'admin.profile' } },
            { path: 'perfil', name: 'admin.profile', component: () => import('../views/admin/ProfileAdmin.vue') },
            { path: 'projetos', name: 'admin.projects', component: () => import('../views/admin/ProjectsAdmin.vue') },
            { path: 'habilidades', name: 'admin.skills', component: () => import('../views/admin/SkillsAdmin.vue') },
            { path: 'experiencia', name: 'admin.experience', component: () => import('../views/admin/ExperienceAdmin.vue') },
            { path: 'formacao', name: 'admin.education', component: () => import('../views/admin/EducationAdmin.vue') },
            { path: 'servicos', name: 'admin.services', component: () => import('../views/admin/ServicesAdmin.vue') },
            { path: 'contato', name: 'admin.contact', component: () => import('../views/admin/ContactLinksAdmin.vue') },
            { path: 'mensagens', name: 'admin.messages', component: () => import('../views/admin/MessagesAdmin.vue') },
        ],
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior: (to) => {
        if (to.hash) return { el: to.hash, top: 80, behavior: 'smooth' }
        return { top: 0 }
    },
})

router.beforeEach(async (to) => {
    const auth = useAuthStore()

    if (to.meta.requiresAuth) {
        if (!auth.token) return { name: 'login', query: { redirect: to.fullPath } }
        if (!auth.user) await auth.fetchMe()
        if (!auth.isAdmin) return { name: 'login' }
    }

    if (to.name === 'login' && auth.isAuthenticated) {
        if (!auth.user) await auth.fetchMe()
        if (auth.isAdmin) return { name: 'admin.profile' }
    }

    return true
})

export default router
