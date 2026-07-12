<script setup>
import ResourceManager from '../../components/admin/ResourceManager.vue'
import api from '../../api/resources'
import admin from '../../api/admin'

const fields = [
    { key: 'title', label: 'Título', type: 'text' },
    { key: 'description', label: 'Descrição', type: 'textarea' },
]
const columns = [
    { key: 'title', label: 'Título' },
    { key: 'description', label: 'Descrição', format: (v) => (v?.length > 80 ? v.slice(0, 80) + '…' : v) },
]
</script>

<template>
    <ResourceManager
        title="Serviços"
        :fields="fields"
        :columns="columns"
        :load="api.services"
        :create="admin.createService"
        :update="admin.updateService"
        :remove="admin.deleteService"
    />
</template>
