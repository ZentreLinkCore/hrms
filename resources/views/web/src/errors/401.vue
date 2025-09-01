<template>
	<div class="main-wrapper">
		<div class="page-wrapper full-page">
			<div class="page-content d-flex align-items-center justify-content-center">

				<div class="row w-100 mx-0 auth-page">
					<div class="col-md-8 col-xl-6 mx-auto d-flex flex-column align-items-center">
						<img src="/public/assets/images/404.svg" class="img-fluid mb-2" alt="401">
						<h1 class="fw-bolder mb-22 mt-2 tx-80 text-muted">401</h1>
						<h4 class="mb-2">Unauthorized</h4>
						<h6 class="text-muted mb-3 text-center">Oops! You do not have permission to view this page.</h6>
						<a href="#" @click.prevent="reloadPage">Back to home</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue"
import store from '@/app/store'
import { encryptData, decryptData } from '@/app/security/useCrypto'

const user = reactive({});

const reloadPage = () => {
	window.location.href = '/';
};

const isDarkTheme = ref(false);
const getStoredTheme = () => localStorage.getItem('theme');
const setTheme = (theme) => {
	document.documentElement.setAttribute('data-bs-theme', theme);
};

onMounted(async () => {
	// set theme
	const storedTheme = getStoredTheme();
	if (storedTheme) {
		isDarkTheme.value = storedTheme === 'dark';
		setTheme(storedTheme);
	} else {
		const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
		isDarkTheme.value = preferredTheme === 'dark';
		setTheme(preferredTheme);
	}

	// authorization
	const res = await store.dispatch("user");
	const encryptedAccess = localStorage.getItem('access');
    const getAccess = encryptedAccess ? decryptData(encryptedAccess) : null;
	user.value = res;

	if ((res && getAccess) && (res.access_type_id !== getAccess.role)) {
		const access = {
			token: getAccess.token,
			role: res.access_type_id,
		};
		localStorage.setItem("access", encryptData(access));
	}
});
</script>
