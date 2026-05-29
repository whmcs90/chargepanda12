@once
    <style>
        .cp-contact-popup {
            --cp-contact-ink: #171326;
            --cp-contact-green: #007b5f;
            position: fixed;
            right: 24px;
            bottom: 22px;
            z-index: 80;
            width: min(360px, calc(100vw - 32px));
            border: 1.5px solid var(--cp-contact-ink);
            border-radius: 8px;
            background: #fff;
            box-shadow: 5px 5px 0 #000;
            text-align: left;
            transform: translateY(24px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease, transform .2s ease;
        }

        .cp-contact-popup.is-open {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .cp-contact-popup-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 52px;
            padding: 0 20px;
            border-bottom: 1.5px solid var(--cp-contact-ink);
        }

        .cp-contact-popup-head strong {
            color: var(--cp-contact-ink);
            font-size: 18px;
            font-weight: 900;
        }

        .cp-contact-close {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            border: 0;
            background: transparent;
            color: #000;
            cursor: pointer;
        }

        .cp-contact-popup-body {
            padding: 18px 20px;
        }

        .cp-contact-field {
            display: grid;
            gap: 8px;
            margin-bottom: 14px;
        }

        .cp-contact-field label {
            color: var(--cp-contact-ink);
            font-size: 13px;
            font-weight: 700;
        }

        .cp-contact-input-wrap {
            position: relative;
        }

        .cp-contact-input-wrap .material-symbols-outlined {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cp-contact-ink);
            font-size: 20px;
        }

        .cp-contact-input-wrap textarea + .material-symbols-outlined {
            top: 18px;
            transform: none;
        }

        .cp-contact-popup input,
        .cp-contact-popup textarea {
            width: 100%;
            border: 1.5px solid var(--cp-contact-ink);
            border-radius: 3px;
            background: #fff;
            color: var(--cp-contact-ink);
            font-size: 14px;
            font-weight: 600;
            outline: none;
        }

        .cp-contact-popup input {
            min-height: 42px;
            padding: 0 12px 0 36px;
        }

        .cp-contact-popup textarea {
            min-height: 96px;
            padding: 12px 12px 12px 36px;
            resize: vertical;
        }

        .cp-contact-honeypot {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }

        .cp-contact-privacy {
            max-width: none;
            margin: 4px 0 0;
            color: #6b7280;
            font-size: 8px;
            line-height: 1.35;
        }

        .cp-contact-privacy a {
            color: var(--cp-contact-green);
            font-weight: 700;
        }

        .cp-contact-status {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid var(--cp-contact-ink);
            border-radius: 3px;
            font-size: 12px;
            font-weight: 800;
        }

        .cp-contact-status.is-visible {
            display: block;
        }

        .cp-contact-status.is-success {
            background: #dff3ea;
            color: #006b53;
        }

        .cp-contact-status.is-error {
            background: #ffe5e0;
            color: #9b1c1c;
        }

        .cp-contact-popup-foot {
            display: flex;
            justify-content: flex-end;
            padding: 14px 20px;
            border-top: 1.5px solid var(--cp-contact-ink);
        }

        .cp-contact-submit {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 18px;
            border: 0;
            border-radius: 4px;
            background: #000;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .cp-contact-submit[disabled] {
            opacity: .65;
            cursor: wait;
        }

        @media (max-width: 640px) {
            .cp-contact-popup {
                right: 16px;
                bottom: 16px;
            }
        }
    </style>
@endonce

<div class="cp-contact-popup" data-contact-popup aria-hidden="true">
    <div class="cp-contact-popup-head">
        <strong>Contact Us</strong>
        <button type="button" class="cp-contact-close" data-contact-close aria-label="Close contact form">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <form class="cp-contact-form" data-contact-form action="{{ route('frontend.contact-popup.send') }}" method="POST">
        @csrf
        <div class="cp-contact-popup-body">
            <div class="cp-contact-honeypot" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <input type="hidden" name="g-recaptcha-response" value="">
            <input type="hidden" name="recaptcha_action" value="contact_popup">

            <div class="cp-contact-field">
                <label for="cp-contact-name">Name</label>
                <div class="cp-contact-input-wrap">
                    <span class="material-symbols-outlined">person</span>
                    <input id="cp-contact-name" type="text" name="name" placeholder="John Doe" required maxlength="120">
                </div>
            </div>

            <div class="cp-contact-field">
                <label for="cp-contact-email">Email</label>
                <div class="cp-contact-input-wrap">
                    <span class="material-symbols-outlined">alternate_email</span>
                    <input id="cp-contact-email" type="email" name="email" placeholder="john.doe@example.com" required maxlength="190">
                </div>
            </div>

            <div class="cp-contact-field">
                <label for="cp-contact-subject">Subject</label>
                <div class="cp-contact-input-wrap">
                    <span class="material-symbols-outlined">title</span>
                    <input id="cp-contact-subject" type="text" name="subject" placeholder="Web Development" required maxlength="160">
                </div>
            </div>

            <div class="cp-contact-field">
                <label for="cp-contact-message">Message</label>
                <div class="cp-contact-input-wrap">
                    <textarea id="cp-contact-message" name="message" placeholder="Your message..." required minlength="10" maxlength="3000"></textarea>
                    <span class="material-symbols-outlined">chat_bubble</span>
                </div>
            </div>

            <p class="cp-contact-privacy">
                By submitting this form, you agree to our <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.
            </p>

            <div class="cp-contact-status" data-contact-status></div>
        </div>

        <div class="cp-contact-popup-foot">
            <button type="submit" class="cp-contact-submit" data-contact-submit>
                Send Message
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </button>
        </div>
    </form>
</div>

@include('theme::partials.recaptcha', ['action' => 'contact_popup'])

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.querySelector('[data-contact-popup]');
            const closeButton = document.querySelector('[data-contact-close]');
            const form = document.querySelector('[data-contact-form]');
            const submitButton = document.querySelector('[data-contact-submit]');
            const statusBox = document.querySelector('[data-contact-status]');

            if (!popup || !closeButton || !form || !submitButton || !statusBox) {
                return;
            }

            const showStatus = (message, type) => {
                statusBox.textContent = message;
                statusBox.className = 'cp-contact-status is-visible ' + (type === 'success' ? 'is-success' : 'is-error');
            };

            const openPopup = () => {
                popup.classList.add('is-open');
                popup.setAttribute('aria-hidden', 'false');
                setTimeout(() => form.querySelector('input[name="name"]')?.focus(), 80);
            };

            const closePopup = () => {
                popup.classList.remove('is-open');
                popup.setAttribute('aria-hidden', 'true');
            };

            document.querySelectorAll('[data-contact-open]').forEach((button) => {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    document.getElementById('mobile-menu')?.classList.add('hidden', 'opacity-0');
                    openPopup();
                });
            });

            closeButton.addEventListener('click', closePopup);

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                submitButton.disabled = true;
                showStatus('Sending message...', 'success');

                try {
                    const tokenField = form.querySelector('input[name="g-recaptcha-response"]');
                    const actionField = form.querySelector('input[name="recaptcha_action"]');

                    if (typeof window.chRecaptchaExecute === 'function') {
                        tokenField.value = await window.chRecaptchaExecute('contact_popup');
                        actionField.value = 'contact_popup';
                    }

                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: new FormData(form),
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok || !data.success) {
                        const errors = data.errors || {};
                        const firstError = Object.values(errors).flat()[0];
                        throw new Error(firstError || data.message || 'Unable to send message.');
                    }

                    form.reset();
                    showStatus(data.message || 'Your message has been sent successfully.', 'success');
                } catch (error) {
                    showStatus(error.message || 'Unable to send message.', 'error');
                } finally {
                    submitButton.disabled = false;
                }
            });
        });
    </script>
@endonce
