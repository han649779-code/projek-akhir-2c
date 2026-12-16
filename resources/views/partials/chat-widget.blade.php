<style>
#fr-chat-launch{position:fixed;right:24px;bottom:24px;z-index:9998;border:0;border-radius:999px;background:#237a45;color:#fff;padding:14px 19px;font-weight:700;box-shadow:0 8px 24px #174d3540;cursor:pointer}
#fr-chat-panel{display:none;position:fixed;right:24px;bottom:84px;width:min(370px,calc(100vw - 28px));height:490px;max-height:calc(100vh - 115px);z-index:9999;background:#fff;border:1px solid #dce8df;border-radius:16px;box-shadow:0 15px 45px #102c1d30;overflow:hidden;font:14px Arial,sans-serif;color:#26352b}
#fr-chat-panel.open{display:flex;flex-direction:column}#fr-chat-head{padding:14px 16px;background:#174d35;color:#fff;display:flex;justify-content:space-between;align-items:center}
#fr-chat-head button{background:transparent;border:0;color:#fff;font-size:22px;cursor:pointer}#fr-chat-content{padding:12px;overflow:auto;flex:1;background:#f6f9f6}
.fr-chat-row{padding:10px;background:#fff;border:1px solid #e4ece5;border-radius:10px;margin-bottom:8px;cursor:pointer;text-align:left;width:100%;color:#26352b}.fr-chat-row small{display:block;color:#7a887e;margin-top:4px}
#fr-chat-thread{display:none;flex:1;min-height:0;flex-direction:column}#fr-chat-messages{flex:1;overflow:auto;padding:12px;background:#f6f9f6}.fr-msg{max-width:85%;padding:9px 11px;border-radius:12px;margin:7px 0;background:#fff;box-shadow:0 1px 3px #0000000c;overflow-wrap:anywhere}.fr-msg.mine{margin-left:auto;background:#dff1e3}.fr-msg time{display:block;font-size:10px;color:#718075;margin-top:4px;text-align:right}
#fr-chat-form{display:flex;gap:7px;padding:10px;border-top:1px solid #e4ece5}#fr-chat-form input{min-width:0;flex:1;padding:10px;border:1px solid #d6e1d8;border-radius:9px}#fr-chat-form button,#fr-chat-back{border:0;border-radius:9px;background:#237a45;color:white;padding:10px 13px;cursor:pointer}#fr-chat-back{margin:10px 12px 0;background:#e8f2ea;color:#174d35}#fr-chat-start{display:flex;gap:7px;margin-bottom:12px}#fr-chat-start select{flex:1;min-width:0;padding:9px;border:1px solid #d6e1d8;border-radius:9px}#fr-chat-note{padding:12px;color:#657368;font-size:13px}
</style>
<button id="fr-chat-launch" type="button">💬 Chat</button>
<div id="fr-chat-panel" aria-label="FoodRescue Chat">
    <div id="fr-chat-head"><strong>💬 FoodRescue Chat</strong><button type="button" id="fr-chat-close" aria-label="Tutup">×</button></div>
    @auth
        <div id="fr-chat-content">
            <div id="fr-chat-start"><select id="fr-chat-merchant"><option value="">Pilih merchant untuk chat</option></select><button id="fr-chat-new" type="button">Chat</button></div>
            <strong>Percakapan</strong><div id="fr-chat-list" style="margin-top:9px"></div>
        </div>
        <div id="fr-chat-thread">
            <button id="fr-chat-back" type="button">← Semua percakapan</button>
            <div id="fr-chat-messages"></div>
            <form id="fr-chat-form"><input id="fr-chat-input" maxlength="2000" placeholder="Tulis pesan..." autocomplete="off" required><button type="submit">Kirim</button></form>
        </div>
    @else
        <div id="fr-chat-note">Silakan login terlebih dahulu untuk mengirim pesan kepada merchant.<p><a href="{{ route('login') }}">Login sekarang</a></p></div>
    @endauth
</div>
<script>
(() => {
 const launch=document.getElementById('fr-chat-launch'), panel=document.getElementById('fr-chat-panel');
 if(!launch||!panel)return;
 launch.addEventListener('click',()=>{panel.classList.toggle('open'); if(panel.classList.contains('open') && window.frChatLoadList) window.frChatLoadList();});
 document.getElementById('fr-chat-close').addEventListener('click',()=>panel.classList.remove('open'));
 @auth
 const csrf=document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());
 const list=document.getElementById('fr-chat-list'), select=document.getElementById('fr-chat-merchant'), thread=document.getElementById('fr-chat-thread'), content=document.getElementById('fr-chat-content'), messages=document.getElementById('fr-chat-messages');
 let active=null, poll=null, lastMessage=0;
 const request=async(url,options={})=>{const response=await fetch(url,{...options,headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf,'Content-Type':'application/json',...(options.headers||{})}});const data=await response.json().catch(()=>({}));if(!response.ok)throw new Error(data.message||'Permintaan gagal');return data;};
 const loadMerchants=async()=>{try{const rows=await request(@json(route('chat.merchants')));select.innerHTML='<option value="">Pilih merchant untuk chat</option>'+rows.map(x=>`<option value="${x.id}">${escapeHtml(x.name)}</option>`).join('');}catch(e){console.error(e)}};
 const escapeHtml=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
 window.frChatLoadList=async()=>{try{const rows=await request(@json(route('chat.conversations')));list.innerHTML=rows.length?rows.map(x=>`<button class="fr-chat-row" data-id="${x.id}"><strong>${escapeHtml(x.title)}</strong><small>${escapeHtml(x.last_message)}</small></button>`).join(''):'<p style="color:#748176">Belum ada percakapan. Pilih merchant di atas untuk memulai chat.</p>';list.querySelectorAll('[data-id]').forEach(b=>b.addEventListener('click',()=>openThread(Number(b.dataset.id))));}catch(e){list.textContent=e.message;}};
 const renderMessages=rows=>{messages.innerHTML=rows.map(m=>`<div class="fr-msg ${Number(m.sender_id)===Number(@json(auth()->id()))?'mine':''}">${escapeHtml(m.body)}<time>${escapeHtml(m.created_at)}</time></div>`).join('');messages.scrollTop=messages.scrollHeight;};
 const loadMessages=async()=>{if(!active)return;try{const rows=await request(`/chat/conversations/${active}/messages`);renderMessages(rows);lastMessage=rows.length?rows[rows.length-1].id:0;}catch(e){console.error(e)}};
 const openThread=async(id)=>{active=id;content.style.display='none';thread.style.display='flex';await loadMessages();clearInterval(poll);poll=setInterval(loadMessages,4000);};
 document.getElementById('fr-chat-new').addEventListener('click',async()=>{if(!select.value){alert('Pilih merchant terlebih dahulu.');return;}try{const row=await request(@json(route('chat.start')),{method:'POST',body:JSON.stringify({merchant_id:Number(select.value)})});await window.frChatLoadList();openThread(row.id);}catch(e){alert(e.message)}});
 document.getElementById('fr-chat-back').addEventListener('click',()=>{clearInterval(poll);active=null;thread.style.display='none';content.style.display='block';window.frChatLoadList();});
 document.getElementById('fr-chat-form').addEventListener('submit',async e=>{e.preventDefault();const input=document.getElementById('fr-chat-input');const body=input.value.trim();if(!body||!active)return;try{await request(`/chat/conversations/${active}/messages`,{method:'POST',body:JSON.stringify({body})});input.value='';await loadMessages();}catch(err){alert(err.message)}});
 loadMerchants();
 @endauth
})();
</script>
