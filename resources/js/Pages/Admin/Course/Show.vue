<template>
    <Head>
        <title>Detail Kursus - Aplikasi Eduport</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row mb-3">
            <div class="col-12 d-sm-flex justify-content-between align-items-center">
                <h1 class="h3 mb-2 mb-sm-0">Detail Kursus</h1>
                <Link href="/admin/courses" class="btn btn-sm btn-secondary mb-0">
                    Kembali
                </Link>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-body bg-transparent pb-0 border mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5>Daftar Modul</h5>
                        <Link :href="`/admin/courses/${course.id}/modules/create`" class="btn btn-sm btn-primary mb-0">
                            Tambah Modul
                        </Link>
                    </div>
                    <!-- Accordion untuk Modul -->
                    <div class="accordion accordion-icon" id="accordionModules">
                        <div class="accordion-item mb-3" v-for="module in modules?.data || []" :key="module?.id">
                            <h6 class="accordion-header font-base" :id="'module-heading-' + module.id">
                                <a class="accordion-button fw-bold rounded d-block" :href="'#module-collapse-' + module.id" data-bs-toggle="collapse" :data-bs-target="'#module-collapse-' + module.id" :aria-expanded="module === modules?.data[0]" :aria-controls="'module-collapse-' + module.id">
                                    <span class="mb-0">{{ module?.title || 'Modul Tanpa Judul' }}</span>
                                    <span class="small d-block mt-1">({{ module?.lessons?.length || 0 }} Pelajaran)</span>
                                </a>
                            </h6>
                            <div :id="'module-collapse-' + module.id" class="accordion-collapse collapse" :class="{ 'show': module === modules?.data[0] }" :aria-labelledby="'module-heading-' + module.id" data-bs-parent="#accordionModules">
                                <div class="accordion-body mt-3">
                                    <div class="vstack gap-3">
                                        <!-- Aksi Modul -->
                                        <div class="d-flex justify-content-end gap-2">
                                            <Link :href="`/admin/courses/${course.id}/modules/${module.id}/edit`" class="btn btn-success-soft btn-sm" title="Edit Modul">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </Link>
                                            <Link :href="`/admin/courses/${course.id}/modules/${module.id}/lessons/create`" class="btn btn-primary-soft btn-sm" title="Tambah Pelajaran">
                                                <i class="bi bi-plus-circle"></i> Tambah Pelajaran
                                            </Link>
                                            <button class="btn btn-danger-soft btn-sm" title="Hapus Modul" @click="destroy(module.id)">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                        <!-- Daftar Pelajaran -->
                                        <div v-for="lesson in module?.lessons || []" :key="lesson.id" class="d-flex justify-content-between align-items-center">
                                            <span class="d-inline-block text-truncate ms-2 mb-0 h6 fw-light">{{ lesson.title }}</span>
                                            <div class="d-flex align-items-center gap-2">
                                                <Link :href="`/admin/courses/${course.id}/modules/${module.id}/lessons/${lesson.id}/edit`" class="btn btn-success-soft btn-sm" title="Edit Pelajaran">
                                                    <i class="bi bi-pencil-square"></i>
                                                </Link>
                                                <button class="btn btn-danger-soft btn-sm" title="Hapus Pelajaran" @click="destroyLesson(module.id, lesson.id)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Pesan jika tidak ada pelajaran -->
                                        <p v-if="!module?.lessons || module.lessons.length === 0" class="text-muted">Tidak ada pelajaran untuk modul ini.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
    },
    props: {
        course: Object,
        modules: Object,
    },
    setup(props) {
        const destroy = (id) => {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Modul dan semua pelajarannya akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/admin/courses/${props.course.id}/modules/${id}`, {
                        preserveState: true,
                        preserveScroll: true,
                        onSuccess: () => {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Modul berhasil dihapus.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        },
                    });
                }
            });
        };

        const destroyLesson = (moduleId, lessonId) => {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Pelajaran akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/admin/courses/${props.course.id}/modules/${moduleId}/lessons/${lessonId}`, {
                        preserveState: true,
                        preserveScroll: true,
                        onSuccess: () => {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Pelajaran berhasil dihapus.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        },
                    });
                }
            });
        };

        return {
            destroy,
            destroyLesson,
        };
    },
};
</script>
