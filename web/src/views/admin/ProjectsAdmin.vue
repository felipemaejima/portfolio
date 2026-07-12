<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '../../api/resources'
import admin from '../../api/admin'
import AdminModal from '../../components/admin/AdminModal.vue'

const projects = ref([])
const loading = ref(true)
const modalOpen = ref(false)
const editingId = ref(null)
const saving = ref(false)
const errors = ref({})

const form = reactive({ name: '', short_description: '', full_description: '', technologies: '', code_url: '', demo_url: '' })
const existingImages = ref([])
const removed = ref([])
const newFiles = ref([])

async function reload() {
    loading.value = true
    projects.value = await api.projects()
    loading.value = false
}

function resetForm() {
    Object.assign(form, { name: '', short_description: '', full_description: '', technologies: '', code_url: '', demo_url: '' })
    existingImages.value = []
    removed.value = []
    newFiles.value = []
}

function openCreate() {
    editingId.value = null
    resetForm()
    errors.value = {}
    modalOpen.value = true
}

async function openEdit(project) {
    const full = await api.project(project.slug)
    editingId.value = full.id
    Object.assign(form, {
        name: full.name,
        short_description: full.short_description,
        full_description: full.full_description || '',
        technologies: (full.technologies || []).join(', '),
        code_url: full.code_url || '',
        demo_url: full.demo_url || '',
    })
    existingImages.value = full.images || []
    removed.value = []
    newFiles.value = []
    errors.value = {}
    modalOpen.value = true
}

function onFiles(e) {
    newFiles.value = Array.from(e.target.files)
}

function toggleRemove(id) {
    const i = removed.value.indexOf(id)
    if (i === -1) removed.value.push(id)
    else removed.value.splice(i, 1)
}

function buildFormData() {
    const fd = new FormData()
    fd.append('name', form.name)
    fd.append('short_description', form.short_description)
    if (form.full_description) fd.append('full_description', form.full_description)
    form.technologies.split(',').map((t) => t.trim()).filter(Boolean).forEach((t) => fd.append('technologies[]', t))
    if (form.code_url) fd.append('code_url', form.code_url)
    if (form.demo_url) fd.append('demo_url', form.demo_url)
    newFiles.value.forEach((f) => fd.append('images[]', f))
    removed.value.forEach((id) => fd.append('removed_images[]', id))
    return fd
}

async function submit() {
    saving.value = true
    errors.value = {}
    try {
        const fd = buildFormData()
        if (editingId.value) await admin.updateProject(editingId.value, fd)
        else await admin.createProject(fd)
        modalOpen.value = false
        await reload()
    } catch (e) {
        if (e.response?.status === 422) errors.value = e.response.data.errors || {}
    } finally {
        saving.value = false
    }
}

async function del(project) {
    if (!confirm('Excluir este projeto?')) return
    await admin.deleteProject(project.id)
    await reload()
}

onMounted(reload)
</script>

<template>
    <section>
        <div class="head">
            <h2>Projetos</h2>
            <button class="btn btn-primary btn-sm" @click="openCreate">Adicionar</button>
        </div>

        <div v-if="loading" class="loading"><span class="spinner" /></div>
        <p v-else-if="!projects.length" class="text-muted">Nenhum projeto ainda.</p>

        <table v-else class="table">
            <thead>
                <tr><th></th><th>Nome</th><th>Tecnologias</th><th class="right">Ações</th></tr>
            </thead>
            <tbody>
                <tr v-for="p in projects" :key="p.id">
                    <td class="thumb-cell">
                        <img v-if="p.images?.length" :src="p.images[0].url" alt="">
                        <div v-else class="thumb-empty" />
                    </td>
                    <td>{{ p.name }}</td>
                    <td class="text-muted">{{ (p.technologies || []).join(', ') }}</td>
                    <td class="actions">
                        <button class="btn btn-secondary btn-sm" @click="openEdit(p)">Editar</button>
                        <button class="btn btn-danger btn-sm" @click="del(p)">Excluir</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <AdminModal v-if="modalOpen" :title="editingId ? 'Editar projeto' : 'Novo projeto'" @close="modalOpen = false">
            <form class="stack" @submit.prevent="submit">
                <div class="field">
                    <label for="pr-name">Nome</label>
                    <input id="pr-name" v-model="form.name" class="input">
                    <p v-if="errors.name" class="form-error">{{ errors.name[0] }}</p>
                </div>
                <div class="field">
                    <label for="pr-short">Descrição curta</label>
                    <input id="pr-short" v-model="form.short_description" class="input">
                    <p v-if="errors.short_description" class="form-error">{{ errors.short_description[0] }}</p>
                </div>
                <div class="field">
                    <label for="pr-full">Descrição completa</label>
                    <textarea id="pr-full" v-model="form.full_description" class="input" rows="4" />
                </div>
                <div class="field">
                    <label for="pr-tech">Tecnologias (separadas por vírgula)</label>
                    <input id="pr-tech" v-model="form.technologies" class="input" placeholder="Vue, Laravel, PostgreSQL">
                </div>
                <div class="grid-2">
                    <div class="field"><label>URL do código</label><input v-model="form.code_url" class="input" placeholder="https://…"></div>
                    <div class="field"><label>URL da demo</label><input v-model="form.demo_url" class="input" placeholder="https://…"></div>
                </div>

                <div v-if="existingImages.length" class="field">
                    <label>Imagens atuais (marque para remover)</label>
                    <div class="img-grid">
                        <label v-for="img in existingImages" :key="img.id" class="img-item" :class="{ removing: removed.includes(img.id) }">
                            <img :src="img.url" alt="">
                            <input type="checkbox" :checked="removed.includes(img.id)" @change="toggleRemove(img.id)">
                        </label>
                    </div>
                </div>

                <div class="field">
                    <label for="pr-images">Adicionar imagens</label>
                    <input id="pr-images" type="file" accept="image/*" multiple @change="onFiles">
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" @click="modalOpen = false">Cancelar</button>
                    <button type="submit" class="btn btn-primary" :disabled="saving">{{ saving ? 'Salvando…' : 'Salvar' }}</button>
                </div>
            </form>
        </AdminModal>
    </section>
</template>

<style scoped>
.head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
.head h2 { margin: 0; }
.loading { padding: 40px; display: grid; place-items: center; }
.right { text-align: right; }
.actions { display: flex; gap: 8px; justify-content: flex-end; }
.thumb-cell img, .thumb-empty { width: 48px; height: 34px; border-radius: 6px; object-fit: cover; background: var(--color-surface-2); }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.img-grid { display: flex; flex-wrap: wrap; gap: 10px; }
.img-item { position: relative; width: 84px; height: 60px; border-radius: 8px; overflow: hidden; cursor: pointer; }
.img-item img { width: 100%; height: 100%; object-fit: cover; }
.img-item.removing { outline: 2px solid #f0a5a5; opacity: 0.5; }
.img-item input { position: absolute; top: 4px; right: 4px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; }
@media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
