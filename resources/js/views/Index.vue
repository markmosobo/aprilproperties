<template>

</template>

<script>
export default {
    name: 'Index',
    mounted() {
        // Force a full-page reload only if necessary (e.g., avoid reload loops)
        if (!window.location.hash.includes('reloaded')) {
            window.location.href = window.location.pathname + '#reloaded';
            window.location.reload();
        }
    }
}
</script>
