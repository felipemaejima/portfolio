<script setup>
import ResourceManager from '../../components/admin/ResourceManager.vue'
import api from '../../api/resources'
import admin from '../../api/admin'
import { dateRange } from '../../utils/format'

const fields = [
    { key: 'role', label: 'Cargo', type: 'text' },
    { key: 'company_name', label: 'Empresa', type: 'text' },
    { key: 'activities', label: 'Atividades', type: 'textarea' },
    { key: 'start_date', label: 'Início', type: 'date' },
    { key: 'end_date', label: 'Fim (vazio = atual)', type: 'date' },
]
const columns = [
    { key: 'role', label: 'Cargo' },
    { key: 'company_name', label: 'Empresa' },
    { key: 'start_date', label: 'Período', format: (_, i) => dateRange(i.start_date, i.end_date) },
]
</script>

<template>
    <ResourceManager
        title="Experiência"
        :fields="fields"
        :columns="columns"
        :load="api.experiences"
        :create="admin.createExperience"
        :update="admin.updateExperience"
        :remove="admin.deleteExperience"
    />
</template>
