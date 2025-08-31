<script setup lang="ts">
import {useForm, usePage} from "@inertiajs/vue3";

const props = defineProps({
    categories: Object,
});

const page = usePage();

const formDefaults = {
    s: page.props['s'] || '',
    category_id: page.props['category_id'] ? parseInt(page.props['category_id']) : null,
};

const form = useForm(formDefaults);
</script>

<template>

    <v-form  @submit.prevent="form.get(route('home'))">
        <v-container>
            <v-row>
                <v-col
                    cols="12"
                    md="4"
                >
                    <v-text-field
                        v-model="form.s"
                        label="Keyword"
                        name="s"
                        id="s"
                        density="compact"
                    ></v-text-field>
                </v-col>

                <v-col
                    cols="12"
                    md="4"
                >
                    <v-select
                        v-model="form.category_id"
                        :items="categories"
                        item-title="title"
                        item-value="id"
                        density="compact"
                        label="Category"
                        name="category_id"
                        id="category-id"
                        clearable
                        hide-details
                        variant="solo-filled"
                    ></v-select>
                </v-col>

                <v-col
                    cols="12"
                    md="4"
                >
                    <v-btn type="submit" :disabled="form.processing">Search</v-btn>
                </v-col>
            </v-row>
        </v-container>
    </v-form>

</template>

