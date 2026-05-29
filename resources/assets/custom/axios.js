// Import Axios
import Noty from 'noty';
import axios from 'axios';

window.Noty = Noty;
window.axios = axios;

// Create an Axios instance
const httpClient = axios.create({
    // baseURL: '/', // Set your base URL
    timeout: 10000, // Timeout in ms
    headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    }
});

// Add request interceptor to show the loader
httpClient.interceptors.request.use(
    (config) => {
        showLoader();
        return config;
    },
    (error) => {
        hideLoader();
        return Promise.reject(error);
    }
);

// Add response interceptor to hide the loader
httpClient.interceptors.response.use(
    (response) => {
        hideLoader();
        // lets show a notification for success via Noty
        if (response.data.success && response.data.message) {
            new Noty({
                type: 'success',
                layout: 'topRight',
                text: response.data.message,
                timeout: 3000
            }).show();
        }
        return response;
    },
    (error) => {
        hideLoader();
        // lets show a notification for error via Noty
        if (error.response) {
            const message = error.response?.data?.message || 'An unexpected error occurred. Please try again.';
            new Noty({
                type: 'error',
                layout: 'topRight',
                text: message,
                timeout: 3000
            }).show();
        }
        return Promise.reject(error);
    }
);

// Loader control functions
function showLoader() {
    let overlay = document.getElementById('overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'overlay';
        overlay.innerHTML = `
            <div id="spinner"></div>
        `;
        document.body.appendChild(overlay);
    }
    overlay.style.display = 'flex';
}

function hideLoader() {
    const overlay = document.getElementById('overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

window.httpClient = httpClient;

// Export the custom Axios instance
export default httpClient;
