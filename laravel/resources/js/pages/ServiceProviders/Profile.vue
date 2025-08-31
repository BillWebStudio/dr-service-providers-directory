<script setup lang="ts">

import { Head, Link, usePage } from '@inertiajs/vue3';
import MyLayout from "@/layouts/MyLayout.vue";
import ServiceProvideTile from "@/pages/ServiceProviders/partials/ServiceProvideTile.vue";


const props = defineProps({
    serviceProvider: Object,
});
</script>

<template>
    <MyLayout>

        <Head :title="serviceProvider.name">
        </Head>

        <div class="v-row pt-4 mb-5">
            <div class="v-col-md-4 v-col-sm-6">
                <v-img
                    height="200px"
                    :lazy-src="serviceProvider?.logo"
                    :alt="serviceProvider.name"
                    cover
                ></v-img>
            </div>

            <div class="v-col-md-8 v-col-sm-6">
                <h1 class="text-h3 mb-5">{{ serviceProvider.name}}</h1>
                <h2 class="text-h5 mb-5">{{ serviceProvider?.category?.title }}</h2>
                <div class="mb-5"><p>{{ serviceProvider?.short_description }}</p></div>
                <div><Link :href="route('home')" class="v-btn v-btn--elevated v-theme--light v-btn--density-default v-btn--size-default v-btn--variant-elevated">Back</Link></div>
            </div>
        </div>

    </MyLayout>
</template>
