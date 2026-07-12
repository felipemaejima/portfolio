<script setup>
defineProps({ name: { type: String, default: '' } })
const year = new Date().getFullYear()
</script>

<template>
    <footer class="footer">
        <span>© {{ year }} {{ name }}</span>
        <RouterLink :to="{ name: 'login' }" class="admin-link">Área administrativa</RouterLink>
    </footer>
</template>

<style scoped>
.footer {
    display: flex;
    justify-content: space-between;
    padding: 24px var(--page-x);
    border-top: 1px solid var(--color-divider);
    font-size: 12px;
    color: var(--color-neutral-600);
}
.admin-link {
    color: var(--color-neutral-600);
}
.admin-link:hover {
    color: var(--color-accent);
}
</style>
