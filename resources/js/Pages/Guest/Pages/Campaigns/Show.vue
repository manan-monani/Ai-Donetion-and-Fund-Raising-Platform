<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { index as campaignsIndex } from '@/routes/campaigns';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Check, ChevronRight, Heart, Info, Maximize, Play, Share2, Video, X } from 'lucide-vue-next';
import 'swiper/css';
import 'swiper/css/pagination';
import { Autoplay, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, onMounted, onUnmounted, reactive, ref, watch } from 'vue';

const props = defineProps<{
    campaign: any;
    recent_donations: {
        data: Array<any>;
        links?: Array<any>;
        meta?: {
            total: number;
        };
    };
}>();

const page = usePage();
const appName = computed(() => page.props.branding?.business_settings?.business_name || page.props.name || '6amFund');
const csrfToken = computed(() => (page.props as any).csrf_token as string);
const businessSettings = computed(() => (page.props as any).branding?.business_settings || {});
const currencySymbol = computed(() => businessSettings.value.currency_symbol || '$');

const isEnabled = (value: unknown) => value === true || value === '1' || value === 1 || value === 'true';
const stripeEnabled = computed(() => isEnabled(businessSettings.value.stripe_enabled));
const paypalEnabled = computed(() => isEnabled(businessSettings.value.paypal_enabled));
const bankEnabled = computed(() => isEnabled(businessSettings.value.bank_enabled ?? true));
const bankAccounts = computed(() => {
    const raw = businessSettings.value.bank_accounts;
    if (typeof raw === 'string') {
        try {
            return JSON.parse(raw);
        } catch (e) {
            return [];
        }
    }
    return raw || [];
});

const formatAmount = (amount: number) => {
    const value = Number(amount || 0);
    return `${currencySymbol.value}${value.toLocaleString()}`;
};

const progressPercent = computed(() => {
    const target = Number(props.campaign?.target_amount || 0);
    const collected = Number(props.campaign?.collected_amount || 0);
    if (!target) {
        return 0;
    }
    return Math.min(100, Math.round((collected / target) * 100));
});

const canDonate = computed(() => ['urgent', 'active'].includes(props.campaign?.status));
const donors = computed(() => props.recent_donations?.data || []);
const donorCount = computed(() => props.recent_donations?.meta?.total || donors.value.length);

const now = ref<Date>(new Date());
let countdownTimer: number | null = null;

const countdown = computed(() => {
    if (!props.campaign?.deadline) {
        return null;
    }

    const endOfDay = `${props.campaign.deadline}T23:59:59`;
    const endDate = new Date(endOfDay);
    const end = Number.isNaN(endDate.getTime()) ? new Date(props.campaign.deadline) : endDate;
    const diff = end.getTime() - now.value.getTime();

    if (Number.isNaN(diff)) {
        return null;
    }

    if (diff <= 0) {
        return { label: 'Ended', remaining: 0 };
    }

    const totalSeconds = Math.floor(diff / 1000);
    const days = Math.floor(totalSeconds / 86400);
    const hours = Math.floor((totalSeconds % 86400) / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = Math.floor(totalSeconds % 60);

    return {
        label: `${days}d ${hours}h ${minutes}m ${seconds}s`,
        remaining: diff,
    };
});

const storyParagraphs = computed(() => {
    const text = String(props.campaign?.description || '');
    return text
        .split(/\n+/)
        .map((line) => line.trim())
        .filter(Boolean);
});

const getYoutubeId = (url: string | null) => {
    if (!url) return null;
    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
    const match = url.match(regExp);
    return match && match[2].length === 11 ? match[2] : null;
};

const youtubeId = computed(() => getYoutubeId(props.campaign?.video_url));

const videoEmbedUrl = computed(() => {
    if (youtubeId.value) {
        return `https://www.youtube.com/embed/${youtubeId.value}?autoplay=1`;
    }
    return props.campaign?.video_url;
});

const videoEmbedUrlInline = computed(() => {
    if (youtubeId.value) {
        return `https://www.youtube.com/embed/${youtubeId.value}`;
    }
    return props.campaign?.video_url;
});

const formatDate = (value: string | null) => {
    if (!value) {
        return '';
    }
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return value;
    }
    return date.toLocaleDateString();
};

const timeAgo = (value: string | null) => {
    if (!value) {
        return '';
    }
    const now = new Date();
    const past = new Date(value);
    const seconds = Math.floor((now.getTime() - past.getTime()) / 1000);
    if (seconds < 60) {
        return 'Just now';
    }
    if (seconds < 3600) {
        return `${Math.floor(seconds / 60)}m ago`;
    }
    if (seconds < 86400) {
        return `${Math.floor(seconds / 3600)}h ago`;
    }
    if (seconds < 604800) {
        return `${Math.floor(seconds / 86400)}d ago`;
    }
    return past.toLocaleDateString();
};

const initials = (name: string | null) => {
    if (!name) {
        return 'OF';
    }
    const parts = name.trim().split(' ');
    const first = parts[0]?.[0] || '';
    const last = parts.length > 1 ? parts[parts.length - 1]?.[0] : '';
    return `${first}${last}`.toUpperCase() || 'OF';
};

const isDonateOpen = ref(false);
const isDonorsModalOpen = ref(false);
const isVideoModalOpen = ref(false);
const isLightboxOpen = ref(false);
const lightboxImage = ref('');
const isSubmitting = ref(false);
const successMessage = ref('');
const paymentNotice = ref('');
const errors = ref<Record<string, string>>({});
const shareNotice = ref('');
const isCapturingPaypal = ref(false);
const imageError = ref(false);
const activeTab = ref(new URLSearchParams(window.location.search).get('tab') || 'story');

const statusBadgeClass = (status: string) => {
    if (status === 'urgent') {
        return 'bg-danger-500';
    }
    if (status === 'active') {
        return 'bg-primary-600';
    }
    if (status === 'upcoming') {
        return 'bg-warning-500';
    }
    return 'bg-success-600';
};

const donation = reactive({
    amount: '',
    name: '',
    phone: '',
    is_anonymous: false,
    payment_method: 'bank',
    transaction_id: '',
    message: '',
    screenshot: null as File | null,
    selected_bank_index: 0,
});

const quickAmounts = [500, 1000, 2000, 5000];

const paymentMethods = computed(() => {
    const methods = [];
    if (stripeEnabled.value) {
        methods.push({ value: 'stripe', label: 'Card / Apple Pay' });
    }
    if (paypalEnabled.value) {
        methods.push({ value: 'paypal', label: 'PayPal' });
    }
    if (bankEnabled.value) {
        methods.push({ value: 'bank', label: 'Bank Transfer' });
    }
    return methods;
});

watch(
    paymentMethods,
    (methods) => {
        if (!methods.length) {
            donation.payment_method = 'bank';
            return;
        }

        const stillAvailable = methods.find((method) => method.value === donation.payment_method);
        if (!stillAvailable) {
            donation.payment_method = methods[0].value;
        }
    },
    { immediate: true },
);

// Watch for changes to clear validation errors
watch(
    () => donation.amount,
    () => {
        if (errors.value.amount) {
            delete errors.value.amount;
        }
    },
);
watch(
    () => donation.name,
    () => {
        if (errors.value.name) {
            delete errors.value.name;
        }
    },
);
watch(
    () => donation.phone,
    () => {
        if (errors.value.phone) {
            delete errors.value.phone;
        }
    },
);
watch(
    () => donation.transaction_id,
    () => {
        if (errors.value.transaction_id) {
            delete errors.value.transaction_id;
        }
    },
);
watch(
    () => donation.payment_method,
    () => {
        errors.value = {};
    },
);

const isBankTransfer = computed(() => donation.payment_method === 'bank');

const submitLabel = computed(() => {
    if (donation.payment_method === 'stripe') {
        return 'Continue to Stripe Checkout';
    }
    if (donation.payment_method === 'paypal') {
        return 'Continue to PayPal';
    }
    return 'Submit for Verification';
});

const bankDetails = computed(() => {
    return {
        bank_name: businessSettings.value.bank_name || '',
        bank_account_name: businessSettings.value.bank_account_name || '',
        bank_account_number: businessSettings.value.bank_account_number || '',
        bank_swift_code: businessSettings.value.bank_swift_code || '',
        bank_routing_number: businessSettings.value.bank_routing_number || '',
        bank_instructions: businessSettings.value.bank_instructions || '',
    };
});

const selectedBank = computed(() => {
    if (bankAccounts.value.length > 0) {
        return bankAccounts.value[donation.selected_bank_index] || bankAccounts.value[0];
    }
    return bankDetails.value;
});

const setQuickAmount = (value: number) => {
    donation.amount = String(value);
};

const onFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    donation.screenshot = target.files?.[0] || null;
};

const submitDonation = async () => {
    isSubmitting.value = true;
    successMessage.value = '';
    paymentNotice.value = '';
    errors.value = {};

    const formData = new FormData();
    formData.append('_token', csrfToken.value || '');
    formData.append('amount', String(donation.amount || '').trim());
    formData.append('name', String(donation.name || '').trim());
    formData.append('phone', String(donation.phone || '').trim());
    formData.append('is_anonymous', donation.is_anonymous ? '1' : '0');
    formData.append('payment_method', donation.payment_method);
    formData.append('message', String(donation.message || '').trim());

    if (donation.payment_method === 'bank') {
        formData.append('transaction_id', String(donation.transaction_id || '').trim());
        if (donation.screenshot) {
            formData.append('screenshot', donation.screenshot);
        }
        if (selectedBank.value) {
            formData.append('bank_details', JSON.stringify(selectedBank.value));
        }
    }

    try {
        const response = await fetch(`/api/campaigns/${props.campaign.slug}/donations`, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
            },
        });

        if (response.status === 422) {
            const data = await response.json();
            const validationErrors: Record<string, string> = {};
            Object.keys(data.errors || {}).forEach((key) => {
                validationErrors[key] = data.errors[key][0];
            });
            errors.value = validationErrors;
            return;
        }

        if (response.status === 409) {
            const data = await response.json();
            errors.value = { general: data.message || 'Unable to submit donation.' };
            return;
        }

        if (!response.ok) {
            errors.value = { general: 'Unable to submit donation. Please try again.' };
            return;
        }

        const data = await response.json();

        if (data.redirect_url) {
            window.location.href = data.redirect_url;
            return;
        }

        successMessage.value = data.message || 'Donation submitted successfully.';
        isDonateOpen.value = false;
        donation.amount = '';
        donation.name = '';
        donation.phone = '';
        donation.is_anonymous = false;
        donation.payment_method = paymentMethods.value[0]?.value || 'bank';
        donation.transaction_id = '';
        donation.message = '';
        donation.screenshot = null;
    } finally {
        isSubmitting.value = false;
    }
};

const confirmStripeSession = async (sessionId: string) => {
    if (!sessionId) {
        return;
    }

    paymentNotice.value = '';

    try {
        const response = await fetch('/api/payments/stripe/confirm', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.value || '',
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
            },
            body: JSON.stringify({ session_id: sessionId }),
            credentials: 'same-origin',
        });

        const data = await response.json();

        if (!response.ok) {
            paymentNotice.value = data.message || 'Unable to confirm Stripe payment.';
            return;
        }

        if (data.status === 'paid') {
            successMessage.value = 'Thank you! Your Stripe donation is verified.';
        } else {
            paymentNotice.value = 'Your Stripe payment is processing and will verify shortly.';
        }
    } catch (error) {
        paymentNotice.value = 'Unable to confirm Stripe payment. Please contact support if you were charged.';
    }
};

const capturePaypalOrder = async (orderId: string) => {
    if (!orderId || isCapturingPaypal.value) {
        return;
    }

    isCapturingPaypal.value = true;
    paymentNotice.value = '';

    try {
        const response = await fetch('/api/payments/paypal/capture', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.value || '',
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
            },
            body: JSON.stringify({ order_id: orderId }),
            credentials: 'same-origin',
        });

        const data = await response.json();

        if (!response.ok) {
            paymentNotice.value = data.message || 'Unable to confirm PayPal payment.';
            return;
        }

        if (data.status === 'COMPLETED') {
            successMessage.value = 'Thank you! Your PayPal donation is verified.';
        } else {
            paymentNotice.value = 'Your PayPal payment is processing and will verify shortly.';
        }
    } catch (error) {
        paymentNotice.value = 'Unable to confirm PayPal payment. Please contact support if you were charged.';
    } finally {
        isCapturingPaypal.value = false;
    }
};

const shareCampaign = async () => {
    if (typeof window === 'undefined') {
        return;
    }

    const url = window.location.href;
    const title = props.campaign?.title || appName.value;
    const text = `${title} on ${appName.value}`;

    try {
        if (navigator.share) {
            await navigator.share({ title, text, url });
            return;
        }
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            return;
        }
    }

    try {
        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(url);
            shareNotice.value = 'Link copied to clipboard.';
        } else {
            window.prompt('Copy this link', url);
            shareNotice.value = 'Link ready to copy.';
        }
    } catch (error) {
        shareNotice.value = 'Unable to share this link.';
    }

    window.setTimeout(() => {
        shareNotice.value = '';
    }, 3000);
};

onMounted(() => {
    if (typeof window !== 'undefined') {
        const params = new URLSearchParams(window.location.search);
        const donationStatus = params.get('donation');
        const paypalState = params.get('paypal');
        const paypalToken = params.get('token');
        const stripeSessionId = params.get('stripe_session_id');

        if (donationStatus === 'success') {
            successMessage.value = 'Thank you! Your donation was received.';
        }

        if (donationStatus === 'cancel') {
            paymentNotice.value = 'Payment was canceled. You can try again anytime.';
        }

        if (stripeSessionId) {
            confirmStripeSession(stripeSessionId);
        }

        if (paypalState === 'return' && paypalToken) {
            capturePaypalOrder(paypalToken);
        }

        if (paypalState === 'cancel') {
            paymentNotice.value = 'PayPal payment was canceled.';
        }
    }

    countdownTimer = window.setInterval(() => {
        now.value = new Date();
    }, 1000);
});

onUnmounted(() => {
    if (countdownTimer) {
        window.clearInterval(countdownTimer);
        countdownTimer = null;
    }
});
</script>

<template>
    <PublicLayout full-width content-class="pt-0 pb-12 bg-slate-50">
        <Head :title="`${campaign.title} | ${appName}`" />

        <div class="mx-auto max-w-7xl px-4 pt-4 pb-12 sm:px-6 md:pt-6 md:pb-16 lg:px-8">
            <!-- Sticky Campaign Header -->
            <div class="sticky top-16 z-40 -mx-4 mb-6 bg-slate-50/90 px-4 py-4 backdrop-blur-md sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    <nav class="mb-2 flex items-center gap-2 text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                        <Link href="/" class="transition-colors hover:text-brand-600">Home</Link>
                        <ChevronRight class="h-3 w-3" />
                        <Link :href="campaignsIndex.url()" class="transition-colors hover:text-brand-600">Campaigns</Link>
                        <ChevronRight class="h-3 w-3" />
                        <span class="max-w-xs truncate text-slate-600">{{ campaign.title }}</span>
                    </nav>
                    <h1 class="max-w-5xl text-xl leading-tight font-black text-slate-900 md:text-3xl">
                        {{ campaign.title }}
                    </h1>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <!-- Left Column: Media & Tabs Content -->
                <div class="lg:col-span-8">
                    <!-- Main Primary Cover Image -->
                    <div
                        class="group relative aspect-video cursor-zoom-in overflow-hidden rounded-4xl bg-slate-900"
                        @click="
                            lightboxImage = campaign.cover_image_url;
                            isLightboxOpen = true;
                        "
                    >
                        <img
                            v-if="campaign.cover_image_url && !imageError"
                            :src="campaign.cover_image_url"
                            :alt="campaign.title"
                            @error="imageError = true"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        />
                        <div v-else class="flex h-full w-full items-center justify-center bg-slate-800">
                            <Heart class="h-16 w-16 text-white/20" />
                        </div>

                        <!-- Hover Overlay Hint -->
                        <div
                            class="pointer-events-none absolute inset-0 flex items-center justify-center bg-black/20 opacity-0 transition-opacity group-hover:opacity-100"
                        >
                            <div class="scale-90 rounded-full bg-white/20 p-4 text-white backdrop-blur-md transition-transform group-hover:scale-100">
                                <Maximize class="h-6 w-6" />
                            </div>
                        </div>

                        <button
                            @click.stop="shareCampaign"
                            class="absolute top-6 right-6 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-slate-700 backdrop-blur-md transition-all hover:scale-110 hover:bg-white hover:text-brand-600"
                        >
                            <Share2 class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- Tabs Navigation -->
                    <div class="mt-10 flex border-b border-slate-200">
                        <button
                            @click="activeTab = 'story'"
                            :class="[
                                'px-8 py-4 text-sm font-bold transition-all',
                                activeTab === 'story' ? 'border-b-2 border-brand-600 text-brand-600' : 'text-slate-400 hover:text-slate-600',
                            ]"
                        >
                            The Story
                        </button>
                        <button
                            @click="activeTab = 'media'"
                            :class="[
                                'px-8 py-4 text-sm font-bold transition-all',
                                activeTab === 'media' ? 'border-b-2 border-brand-600 text-brand-600' : 'text-slate-400 hover:text-slate-600',
                            ]"
                        >
                            Images & Videos
                        </button>
                        <button
                            @click="activeTab = 'updates'"
                            :class="[
                                'px-8 py-4 text-sm font-bold transition-all',
                                activeTab === 'updates' ? 'border-b-2 border-brand-600 text-brand-600' : 'text-slate-400 hover:text-slate-600',
                            ]"
                        >
                            Updates ({{ campaign.updates?.data?.length || 0 }})
                        </button>
                        <button
                            @click="activeTab = 'donations'"
                            :class="[
                                'px-8 py-4 text-sm font-bold transition-all',
                                activeTab === 'donations' ? 'border-b-2 border-brand-600 text-brand-600' : 'text-slate-400 hover:text-slate-600',
                            ]"
                        >
                            Donations ({{ donorCount }})
                        </button>
                    </div>

                    <!-- Story Content -->
                    <div v-if="activeTab === 'story'" class="mt-10 space-y-10">
                        <article class="prose max-w-none prose-slate">
                            <div class="rounded-4xl border border-slate-100 bg-white p-8 md:p-12">
                                <p class="mb-6 text-lg leading-relaxed font-medium text-slate-900">
                                    {{ campaign.description?.substring(0, 150) }}...
                                </p>
                                <div class="space-y-4 leading-relaxed text-slate-600">
                                    <p v-for="(paragraph, index) in storyParagraphs" :key="index">{{ paragraph }}</p>
                                    <p v-if="!storyParagraphs.length">
                                        Every contribution helps move this mission forward. Join us in making a difference.
                                    </p>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Images & Videos Content -->
                    <div v-if="activeTab === 'media'" class="mt-10 space-y-10">
                        <div v-if="campaign.images?.length || campaign.video_url" class="space-y-8">
                            <!-- Gallery -->
                            <div v-if="campaign.images?.length" class="space-y-4">
                                <h3 class="text-xl font-black text-slate-900">Campaign Gallery</h3>
                                <div class="group relative aspect-video overflow-hidden rounded-4xl bg-slate-900">
                                    <Swiper
                                        :modules="[Autoplay, Pagination]"
                                        :pagination="{ clickable: true }"
                                        :autoplay="{ delay: 5000, disableOnInteraction: false }"
                                        class="h-full w-full cursor-zoom-in"
                                    >
                                        <SwiperSlide
                                            v-for="(img, idx) in campaign.images"
                                            :key="idx"
                                            @click="
                                                lightboxImage = img;
                                                isLightboxOpen = true;
                                            "
                                        >
                                            <div class="group/slide relative h-full w-full">
                                                <img
                                                    :src="img"
                                                    :alt="`${campaign.title} gallery ${Number(idx) + 1}`"
                                                    class="h-full w-full object-cover transition-transform duration-700 group-hover/slide:scale-105"
                                                />
                                                <div
                                                    class="absolute inset-0 flex items-center justify-center bg-black/20 opacity-0 transition-opacity group-hover/slide:opacity-100"
                                                >
                                                    <div class="rounded-full bg-white/20 p-3 text-white backdrop-blur-md">
                                                        <Maximize class="h-5 w-5" />
                                                    </div>
                                                </div>
                                            </div>
                                        </SwiperSlide>
                                    </Swiper>
                                </div>
                            </div>

                            <!-- Video -->
                            <div v-if="campaign.video_url" class="space-y-4">
                                <h3 class="text-xl font-black text-slate-900">Campaign Film</h3>
                                <div class="group relative aspect-video overflow-hidden rounded-4xl border border-slate-100 bg-slate-900">
                                    <template v-if="videoEmbedUrlInline">
                                        <iframe
                                            :src="videoEmbedUrlInline"
                                            class="h-full w-full"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen
                                        ></iframe>
                                    </template>
                                    <template v-else>
                                        <div class="flex h-full w-full items-center justify-center bg-slate-800">
                                            <button
                                                @click="isVideoModalOpen = true"
                                                class="flex h-20 w-20 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur-xl transition-all hover:scale-110 hover:bg-white hover:text-brand-600"
                                            >
                                                <Play class="h-8 w-8 translate-x-0.5 fill-current" />
                                            </button>
                                            <div class="absolute bottom-10 text-[10px] font-black tracking-widest text-white uppercase">
                                                Watch Now
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div v-else class="rounded-4xl border border-slate-100 bg-white p-16 text-center">
                            <p class="text-xs font-bold tracking-widest text-slate-400 uppercase">No additional media available</p>
                        </div>
                    </div>

                    <!-- Updates Content -->
                    <div v-if="activeTab === 'updates'" class="mt-10 space-y-8">
                        <div
                            v-if="campaign.updates?.data?.length"
                            class="relative space-y-12 before:absolute before:inset-y-0 before:left-8 before:w-0.5 before:bg-slate-100"
                        >
                            <div v-for="update in campaign.updates.data" :key="update.id" class="relative pl-20">
                                <div class="absolute top-0 left-6 h-4 w-4 rounded-full border-4 border-white bg-brand-600 ring-4 ring-brand-50"></div>
                                <div class="rounded-4xl border border-slate-100 bg-white p-8">
                                    <div class="mb-4">
                                        <h4 class="text-lg leading-tight font-black text-slate-900">{{ update.title }}</h4>
                                        <p class="mt-1 text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                                            Posted on {{ formatDate(update.created_at) }}
                                        </p>
                                    </div>
                                    <p class="text-sm leading-relaxed font-medium text-slate-600">{{ update.content }}</p>

                                    <!-- Update Media -->
                                    <div v-if="update.images?.length" class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
                                        <div
                                            v-for="(img, idx) in update.images"
                                            :key="idx"
                                            class="aspect-square cursor-zoom-in overflow-hidden rounded-2xl border border-slate-100 bg-slate-50 transition-transform hover:scale-[1.02]"
                                            @click="
                                                lightboxImage = img;
                                                isLightboxOpen = true;
                                            "
                                        >
                                            <img :src="img" :alt="update.title" class="h-full w-full object-cover" />
                                        </div>
                                    </div>

                                    <div v-if="update.video_url" class="mt-6">
                                        <div class="group relative aspect-video overflow-hidden rounded-3xl border border-slate-100 bg-slate-900">
                                            <iframe
                                                v-if="getYoutubeId(update.video_url)"
                                                :src="`https://www.youtube.com/embed/${getYoutubeId(update.video_url)}`"
                                                class="h-full w-full"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                            ></iframe>
                                            <div
                                                v-else
                                                class="flex h-full w-full items-center justify-center p-8 text-center text-[10px] font-bold tracking-widest text-white/40 uppercase"
                                            >
                                                {{ update.video_url }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="rounded-4xl border border-slate-100 bg-white p-16 text-center">
                            <p class="text-xs font-bold tracking-widest text-slate-400 uppercase">No updates posted yet</p>
                        </div>
                    </div>

                    <!-- Donations Content -->
                    <div v-if="activeTab === 'donations'" class="mt-10 space-y-8">
                        <div v-if="donors.length" class="space-y-8">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div
                                    v-for="donor in donors"
                                    :key="donor.id"
                                    class="flex items-center gap-4 rounded-3xl border border-slate-100 bg-white p-5 transition-all hover:border-brand-100"
                                >
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-2xl border border-brand-100 bg-brand-50 font-bold text-brand-600"
                                    >
                                        {{ initials(donor.name) }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-slate-900">{{ donor.is_anonymous ? 'Anonymous' : donor.name }}</p>
                                        <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">{{ timeAgo(donor.created_at) }}</p>
                                    </div>
                                    <span class="text-sm font-black text-brand-600">{{ formatAmount(donor.amount) }}</span>
                                </div>
                            </div>

                            <!-- Pagination -->
                            <div v-if="props.recent_donations.links && props.recent_donations.links.length > 3" class="flex justify-center pt-8">
                                <div class="flex flex-wrap items-center justify-center gap-2">
                                    <Link
                                        v-for="(link, key) in props.recent_donations.links"
                                        :key="key"
                                        :href="link.url ? `${link.url}&tab=donations` : '#'"
                                        v-html="link.label"
                                        class="min-w-10 rounded-xl px-3 py-2 text-center text-xs font-bold transition-all"
                                        :class="[
                                            link.active
                                                ? 'bg-brand-600 text-white'
                                                : link.url
                                                  ? 'bg-white text-slate-400 hover:bg-slate-50 hover:text-brand-600'
                                                  : 'hidden cursor-not-allowed text-slate-200 md:flex',
                                        ]"
                                        preserve-scroll
                                    />
                                </div>
                            </div>
                        </div>
                        <div v-else class="rounded-4xl border border-slate-100 bg-white p-16 text-center">
                            <p class="text-xs font-bold tracking-widest text-slate-400 uppercase">No donations yet. Be the first to help!</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sidebar -->
                <div class="lg:col-span-4">
                    <div class="sticky top-40 space-y-6 self-start">
                        <!-- Progress Card -->
                        <div class="rounded-4xl border border-slate-100 bg-white p-8">
                            <div class="mb-8">
                                <div class="mb-1 flex items-baseline gap-2">
                                    <h3 class="text-4xl font-black tracking-tighter text-slate-900">{{ formatAmount(campaign.collected_amount) }}</h3>
                                    <span class="text-xs font-bold text-slate-400">raised of {{ formatAmount(campaign.target_amount) }}</span>
                                </div>
                                <!-- Progress Bar -->
                                <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div
                                        class="h-full rounded-full bg-linear-to-r from-brand-600 to-indigo-400 transition-all duration-1000"
                                        :style="{ width: `${progressPercent}%` }"
                                    ></div>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-[10px] font-black tracking-widest text-brand-600 uppercase"
                                        >{{ progressPercent }}% Supported</span
                                    >
                                    <span class="text-[10px] font-black tracking-widest text-slate-400 uppercase">{{ donorCount }} Donors</span>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <button
                                    @click="isDonateOpen = true"
                                    :disabled="!canDonate"
                                    class="w-full rounded-2xl bg-brand-600 py-5 text-lg font-bold text-white transition-all hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    Donate Now
                                </button>
                                <div v-if="!canDonate" class="text-center text-[10px] font-bold tracking-widest text-amber-600 uppercase">
                                    Campaign is currently closed
                                </div>
                                <button
                                    @click="shareCampaign"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white py-4 text-sm font-bold text-slate-700 transition-all hover:bg-slate-50"
                                >
                                    <Share2 class="h-4 w-4" /> Share Campaign
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Donation Modal -->
        <div v-if="isDonateOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="isDonateOpen = false"></div>
            <div class="animate-in fade-in zoom-in relative w-full max-w-lg overflow-hidden rounded-[2.5rem] bg-white duration-300">
                <!-- Modal Header -->
                <div class="relative bg-brand-600 px-8 py-8 text-white">
                    <button
                        type="button"
                        @click="isDonateOpen = false"
                        class="absolute top-6 right-6 flex h-8 w-8 items-center justify-center rounded-full bg-white/10 transition-all hover:bg-white/20"
                    >
                        <X class="h-4 w-4" />
                    </button>
                    <div class="mb-4 flex items-center gap-3">
                        <div class="rounded-2xl bg-white p-2.5">
                            <Heart class="h-6 w-6 text-brand-600" />
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight">Make a Donation</h2>
                    </div>
                    <p class="text-[11px] font-bold tracking-widest text-brand-100 uppercase">
                        Supporting: <span class="text-white italic">"{{ campaign.title }}"</span>
                    </p>
                </div>

                <!-- Modal Content -->
                <form @submit.prevent="submitDonation" class="flex max-h-[75vh] flex-col">
                    <div class="custom-scrollbar space-y-6 overflow-y-auto px-8 py-6">
                        <div v-if="errors.general" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-600">
                            {{ errors.general }}
                        </div>

                        <!-- Donation Amount -->
                        <div>
                            <label class="mb-4 block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase"
                                >Select Amount ({{ currencySymbol }})</label
                            >
                            <div class="mb-4 grid grid-cols-4 gap-2.5">
                                <button
                                    v-for="amount in quickAmounts"
                                    :key="amount"
                                    type="button"
                                    @click="setQuickAmount(amount)"
                                    :class="[
                                        'rounded-xl border-2 py-2.5 text-xs font-bold transition-all',
                                        donation.amount == String(amount)
                                            ? 'border-brand-600 bg-brand-50 text-brand-600'
                                            : 'border-slate-100 text-slate-600 hover:border-brand-600 hover:bg-brand-50 hover:text-brand-600',
                                    ]"
                                >
                                    {{ currencySymbol }}{{ amount >= 1000 ? amount / 1000 + 'k' : amount }}
                                </button>
                            </div>
                            <div class="group relative">
                                <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                                    <span class="font-bold text-slate-400">{{ currencySymbol }}</span>
                                </div>
                                <input
                                    v-model="donation.amount"
                                    type="number"
                                    min="1"
                                    placeholder="Enter custom amount"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-50 py-4 pr-4 pl-10 font-bold text-slate-900 transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                />
                            </div>
                            <p v-if="errors.amount" class="mt-1 text-xs font-bold text-red-500">{{ errors.amount }}</p>
                        </div>

                        <!-- Personal Info -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Full Name</label>
                                <input
                                    v-model="donation.name"
                                    type="text"
                                    placeholder="John Doe"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-50 px-4 py-3 text-sm font-semibold transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                />
                                <p v-if="errors.name" class="mt-1 text-xs font-bold text-red-500">{{ errors.name }}</p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Phone</label>
                                <input
                                    v-model="donation.phone"
                                    type="tel"
                                    placeholder="017XXXXXXXX"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-50 px-4 py-3 text-sm font-semibold transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                />
                                <p v-if="errors.phone" class="mt-1 text-xs font-bold text-red-500">{{ errors.phone }}</p>
                            </div>
                        </div>

                        <!-- Anonymous Toggle -->
                        <label
                            class="group flex cursor-pointer items-center gap-3 rounded-2xl border border-brand-100 bg-brand-50/50 p-4 transition-all hover:bg-brand-50"
                        >
                            <div class="relative flex items-center">
                                <input
                                    type="checkbox"
                                    v-model="donation.is_anonymous"
                                    class="peer h-5 w-5 cursor-pointer appearance-none rounded-md border-2 border-brand-200 bg-white transition-all checked:border-brand-600 checked:bg-brand-600"
                                />
                                <Check
                                    class="pointer-events-none absolute left-0.5 h-4 w-4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                    stroke-width="4"
                                />
                            </div>
                            <span class="text-sm font-bold text-brand-900">Donate anonymously</span>
                        </label>

                        <!-- Payment Method Selection -->
                        <div>
                            <label class="mb-4 block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Payment Method</label>
                            <div v-if="paymentMethods.length" class="grid grid-cols-3 gap-3">
                                <button
                                    v-for="method in paymentMethods"
                                    :key="method.value"
                                    type="button"
                                    @click="donation.payment_method = method.value"
                                    :class="[
                                        'flex flex-col items-center justify-center rounded-2xl border-2 p-3 transition-all',
                                        donation.payment_method === method.value
                                            ? 'border-brand-600 bg-brand-50 text-brand-600'
                                            : 'border-slate-50 bg-slate-50 text-slate-400 hover:border-brand-200',
                                    ]"
                                >
                                    <Video v-if="method.value === 'stripe'" class="mb-1.5 h-5 w-5" />
                                    <Play v-if="method.value === 'paypal'" class="mb-1.5 h-5 w-5" />
                                    <Info v-if="method.value === 'bank'" class="mb-1.5 h-5 w-5" />
                                    <span class="text-[9px] font-black tracking-widest uppercase">{{ method.value }}</span>
                                </button>
                            </div>
                            <p v-if="errors.payment_method" class="mt-1 text-xs font-bold text-red-500">{{ errors.payment_method }}</p>
                        </div>

                        <!-- Bank Details / Notice -->
                        <div class="relative overflow-hidden rounded-[2rem] bg-slate-900 p-6 text-white">
                            <p class="mb-2 text-[10px] font-black tracking-[0.2em] text-brand-400 uppercase">
                                {{ isBankTransfer ? 'Bank Transfer Details' : 'Secure Checkout' }}
                            </p>
                            <div v-if="isBankTransfer" class="space-y-3">
                                <template v-if="bankAccounts.length > 1">
                                    <Swiper :slides-per-view="2.2" :space-between="10" class="overflow-visible!">
                                        <SwiperSlide v-for="(account, index) in bankAccounts as any[]" :key="index">
                                            <button
                                                type="button"
                                                @click="(donation as any).selected_bank_index = index"
                                                class="group w-full rounded-xl border p-3 text-left transition-all"
                                                :class="
                                                    (donation as any).selected_bank_index === index
                                                        ? 'border-brand-500 bg-brand-600'
                                                        : 'border-white/10 bg-white/5 hover:border-white/20'
                                                "
                                            >
                                                <p class="truncate text-[10px] font-bold text-white">{{ account.bank_name }}</p>
                                                <p class="mt-0.5 truncate text-[8px] text-white/60">{{ account.account_number }}</p>
                                            </button>
                                        </SwiperSlide>
                                    </Swiper>
                                </template>

                                <div class="space-y-1 text-xs leading-relaxed text-slate-300">
                                    <p v-if="selectedBank.bank_name">
                                        Bank: <span class="font-bold text-white">{{ selectedBank.bank_name }}</span>
                                    </p>
                                    <p v-if="selectedBank.account_name || selectedBank.bank_account_name">
                                        Account:
                                        <span class="font-bold text-white">{{ selectedBank.account_name || selectedBank.bank_account_name }}</span>
                                    </p>
                                    <p v-if="selectedBank.account_number || selectedBank.bank_account_number">
                                        A/C:
                                        <span class="font-bold text-white">{{
                                            selectedBank.account_number || selectedBank.bank_account_number
                                        }}</span>
                                    </p>
                                </div>
                            </div>
                            <p v-else class="text-[11px] leading-relaxed text-slate-300">
                                You will be redirected to secure {{ donation.payment_method }} checkout. Your donation will be automatically verified
                                once the payment is successful.
                            </p>
                        </div>

                        <!-- Manual Verification for Bank -->
                        <div v-if="isBankTransfer" class="space-y-4">
                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Transaction ID</label>
                                <input
                                    v-model="donation.transaction_id"
                                    type="text"
                                    placeholder="Enter bank reference"
                                    class="w-full rounded-2xl border-2 border-transparent bg-slate-50 px-4 py-3 font-mono text-xs font-bold transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                />
                                <p v-if="errors.transaction_id" class="mt-1 text-xs font-bold text-red-500">{{ errors.transaction_id }}</p>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Deposit Proof</label>
                                <label
                                    class="group flex h-24 w-full cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 transition-all hover:border-brand-400 hover:bg-brand-50"
                                >
                                    <input type="file" accept="image/*" class="hidden" @change="onFileChange" />
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white transition-transform group-hover:scale-110"
                                    >
                                        <Info class="h-4 w-4 text-brand-600" />
                                    </div>
                                    <span class="mt-2 text-[10px] font-bold tracking-widest text-slate-400 uppercase">
                                        {{ donation.screenshot ? donation.screenshot.name : 'Upload Screenshot' }}
                                    </span>
                                </label>
                                <p v-if="errors.screenshot" class="mt-1 text-xs font-bold text-red-500">{{ errors.screenshot }}</p>
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="mb-1.5 block text-[10px] font-black tracking-[0.2em] text-slate-400 uppercase">Personal Note</label>
                            <textarea
                                v-model="donation.message"
                                rows="2"
                                placeholder="Write a short message of support..."
                                class="w-full rounded-2xl border-2 border-transparent bg-slate-50 p-4 text-sm font-semibold transition-all outline-none focus:border-brand-500/20 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="border-t border-slate-50 bg-white px-8 py-6">
                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="-100 w-full rounded-2xl bg-brand-600 py-4 text-sm font-black tracking-widest text-white uppercase transition-all hover:-translate-y-0.5 hover:bg-brand-700 disabled:opacity-60"
                        >
                            {{ isSubmitting ? 'Processing...' : submitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Donors List Modal -->
        <div v-if="isDonorsModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="isDonorsModalOpen = false"></div>
            <div class="animate-in fade-in zoom-in relative w-full max-w-lg overflow-hidden rounded-[2.5rem] bg-white duration-300">
                <div class="relative bg-brand-600 px-8 py-8 text-white">
                    <button
                        type="button"
                        @click="isDonorsModalOpen = false"
                        class="absolute top-6 right-6 flex h-8 w-8 items-center justify-center rounded-full bg-white/10 transition-all hover:bg-white hover:text-brand-600"
                    >
                        <X class="h-4 w-4" />
                    </button>
                    <h2 class="text-xl font-black tracking-tight">Full Donor List</h2>
                    <p class="mt-1 text-[10px] font-black tracking-[0.2em] text-brand-100 uppercase">{{ donorCount }} Verified Gifts</p>
                </div>

                <div class="custom-scrollbar max-h-[60vh] overflow-y-auto px-8 py-6">
                    <div v-if="donors.length" class="space-y-6">
                        <div
                            v-for="donor in donors"
                            :key="donor.id"
                            class="flex items-center gap-4 rounded-3xl border border-slate-50 bg-slate-50/50 p-4"
                        >
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-2xl border border-brand-100 bg-white font-bold text-brand-600"
                            >
                                {{ initials(donor.name) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-slate-900">{{ donor.is_anonymous ? 'Anonymous' : donor.name }}</p>
                                <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">{{ timeAgo(donor.created_at) }}</p>
                            </div>
                            <span class="text-sm font-black text-brand-600">{{ formatAmount(donor.amount) }}</span>
                        </div>
                    </div>
                    <div v-else class="py-12 text-center text-xs font-bold tracking-widest text-slate-400 uppercase">No verified gifts yet</div>
                </div>
            </div>
        </div>
        <!-- Video Modal -->
        <div v-if="isVideoModalOpen" class="fixed inset-0 z-100 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-xl" @click="isVideoModalOpen = false"></div>
            <div class="animate-in fade-in zoom-in relative aspect-video w-full max-w-5xl overflow-hidden rounded-4xl bg-black duration-300">
                <button
                    @click="isVideoModalOpen = false"
                    class="absolute top-6 right-6 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition-all hover:bg-white hover:text-slate-900"
                >
                    <X class="h-6 w-6" />
                </button>
                <iframe
                    v-if="videoEmbedUrl"
                    :src="videoEmbedUrl"
                    class="h-full w-full"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </div>
        </div>

        <!-- Image Lightbox Modal -->
        <div v-if="isLightboxOpen" class="fixed inset-0 z-200 flex items-center justify-center p-4 md:p-12">
            <div class="absolute inset-0 bg-slate-950/95 backdrop-blur-xl" @click="isLightboxOpen = false"></div>
            <button
                @click="isLightboxOpen = false"
                class="absolute top-6 right-6 z-10 flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white transition-all hover:bg-brand-600 hover:text-white"
            >
                <X class="h-6 w-6" />
            </button>
            <div class="animate-in fade-in zoom-in relative max-h-full w-full max-w-7xl duration-300">
                <img :src="lightboxImage" alt="Lightbox Preview" class="mx-auto block max-h-[85vh] w-auto rounded-3xl object-contain" />
                <div class="mt-6 text-center">
                    <p class="text-sm font-bold tracking-widest text-white/60 uppercase">{{ campaign.title }}</p>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 12px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

:deep(.swiper-pagination-bullet) {
    background: white;
    opacity: 0.5;
    width: 8px;
    height: 8px;
}
:deep(.swiper-pagination-bullet-active) {
    background: var(--color-brand-600, #4f46e5);
    opacity: 1;
    width: 24px;
    border-radius: 4px;
}
</style>
