<template>
    <div class="main-wrapper">
		<div class="page-wrapper full-page">
			<div class="page-content d-flex align-items-center justify-content-center">

				<div class="row w-100 mx-0 auth-page">
					<div class="col-md-8 col-xl-6 mx-auto d-flex flex-column align-items-center">
						<img src="/public/assets/images/404.svg" class="img-fluid mb-2" alt="500">
						<h1 class="fw-bolder mb-22 mt-2 tx-80 text-muted">500</h1>
						<h4 class="mb-2">Internal server error</h4>
						<h6 class="text-muted mb-3 text-center">Oopps!! There wan an error. Please try agin later.</h6>
						<a href="#" @click.prevent="reloadPage">Back to Login</a>
					</div>
				</div>

			</div>
		</div>
	</div>
</template>

<script setup>
	import { ref, onMounted } from "vue"

	const reloadPage = () => {
		localStorage.removeItem("access");
		window.location.href = '/login';
	};

	const isDarkTheme = ref(false);
	const getStoredTheme = () => localStorage.getItem('theme');
	const setTheme = (theme) => {
		document.documentElement.setAttribute('data-bs-theme', theme);
	};

	onMounted(() => {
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
	});
</script>