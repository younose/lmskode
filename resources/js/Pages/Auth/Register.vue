<template>
    <Head>
        <title>Register - Eduport</title>
    </Head>
    <main>
        <section class="p-0 d-flex align-items-center position-relative overflow-hidden">
            <div class="container-fluid">
                <div class="row">
                    <!-- Left Section -->
                    <div class="col-12 col-lg-6 d-md-flex align-items-center justify-content-center bg-primary bg-opacity-10 vh-lg-100">
                         <div class="p-3 p-lg-5">
                            <div class="text-center">
                                <h2 class="fw-bold">Welcome to our largest community</h2>
                                <p class="mb-0 h6 fw-light">Let's learn something new today!</p>
                            </div>
                            <img src="/assets/images/02.svg" class="mt-5" alt="Community Image">
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="col-12 col-lg-6 m-auto">
                        <div class="row my-5">
                            <div class="col-sm-10 col-xl-8 m-auto">
                                <span class="mb-0 fs-1">🎉</span>
                                <h1 class="fs-2">Join EduClass!</h1>
                                <p class="lead mb-4">Create your account to start your learning journey.</p>

                                <!-- Form START -->
                                <form @submit.prevent="submit">
                                    <!-- Name -->
                                    <div class="mb-4">
                                        <label for="inputName" class="form-label">Full Name *</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3">
                                                <i class="bi bi-person-fill"></i>
                                            </span>
                                            <input
                                                type="text"
                                                class="form-control border-0 bg-light rounded-end ps-1"
                                                placeholder="Full Name"
                                                id="inputName"
                                                v-model="form.name"
                                            >
                                        </div>
                                        <div v-if="errors.name" class="alert alert-danger mt-2">
                                            {{ errors.name }}
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-4">
                                        <label for="exampleInputEmail1" class="form-label">Email address *</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3">
                                                <i class="bi bi-envelope-fill"></i>
                                            </span>
                                            <input
                                                type="email"
                                                class="form-control border-0 bg-light rounded-end ps-1"
                                                placeholder="E-mail"
                                                id="exampleInputEmail1"
                                                v-model="form.email"
                                            >
                                        </div>
                                        <div v-if="errors.email" class="alert alert-danger mt-2">
                                            {{ errors.email }}
                                        </div>
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-4">
                                        <label for="inputPassword5" class="form-label">Password *</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                            <input
                                                type="password"
                                                class="form-control border-0 bg-light rounded-end ps-1"
                                                placeholder="Password"
                                                id="inputPassword5"
                                                v-model="form.password"
                                            >
                                        </div>
                                        <div v-if="errors.password" class="alert alert-danger mt-2">
                                            {{ errors.password }}
                                        </div>
                                        <div id="passwordHelpBlock" class="form-text">
                                            Your password must be at least 8 characters.
                                        </div>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="mb-4">
                                        <label for="inputPasswordConfirm" class="form-label">Confirm Password *</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                            <input
                                                type="password"
                                                class="form-control border-0 bg-light rounded-end ps-1"
                                                placeholder="Confirm Password"
                                                id="inputPasswordConfirm"
                                                v-model="form.password_confirmation"
                                            >
                                        </div>
                                        <div v-if="errors.password_confirmation" class="alert alert-danger mt-2">
                                            {{ errors.password_confirmation }}
                                        </div>
                                    </div>

                                    <!-- Checkbox -->
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input
                                                type="checkbox"
                                                class="form-check-input"
                                                id="termsCheck"
                                                v-model="form.terms"
                                            >
                                            <label class="form-check-label" for="termsCheck">
                                                I agree to the <a href="#" class="text-secondary">Terms and Conditions</a>
                                            </label>
                                        </div>
                                        <div v-if="errors.terms" class="alert alert-danger mt-2">
                                            {{ errors.terms }}
                                        </div>
                                    </div>

                                    <!-- Button -->
                                    <div class="align-items-center mt-0">
                                        <div class="d-grid">
                                            <button class="btn btn-primary mb-0" type="submit" :disabled="!form.terms">Register</button>
                                        </div>
                                    </div>
                                </form>
                                <!-- Form END -->

                                <!-- Login link -->
                                <div class="mt-4 text-center">
                                    <span>Already have an account? <Link href="/login">Login here</Link></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</template>

<script>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import LayoutAuth from '../../Layouts/Auth.vue';

export default {
    layout: LayoutAuth,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
    },

    setup() {
        const form = reactive({
            name: '',
            email: '',
            password: '',
            password_confirmation: '',
            terms: false,
        });

        const submit = () => {
            router.post('/register', {
                name: form.name,
                email: form.email,
                password: form.password,
                password_confirmation: form.password_confirmation,
                terms: form.terms,
            });
        };

        return {
            form,
            submit,
        };
    },
};
</script>
