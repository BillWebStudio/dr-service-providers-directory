<script setup lang="ts">
import { Head, Link, usePage, useForm  } from '@inertiajs/vue3';
const page = usePage();
</script>

<template>
    <v-layout class="rounded rounded-md border">
        <v-app-bar :title="page.props.name">

        </v-app-bar>

        <v-main class="d-flex align-center justify-center">
            <v-container>

                <slot />

            </v-container>
        </v-main>
    </v-layout>
</template>

