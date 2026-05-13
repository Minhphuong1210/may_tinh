{{-- Floating Chatbot Widget --}}
<div id="chatbot-wrapper" style="position:fixed; bottom:20px; left:20px; z-index:9999; font-family:'Roboto',sans-serif;">
    {{-- Chat Button --}}
    <div id="chatbot-button" onclick="toggleChatbot()" style="width:60px; height:60px; background:var(--primary-color); border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; box-shadow:0 4px 15px rgba(0,0,0,0.3); transition:transform 0.3s;">
        <i class="fa fa-comments" style="color:#fff; font-size:28px;"></i>
        {{-- Notification dot --}}
        <div style="position:absolute; top:5px; right:5px; width:12px; height:12px; background:#e53e3e; border-radius:50%; border:2px solid #fff;"></div>
    </div>

    {{-- Chat Window --}}
    <div id="chatbot-window" style="display:none; position:absolute; bottom:80px; left:0; width:350px; height:500px; background:#fff; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.2); flex-direction:column; overflow:hidden; border:1px solid #eee;">
        {{-- Header --}}
        <div style="background:var(--primary-color); padding:20px; color:#fff; display:flex; align-items:center; justify-content:space-between;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:40px; height:40px; background:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                    <i class="fa fa-android" style="color:var(--primary-color); font-size:20px;"></i>
                </div>
                <div>
                    <div style="font-weight:700; font-size:16px;">Hỗ trợ Laptop World</div>
                    <div style="font-size:12px; opacity:0.8; display:flex; align-items:center; gap:4px;">
                        <span style="width:8px; height:8px; background:#48bb78; border-radius:50%;"></span> Trực tuyến
                    </div>
                </div>
            </div>
            <i class="fa fa-times" onclick="toggleChatbot()" style="cursor:pointer; font-size:18px; opacity:0.8;"></i>
        </div>

        {{-- Messages Area --}}
        <div id="chat-messages" style="flex:1; padding:20px; overflow-y:auto; background:#f8fafc; display:flex; flex-direction:column; gap:15px;">
            <div style="background:#fff; padding:12px 15px; border-radius:0 15px 15px 15px; max-width:85%; font-size:14px; line-height:1.5; box-shadow:0 2px 5px rgba(0,0,0,0.05); border:1px solid #edf2f7;">
                Chào bạn! Tôi có thể giúp gì cho bạn hôm nay? 😊
            </div>
        </div>

        {{-- Quick Actions --}}
        <div style="padding:10px 15px; display:flex; gap:8px; flex-wrap:wrap; border-top:1px solid #edf2f7; background:#fff;">
            <button onclick="sendQuickMsg('Tìm laptop gaming')" style="padding:6px 12px; border:1px solid var(--primary-color); border-radius:20px; background:none; color:var(--primary-color); font-size:12px; font-weight:600; cursor:pointer; transition:all 0.2s;">Laptop Gaming</button>
            <button onclick="sendQuickMsg('Chính sách bảo hành')" style="padding:6px 12px; border:1px solid var(--primary-color); border-radius:20px; background:none; color:var(--primary-color); font-size:12px; font-weight:600; cursor:pointer;">Bảo hành</button>
            <button onclick="sendQuickMsg('Khuyến mại hiện có')" style="padding:6px 12px; border:1px solid var(--primary-color); border-radius:20px; background:none; color:var(--primary-color); font-size:12px; font-weight:600; cursor:pointer;">Khuyến mại</button>
        </div>

        {{-- Input Area --}}
        <div style="padding:15px; background:#fff; border-top:1px solid #edf2f7; display:flex; gap:10px;">
            <input type="text" id="chat-input" placeholder="Nhập tin nhắn..." style="flex:1; border:1px solid #e2e8f0; border-radius:25px; padding:10px 20px; font-size:14px; outline:none; transition:border-color 0.2s;">
            <button onclick="sendMessage()" style="width:40px; height:40px; background:var(--primary-color); border:none; border-radius:50%; color:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                <i class="fa fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<style>
    #chatbot-window { transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55); transform: translateY(20px); opacity: 0; }
    #chatbot-window.open { display: flex !important; transform: translateY(0); opacity: 1; }
    #chatbot-button:hover { transform: scale(1.1); }
    #chat-input:focus { border-color: var(--primary-color); }
    #chat-messages::-webkit-scrollbar { width: 5px; }
    #chat-messages::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 10px; }
</style>

<script>
function toggleChatbot() {
    const win = document.getElementById('chatbot-window');
    win.classList.toggle('open');
}

function sendQuickMsg(msg) {
    document.getElementById('chat-input').value = msg;
    sendMessage();
}

function sendMessage() {
    const input = document.getElementById('chat-input');
    const text = input.value.trim();
    if (!text) return;

    appendMessage(text, 'user');
    input.value = '';

    fetch('/api/chatbot', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(data => {
        appendMessage(data.reply, 'bot');

        if (data.products && data.products.length) {
            renderProducts(data.products);
        }
    })
    .catch(() => {
        appendMessage('Có lỗi xảy ra, thử lại nhé!', 'bot');
    });
}

function appendMessage(text, side) {
    const chat = document.getElementById('chat-messages');
    const msg = document.createElement('div');
    msg.style.cssText = side === 'user' 
        ? "background:var(--primary-color); color:#fff; padding:12px 15px; border-radius:15px 15px 0 15px; max-width:85%; font-size:14px; align-self:flex-end; box-shadow:0 2px 5px rgba(0,0,0,0.1);"
        : "background:#fff; color:#333; padding:12px 15px; border-radius:0 15px 15px 15px; max-width:85%; font-size:14px; align-self:flex-start; box-shadow:0 2px 5px rgba(0,0,0,0.05); border:1px solid #edf2f7;";
    msg.textContent = text;
    chat.appendChild(msg);
    chat.scrollTop = chat.scrollHeight;
}

function renderProducts(products) {
    const chat = document.getElementById('chat-messages');

    let wrapper = document.createElement('div');
    wrapper.style.display = 'flex';
    wrapper.style.flexDirection = 'column';
    wrapper.style.gap = '10px';

    products.forEach(p => {
        let item = document.createElement('a'); 
        item.href = `/san-pham/${p.slug}`; 
        item.style.cssText = `
            display:flex;
            gap:10px;
            background:#fff;
            padding:10px;
            border-radius:10px;
            border:1px solid #eee;
            align-items:center;
        `;

        item.innerHTML = `
            <img src="/${p.thumbnail}" width="50" style="border-radius:6px;">
            <div>
                <div style="font-weight:600;">${p.name}</div>
                <div style="color:#e53935;">${Number(p.price).toLocaleString()}đ</div>
            </div>
        `;

        wrapper.appendChild(item);
    });

    chat.appendChild(wrapper);
    chat.scrollTop = chat.scrollHeight;
}

</script>
