<template>
    <div class="page-content">
        <Spinner v-if="isLoading" />
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item">Employees</li>
                <li class="breadcrumb-item active" aria-current="page">Employee Details</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-12 col-xl-12 left-wrapper mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Admin"
                                class="rounded-circle" width="150">
                            <div class="mt-3">
                                <h4>{{ data.fname }} {{ data.lname }}</h4>
                                <p class="text-secondary mb-1">{{ data.position }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="d-flex justify-content-center p-3 rounded-bottom">
                        <ul class="d-flex align-items-center m-0 p-0">
                            <li class="d-flex align-items-center active">
                                <i class="me-1 icon-md text-primary" data-feather="columns"></i>
                                <a class="pt-1px d-none d-md-block text-primary" href="#">Timeline</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center">
                                <i class="me-1 icon-md" data-feather="user"></i>
                                <a class="pt-1px d-none d-md-block text-body" href="#">About</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center">
                                <i class="me-1 icon-md" data-feather="users"></i>
                                <a class="pt-1px d-none d-md-block text-body" href="#">Friends <span
                                        class="text-secondary fs-12px">3,765</span></a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center">
                                <i class="me-1 icon-md" data-feather="image"></i>
                                <a class="pt-1px d-none d-md-block text-body" href="#">Photos</a>
                            </li>
                            <li class="ms-3 ps-3 border-start d-flex align-items-center">
                                <i class="me-1 icon-md" data-feather="video"></i>
                                <a class="pt-1px d-none d-md-block text-body" href="#">Videos</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row profile-body">
            <!-- left wrapper start -->
            <div class="d-none d-md-block col-md-4 col-xl-3 left-wrapper">
                <div class="card rounded">
                    <div class="card-body">
                        <div class="mt-1" v-if="data.hire_date">
                            <label class="fs-11px fw-bolder mb-0 text-uppercase">Hired Date:</label>
                            <p class="text-secondary">{{ new Date(data.hire_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
                        </div>
                        <div class="mt-1" v-if="data.address">
                            <label class="fs-11px fw-bolder mb-0 text-uppercase">Address:</label>
                            <p class="text-secondary">{{ data.address }}</p>
                        </div>
                        <div class="mt-1" v-if="data.email">
                            <label class="fs-11px fw-bolder mb-0 text-uppercase">Email:</label>
                            <p class="text-secondary">{{ data.email }}</p>
                        </div>
                        <div class="mt-1" v-if="data.cnumber">
                            <label class="fs-11px fw-bolder mb-0 text-uppercase">Contact:</label>
                            <p class="text-secondary">{{ data.cnumber }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- left wrapper end -->
            <!-- middle wrapper start -->
            <div class="col-md-8 col-xl-6 middle-wrapper">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card rounded">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">1 min ago</p>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="false">
                                            <i class="icon-lg pb-3px" data-feather="more-horizontal"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                                    data-feather="meh" class="icon-sm me-2"></i> <span
                                                    class="">Unfollow</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                                    data-feather="corner-right-up" class="icon-sm me-2"></i> <span
                                                    class="">Go to post</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                                    data-feather="share-2" class="icon-sm me-2"></i> <span
                                                    class="">Share</span></a>
                                            <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                                    data-feather="copy" class="icon-sm me-2"></i> <span class="">Copy
                                                    link</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="mb-3 fs-14px">Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                    Accusamus minima delectus nemo unde quae recusandae assumenda.</p>
                                <img class="img-fluid" src="/public/assets/images/placeholder.jpg" alt="">
                            </div>
                            <div class="card-footer">
                                <div class="d-flex post-actions">
                                    <a href="javascript:;" class="d-flex align-items-center text-secondary me-4">
                                        <i class="icon-md" data-feather="heart"></i>
                                        <p class="d-none d-md-block ms-2">Like</p>
                                    </a>
                                    <a href="javascript:;" class="d-flex align-items-center text-secondary me-4">
                                        <i class="icon-md" data-feather="message-square"></i>
                                        <p class="d-none d-md-block ms-2">Comment</p>
                                    </a>
                                    <a href="javascript:;" class="d-flex align-items-center text-secondary">
                                        <i class="icon-md" data-feather="share"></i>
                                        <p class="d-none d-md-block ms-2">Share</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- middle wrapper end -->
            <!-- right wrapper start -->
            <div class="d-none d-xl-block col-xl-3">
                <div class="row">
                    <div class="col-md-12 grid-margin">
                        <div class="card rounded">
                            <div class="card-body">
                                <h6 class="card-title">latest photos</h6>
                                <div class="row ms-0 me-0">
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-2">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-2">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-2">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-2">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-2">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-2">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-0">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-0">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                    <a href="javascript:;" class="col-md-4 ps-1 pe-1">
                                        <figure class="mb-0">
                                            <img class="img-fluid rounded" src="/public/assets/images/placeholder.jpg"
                                                alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 grid-margin">
                        <div class="card rounded">
                            <div class="card-body">
                                <h6 class="card-title">suggestions for you</h6>
                                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center hover-pointer">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">12 Mutual Friends</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon border-0"><i data-feather="user-plus"></i></button>
                                </div>
                                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center hover-pointer">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">12 Mutual Friends</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon border-0"><i data-feather="user-plus"></i></button>
                                </div>
                                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center hover-pointer">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">12 Mutual Friends</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon border-0"><i data-feather="user-plus"></i></button>
                                </div>
                                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center hover-pointer">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">12 Mutual Friends</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon border-0"><i data-feather="user-plus"></i></button>
                                </div>
                                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center hover-pointer">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">12 Mutual Friends</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon border-0"><i data-feather="user-plus"></i></button>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex align-items-center hover-pointer">
                                        <img class="img-xs rounded-circle" src="/public/assets/images/placeholder.jpg"
                                            alt="">
                                        <div class="ms-2">
                                            <p>Mike Popescu</p>
                                            <p class="fs-11px text-secondary">12 Mutual Friends</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon border-0"><i data-feather="user-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- right wrapper end -->
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import Spinner from "@/src/components/Spinner.vue";

const route = useRoute();
const router = useRouter();
const data = ref({});
const isLoading = ref(true);

onMounted(async () => {
    try {
        const res = await axios.get('api/getEmployeeDetails', {
            params: {
                empid: route.query.empid,
            }
        });

        data.value = res.data;
        isLoading.value = false;
    } catch (error) {
        if(error.status === 404){
            router.push({ name: 'hr_employees' });
            swal.fire({
                icon: "warning",
                title: error.original.response.data.error,
            });
        }
    }
});
</script>