import {createApp} from 'vue';
import App from './product_manager/App.vue';

// We might not need to import bootstrap here if it's already loaded by the admin panel,
// but to be safe and isolated for this page, we can import it or rely on the global one.
// The task says "Bootstrap 5 and Google Fonts". Admin panel is BS 5.3.0.
// Let's rely on the admin panel's bootstrap to avoid valid conflicts,
// or import it if the isolation is strict.
// Given the request to "integrate", using the project's assets is better.
// However, the Vue app might expect specific BS behavior.
// Let's try to mount it and see.
// import 'bootstrap/dist/css/bootstrap.min.css';
// Import local styles
import './product_manager/style.css';

const app = createApp(App);

app.mount('#product-manager-app');
