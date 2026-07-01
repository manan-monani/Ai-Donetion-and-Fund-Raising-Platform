<script setup lang="ts">
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import admin from '@/routes/admin';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Edit3, Image, Info, PlusCircle, Send, Trash2, Video, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    campaign: any;
    updates: {
        data: Array<any>;
    };
}>();

const campaignData = computed(() => props.campaign?.data ?? props.campaign);

// Form state
const isEditing = ref(false);
const editingId = ref<number | null>(null);

const form = useForm({
    title: '',
    content: '',
    images: [] as File[],
    video_url: '',
});

// Image preview handling
const imagePreviews = ref<string[]>([]);
const existingImages = ref<string[]>([]);

const handleImages = (e: Event) => {
    const files = Array.from((e.target as HTMLInputElement).files ?? []);
    form.images = [...form.images, ...files];
    imagePreviews.value = [...imagePreviews.value, ...files.map((f) => URL.createObjectURL(f))];
};

const removeImage = (index: number) => {
    form.images = form.images.filter((_, i) => i !== index);
    imagePreviews.value = imagePreviews.value.filter((_, i) => i !== index);
};

const startEditing = (update: any) => {
    isEditing.value = true;
    editingId.value = update.id;
    form.title = update.title;
    form.content = update.content;
    form.video_url = update.video_url ?? '';
    form.images = [];
    imagePreviews.value = [];
    existingImages.value = update.images ?? [];

    // Scroll to form
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const cancelEditing = () => {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.clearErrors();
    imagePreviews.value = [];
    existingImages.value = [];
};

const submit = () => {
    if (isEditing.value && editingId.value) {
        form.transform((data) => ({
            ...data,
            _method: 'PUT',
        })).post(admin.campaign_updates.update.url(editingId.value), {
            forceFormData: true,
            onSuccess: () => {
                cancelEditing();
            },
        });
    } else {
        form.post(admin.campaigns.updates.store.url(campaignData.value.id), {
            forceFormData: true,
            onSuccess: () => {
                form.reset();
                imagePreviews.value = [];
            },
        });
    }
};

// Delete handling
const showDeleteConfirm = ref(false);
const deleteId = ref<number | null>(null);
const isDeleting = ref(false);

const confirmDelete = (id: number) => {
    deleteId.value = id;
    showDeleteConfirm.value = true;
};

const deleteUpdate = () => {
    if (!deleteId.value) return;

    isDeleting.value = true;
    router.delete(admin.campaign_updates.destroy.url(deleteId.value), {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteConfirm.value = false;
            deleteId.value = null;
            isDeleting.value = false;
        },
        onFinish: () => {
            isDeleting.value = false;
        },
    });
};

const formatDate = (iso: string) => {
    return new Date(iso).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

/** Convert a YouTube or Vimeo watch URL to an embed URL. Returns null for unrecognised URLs. */
const toEmbedUrl = (url: string): string | null => {
    if (!url) return null;
    // YouTube: https://www.youtube.com/watch?v=ID or https://youtu.be/ID
    const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([\w-]{11})/);
    if (ytMatch) return `https://www.youtube.com/embed/${ytMatch[1]}?rel=0`;
    // Vimeo: https://vimeo.com/ID
    const vmMatch = url.match(/vimeo\.com\/(\d+)/);
    if (vmMatch) return `https://player.vimeo.com/video/${vmMatch[1]}`;
    return null;
};

// Lightbox state
const selectedImage = ref<string | null>(null);
</script>

<template>
    <Head title="Campaign Updates" />

    <AdminLayout>
        <div class="mx-auto max-w-5xl space-y-8 pb-10">
            <!-- Page Header -->
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <nav class="mb-1 flex items-center gap-1.5 text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                        <Link :href="admin.campaigns.index.url()" class="transition-colors hover:text-primary-600">Campaigns</Link>
                        <span>/</span>
                        <Link :href="admin.campaigns.edit.url(campaignData.id)" class="transition-colors hover:text-primary-600">{{
                            campaignData.title
                        }}</Link>
                        <span>/</span>
                        <span class="text-slate-600 dark:text-slate-300">Updates</span>
                    </nav>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Campaign Updates</h2>
                </div>
                <Link
                    :href="admin.campaigns.edit.url(campaignData.id)"
                    class="flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition-all hover:border-primary-400 hover:text-primary-600 dark:border-slate-700 dark:text-slate-300"
                >
                    <ArrowLeft class="h-4 w-4" /> Back to Campaign
                </Link>
            </div>

            <!-- Form Card -->
            <div class="rounded-3xl border border-slate-200/60 bg-white p-8 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                <div class="mb-8 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="rounded-xl bg-primary-50 p-2.5 text-primary-600 dark:bg-primary-900/30">
                            <PlusCircle v-if="!isEditing" class="h-6 w-6" />
                            <Edit3 v-else class="h-6 w-6" />
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 dark:text-white">
                                {{ isEditing ? 'Edit Update' : 'Post a New Update' }}
                            </h3>
                            <p class="text-xs font-medium text-slate-400">
                                {{
                                    isEditing ? 'Update the progress of your campaign.' : 'Keep your donors emotionally connected with the progress.'
                                }}
                            </p>
                        </div>
                    </div>
                    <button
                        v-if="isEditing"
                        @click="cancelEditing"
                        class="flex items-center gap-1 text-xs font-bold tracking-widest text-slate-400 uppercase transition-colors hover:text-rose-500"
                    >
                        <X class="h-3.5 w-3.5" /> Cancel Edit
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-6" enctype="multipart/form-data">
                    <!-- Title -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold tracking-widest text-slate-400 uppercase">Update Title</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="e.g. Week 1 Progress: Food packages distributed"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                        />
                        <p v-if="form.errors.title" class="text-xs text-red-500">{{ form.errors.title }}</p>
                    </div>

                    <!-- Content -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-bold tracking-widest text-slate-400 uppercase">Update Content</label>
                        <textarea
                            v-model="form.content"
                            rows="5"
                            placeholder="Tell the story of how donations are being used..."
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                        ></textarea>
                        <p v-if="form.errors.content" class="text-xs text-red-500">{{ form.errors.content }}</p>
                    </div>

                    <!-- Media -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Image Upload -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                                <Image class="me-1 mb-0.5 inline h-3.5 w-3.5" />
                                {{ isEditing ? 'Add More Images' : 'Add Images' }}
                            </label>
                            <label
                                class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 p-6 transition-all hover:border-primary-400 hover:bg-primary-50/50 dark:border-slate-700 dark:hover:bg-primary-900/20"
                            >
                                <Image class="mb-2 h-8 w-8 text-slate-300" />
                                <p class="text-xs font-bold text-slate-400">
                                    Drag & drop or <span class="text-primary-600 underline">click to upload</span>
                                </p>
                                <p class="mt-1 text-[10px] text-slate-400 uppercase">PNG, JPG, WEBP — up to 5MB each</p>
                                <input type="file" multiple accept="image/*" class="hidden" @change="handleImages" />
                            </label>

                            <!-- Existing Images (if editing) -->
                            <div v-if="isEditing && existingImages.length" class="space-y-2 pt-2">
                                <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">Existing Media</p>
                                <div class="grid grid-cols-4 gap-2">
                                    <div v-for="(img, i) in existingImages" :key="i" class="group relative">
                                        <img :src="img" class="h-16 w-full rounded-xl border border-slate-100 object-cover" />
                                        <div
                                            class="absolute inset-0 flex items-center justify-center rounded-xl bg-slate-900/40 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <p class="text-[8px] font-bold text-white uppercase">Stored</p>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-[9px] leading-tight text-slate-400">
                                    Note: Uploading new images will replace existing ones on this update.
                                </p>
                            </div>

                            <!-- New Previews -->
                            <div v-if="imagePreviews.length" class="grid grid-cols-3 gap-2 pt-2">
                                <div v-for="(src, i) in imagePreviews" :key="i" class="group relative">
                                    <img :src="src" class="h-20 w-full rounded-xl border border-slate-100 object-cover" />
                                    <button
                                        type="button"
                                        @click="removeImage(i)"
                                        class="absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-white opacity-0 transition-all group-hover:opacity-100"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Video URL -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                                <Video class="me-1 mb-0.5 inline h-3.5 w-3.5" /> Video Link (YouTube / Vimeo)
                            </label>
                            <div class="relative">
                                <Video class="absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="form.video_url"
                                    type="text"
                                    placeholder="https://youtube.com/watch?v=..."
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pr-4 pl-11 text-sm font-medium transition-all outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                />
                            </div>
                            <p v-if="form.errors.video_url" class="text-xs text-red-500">{{ form.errors.video_url }}</p>
                            <div
                                class="mt-3 flex items-start gap-3 rounded-2xl border border-amber-100 bg-amber-50 p-3 dark:border-amber-900/30 dark:bg-amber-900/10"
                            >
                                <div class="rounded-lg bg-amber-100 p-1.5 dark:bg-amber-900/30">
                                    <Info class="h-4 w-4 text-amber-600 dark:text-amber-400" />
                                </div>
                                <p class="text-[11px] leading-tight text-amber-700 dark:text-amber-400">
                                    Videos help build 80% more trust than text alone with potential donors.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex items-center gap-2 rounded-2xl bg-primary-600 px-8 py-3.5 text-sm font-bold text-white shadow-xl shadow-primary-600/20 transition-all hover:bg-primary-700 disabled:opacity-60"
                        >
                            <span v-if="form.processing">{{ isEditing ? 'Updating...' : 'Posting...' }}</span>
                            <span v-else>{{ isEditing ? 'Update Post' : 'Post Update' }}</span>
                            <Send class="h-4 w-4" />
                        </button>
                    </div>
                </form>
            </div>

            <!-- Updates Feed -->
            <div class="space-y-6">
                <div class="flex items-center justify-between px-1">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white">All Updates</h3>
                    <span class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">Newest First</span>
                </div>

                <!-- Empty State -->
                <div
                    v-if="!props.updates.data.length"
                    class="rounded-3xl border border-dashed border-slate-200 p-12 text-center dark:border-slate-700"
                >
                    <p class="text-sm font-medium text-slate-400">No updates posted yet. Be the first to share progress!</p>
                </div>

                <!-- Timeline -->
                <div
                    class="relative space-y-8 before:absolute before:inset-y-0 before:left-8 before:w-0.5 before:bg-slate-100 dark:before:bg-slate-800"
                >
                    <div v-for="(update, index) in props.updates.data" :key="update.id" class="relative pl-20">
                        <!-- Timeline dot -->
                        <div
                            class="absolute top-4 left-6 h-4 w-4 rounded-full border-4 border-white shadow-sm ring-4 dark:border-slate-900"
                            :class="
                                index === 0
                                    ? 'bg-primary-600 ring-primary-100 dark:ring-primary-900'
                                    : 'bg-slate-300 ring-slate-50 dark:ring-slate-800'
                            "
                        ></div>

                        <!-- Card -->
                        <div
                            class="rounded-3xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md dark:border-slate-700 dark:bg-slate-900"
                            :class="{ 'bg-primary-50/5 ring-2 ring-primary-500 dark:bg-primary-900/5': editingId === update.id }"
                        >
                            <!-- Header -->
                            <div class="mb-4 flex items-start justify-between gap-3">
                                <div>
                                    <h4 class="text-base leading-tight font-black text-slate-900 dark:text-white">{{ update.title }}</h4>
                                    <p class="mt-0.5 text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                                        {{ formatDate(update.created_at) }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-1">
                                    <button
                                        @click="startEditing(update)"
                                        class="rounded-lg p-2 text-slate-400 transition-all hover:bg-primary-50 hover:text-primary-600 dark:hover:bg-primary-900/20"
                                    >
                                        <Edit3 class="h-4 w-4" />
                                    </button>
                                    <button
                                        @click="confirmDelete(update.id)"
                                        class="rounded-lg p-2 text-rose-400 transition-all hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-900/20"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>

                            <!-- Content -->
                            <p class="mb-5 text-sm leading-relaxed font-medium text-slate-600 dark:text-slate-300">{{ update.content }}</p>

                            <!-- Images + Video Grid -->
                            <div v-if="update.images?.length || update.video_url" class="mb-4 grid grid-cols-3 gap-2">
                                <img
                                    v-for="(img, i) in update.images"
                                    :key="i"
                                    :src="img"
                                    @click="selectedImage = img"
                                    class="h-36 w-full cursor-zoom-in rounded-xl border border-slate-100 object-cover transition-all hover:scale-[1.02] active:scale-[0.98] dark:border-slate-700"
                                    :alt="`Update image ${Number(i) + 1}`"
                                />
                                <!-- Embedded video in the same grid -->
                                <div
                                    v-if="update.video_url && toEmbedUrl(update.video_url)"
                                    class="col-span-1 overflow-hidden rounded-xl border border-slate-100 dark:border-slate-700"
                                >
                                    <iframe
                                        :src="toEmbedUrl(update.video_url)!"
                                        class="h-36 w-full"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                    ></iframe>
                                </div>
                                <!-- Fallback external link if URL is not YouTube/Vimeo -->
                                <a
                                    v-else-if="update.video_url && !toEmbedUrl(update.video_url)"
                                    :href="update.video_url"
                                    target="_blank"
                                    rel="noopener"
                                    class="col-span-1 flex h-36 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-500 transition-all hover:border-primary-300 hover:text-primary-600 dark:border-slate-700 dark:bg-slate-800"
                                >
                                    <Video class="me-2 h-5 w-5" /> Watch Video
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deletion Modal -->
        <ConfirmationModal
            :show="showDeleteConfirm"
            title="Delete Campaign Update"
            message="Are you sure you want to delete this update? This action will permanently remove all associated media and content linked to this progress report. This cannot be undone."
            confirmText="Yes, Delete Update"
            cancelText="Keep Update"
            :processing="isDeleting"
            type="danger"
            @confirm="deleteUpdate"
            @close="showDeleteConfirm = false"
        />

        <!-- Lightbox / Image Zoom -->
        <Transition
            enter-active-class="ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="selectedImage" class="fixed inset-0 z-[200] flex items-center justify-center p-4">
                <!-- Backdrop -->
                <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-md" @click="selectedImage = null"></div>

                <!-- Close Button -->
                <button
                    class="absolute top-8 right-8 z-[210] flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white transition-all hover:scale-110 hover:bg-white/20 active:scale-95"
                    @click="selectedImage = null"
                >
                    <X class="h-6 w-6" />
                </button>

                <!-- Expanded Image -->
                <img :src="selectedImage" class="relative z-[205] max-h-[90vh] max-w-full rounded-2xl shadow-2xl transition-all" @click.stop />
            </div>
        </Transition>
    </AdminLayout>
</template>
