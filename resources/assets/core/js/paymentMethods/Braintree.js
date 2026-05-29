export default {
    async init(config) {
        if (!config.getTokenUrl) {
            throw new Error('Braintree token URL is not configured.');
        }

        return new Promise((resolve, reject) => {
            fetch(`${config.getTokenUrl}`)
                .then((response) => response.json())
                .then((data) => {
                    braintree.dropin.create(
                        { authorization: data.token, container: config.containerId },
                        (error, instance) => {
                            if (error) {
                                return reject(
                                    new Error('Braintree initialization failed: ' + error.message)
                                );
                            }
                            resolve({
                                braintreeInstance: instance,
                            });
                        }
                    );
                })
                .catch((error) =>
                    reject(new Error('Braintree token fetch failed: ' + error.message))
                );
        });
    },

    async createToken({ braintreeInstance }) {
        if (!braintreeInstance) {
            throw new Error('Braintree instance is not initialized.');
        }

        return new Promise((resolve, reject) => {
            braintreeInstance.requestPaymentMethod((error, payload) => {
                if (error) {
                    return reject(new Error(error.message));
                }
                resolve({ braintree_nonce: payload.nonce });
            });
        });
    },
};
