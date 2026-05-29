export const paymentGatewayConfig = {
    StripeGateway: {
        stripeKey: typeof stripeKey !== 'undefined' ? stripeKey : null,
        elementId: '#card-element',
    },
    braintree: {
        getTokenUrl: `${get_token_url}/braintree`, // Defined globally
        containerId: '#dropin-container',
    },
    razorpay: {
        key: typeof window !== 'undefined' && window.razorpayConfig ? window.razorpayConfig.key : null,
        name: typeof window !== 'undefined' && window.razorpayConfig ? window.razorpayConfig.name : null,
        description: typeof window !== 'undefined' && window.razorpayConfig ? window.razorpayConfig.description : null,
        theme: typeof window !== 'undefined' && window.razorpayConfig ? window.razorpayConfig.theme : {},
        fetchOrderUrl: typeof get_token_url !== 'undefined' ? `${get_token_url}/razorpay` : null,
        existingOrderId: typeof paying_order_id !== 'undefined' ? paying_order_id : null,
    },
};
