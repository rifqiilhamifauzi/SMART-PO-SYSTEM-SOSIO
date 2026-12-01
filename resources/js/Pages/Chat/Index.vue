<script setup>
import { ref, onMounted, onUnmounted, nextTick, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import {
    MessageSquare,
    Store,
    Send,
    User,
    Check,
    CheckCheck,
    Clock,
    Search,
    ArrowLeft
} from 'lucide-vue-next';
import axios from 'axios';

const props = defineProps({
    conversations: {
        type: Array,
        default: () => [],
    },
    activeConversation: {
        type: Object,
        default: null,
    },
    messages: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);

const messageList = ref([...props.messages]);
const newMessage = ref('');
const isSending = ref(false);
const chatContainer = ref(null);
const searchFilter = ref('');
let pollInterval = null;

const filteredConversations = computed(() => {
    if (!searchFilter.value) {
        return props.conversations;
    }
    const q = searchFilter.value.toLowerCase();
    return props.conversations.filter(c => {
        const storeName = c.store?.name?.toLowerCase() || '';
        const otherPerson = (c.buyer_id === currentUser.value.id ? c.seller?.name : c.buyer?.name)?.toLowerCase() || '';
        return storeName.includes(q) || otherPerson.includes(q);
    });
});

const scrollToBottom = () => {
    nextTick(() => {
        if (chatContainer.value) {
            chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
        }
    });
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || !props.activeConversation || isSending.value) {
        return;
    }

    const text = newMessage.value.trim();
    newMessage.value = '';
    isSending.value = true;

    try {
        const response = await axios.post(route('chat.send', props.activeConversation.id), {
            message: text,
        });

        if (response.data && response.data.message) {
            messageList.value.push(response.data.message);
            scrollToBottom();
        }
    } catch (err) {
        console.error('Failed to send message', err);
    } finally {
        isSending.value = false;
    }
};

const pollMessages = async () => {
    if (!props.activeConversation) return;

    const lastId = messageList.value.length > 0
        ? messageList.value[messageList.value.length - 1].id
        : 0;

    try {
        const response = await axios.get(route('chat.poll', props.activeConversation.id), {
            params: { after_id: lastId },
        });

        if (response.data?.messages?.length > 0) {
            messageList.value.push(...response.data.messages);
            scrollToBottom();
        }
    } catch (e) {
        // silent fail on poll error
    }
};

onMounted(() => {
    scrollToBottom();
    if (props.activeConversation) {
        pollInterval = setInterval(pollMessages, 3000);
    }
});

onUnmounted(() => {
    if (pollInterval) {
        clearInterval(pollInterval);
    }
});
</script>

<template>
    <AppLayout title="Percakapan & Chat Penjual - Smart PO">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden h-[calc(100vh-180px)] min-h-[500px] flex flex-col md:flex-row">
                <!-- Left: Conversations List -->
                <div
                    :class="[
                        'w-full md:w-80 lg:w-96 border-r border-slate-200 flex flex-col shrink-0',
                        activeConversation ? 'hidden md:flex' : 'flex'
                    ]"
                >
                    <!-- Search Header -->
                    <div class="p-4 border-b border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <h2 class="font-extrabold text-base text-slate-900 tracking-tight flex items-center gap-2">
                                <MessageSquare class="w-5 h-5 text-emerald-700" />
                                Chat & Pesan
                            </h2>
                            <span class="text-[11px] font-semibold text-slate-400">
                                {{ conversations.length }} Percakapan
                            </span>
                        </div>

                        <div class="relative">
                            <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                            <input
                                v-model="searchFilter"
                                type="text"
                                placeholder="Cari nama toko atau pembeli..."
                                class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                            />
                        </div>
                    </div>

                    <!-- Conversation items list -->
                    <div class="flex-1 overflow-y-auto divide-y divide-slate-100">
                        <template v-if="filteredConversations.length > 0">
                            <Link
                                v-for="conv in filteredConversations"
                                :key="conv.id"
                                :href="route('chat.show', conv.id)"
                                :class="[
                                    'p-4 flex items-start gap-3 transition-colors block text-left',
                                    activeConversation && activeConversation.id === conv.id
                                        ? 'bg-emerald-50/70 border-l-4 border-emerald-700'
                                        : 'hover:bg-slate-50'
                                ]"
                            >
                                <div class="w-11 h-11 rounded-2xl bg-emerald-700 text-white font-bold flex items-center justify-center text-sm shrink-0 shadow-sm">
                                    {{ conv.store?.name?.substring(0, 1) || 'T' }}
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-bold text-xs text-slate-900 truncate">
                                            {{ conv.store?.name }}
                                        </h4>
                                        <span class="text-[10px] text-slate-400 shrink-0">
                                            {{ conv.last_message_at ? new Date(conv.last_message_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '' }}
                                        </span>
                                    </div>

                                    <p class="text-[11px] text-slate-400 truncate mt-0.5">
                                        {{ conv.buyer_id === currentUser.id ? 'Pemilik Toko' : `Pembeli: ${conv.buyer?.name}` }}
                                    </p>

                                    <p class="text-xs text-slate-600 truncate mt-1">
                                        {{ conv.last_message || 'Belum ada percakapan.' }}
                                    </p>
                                </div>

                                <span
                                    v-if="conv.unread_count > 0"
                                    class="w-5 h-5 rounded-full bg-emerald-600 text-white text-[10px] font-bold flex items-center justify-center shrink-0"
                                >
                                    {{ conv.unread_count }}
                                </span>
                            </Link>
                        </template>

                        <div v-else class="p-8 text-center text-xs text-slate-400">
                            Belum ada percakapan. Mulai percakapan melalui halaman toko atau detail pesanan.
                        </div>
                    </div>
                </div>

                <!-- Right: Active Chat Window -->
                <div
                    v-if="activeConversation"
                    class="flex-1 flex flex-col h-full bg-slate-50/50"
                >
                    <!-- Chat Header -->
                    <div class="p-4 bg-white border-b border-slate-200 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <Link :href="route('chat.index')" class="p-1 text-slate-400 hover:text-slate-700 md:hidden">
                                <ArrowLeft class="w-5 h-5" />
                            </Link>

                            <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                                {{ activeConversation.store?.name?.substring(0, 1) }}
                            </div>

                            <div>
                                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                                    {{ activeConversation.store?.name }}
                                </h3>
                                <p class="text-[11px] text-slate-500">
                                    {{ activeConversation.store?.campus_location?.name || activeConversation.store?.booth_number || 'Stand Kampus UIN' }}
                                    &bull; Lawan bicara:
                                    <span class="font-semibold text-slate-700">
                                        {{ activeConversation.buyer_id === currentUser.id ? activeConversation.seller?.name : activeConversation.buyer?.name }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <Link
                            :href="route('marketplace.store', activeConversation.store?.slug || '')"
                            class="text-xs text-emerald-700 hover:text-emerald-800 font-semibold flex items-center gap-1"
                        >
                            <Store class="w-3.5 h-3.5" />
                            Kunjungi Toko
                        </Link>
                    </div>

                    <!-- Messages Thread Container -->
                    <div ref="chatContainer" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-3">
                        <div
                            v-for="msg in messageList"
                            :key="msg.id"
                            :class="[
                                'flex items-end gap-2 max-w-[80%]',
                                msg.sender_id === currentUser.id ? 'ml-auto flex-row-reverse' : 'mr-auto'
                            ]"
                        >
                            <!-- Sender Avatar -->
                            <div
                                :class="[
                                    'w-7 h-7 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0 shadow-sm',
                                    msg.sender_id === currentUser.id ? 'bg-emerald-800 text-white' : 'bg-white border border-slate-200 text-slate-700'
                                ]"
                            >
                                {{ msg.sender?.name?.substring(0, 1) || 'U' }}
                            </div>

                            <!-- Bubble Message -->
                            <div
                                :class="[
                                    'p-3.5 rounded-2xl text-xs space-y-1 shadow-sm leading-relaxed',
                                    msg.sender_id === currentUser.id
                                        ? 'bg-emerald-700 text-white rounded-br-none'
                                        : 'bg-white text-slate-800 border border-slate-200/80 rounded-bl-none'
                                ]"
                            >
                                <p class="whitespace-pre-line">{{ msg.message }}</p>
                                <div
                                    :class="[
                                        'text-[9px] flex items-center justify-end gap-1',
                                        msg.sender_id === currentUser.id ? 'text-emerald-200' : 'text-slate-400'
                                    ]"
                                >
                                    <span>{{ new Date(msg.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}</span>
                                    <CheckCheck v-if="msg.sender_id === currentUser.id" class="w-3 h-3" />
                                </div>
                            </div>
                        </div>

                        <div v-if="messageList.length === 0" class="text-center py-16 text-xs text-slate-400">
                            Mulai percakapan dengan penjual atau pembeli ini sekarang.
                        </div>
                    </div>

                    <!-- Chat Input Field -->
                    <div class="p-3 bg-white border-t border-slate-200">
                        <form @submit.prevent="sendMessage" class="flex items-center gap-2">
                            <input
                                v-model="newMessage"
                                type="text"
                                placeholder="Ketik pesan Anda... (tekan Enter untuk mengirim)"
                                class="flex-1 text-xs rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"
                            />
                            <button
                                type="submit"
                                :disabled="!newMessage.trim() || isSending"
                                class="p-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl shadow-sm transition-colors disabled:opacity-40"
                            >
                                <Send class="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Empty Chat Window (No conversation selected) -->
                <div v-else class="hidden md:flex flex-1 items-center justify-center p-8 text-center text-slate-400">
                    <div>
                        <div class="w-16 h-16 rounded-3xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-3">
                            <MessageSquare class="w-8 h-8" />
                        </div>
                        <h3 class="font-bold text-sm text-slate-800">Pilih Percakapan</h3>
                        <p class="text-xs text-slate-400 mt-1 max-w-xs">
                            Pilih salah satu percakapan di sebelah kiri untuk melihat pesan atau hubungi kios toko melalui halaman marketplace.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

