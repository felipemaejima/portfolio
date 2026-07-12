<script setup>
import ResourceManager from '../../components/admin/ResourceManager.vue'
import api from '../../api/resources'
import admin from '../../api/admin'
import { yearRange } from '../../utils/format'

const fields = [
    { key: 'course_name', label: 'Curso', type: 'text' },
    { key: 'institution', label: 'Instituição', type: 'text' },
    { key: 'start_year', label: 'Ano de início', type: 'number' },
    { key: 'end_year', label: 'Ano de conclusão (vazio = atual)', type: 'number' },
]
const columns = [
    { key: 'course_name', label: 'Curso' },
    { key: 'institution', label: 'Instituição' },
    { key: 'start_year', label: 'Período', format: (_, i) => yearRange(i.start_year, i.end_year) },
]
</script>

<template>
    <ResourceManager
        title="Formação"
        :fields="fields"
        :columns="columns"
        :load="api.education"
        :create="admin.createEducation"
        :update="admin.updateEducation"
        :remove="admin.deleteEducation"
    />
</template>
