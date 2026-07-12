<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '../../api/resources'
import admin from '../../api/admin'
import AdminModal from '../../components/admin/AdminModal.vue'

const categories = ref([])
const loading = ref(true)
const newSkillName = reactive({})

const modalOpen = ref(false)
const editingCat = ref(null)
const catName = ref('')
const errors = ref({})
const saving = ref(false)

async function reload() {
    loading.value = true
    categories.value = await api.skillCategories()
    loading.value = false
}

function openCreate() {
    editingCat.value = null
    catName.value = ''
    errors.value = {}
    modalOpen.value = true
}

function openEdit(cat) {
    editingCat.value = cat.id
    catName.value = cat.name
    errors.value = {}
    modalOpen.value = true
}

async function saveCat() {
    saving.value = true
    errors.value = {}
    try {
        if (editingCat.value) await admin.updateCategory(editingCat.value, { name: catName.value })
        else await admin.createCategory({ name: catName.value })
        modalOpen.value = false
        await reload()
    } catch (e) {
        if (e.response?.status === 422) errors.value = e.response.data.errors || {}
    } finally {
        saving.value = false
    }
}

async function delCat(cat) {
    if (!confirm('Excluir a categoria e todas as suas habilidades?')) return
    await admin.deleteCategory(cat.id)
    await reload()
}

async function addSkill(cat) {
    const name = (newSkillName[cat.id] || '').trim()
    if (!name) return
    await admin.createSkill({ category_id: cat.id, name })
    newSkillName[cat.id] = ''
    await reload()
}

async function delSkill(skill) {
    await admin.deleteSkill(skill.id)
    await reload()
}

onMounted(reload)
</script>

<template>
    <section>
        <div class="head">
            <h2>Habilidades</h2>
            <button class="btn btn-primary btn-sm" @click="openCreate">Nova categoria</button>
        </div>

        <div v-if="loading" class="loading"><span class="spinner" /></div>
        <p v-else-if="!categories.length" class="text-muted">Nenhuma categoria ainda.</p>

        <div v-else class="cats">
            <div v-for="cat in categories" :key="cat.id" class="card">
                <div class="cat-head">
                    <strong>{{ cat.name }}</strong>
                    <div class="cat-actions">
                        <button class="btn btn-secondary btn-sm" @click="openEdit(cat)">Editar</button>
                        <button class="btn btn-danger btn-sm" @click="delCat(cat)">Excluir</button>
                    </div>
                </div>
                <div class="tag-row">
                    <span v-for="skill in cat.skills" :key="skill.id" class="tag tag-surface skill-tag">
                        {{ skill.name }}
                        <button class="skill-x" @click="delSkill(skill)">×</button>
                    </span>
                    <span v-if="!cat.skills.length" class="text-muted empty">Sem habilidades</span>
                </div>
                <form class="add-skill" @submit.prevent="addSkill(cat)">
                    <input v-model="newSkillName[cat.id]" class="input" placeholder="Nova habilidade">
                    <button type="submit" class="btn btn-secondary btn-sm">Adicionar</button>
                </form>
            </div>
        </div>

        <AdminModal v-if="modalOpen" :title="editingCat ? 'Editar categoria' : 'Nova categoria'" @close="modalOpen = false">
            <form class="stack" @submit.prevent="saveCat">
                <div class="field">
                    <label for="cat-name">Nome</label>
                    <input id="cat-name" v-model="catName" class="input">
                    <p v-if="errors.name" class="form-error">{{ errors.name[0] }}</p>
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
.cats { display: flex; flex-direction: column; gap: 14px; }
.cat-head { display: flex; align-items: center; justify-content: space-between; }
.cat-actions { display: flex; gap: 8px; }
.tag-row { display: flex; flex-wrap: wrap; gap: 8px; }
.skill-tag { gap: 6px; }
.skill-x { background: none; border: none; color: inherit; cursor: pointer; font-size: 14px; padding: 0; line-height: 1; }
.skill-x:hover { color: #f0a5a5; }
.empty { font-size: 13px; }
.add-skill { display: flex; gap: 8px; max-width: 320px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; }
</style>
