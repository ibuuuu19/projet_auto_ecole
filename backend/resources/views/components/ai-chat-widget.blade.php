<div x-data="aiChatWidget()" class="fixed bottom-6 right-6 z-50">
    <!-- Button -->
    <button @click="open=!open"
            class="w-14 h-14 rounded-full shadow-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xl">
        💬
    </button>

    <!-- Panel -->
    <div x-show="open" x-transition
         class="mt-4 w-96 max-w-[90vw] bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        
        <div class="p-4 font-black text-white bg-gradient-to-r from-indigo-600 to-purple-600 flex justify-between items-center">
            <span>Assistant IA</span>
            <button @click="open=false" class="text-white font-black">✕</button>
        </div>

        <div class="p-4 h-72 overflow-y-auto space-y-3 text-sm" x-ref="messages">
            <template x-for="m in messages" :key="m.id">
                <div :class="m.role==='user' ? 'text-right' : 'text-left'">
                    <div class="inline-block px-4 py-2 rounded-2xl"
                         :class="m.role==='user'
                                ? 'bg-indigo-600 text-white'
                                : 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100'">
                        <span x-text="m.text"></span>
                    </div>
                </div>
            </template>
        </div>

        <div class="p-3 border-t border-gray-200 dark:border-gray-700 flex gap-2">
            <input x-model="input"
                   @keydown.enter.prevent="send()"
                   placeholder="Écris ton message..."
                   class="flex-1 px-4 py-2 rounded-xl border dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100"/>
            <button @click="send()"
                    class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold">
                ➤
            </button>
        </div>
    </div>
</div>

<script>
function aiChatWidget(){
    return {
        open:false,
        input:'',
        messages:[
            {id:1, role:'ai', text:'Bonjour 👋 Je suis ton assistant IA. Pose-moi une question.'}
        ],
        async send(){
            if(!this.input.trim()) return;

            const userText = this.input;
            this.messages.push({id:Date.now(), role:'user', text:userText});
            this.input = '';

            const res = await fetch("{{ route('ai.chat') }}",{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({message:userText, context:'general'})
            });

            const data = await res.json();
            this.messages.push({id:Date.now()+1, role:'ai', text:data.answer || 'Erreur IA'});

            this.$nextTick(()=>{
                this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
            });
        }
    }
}
</script>
