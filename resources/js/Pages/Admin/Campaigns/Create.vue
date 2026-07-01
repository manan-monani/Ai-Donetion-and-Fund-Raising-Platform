<script setup lang="ts">
import RichTextEditor from '@/Components/Common/RichTextEditor.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import admin from '@/routes/admin';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { Calendar, CheckCircle2, FileEdit, ImagePlus, Info, Play, PlusCircle, Video, X } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const page = usePage();
const frontendUrl = computed(() => (page.props.app_url || window.location.origin) + '/campaign/');

const form = useForm({
    title: '',
    slug: '',
    description: '',
    target_amount: '',
    deadline: '',
    status: 'draft',
    cover_image: null as File | null,
    images: [] as File[],
    video_url: '',
});

watch(
    () => form.title,
    (value) => {
        form.clearErrors('title');
        if (!form.slug) {
            form.slug = value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-');
        }
    },
);

// Clear errors instantly when fields are modified
watch(
    () => ({
        slug: form.slug,
        description: form.description,
        target_amount: form.target_amount,
        deadline: form.deadline,
        status: form.status,
        cover_image: form.cover_image,
        video_url: form.video_url,
    }),
    (values, oldValues) => {
        (Object.keys(values) as Array<keyof typeof values>).forEach((key) => {
            if (values[key] !== oldValues[key]) {
                form.clearErrors(key as any);
            }
        });
    },
);

const submit = () => {
    form.post(admin.campaigns.store.url(), {
        forceFormData: true,
    });
};

const imagePreview = ref<string | null>(null);
const galleryPreviews = ref<string[]>([]);

const onFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        form.cover_image = target.files[0];
        imagePreview.value = URL.createObjectURL(target.files[0]);
    } else {
        form.cover_image = null;
        imagePreview.value = null;
    }
};

const handleGalleryImages = (e: Event) => {
    const files = Array.from((e.target as HTMLInputElement).files ?? []);
    form.images = [...form.images, ...files];
    galleryPreviews.value = [...galleryPreviews.value, ...files.map((f) => URL.createObjectURL(f))];
};

const removeGalleryImage = (index: number) => {
    form.images = form.images.filter((_, i) => i !== index);
    galleryPreviews.value = galleryPreviews.value.filter((_, i) => i !== index);
};
</script>

<template>
    <Head title="Create Campaign" />

    <AdminLayout>
        <div class="mx-auto max-w-6xl">
            <!-- Breadcrumb -->
            <nav class="mb-4 flex text-sm font-semibold text-slate-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <Link :href="admin.campaigns.index.url()" class="transition-colors hover:text-brand-600">Campaigns</Link>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <span class="mx-2 text-slate-300">/</span>
                            <span class="font-bold text-slate-900 dark:text-white">Create Campaign</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div
                class="mb-6 flex flex-col items-start justify-between gap-6 border-b border-slate-200 pb-6 sm:flex-row sm:items-center dark:border-slate-800"
            >
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Create Campaign</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Set up a fundraising campaign for your organization.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="submit"
                        :disabled="form.processing"
                        class="rounded-2xl bg-brand-600 px-8 py-3 text-sm font-bold text-white shadow-xl shadow-brand-600/20 transition-all hover:bg-brand-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Create Campaign' }}
                    </button>
                </div>
            </div>

            <form @submit.prevent="submit" class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Left Column: Main Content -->
                <div class="space-y-8 lg:col-span-2">
                    <div class="space-y-6 rounded-4xl border border-slate-200/60 bg-white p-8 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                        <h3 class="mb-2 text-sm font-black tracking-widest text-brand-600 uppercase">Campaign Details</h3>

                        <!-- Title -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Campaign Title</label>
                            <input
                                v-model="form.title"
                                type="text"
                                placeholder="e.g. Sylhet Flood Relief 2024"
                                class="w-full rounded-2xl border-2 border-transparent bg-slate-50 px-5 py-3 text-base font-semibold transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:bg-slate-900/50 dark:text-white dark:focus:bg-slate-900"
                            />
                            <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">{{ form.errors.title }}</p>
                        </div>

                        <!-- Slug -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">URL Slug (Auto-generated)</label>
                            <div class="group relative flex">
                                <div class="pointer-events-none absolute inset-y-0 left-5 hidden items-center sm:flex">
                                    <span class="text-sm font-medium text-slate-400">{{ frontendUrl }}</span>
                                </div>
                                <input
                                    v-model="form.slug"
                                    type="text"
                                    placeholder="sylhet-flood-relief-2024"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-100 py-3 pr-5 pl-5 text-sm font-bold text-slate-500 outline-none sm:pl-60 dark:bg-slate-900/80"
                                />
                            </div>
                            <p v-if="form.errors.slug" class="mt-1 text-xs text-red-500">{{ form.errors.slug }}</p>
                        </div>

                        <!-- Description -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Campaign Story / Description</label>
                            <RichTextEditor v-model="form.description" />
                            <p v-if="form.errors.description" class="mt-1 text-xs text-red-500">{{ form.errors.description }}</p>
                        </div>
                    </div>

                    <!-- Media Section -->
                    <div class="space-y-8 rounded-4xl border border-slate-200/60 bg-white p-8 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-5 dark:border-slate-800">
                            <div>
                                <h3 class="text-sm font-black tracking-widest text-brand-600 uppercase">Visual Assets</h3>
                                <p class="mt-1 text-[10px] font-medium text-slate-400">High-quality media increases donor trust by 40%</p>
                            </div>
                            <div
                                class="hidden items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-[10px] font-bold text-brand-600 sm:flex dark:bg-brand-900/20"
                            >
                                <Info class="h-3 w-3" /> Recommended size: 1200x630px
                            </div>
                        </div>

                        <!-- Cover Image & Video URL Layout -->
                        <div class="grid grid-cols-1 gap-10 lg:grid-cols-5">
                            <!-- Large Cover Image -->
                            <div class="space-y-4 lg:col-span-3">
                                <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Primary Cover Image</label>
                                <div
                                    class="group relative aspect-video cursor-pointer overflow-hidden rounded-[2.5rem] border-2 border-dashed border-slate-200 bg-slate-50/30 transition-all hover:border-brand-400 hover:bg-brand-50/30 dark:border-slate-700 dark:bg-slate-900/30"
                                >
                                    <input
                                        type="file"
                                        accept="image/*"
                                        @change="onFileChange"
                                        class="absolute inset-0 z-20 h-full w-full cursor-pointer opacity-0"
                                    />

                                    <div v-if="imagePreview" class="absolute inset-0 z-10 h-full w-full p-3">
                                        <img :src="imagePreview" class="h-full w-full rounded-4xl object-cover shadow-2xl shadow-brand-900/10" />
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-slate-900/40 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <div
                                                class="flex h-14 w-14 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur-xl transition-transform group-hover:scale-110"
                                            >
                                                <ImagePlus class="h-6 w-6" />
                                            </div>
                                        </div>
                                    </div>

                                    <div v-else class="flex h-full flex-col items-center justify-center p-8 text-center">
                                        <div
                                            class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-xl shadow-slate-200/50 transition-transform group-hover:scale-110 dark:bg-slate-800 dark:shadow-none"
                                        >
                                            <ImagePlus class="h-8 w-8 text-brand-500" />
                                        </div>
                                        <p class="mb-1 text-sm font-black text-slate-900 dark:text-white">Choose a powerful cover</p>
                                        <p class="text-[10px] font-medium text-slate-400">Drag and drop or click to upload</p>
                                    </div>
                                </div>
                                <p v-if="form.errors.cover_image" class="text-xs font-bold text-red-500">{{ form.errors.cover_image }}</p>
                            </div>

                            <!-- Video and Info -->
                            <div class="flex flex-col justify-between space-y-8 lg:col-span-2">
                                <div class="space-y-4">
                                    <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Promo Video</label>
                                    <div class="group relative">
                                        <div
                                            class="pointer-events-none absolute top-1/2 left-5 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-brand-500"
                                        >
                                            <Play class="h-5 w-5" />
                                        </div>
                                        <input
                                            v-model="form.video_url"
                                            type="url"
                                            placeholder="YouTube or Vimeo link"
                                            class="w-full rounded-2xl border-2 border-slate-100 bg-slate-50/50 py-4 pr-5 pl-14 text-sm font-bold transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white"
                                        />
                                    </div>
                                    <p v-if="form.errors.video_url" class="text-xs font-bold text-red-500">{{ form.errors.video_url }}</p>
                                    <div class="rounded-2xl border border-slate-100 bg-slate-50/30 p-4 dark:border-slate-800 dark:bg-slate-900/30">
                                        <p class="text-[11px] leading-relaxed font-semibold text-slate-500 dark:text-slate-400">
                                            <Video class="me-1 inline h-3 w-3 text-brand-500" />
                                            Show donors exactly what you're fighting for. A short 60s video can double your impact.
                                        </p>
                                    </div>
                                </div>

                                <!-- Mini Tech Hint -->
                                <div class="hidden space-y-3 opacity-60 lg:block">
                                    <div class="h-px bg-slate-100 dark:bg-slate-800"></div>
                                    <p class="text-[10px] font-black tracking-widest text-slate-300 uppercase italic">Media Optimization Active</p>
                                </div>
                            </div>
                        </div>

                        <!-- Gallery Section -->
                        <div class="space-y-6 border-t border-slate-100 pt-10 dark:border-slate-800">
                            <div class="flex items-center justify-between">
                                <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase"
                                    >Campaign Gallery (Max 10)</label
                                >
                                <span class="text-[10px] font-black text-brand-600">{{ galleryPreviews.length }}/10</span>
                            </div>

                            <div class="flex flex-wrap gap-5">
                                <!-- Previews -->
                                <div
                                    v-for="(preview, index) in galleryPreviews"
                                    :key="index"
                                    class="group relative h-28 w-28 overflow-hidden rounded-3xl border-2 border-slate-200 shadow-sm transition-all hover:scale-105 dark:border-slate-700"
                                >
                                    <img :src="preview" class="h-full w-full object-cover" />
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 transition-opacity group-hover:opacity-100"></div>
                                    <button
                                        type="button"
                                        @click="removeGalleryImage(index)"
                                        class="absolute top-1.5 right-1.5 flex h-7 w-7 items-center justify-center rounded-xl bg-white/90 text-red-500 shadow-xl backdrop-blur-md transition-all hover:bg-red-500 hover:text-white"
                                    >
                                        <X class="h-4 w-4" />
                                    </button>
                                </div>

                                <!-- Upload Trigger -->
                                <label
                                    v-if="galleryPreviews.length < 10"
                                    class="group flex h-28 w-28 cursor-pointer flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/50 transition-all hover:border-brand-400 hover:bg-brand-50/50 dark:border-slate-800 dark:bg-slate-900/50"
                                >
                                    <input type="file" accept="image/*" multiple @change="handleGalleryImages" class="hidden" />
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-white shadow-sm transition-transform group-hover:scale-110 dark:bg-slate-800"
                                    >
                                        <PlusCircle class="h-5 w-5 text-brand-500" />
                                    </div>
                                    <span class="mt-2 text-[10px] font-black tracking-tighter text-slate-400 uppercase">Add More</span>
                                </label>
                            </div>
                            <p v-if="form.errors.images" class="mt-2 text-xs font-bold text-red-500">{{ form.errors.images }}</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Settings & Sidebar -->
                <div class="space-y-8">
                    <!-- Financial Settings -->
                    <div class="space-y-6 rounded-4xl border border-slate-200/60 bg-white p-8 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                        <h3 class="mb-2 text-sm font-black tracking-widest text-brand-600 uppercase">Campaign Goals</h3>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Target Amount</label>
                            <div class="group relative">
                                <div class="pointer-events-none absolute inset-y-0 left-5 flex items-center">
                                    <span class="font-black text-brand-600">{{
                                        page.props.branding?.business_settings?.currency_symbol || '$'
                                    }}</span>
                                </div>
                                <input
                                    v-model="form.target_amount"
                                    type="number"
                                    min="1"
                                    placeholder="0.00"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-50 py-3 pr-5 pl-10 text-lg font-black transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:bg-slate-900/50 dark:text-white dark:focus:bg-slate-900"
                                />
                            </div>
                            <p v-if="form.errors.target_amount" class="mt-1 text-xs text-red-500">{{ form.errors.target_amount }}</p>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">End Date (Optional)</label>
                            <div class="group relative">
                                <Calendar class="absolute top-1/2 left-5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                                <input
                                    v-model="form.deadline"
                                    type="date"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-50 py-3 pr-5 pl-12 text-sm font-bold text-slate-700 transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10 dark:bg-slate-900/50 dark:text-white dark:focus:bg-slate-900"
                                />
                            </div>
                            <p v-if="form.errors.deadline" class="mt-1 text-xs text-red-500">{{ form.errors.deadline }}</p>
                        </div>
                    </div>

                    <!-- Status & Visibility -->
                    <div class="relative space-y-6 overflow-hidden rounded-4xl bg-slate-900 p-8 text-white shadow-2xl shadow-brand-900/20">
                        <CheckCircle2 class="absolute -right-4 -bottom-4 h-32 w-32 text-white/5" />
                        <h3 class="relative z-10 mb-2 text-sm font-black tracking-widest text-brand-400 uppercase">Visibility Settings</h3>

                        <div class="relative z-10 space-y-4">
                            <label
                                class="group flex cursor-pointer items-center justify-between rounded-2xl border border-white/10 bg-white/5 p-4 transition-all hover:bg-white/10"
                                :class="{ 'bg-white/10 ring-2 ring-brand-500': form.status === 'upcoming' }"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-500/20 text-amber-500">
                                        <FileEdit class="h-4 w-4" />
                                    </div>
                                    <span class="text-sm font-bold">Upcoming</span>
                                </div>
                                <input v-model="form.status" value="upcoming" type="radio" name="status" class="h-4 w-4 accent-brand-500" />
                            </label>

                            <label
                                class="group flex cursor-pointer items-center justify-between rounded-2xl border border-white/10 bg-white/5 p-4 transition-all hover:bg-white/10"
                                :class="{ 'bg-white/10 ring-2 ring-brand-500': form.status === 'active' }"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-500">
                                        <Play class="h-4 w-4" />
                                    </div>
                                    <span class="text-sm font-bold">Active</span>
                                </div>
                                <input v-model="form.status" value="active" type="radio" name="status" class="h-4 w-4 accent-brand-500" />
                            </label>

                            <label
                                class="group flex cursor-pointer items-center justify-between rounded-2xl border border-white/10 bg-white/5 p-4 transition-all hover:bg-white/10"
                                :class="{ 'bg-white/10 ring-2 ring-brand-500': form.status === 'urgent' }"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-500/20 text-rose-500">
                                        <Play class="h-4 w-4" />
                                    </div>
                                    <span class="text-sm font-bold">Urgent</span>
                                </div>
                                <input v-model="form.status" value="urgent" type="radio" name="status" class="h-4 w-4 accent-brand-500" />
                            </label>
                        </div>
                        <p v-if="form.errors.status" class="relative z-10 mt-1 text-xs text-red-500">{{ form.errors.status }}</p>

                        <div class="relative z-10 border-t border-white/10 pt-4">
                            <p class="text-[10px] leading-relaxed font-bold tracking-widest text-slate-400 uppercase">
                                Note: All campaigns will be visible to the public. Only Active or Urgent campaigns will be open for donations.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
