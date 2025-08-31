<script setup lang="ts">
import MyLayout from "@/layouts/MyLayout.vue";
import ServiceProvideTile from "@/pages/ServiceProviders/partials/ServiceProvideTile.vue";
import SearchBox from "@/pages/ServiceProviders/partials/SearchBox.vue";
import Pagination from "@/components/Pagination.vue";
import {Head} from "@inertiajs/vue3";

const props = defineProps({
    serviceProviders: Object,
    categories: Object,
});

</script>

<template>
    <MyLayout>

        <Head title="Directory"></Head>

        <div >

            <div class="mb-5">
                <SearchBox :categories="categories" class="mb-2" />

                <v-divider></v-divider>
            </div>


            <div class="v-row pt-4 mb-5">
                <div class="v-col-md-4 v-col-sm-6" v-for="item in serviceProviders.data" :key="item.id">
                    <ServiceProvideTile :item="item" />
                </div>
            </div>

            <Pagination :items="serviceProviders" />

        </div>

    </MyLayout>
</template>
