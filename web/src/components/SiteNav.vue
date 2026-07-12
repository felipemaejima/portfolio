<script setup>
import CvButton from './CvButton.vue'

defineProps({ brand: { type: String, default: 'Portfólio' } })

const links = [
    ['sobre', 'Sobre'],
    ['habilidades', 'Habilidades'],
    ['projetos', 'Projetos'],
    ['experiencia', 'Experiência'],
    ['formacao', 'Formação'],
    ['servicos', 'Serviços'],
    ['contato', 'Contato'],
]
</script>

<template>
    <nav class="nav">
        <a href="#topo" class="nav-brand">{{ brand }}</a>
        <a v-for="[id, label] in links" :key="id" :href="`#${id}`" class="nav-link">{{ label }}</a>
        <CvButton />
    </nav>
</template>

<style scoped>
@media (max-width: 820px) {
    .nav-link { display: none; }
}
</style>
