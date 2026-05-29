"use strict";
import httpClient from "../../custom/axios";

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const app = Vue.createApp({
    data() {
        return {
            form: {
                name: '',
                description: '',
                category_id: '',
            },
        };
    },
    mounted() {
        ClassicEditor.create(document.querySelector('#description'), {
            removePlugins: ['EasyImage', 'ImageUpload'],
        }).then(editor => {
            editor.model.document.on('change:data', () => {
                this.form.description = editor.getData();
            });
        }).catch(error => {
            console.error('Error initializing CKEditor:', error);
        });
    },
    methods: {
        submitForm() {
            const data = {
                name: this.form.name,
                description: this.form.description,
                category_id: this.form.category_id,
            };

            httpClient.post(addProductUrl, data)
                .then(response => {
                    if (response.data.success) {
                        new Noty({
                            type: 'success',
                            layout: 'topRight',
                            text: 'Product created successfully!',
                            timeout: 3000
                        }).show();

                        window.location.href = editProductUrl.replace(':id', response.data.product.id);
                    }
                })
                .catch(error => {
                    new Noty({
                        type: 'error',
                        layout: 'topRight',
                        text: 'An error occurred while submitting the form.',
                        timeout: 3000
                    }).show();
                });
        },
    }
});

app.mount('#product');
