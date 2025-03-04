<style scoped>
    .input-icon {
        position: relative;
    }

    .input-icon i {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: var(--bs-tertiary-color);
    }
    
    .input-icon .toggle-password {
        right: 10px;
        cursor: pointer;
    }
    
    .input-icon .form-control {
        padding-left: 30px;
        padding-right: 30px;
        border: none !important;
        border-bottom: 2px solid var(--bs-border-color-translucent) !important;
        background-color: transparent !important;
        border-radius: 0 !important;
        outline: none !important;
        /* box-shadow: none !important; */
        transition: border-color 0.3s ease;
    }
    
    .input-icon .form-control:focus {
        border-bottom-color: var(--bs-secondary-color) !important;
    }
</style>

<template>
    <form class="forms-sample" @submit.prevent="onSubmit">
        <h5 class="text-muted fw-normal mb-3" style="font-size: 15px;">Welcome back! Log in to your account.</h5>
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-email"></i>
                        <input type="email" class="form-control" id="userEmail" v-model="form.email" placeholder="Email" @input="clearError('email')">
                    </div>
                    <small class="text-danger">{{ errors.email }}</small>
                </div>
            </div>
            <div class="col-md-12 mb-5">
                <div class="form-group">
                    <label for="userPassword" class="form-label">Password</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-lock"></i>
                        <input :type="passwordVisible ? 'text' : 'password'" class="form-control" id="userPassword" v-model="form.password" placeholder="Password" @input="clearError('password')">
                        <i :class="passwordVisible ? 'mdi-eye-off' : 'mdi-eye'" class="toggle-password icon-lg mdi" @click="togglePasswordVisibility" id="togglePassword"></i>
                    </div>
                    <small class="text-danger">{{ errors.password }}</small>
                </div>
            </div>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Login</button>
            <div class="text-center">
                <a href="#!" style="color: rgba(208, 214, 225, 0.75);">Forgot password?</a>
            </div>
        </div> 
    </form>
</template>

<script setup>
import { ref, reactive } from 'vue'
import store from '@/app/store'
import { alertController } from '@ionic/vue';
import router from '@/mobile/router/routes'

const passwordVisible = ref(false);

function togglePasswordVisibility() {
  passwordVisible.value = !passwordVisible.value;
}

const form = reactive({
    email: '',
    password: '',
});

const errors = reactive({
    email: '',
    password: ''
});

function validate() {
    let isValid = true;

    if (!form.email) {
        errors.email = 'Email is required.';
        isValid = false;
    } else if (!/\S+@\S+\.\S+/.test(form.email)) {
        errors.email = 'Email is invalid.';
        isValid = false;
    }

    if (!form.password) {
        errors.password = 'Password is required.';
        isValid = false;
    } else if (form.password.length < 8) {
        errors.password = 'Password must be at least 8 characters.';
        isValid = false;
    }

    return isValid;
}

function clearError(field) {
    errors[field] = '';
}

const onSubmit = async () => {
    if (validate()) {
        const res = await store.dispatch("login", form);
        console.log(res);

        if(res.biometric === false){
            const alert = await alertController.create({
                header: "Warning",
                message: res.message,
                buttons: [
                    {
                        text: 'Register Fingerprint',
                        handler: () => {
                            router.push({ name: 'fingerprint' });
                        }
                    }
                ],
            });

            await alert.present();
        }
    }else{
        swal.fire({
            icon: "error",
            title: "can't access database",
        });
    }
};
</script>