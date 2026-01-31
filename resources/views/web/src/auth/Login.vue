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
</style>

<template>
    <!-- Mobile Login -->
    <MobileLogin v-if="isMobile" />

    <!-- Desktop Login -->
    <div v-else class="p-4 p-md-5 flex-grow-1">
        <div class="row flex-between-center">
            <div class="col-auto">
                <h3>Account Login</h3>
            </div>
        </div>
        <form @submit.prevent="onSubmit">
            <div class="mb-3">
                <label class="form-label" for="card-email">Email address</label>
                <input class="form-control" id="card-email" v-model="form.email" placeholder="Email" type="email" @input="clearError('email')" />
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label" for="card-password">Password</label>
                </div>
                <div class="input-icon">
                    <input class="form-control" id="card-password userPassword" v-model="form.password" :type="passwordVisible ? 'text' : 'password'" placeholder="Password" @input="clearError('password')" />
                    <i :class="passwordVisible ? 'mdi-eye-off' : 'mdi-eye'" class="toggle-password icon-lg mdi" @click="togglePasswordVisibility" id="togglePassword"></i>
                </div>
                <small class="text-danger">{{ errors.password }}</small>
            </div>
            <div class="row flex-between-center">
                <div class="col-auto">
                    <div class="form-check mb-0"><input class="form-check-input" type="checkbox" id="card-checkbox"
                            checked="checked" /><label class="form-check-label mb-0" for="card-checkbox">Remember
                            me</label></div>
                </div>
                <div class="col-auto"><a class="fs-10" href="forgot-password.html">Forgot Password?</a></div>
            </div>
            <div class="mb-3"><button class="btn btn-primary d-block w-100 mt-3" type="submit" name="submit">Log
                    in</button></div>
        </form>
        <div class="position-relative mt-4">
            <hr />
            <div class="divider-content-center">or log in with</div>
        </div>
        <div class="row g-2 mt-2">
            <div class="col-sm-6"><a class="btn btn-outline-google-plus btn-sm d-block w-100" href="#"><span
                        class="fab fa-google-plus-g me-2" data-fa-transform="grow-8"></span> google</a></div>
            <div class="col-sm-6"><a class="btn btn-outline-facebook btn-sm d-block w-100" href="#"><span
                        class="fab fa-facebook-square me-2" data-fa-transform="grow-8"></span> facebook</a></div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useDevice } from '@/src/utils/useDevice'
import store from '@/app/store'
import MobileLogin from '@mobile/src/auth/MobileLogin.vue'

const { isMobile } = useDevice()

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
        await store.dispatch("login", form);
    } else {
        swal.fire({
            icon: "error",
            title: "can't access database",
        });
    }
};
</script>
