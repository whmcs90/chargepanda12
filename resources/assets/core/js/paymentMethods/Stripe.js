export default {
    async init(config) {
        if (!config.stripeKey) {
            throw new Error('Stripe key is not configured.');
        }

        return new Promise((resolve, reject) => {
            try {
                const stripeInstance = Stripe(config.stripeKey);
                const elements = stripeInstance.elements();
                const cardElement = elements.create('card');
                cardElement.mount(config.elementId);

                cardElement.on('ready', () =>
                    resolve({
                        stripeInstance,
                        cardElement,
                    })
                );
            } catch (error) {
                reject(new Error('Stripe initialization failed: ' + error.message));
            }
        });
    },

    async createToken({ stripeInstance, cardElement }) {
        if (!stripeInstance || !cardElement) {
            throw new Error('Stripe is not initialized.');
        }

        return new Promise((resolve, reject) => {
            stripeInstance.createToken(cardElement)
                .then((result) => {
                    if (result.error) {
                        return reject(new Error(result.error.message));
                    }
                    resolve({ stripe_token: result.token.id });
                })
                .catch((error) =>
                    reject(new Error('Error with Stripe: ' + error.message))
                );
        });
    },
};
