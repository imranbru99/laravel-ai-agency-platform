@extends('layouts.app', ['title' => __('site.nav.demos')])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8" x-data="aiDemos()">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div class="max-w-2xl">
            <p class="text-xs font-bold tracking-widest uppercase" style="color: var(--brand-accent);">Guarded Live Sandbox</p>
            <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('site.nav.demos') }}</h1>
            <p class="mt-3 text-base text-slate-600 dark:text-slate-400">Try our RAG Knowledge Chatbot, Vision OCR Document Extractor, and Bilingual Text Summarizer — protected by prompt-injection filtering, per-IP rate limits, and a daily spend cap.</p>
        </div>
        <div class="card-surface px-4 py-3 text-xs">
            <p><strong>Provider:</strong> {{ strtoupper($activeProvider) }} ({{ $isConfigured ? 'Active' : 'API Key Not Set in Admin' }})</p>
            <p class="mt-0.5 text-slate-500">Rate Limit: {{ $rateLimitPerMin }} req/min &middot; Daily Budget Left: ${{ number_format($remainingUsd, 2) }} / ${{ number_format($dailyCapUsd, 2) }}</p>
        </div>
    </div>

    {{-- Demo Tabs --}}
    <div class="mt-8 inline-flex flex-wrap gap-1 rounded-xl border border-slate-200 bg-slate-100 p-1 dark:border-slate-800 dark:bg-slate-900" role="tablist">
        <button type="button" @click="tab = 'chat'" :aria-selected="tab === 'chat'" class="rounded-lg px-4 py-2 text-sm font-semibold" :class="tab === 'chat' ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-800 dark:text-white' : 'text-slate-600 dark:text-slate-400'">1. RAG Knowledge Chatbot</button>
        <button type="button" @click="tab = 'summary'" :aria-selected="tab === 'summary'" class="rounded-lg px-4 py-2 text-sm font-semibold" :class="tab === 'summary' ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-800 dark:text-white' : 'text-slate-600 dark:text-slate-400'">2. Text Summarizer (EN / BN)</button>
        <button type="button" @click="tab = 'ocr'" :aria-selected="tab === 'ocr'" class="rounded-lg px-4 py-2 text-sm font-semibold" :class="tab === 'ocr' ? 'bg-white text-slate-900 shadow-xs dark:bg-slate-800 dark:text-white' : 'text-slate-600 dark:text-slate-400'">3. Document OCR Extractor</button>
    </div>

    {{-- Tab 1: Chatbot --}}
    <div x-show="tab === 'chat'" class="card-surface mt-6 p-6">
        <div class="h-80 space-y-3 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
            <template x-for="(msg, idx) in messages" :key="idx">
                <div class="flex" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm whitespace-pre-wrap" :class="msg.role === 'user' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-white text-slate-800 border border-slate-200 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-800'">
                        <p x-text="msg.content"></p>
                        <template x-if="msg.sources && msg.sources.length">
                            <p class="mt-2 text-[11px] opacity-70">KB Sources: <span x-text="msg.sources.join(', ')"></span></p>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <p x-show="chatError" x-text="chatError" class="mt-3 text-xs font-semibold text-rose-600"></p>

        <form @submit.prevent="sendChat" class="mt-4 flex gap-3">
            <input type="text" x-model="chatInput" required placeholder="Ask about our RAG, Bangla NLP, on-premise deployment, or security..." class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
            <button type="submit" :disabled="chatLoading" class="btn-primary shrink-0" x-text="chatLoading ? 'Thinking...' : 'Send'"></button>
        </form>
    </div>

    {{-- Tab 2: Summarizer --}}
    <div x-show="tab === 'summary'" x-cloak class="card-surface mt-6 p-6 space-y-4">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold">Paste Report, Policy, or Meeting Notes (min 30 chars, max 4000)</label>
                <textarea x-model="summaryText" rows="6" placeholder="Paste text to summarize..." class="mt-1 w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950"></textarea>
            </div>
            <div class="space-y-3">
                <label class="block text-xs font-semibold">Output Format</label>
                <select x-model="summaryStyle" class="w-full rounded-xl border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <option value="bullets">Key Bullet Points (English)</option>
                    <option value="executive">Executive Summary + Risks</option>
                    <option value="bangla">Bangla Summary (বাংলা)</option>
                </select>
                <button type="button" @click="runSummary" :disabled="summaryLoading" class="btn-primary w-full" x-text="summaryLoading ? 'Summarizing...' : 'Generate Summary'"></button>
            </div>
        </div>
        <p x-show="summaryError" x-text="summaryError" class="text-xs font-semibold text-rose-600"></p>
        <div x-show="summaryResult" class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm whitespace-pre-wrap dark:border-slate-800 dark:bg-slate-950" x-text="summaryResult"></div>
    </div>

    {{-- Tab 3: OCR --}}
    <div x-show="tab === 'ocr'" x-cloak class="card-surface mt-6 p-6 space-y-4">
        <p class="text-sm text-slate-600 dark:text-slate-400">Upload a sample invoice, receipt, or printed form image (JPG, PNG, WEBP — max 4MB). Do not upload sensitive personal/NID documents to the public demo.</p>
        <form @submit.prevent="runOcr" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <input type="file" x-ref="ocrFile" accept=".jpg,.jpeg,.png,.webp" required class="w-full rounded-xl border border-dashed border-slate-300 p-3 text-xs dark:border-slate-700">
            <button type="submit" :disabled="ocrLoading" class="btn-primary shrink-0" x-text="ocrLoading ? 'Extracting...' : 'Extract Fields (OCR)'"></button>
        </form>
        <p x-show="ocrError" x-text="ocrError" class="text-xs font-semibold text-rose-600"></p>
        <pre x-show="ocrResult" class="overflow-x-auto rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs dark:border-slate-800 dark:bg-slate-950" x-text="ocrResult"></pre>
    </div>
</section>
@endsection

@push('scripts')
<script>
function aiDemos() {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    return {
        tab: 'chat',
        sessionId: '',
        chatInput: '',
        chatLoading: false,
        chatError: '',
        messages: [
            { role: 'assistant', content: 'Hello! Ask me about our 48 AI services, Bangla NLP, on-premise LLM deployments, security guardrails, or how to start a PoC.' }
        ],
        summaryText: '',
        summaryStyle: 'bullets',
        summaryLoading: false,
        summaryError: '',
        summaryResult: '',
        ocrLoading: false,
        ocrError: '',
        ocrResult: '',
        async sendChat() {
            if (!this.chatInput.trim()) return;
            this.chatError = '';
            const text = this.chatInput.trim();
            this.messages.push({ role: 'user', content: text });
            this.chatInput = '';
            this.chatLoading = true;
            try {
                const res = await fetch('{{ route("demos.chat") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ message: text, session_id: this.sessionId || null })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.error || data.message || 'Request failed');
                this.sessionId = data.session_id;
                this.messages.push({ role: 'assistant', content: data.reply, sources: data.sources || [] });
            } catch (e) {
                this.chatError = e.message;
            } finally {
                this.chatLoading = false;
            }
        },
        async runSummary() {
            this.summaryError = '';
            this.summaryResult = '';
            this.summaryLoading = true;
            try {
                const res = await fetch('{{ route("demos.summarize") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ text: this.summaryText, style: this.summaryStyle })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.error || data.message || 'Summarization failed');
                this.summaryResult = data.summary;
            } catch (e) {
                this.summaryError = e.message;
            } finally {
                this.summaryLoading = false;
            }
        },
        async runOcr() {
            this.ocrError = '';
            this.ocrResult = '';
            const file = this.$refs.ocrFile.files[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('document', file);
            this.ocrLoading = true;
            try {
                const res = await fetch('{{ route("demos.ocr") }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.error || data.message || 'OCR failed');
                this.ocrResult = data.extracted;
            } catch (e) {
                this.ocrError = e.message;
            } finally {
                this.ocrLoading = false;
            }
        }
    };
}
</script>
@endpush
