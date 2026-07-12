<script setup>
defineProps({ title: { type: String, default: '' } })
const emit = defineEmits(['close'])
</script>

<template>
    <div class="dialog-backdrop" @click.self="emit('close')">
        <div class="dialog">
            <div class="dialog-head">
                <h3>{{ title }}</h3>
                <button class="btn btn-secondary btn-sm" @click="emit('close')">Fechar</button>
            </div>
            <slot />
        </div>
    </div>
</template>

<style scoped>
.dialog-head { display: flex; align-items: center; justify-content: space-between; }
.dialog-head h3 { margin: 0; }
</style>
