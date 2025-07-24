<template>
    <!-- sidebar -->
    <Navbar />

    <div class="page-content">

        <!-- navbar -->
        <Topbar />

        <!-- content -->
         	<div class="page-content-wrapper border">
            <slot />
        </div>

    </div>

</template>

<script>
    //import navbar
    import Navbar from "../Components/Navbar.vue"

    //import sidebar
    import Topbar from "../Components/Topbar.vue"

    export default {
        components: {
            Navbar,
            Topbar
        },
    }

</script>
