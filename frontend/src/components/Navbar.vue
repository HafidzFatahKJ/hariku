<template>
    <!-- Baris atas, hanya di HP (md:hidden). Di desktop isinya sudah ada di sidebar -->
    <header class="flex items-center gap-4 px-4 pt-2 md:hidden">
        <img :src="'./favicon.svg'" width="30" height="30" alt="HariKu" />
        <Profil class="flex-1" />
    </header>
</template>

<script setup>
    import Profil from './Profil.vue';
</script>
