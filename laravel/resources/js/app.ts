//import '../css/main.scss';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { ZiggyVue } from 'ziggy-js'

import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import {VLayout, VAppBar, VMain, VContainer, VDivider, VPagination, VImg, VForm, VCol, VRow, VTextField, VSelect, VBtn, VCard, VCardTitle, VCardSubtitle, VCardText} from 'vuetify/components'
//import * as components from 'vuetify/components'
//import * as directives from 'vuetify/directives'
import 'unfonts.css'


const vuetify = createVuetify({
    components: {
        VLayout, VAppBar, VMain, VContainer, VDivider, VPagination, VImg, VCard, VForm, VCol, VRow, VTextField, VSelect, VBtn, VCardTitle, VCardSubtitle, VCardText
    }
  //  components,
  //  directives,
})

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(vuetify)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

