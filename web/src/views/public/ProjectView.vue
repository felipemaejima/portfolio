<script setup>
import { onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../../api/resources'

const route = useRoute()
const project = ref(null)
const loading = ref(true)
const notFound = ref(false)
const activeImage = ref(0)

async function load(slug) {
    loading.value = true
    notFound.value = false
    try {
        project.value = await api.project(slug)
        activeImage.value = 0
    } catch (e) {
        if (e.response?.status === 404) notFound.value = true
    } finally {
        loading.value = false
    }
}

onMounted(() => load(route.params.slug))
watch(() => route.params.slug, (slug) => slug && load(slug))
</script>

<template>
    <div>
        <nav class="nav">
            <RouterLink :to="{ name: 'home' }" class="nav-brand">Portfólio</RouterLink>
            <RouterLink :to="{ name: 'home', hash: '#projetos' }">← Voltar aos projetos</RouterLink>
        </nav>

        <div v-if="loading" class="page-loader"><span class="spinner" /></div>

        <section v-else-if="notFound" class="section not-found">
            <h2>Projeto não encontrado</h2>
            <RouterLink :to="{ name: 'home' }" class="btn btn-secondary">Voltar ao início</RouterLink>
        </section>

        <article v-else-if="project" class="section detail">
            <h1>{{ project.name }}</h1>
            <p v-if="project.short_description" class="lede">{{ project.short_description }}</p>

            <div v-if="project.technologies?.length" class="tag-row">
                <span v-for="tech in project.technologies" :key="tech" class="tag tag-accent">{{ tech }}</span>
            </div>

            <div v-if="project.code_url || project.demo_url" class="detail-links">
                <a v-if="project.code_url" :href="project.code_url" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Código</a>
                <a v-if="project.demo_url" :href="project.demo_url" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Demo</a>
            </div>

            <div v-if="project.images?.length" class="gallery">
                <img class="gallery-main" :src="project.images[activeImage].url" :alt="project.name">
                <div v-if="project.images.length > 1" class="gallery-thumbs">
                    <button
                        v-for="(img, i) in project.images"
                        :key="img.id"
                        class="gallery-thumb"
                        :class="{ active: i === activeImage }"
                        @click="activeImage = i"
                    >
                        <img :src="img.url" :alt="`${project.name} ${i + 1}`">
                    </button>
                </div>
            </div>

            <p v-if="project.full_description" class="full-desc">{{ project.full_description }}</p>
        </article>
    </div>
</template>

<style scoped>
.page-loader { min-height: 60vh; display: grid; place-items: center; }
.detail { max-width: 820px; }
.detail h1 { font-size: 40px; margin-bottom: 12px; }
.lede { font-size: 17px; color: var(--color-neutral-300); margin-bottom: 16px; }
.tag-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
.detail-links { display: flex; gap: 12px; margin-bottom: 28px; }
.gallery { margin-bottom: 28px; }
.gallery-main { width: 100%; border-radius: 12px; background: var(--color-surface); }
.gallery-thumbs { display: flex; gap: 10px; margin-top: 12px; flex-wrap: wrap; }
.gallery-thumb {
    width: 84px; height: 60px; padding: 0; border-radius: 8px; overflow: hidden;
    border: 1px solid var(--color-divider); background: none; cursor: pointer;
}
.gallery-thumb.active { border-color: var(--color-accent); }
.gallery-thumb img { width: 100%; height: 100%; object-fit: cover; }
.full-desc { font-size: 15px; line-height: 1.8; color: var(--color-neutral-300); white-space: pre-line; }
.not-found { text-align: center; display: flex; flex-direction: column; align-items: center; gap: 20px; }
</style>
