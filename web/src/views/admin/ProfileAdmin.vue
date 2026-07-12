<script setup>
import { onMounted, reactive, ref } from 'vue'
import client from '../../api/client'
import admin from '../../api/admin'
import { availabilityOptions, languageLevelOptions, workModeOptions } from '../../utils/labels'

const loading = ref(true)
const saving = ref(false)
const saved = ref(false)
const errors = ref({})

const form = reactive({
    name: '',
    description: '',
    location: { city: '', state: '', country: '' },
    availability: [],
    work_modes: [],
    languages: [],
    profile_image: '',
})

function toggle(list, value) {
    const i = list.indexOf(value)
    if (i === -1) list.push(value)
    else list.splice(i, 1)
}

function addLanguage() {
    form.languages.push({ language: '', level: 'INTERMEDIATE' })
}

function removeLanguage(i) {
    form.languages.splice(i, 1)
}

async function save() {
    saving.value = true
    saved.value = false
    errors.value = {}
    try {
        await admin.updateProfile({
            name: form.name,
            description: form.description,
            location: form.location,
            availability: form.availability,
            work_modes: form.work_modes,
            languages: form.languages.filter((l) => l.language),
            profile_image: form.profile_image || null,
        })
        saved.value = true
    } catch (e) {
        if (e.response?.status === 422) errors.value = e.response.data.errors || {}
    } finally {
        saving.value = false
    }
}

onMounted(async () => {
    const { data } = await client.get('/me')
    const u = data.data
    form.name = u.name || ''
    form.description = u.description || ''
    form.location = { city: '', state: '', country: '', ...(u.location || {}) }
    form.availability = u.availability || []
    form.work_modes = u.work_modes || []
    form.languages = (u.languages || []).map((l) => ({ ...l }))
    form.profile_image = u.profile_image || ''
    loading.value = false
})
</script>

<template>
    <section>
        <h2>Perfil (Sobre)</h2>
        <div v-if="loading" class="loading"><span class="spinner" /></div>

        <form v-else class="profile-form" @submit.prevent="save">
            <div class="field">
                <label for="p-name">Nome</label>
                <input id="p-name" v-model="form.name" class="input">
                <p v-if="errors.name" class="form-error">{{ errors.name[0] }}</p>
            </div>

            <div class="field">
                <label for="p-desc">Sobre mim</label>
                <textarea id="p-desc" v-model="form.description" class="input" rows="5" />
            </div>

            <div class="grid-3">
                <div class="field"><label>Cidade</label><input v-model="form.location.city" class="input"></div>
                <div class="field"><label>Estado</label><input v-model="form.location.state" class="input"></div>
                <div class="field"><label>País</label><input v-model="form.location.country" class="input"></div>
            </div>

            <div class="field">
                <label>Disponibilidade</label>
                <div class="checks">
                    <label v-for="opt in availabilityOptions" :key="opt.value" class="check">
                        <input type="checkbox" :checked="form.availability.includes(opt.value)" @change="toggle(form.availability, opt.value)">
                        {{ opt.label }}
                    </label>
                </div>
            </div>

            <div class="field">
                <label>Modalidade</label>
                <div class="checks">
                    <label v-for="opt in workModeOptions" :key="opt.value" class="check">
                        <input type="checkbox" :checked="form.work_modes.includes(opt.value)" @change="toggle(form.work_modes, opt.value)">
                        {{ opt.label }}
                    </label>
                </div>
            </div>

            <div class="field">
                <label>Idiomas</label>
                <div v-for="(lang, i) in form.languages" :key="i" class="lang-row">
                    <input v-model="lang.language" class="input" placeholder="Idioma">
                    <select v-model="lang.level" class="input">
                        <option v-for="opt in languageLevelOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                    <button type="button" class="btn btn-danger btn-sm" @click="removeLanguage(i)">Remover</button>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" @click="addLanguage">Adicionar idioma</button>
            </div>

            <div class="field">
                <label for="p-img">URL da foto de perfil</label>
                <input id="p-img" v-model="form.profile_image" class="input" placeholder="https://…">
            </div>

            <div class="save-row">
                <button type="submit" class="btn btn-primary" :disabled="saving">{{ saving ? 'Salvando…' : 'Salvar perfil' }}</button>
                <span v-if="saved" class="saved">Salvo!</span>
            </div>
        </form>
    </section>
</template>

<style scoped>
.loading { padding: 40px; display: grid; place-items: center; }
.profile-form { max-width: 640px; }
.grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
.checks { display: flex; flex-wrap: wrap; gap: 14px; }
.check { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; }
.lang-row { display: grid; grid-template-columns: 1fr 180px auto; gap: 10px; margin-bottom: 10px; }
.save-row { display: flex; align-items: center; gap: 14px; margin-top: 8px; }
.saved { color: var(--color-accent-300); font-size: 13px; }
@media (max-width: 640px) {
    .grid-3 { grid-template-columns: 1fr; }
    .lang-row { grid-template-columns: 1fr; }
}
</style>
