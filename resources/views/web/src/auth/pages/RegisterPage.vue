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
        transition: border-color 0.3s ease;
    }
    
    .input-icon .form-control:focus {
        border-bottom-color: var(--bs-secondary-color) !important;
    }
</style>

<template>
    <form class="forms-sample" @submit.prevent="onSubmit">
        <h5 class="text-muted fw-normal mb-3">Create an account.</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="userFirstname" class="form-label">Firstname</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-account"></i>
                        <input type="text" class="form-control" id="userFirstname" v-model="form.fname" placeholder="Firstname" @input="clearError('fname')">
                    </div>
                    <small class="text-danger">{{ errors.fname }}</small>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label for="userLastname" class="form-label">Lastname</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-account"></i>
                        <input type="text" class="form-control" id="userLastname" v-model="form.lname" placeholder="Lastname" @input="clearError('lname')">
                    </div>
                    <small class="text-danger">{{ errors.lname }}</small>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label for="userEmail" class="form-label">Email address</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-email"></i>
                        <input type="email" class="form-control" id="userEmail" v-model="form.email" placeholder="Email" @input="clearError('email')">
                    </div>
                    <small class="text-danger">{{ errors.email }}</small>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label for="userPassword" class="form-label">Password</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-lock"></i>
                        <input :type="passwordVisible ? 'text' : 'password'" class="form-control" id="userPassword" v-model="form.password" placeholder="Password" @input="clearError('password')">
                        <i :class="passwordVisible ? 'mdi-eye-off' : 'mdi-eye'" class="toggle-password icon-lg mdi mdi-eye" @click="togglePasswordVisibility('password')" id="togglePassword"></i>
                    </div>
                    <small class="text-danger">{{ errors.password }}</small>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label for="userConfirmPassword" class="form-label">Confirm Password</label>
                    <div class="input-icon">
                        <i class="icon-lg mdi mdi-lock"></i>
                        <input :type="confirmPasswordVisible ? 'text' : 'password'" class="form-control" id="userConfirmPassword" v-model="form.confirm_password" placeholder="Confirm Password" @input="clearError('confirm_password')">
                        <i :class="confirmPasswordVisible ? 'mdi-eye-off' : 'mdi-eye'" class="toggle-password icon-lg mdi mdi-eye" @click="togglePasswordVisibility('confirm_password')" id="toggleConfirmPassword"></i>
                    </div>
                    <small class="text-danger">{{ errors.confirm_password }}</small>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary" :disabled="isLoading">
                    {{ isLoading ? 'Registering...' : 'Register' }}
                </button>
            </div>        
            <router-link class="d-block mt-3 text-muted" to="/login">Already a user? Sign in</router-link>
        </div>
    </form>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { useAuth } from '../composables/useAuth';

const { register, isLoading } = useAuth();

const passwordVisible = ref(false);
const confirmPasswordVisible = ref(false);

function togglePasswordVisibility(toggle: 'password' | 'confirm_password') {
    if (toggle === 'password') {
        passwordVisible.value = !passwordVisible.value;   
    }
    if (toggle === 'confirm_password') {
        confirmPasswordVisible.value = !confirmPasswordVisible.value;   
    }
}

const form = reactive({
    fname: '',
    lname: '',
    email: '',
    password: '',
    confirm_password: '',
});

const errors = reactive({
    fname: '',
    lname: '',
    email: '',
    password: '',
    confirm_password: '',
});

function validate(): boolean {
    let isValid = true;
    if (!form.fname) {
        errors.fname = 'Firstname is required.';
        isValid = false;
    }

    if (!form.lname) {
        errors.lname = 'Lastname is required.';
        isValid = false;
    }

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

    if (!form.confirm_password) {
        errors.confirm_password = 'Confirm Password is required.';
        isValid = false;
    } else if (form.confirm_password && form.password !== form.confirm_password) {
        errors.confirm_password = 'Passwords do not match.';
        isValid = false;
    }

    return isValid;
}

const onSubmit = async () => {
    if (validate()) {
        try {
            await register({
                fname: form.fname,
                lname: form.lname,
                email: form.email,
                password: form.password,
                confirm_password: form.confirm_password,
            });
        } catch (error: any) {
            if (error && error.validation) {
                if (error.validation.fname) errors.fname = error.validation.fname;
                if (error.validation.lname) errors.lname = error.validation.lname;
                if (error.validation.email) errors.email = error.validation.email;
                if (error.validation.password) errors.password = error.validation.password;
                if (error.validation.confirm_password) errors.confirm_password = error.validation.confirm_password;
            }
        }
    }
};

function clearError(field: keyof typeof errors) {
    errors[field] = '';
}
</script>
