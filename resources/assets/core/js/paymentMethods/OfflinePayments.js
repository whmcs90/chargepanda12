export default {
    async init(config) {
        return Promise.resolve();
    },
    async createToken() {
        return Promise.resolve({ payment_method: 'offline_payments' });
    },
};
