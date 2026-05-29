import Stripe from './Stripe';
import Braintree from './Braintree';
import PayPal from './PayPal';
import OfflinePayments from "./OfflinePayments";
import Razorpay from './Razorpay';
import {paymentGatewayConfig} from './config';

export const paymentGateways = {
    stripe: {
        module: Stripe,
        config: paymentGatewayConfig.StripeGateway,
    },
    braintree: {
        module: Braintree,
        config: paymentGatewayConfig.braintree,
    },
    razorpay: {
        module: Razorpay,
        config: paymentGatewayConfig.razorpay,
    },
    offline_payments: {
        module: OfflinePayments,
        config: {},
    },
    paypal: {
        module: PayPal,
        config: {},
    }
};
