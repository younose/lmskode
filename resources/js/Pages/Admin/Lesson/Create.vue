<template>
    <Head>
        <title>Tambah Pelajaran - Aplikasi Eduport</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row mb-3">
            <div class="col-12 d-sm-flex justify-content-between align-items-center">
                <h1 class="h3 mb-2 mb-sm-0">Tambah Pelajaran untuk Modul: {{ module.title }}</h1>
                <Link :href="`/admin/courses/${course.id}`" class="btn btn-sm btn-secondary mb-0">
                    Kembali
                </Link>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-body bg-transparent border mb-4">
                    <form @submit.prevent="submit">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Pelajaran</label>
                            <input v-model="form.title" type="text" class="form-control" id="title" required />
                            <small v-if="form.errors.title" class="text-danger">{{ form.errors.title }}</small>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Tipe</label>
                            <select v-model="form.type" class="form-select" id="type" required @change="clearIrrelevantFields">
                                <option value="video">Video</option>
                                <option value="text">Teks</option>
                            </select>
                            <small v-if="form.errors.type" class="text-danger">{{ form.errors.type }}</small>
                        </div>
                        <div class="mb-3" v-if="form.type === 'text'">
                            <label for="content" class="form-label">Deskripsi (opsional)</label>
                                <Editor
                                    :api-key="TinymceApiKey"
                                    v-model="form.content"
                                    :init="{
                                        menubar: false,
                                        plugins: 'lists link image emoticons codesample code',
                                        toolbar: 'styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image emoticons | codesample code',
                                        codesample_languages: [
                                        { text: 'HTML/XML', value: 'markup' },
                                        { text: 'JavaScript', value: 'javascript' },
                                        { text: 'CSS', value: 'css' },
                                        { text: 'PHP', value: 'php' },
                                        { text: 'Python', value: 'python' },
                                        { text: 'Java', value: 'java' },
                                        { text: 'C', value: 'c' },
                                        { text: 'C#', value: 'csharp' },
                                        { text: 'C++', value: 'cpp' },
                                        { text: 'SQL', value: 'sql' },
                                        { text: 'JSON', value: 'json' },
                                        { text: 'Bash', value: 'bash' }
                                        ],
                                        codesample_global_prismjs: true
                                    }"
                                />
                            <small v-if="form.errors.content" class="text-danger">{{ form.errors.content }}</small>
                        </div>
                        <div class="mb-3" v-if="form.type === 'video'">
                            <label for="video_url" class="form-label">URL Video Embed YouTube (opsional)</label>
                            <input v-model="form.video_url" type="url" class="form-control" id="video_url" placeholder="https://www.youtube.com/embed/..." />
                            <small v-if="form.errors.video_url" class="text-danger">{{ form.errors.video_url }}</small>
                        </div>
                        <div class="mb-3">
                            <label for="order" class="form-label">Urutan</label>
                            <input v-model="form.order" type="number" class="form-control" id="order" min="0" required />
                            <small v-if="form.errors.order" class="text-danger">{{ form.errors.order }}</small>
                        </div>
                        <div class="mb-3 form-check">
                            <input v-model="form.is_free" type="checkbox" class="form-check-input" id="is_free" />
                            <label class="form-check-label" for="is_free">Gratis</label>
                            <small v-if="form.errors.is_free" class="text-danger">{{ form.errors.is_free }}</small>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import Editor from '@tinymce/tinymce-vue'

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
        Editor
    },
    props: {
        TinyMCEApiKey: String,
        module: Object,
        course: Object,
    },
    setup(props) {
        const form = useForm({
            title: '',
            type: 'video',
            content: null,
            video_url: null,
            is_free: false,
            order: 0,
        });

        const submit = () => {
            form.post(`/admin/courses/${props.course.id}/modules/${props.module.id}/lessons`, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Sukses!',
                        text: 'Pelajaran berhasil ditambahkan.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    form.reset();
                },
                onError: () => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Gagal menambahkan pelajaran. Periksa input Anda.',
                        icon: 'error',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                },
            });
        };
//         const submit = () => {
//   // Assuming you have a condition to check if the user is on a demo account
//   const isDemoAccount = true; // Replace with your actual condition to check demo account status

//   if (isDemoAccount) {
//     Swal.fire({
//       title: 'Akun Demo',
//       text: 'Anda tidak dapat menambahkan pelajaran di akun demo.',
//       icon: 'warning',
//       confirmButtonText: 'OK',
//       toast: true,
//       position: 'top-end',
//       showConfirmButton: false,
//       timer: 3000
//     });
//   } else {
//     form.post(`/admin/courses/${props.course.id}/modules/${props.module.id}/lessons`, {
//       onSuccess: () => {
//         Swal.fire({
//           title: 'Sukses!',
//           text: 'Pelajaran berhasil ditambahkan.',
//           icon: 'success',
//           timer: 2000,
//           showConfirmButton: false,
//         });
//         form.reset();
//       },
//       onError: () => {
//         Swal.fire({
//           title: 'Error!',
//           text: 'Gagal menambahkan pelajaran. Periksa input Anda.',
//           icon: 'error',
//           timer: 2000,
//           showConfirmButton: false,
//         });
//       },
//     });
//   }
// };


        const clearIrrelevantFields = () => {
            if (form.type === 'text') {
                form.video_url = null;
            } else if (form.type === 'video') {
                form.content = null;
            }
        };

        return { form, submit, clearIrrelevantFields };
    },
};
</script>
