<script setup>
import { onMounted, reactive, ref } from 'vue'
import AdminModal from './AdminModal.vue'

const props = defineProps({
    title: { type: String, required: true },
    // { key, label, type: 'text'|'textarea'|'number'|'date'|'url', required, placeholder }
    fields: { type: Array, required: true },
    // { key, label, format?(value, item) }
    columns: { type: Array, required: true },
    create: { type: Function, required: true },
    update: { type: Function, required: true },
    remove: { type: Function, required: true },
    load: { type: Function, required: true },
})

const items = ref([])
const loading = ref(true)
const modalOpen = ref(false)
const editingId = ref(null)
const saving = ref(false)
const errors = ref({})
const form = reactive({})

function blankForm() {
    const o = {}
    for (const f of props.fields) o[f.key] = f.type === 'number' ? null : ''
    return o
}

async function reload() {
    loading.value = true
    items.value = await props.load()
    loading.value = false
}

function openCreate() {
    editingId.value = null
    Object.assign(form, blankForm())
    errors.value = {}
    modalOpen.value = true
}

function openEdit(item) {
    editingId.value = item.id
    const o = blankForm()
    for (const f of props.fields) o[f.key] = item[f.key] ?? o[f.key]
    Object.assign(form, o)
    errors.value = {}
    modalOpen.value = true
}

async function submit() {
    saving.value = true
    errors.value = {}
    try {
        const payload = { ...form }
        if (editingId.value) await props.update(editingId.value, payload)
        else await props.create(payload)
        modalOpen.value = false
        await reload()
    } catch (e) {
        if (e.response?.status === 422) errors.value = e.response.data.errors || {}
    } finally {
        saving.value = false
    }
}

async function del(item) {
    if (!confirm('Excluir este item?')) return
    await props.remove(item.id)
    await reload()
}

function display(col, item) {
    const v = item[col.key]
    return col.format ? col.format(v, item) : v
}
</script>

<template>
    <section>
        <div class="head">
            <h2>{{ title }}</h2>
            <button class="btn btn-primary btn-sm" @click="openCreate">Adicionar</button>
        </div>

        <div v-if="loading" class="loading"><span class="spinner" /></div>

        <p v-else-if="!items.length" class="text-muted">Nenhum item ainda.</p>

        <table v-else class="table">
            <thead>
                <tr>
                    <th v-for="col in columns" :key="col.key">{{ col.label }}</th>
                    <th class="actions-col">Ações</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="item in items" :key="item.id">
                    <td v-for="col in columns" :key="col.key">{{ display(col, item) }}</td>
                    <td class="actions">
                        <button class="btn btn-secondary btn-sm" @click="openEdit(item)">Editar</button>
                        <button class="btn btn-danger btn-sm" @click="del(item)">Excluir</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <AdminModal v-if="modalOpen" :title="editingId ? `Editar ${title}` : `Novo ${title}`" @close="modalOpen = false">
            <form class="stack" @submit.prevent="submit">
                <div v-for="f in fields" :key="f.key" class="field">
                    <label :for="`f-${f.key}`">{{ f.label }}</label>
                    <textarea
                        v-if="f.type === 'textarea'"
                        :id="`f-${f.key}`"
                        v-model="form[f.key]"
                        class="input"
                        :placeholder="f.placeholder"
                    />
                    <input
                        v-else
                        :id="`f-${f.key}`"
                        v-model="form[f.key]"
                        class="input"
                        :type="f.type === 'number' ? 'number' : f.type === 'date' ? 'date' : 'text'"
                        :placeholder="f.placeholder"
                    >
                    <p v-if="errors[f.key]" class="form-error">{{ errors[f.key][0] }}</p>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" @click="modalOpen = false">Cancelar</button>
                    <button type="submit" class="btn btn-primary" :disabled="saving">
                        {{ saving ? 'Salvando…' : 'Salvar' }}
                    </button>
                </div>
            </form>
        </AdminModal>
    </section>
</template>

<style scoped>
.head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
.head h2 { margin: 0; }
.loading { padding: 40px; display: grid; place-items: center; }
.actions-col { text-align: right; }
.actions { display: flex; gap: 8px; justify-content: flex-end; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; }
</style>
