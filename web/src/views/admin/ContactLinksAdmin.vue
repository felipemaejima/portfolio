<script setup>
import ResourceManager from '../../components/admin/ResourceManager.vue'
import api from '../../api/resources'
import admin from '../../api/admin'

const fields = [
    { key: 'label', label: 'Rótulo (ex.: Email, LinkedIn)', type: 'text' },
    { key: 'value', label: 'Valor (e-mail ou URL)', type: 'text' },
]
const columns = [
    { key: 'label', label: 'Rótulo' },
    { key: 'value', label: 'Valor' },
]
</script>

<template>
    <ResourceManager
        title="Links de contato"
        :fields="fields"
        :columns="columns"
        :load="api.contactLinks"
        :create="admin.createLink"
        :update="admin.updateLink"
        :remove="admin.deleteLink"
    />
</template>
