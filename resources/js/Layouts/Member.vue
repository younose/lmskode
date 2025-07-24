<template>
    <ProfileBanner />
<section class="pt-0">
	<div class="container">
		<div class="row">
			<Sidebar />
            <div class="col-xl-9">
				<div class="row g-4">
                <slot />
                </div>
            </div>
        </div>
    </div>
</section>
</template>
<script>
    import Sidebar from '../Components/Member/Sidebar.vue';
    import ProfileBanner from '../Components/Member/ProfileBanner.vue';

    export default {
        components: {
            Sidebar,
            ProfileBanner
        },
    }

</script>
