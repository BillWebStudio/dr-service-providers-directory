<script setup lang="ts">

import {Link, usePage, useForm  } from '@inertiajs/vue3';

const props = defineProps({
    item: Object,
});

</script>

<template>
    <v-card
        class="mx-auto"
        max-width="344"
        hover
    >
        <Link :href="route('profile', [item.id])" :title="item.name">
            <v-img
                height="200px"
                :lazy-src="item?.logo"
                :alt="item.name"
                cover
            ></v-img>
        </Link>

        <v-card-title>
            {{ item.name }}
        </v-card-title>

        <v-card-subtitle class="mb-3">
            {{ item?.category?.title }}
        </v-card-subtitle>

        <v-divider></v-divider>

        <v-card-text>
            {{ item?.short_description.slice(0, 80) }}...
        </v-card-text>

    </v-card>
</template>
