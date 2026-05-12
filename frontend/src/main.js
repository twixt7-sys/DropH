import './assets/main.css';
import { createApp } from 'vue';
import { createPinia, setActivePinia } from 'pinia';
import App from './App.vue';
import router from './router';
import { useUiStore } from './stores/ui';

const app = createApp(App);
const pinia = createPinia();
setActivePinia(pinia);

app.use(pinia);
app.use(router);

useUiStore().applyDomClasses();

router.afterEach(() => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

app.mount('#app');
