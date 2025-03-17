<style lang="scss">
@import '/public/assets/scss/hr/emp_details.scss';
</style>

<template>
    <div class="page-content">
        <div class="view-account">
            <section class="module">
                <div class="card">
                    <div class="card-body card-module">
                        <div class="side-bar">
                            <div class="user-info">
                                <!-- <img class="img-profile img-circle img-responsive center-block" src="/public/assets/images/profile/default.webp">  -->
                                <!-- <figure class="me-2 mb-0">
                                    <img src="/public/assets/images/profile/default.webp" class="img-profile img-circle img-responsive center-block" alt="profile">
                                    <div class="status online"></div>
                                </figure>
                                
                                
                                <ul class="meta list list-unstyled">
                                    <li class="activity"><h5>00001</h5></li>
                                    <li class="activity"><h5>John Lloyd Batican</h5></li>
                                </ul> -->
                                <!-- <div class="d-flex align-items-center"> -->
                                    <figure>
                                        <img src="/public/assets/images/profile/default.webp" class="img-profile rounded-circle" alt="profile">
                                        <div class="status online"></div>
                                    </figure>
                                    <div>
                                        <h6>John Lloyd Batican</h6>
                                        <p class="text-secondary fs-13px">Software Developer</p>
                                    </div>
                                <!-- </div> -->
                            </div>
                            <div class="side-menu">
                                <ul class="nav" id="sidebarNav">
                                    <li :class="{ 'active': currentTab === 'personal' }" @click="changeTab('personal')">              
                                        <a class="d-flex align-items-center" href="#">
                                            <span class="icon-md bx bxs-user"></span> 
                                            <span class="d-none d-md-block ms-2">Personal Details</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'id_numbers' }" @click="changeTab('id_numbers')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bxs-id-card"></span>
                                            <span class="d-none d-md-block ms-2">ID Numbers</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'assignment' }" @click="changeTab('assignment')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-group"></span> 
                                            <span class="d-none d-md-block ms-2">Assignment</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'compensation' }" @click="changeTab('compensation')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-dollar-circle"></span> 
                                            <span class="d-none d-md-block ms-2">Compensation</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'benefits' }" @click="changeTab('benefits')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-gift"></span> 
                                            <span class="d-none d-md-block ms-2">Benefits</span>
                                        </a>
                                    </li>
                                    <li :class="{ 'active': currentTab === 'attachment' }" @click="changeTab('attachment')">
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="icon-md bx bx-link-alt"></span>
                                            <span class="d-none d-md-block ms-2">Attachment</span>
                                        </a>
                                    </li>
                                </ul>
                                <hr>
                            </div>
                        </div>
                        <div class="content-panel">
                            <!-- <Spinner :isVisible="isLoading"/> -->
                            <div v-if="currentTab === 'profile'">
                                <form class="form-horizontal">
                                    <fieldset class="fieldset">
                                        <h3 class="fieldset-title">Personal Info</h3>
                                        <hr>
                                        <div class="form-group">
                                            <div class="row gx-5">
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                            <button type="submit" class="btn btn-primary">Update Profile</button>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <div v-if="currentTab === 'message'">
                                <form class="form-horizontal">
                                    <h1>Message</h1>
                                </form>
                            </div>
                            <div v-if="currentTab === 'settings'">
                                <form class="form-horizontal">
                                    <h1>Settings</h1>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const currentTab = ref('personal');

const changeTab = (tab) => {
    currentTab.value = tab;
};
</script>