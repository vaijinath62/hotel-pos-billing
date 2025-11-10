<?php $this->load->view('common/header'); ?>

<br>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                    <h4 class="m-b-10 text-dark"><i class="fa-solid fa-users"></i> Kitchen Orders</h4>
                    <div id="controls">
                        <button id="startButton" class="btn btn-primary btn-sm"><i class="fa-solid fa-play"></i> Start Updates</button>
                        <button id="stopButton" class="btn btn-danger btn-sm" style="display:none;"><i class="fa-regular fa-circle-stop"></i> Stop Updates</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">    
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <h4 class="text-info"><i class="fa-solid fa-users"></i> Order List</h4>  <hr>             
                <div id="orders"></div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('common/footer'); ?>

<script>
const baseUrl = "<?php echo base_url(); ?>";

let eventSource;

// Start and Stop buttons
const startButton = document.getElementById('startButton');
const stopButton = document.getElementById('stopButton');

let lastEventId = 0;
// Simple audio cue when new orders arrive
let __audioCtx = null;
let __lastBeep = 0;
let __audioUnlocked = false;
let __audioTag = null;
function __ensureAudioTag() {
    try {
        if (__audioTag) return __audioTag;
        // Short beep WAV (approx 200ms) as data URI
        const src = 'data:audio/wav;base64,UklGRmQAAABXQVZFZm10IBAAAAABAAEAESsAACJWAAACABYAZGF0YQAAAD///8AAP//AAD///8AAP//AAD9//8A+P//APn//wD9//8A////AP///wD///8A////APz//wD3//8A9P//APv//wD///8A////AP///wD///8A////APv//wD0//8A9///AP7//wD///8A////AP///wD///8A////AP7//wD6//8A9v//AP3//wD///8A////AP///wD///8A////AP3//wD2//8A+v//AP7//wD///8A////AP///wD///8A////APv//wD0//8A9///AP7//wD///8A////AP///wD///8A////AP7//wD6//8A9v//AP3//wD///8A////AP///wD///8A////AP3//wD2//8A+v//AP7//wD///8A';
        __audioTag = document.createElement('audio');
        __audioTag.src = src;
        __audioTag.preload = 'auto';
        __audioTag.style.display = 'none';
        __audioTag.volume = 1.0;
        document.body.appendChild(__audioTag);
        return __audioTag;
    } catch (e) { return null; }
}
function __initAudio() {
    try {
        if (__audioUnlocked) return;
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        if (!__audioCtx) { __audioCtx = new Ctx(); }
        if (__audioCtx.state === 'suspended') {
            __audioCtx.resume().then(function(){ __audioUnlocked = true; }).catch(function(){});
        } else {
            __audioUnlocked = true;
        }
        // Warm up HTML5 audio element (non-blocking)
        const tag = __ensureAudioTag();
        if (tag) { try { tag.load(); } catch (e) {} }
    } catch (e) {}
}
function playNewOrderSound() {
    try {
        const nowTs = Date.now();
        if (nowTs - __lastBeep < 400) return; // debounce rapid bursts
        __lastBeep = nowTs;
        // Try HTML5 audio first for broader autoplay tolerance
        const tag = __ensureAudioTag();
        if (tag) {
            try {
                tag.pause();
                try { tag.currentTime = 0; } catch (e) {}
                const pr = tag.play();
                if (pr && typeof pr.catch === 'function') {
                    pr.catch(function(err){ console.warn('Audio play blocked or failed:', err); });
                }
            } catch (e) { console.warn('Audio play error:', e); }
        }
        // Also attempt WebAudio beep
        if (!__audioCtx) {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (Ctx) { try { __audioCtx = new Ctx(); } catch (e) {} }
        }
        if (!__audioCtx) return;
        // Two-tone short beep for audibility
        const now = __audioCtx.currentTime;
        const tone = function(startTime, freq) {
            const osc = __audioCtx.createOscillator();
            const gain = __audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, startTime);
            // quick chirp down
            osc.frequency.exponentialRampToValueAtTime(Math.max(220, freq/1.7), startTime + 0.12);
            gain.gain.setValueAtTime(0.0001, startTime);
            gain.gain.exponentialRampToValueAtTime(0.28, startTime + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, startTime + 0.18);
            osc.connect(gain);
            gain.connect(__audioCtx.destination);
            osc.start(startTime);
            osc.stop(startTime + 0.2);
        };
        tone(now + 0.00, 1320);
        tone(now + 0.22, 880);
    } catch (e) { /* no-op */ }
}
// Format timestamp helper
function formatCreatedAt(ts) {
    if (!ts) return '';
    try {
        const d = new Date(ts);
        if (isNaN(d.getTime())) return String(ts);
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const wk = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'][d.getDay()];
        const dd = String(d.getDate()).padStart(2,'0');
        const mon = months[d.getMonth()];
        const yyyy = d.getFullYear();
        let hh = d.getHours();
        const mm = String(d.getMinutes()).padStart(2,'0');
        const ss = String(d.getSeconds()).padStart(2,'0');
        const ampm = hh >= 12 ? 'PM' : 'AM';
        hh = hh % 12; if (hh === 0) hh = 12;
        const hhStr = String(hh).padStart(2,'0');
        return wk + ', ' + dd + ' ' + mon + ' ' + yyyy + ' ' + hhStr + ':' + mm + ':' + ss + ' ' + ampm;
    } catch (e) {
        return String(ts);
    }
}
// Function to establish SSE connection
function connectToSSE() {
    if (eventSource) return;
    eventSource = new EventSource(`${baseUrl}index.php/home/kitchen_updates?last_id=${lastEventId}`);

    eventSource.addEventListener('orders', (event) => {
        try {
            if (event.lastEventId) { lastEventId = parseInt(event.lastEventId) || lastEventId; }
            const orders = JSON.parse(event.data);
            appendOrders(orders);
        } catch (e) { console.error(e); }
    });

    eventSource.onmessage = (event) => {
        // Heartbeats are ignored
    };

    eventSource.onerror = () => {
        console.error('SSE connection lost. Reconnecting in 2s...');
        stopSSE();
        setTimeout(connectToSSE, 2000);
    };

    console.log('SSE connection started.');
}

// Function to stop SSE connection
function stopSSE() {
    if (eventSource) {
        eventSource.close();
        eventSource = null;
        console.log('SSE connection stopped.');
    }
}

// Function to update orders on the page
function appendOrders(orders) {
    const container = document.getElementById('orders');
    orders.forEach(order => {
        const el = document.createElement('div');
        el.classList.add('order');
        const orderId = order.id || order.order_id || order.kot_id || order.item_id || order.temp_id;
        const isReady = (order.ready_status == 1 || String(order.status||'').toLowerCase() === 'ready');
        const rowReadyStyle = isReady ? ' background:#e6ffed; border-color:#16a34a;' : '';
        el.innerHTML = `
            <div class="row" data-order-id="${orderId || ''}" style="border: solid 1px darkcyan; padding: 10px; margin-bottom: 10px;${rowReadyStyle}">
                <div class="mr-5"><p style="margin-bottom: 0px;"><strong>Table No.</strong><br> ${order.table_name} - ${order.table_category}</p></div>
                <div class="mr-5"><p style="margin-bottom: 0px;"><strong>Menu Name</strong><br> <span style="display:inline-block; padding:4px 10px; border-radius:10px; background:#0f172a; color:#ffffff; font-weight:700; font-size:16px;">${order.menu_name}</span></p></div>
                <div class="mr-5"><p style="margin-bottom: 0px;"><strong>Note</strong><br> ${order.note ? order.note : ''}</p></div>
                <div class="mr-5"><p style="margin-bottom: 0px;"><strong>Added By</strong><br> ${order.user_name || ('User #' + (order.added_by || ''))}</p></div>
                <div class="mr-5"><p style="margin-bottom: 0px;"><strong>Ordered At</strong><br> ${formatCreatedAt(order.created_at || order.created_time || order.created || order.time)}</p></div>
                <div class="ml-auto"><button class="btn btn-success btn-sm" ${(!orderId || isReady) ? 'disabled' : ''} onclick="markOrderReady('${orderId || ''}', this)"><i class="fa-solid fa-check"></i> Ready</button></div>
            </div>`;
        if (container.firstChild) {
            container.insertBefore(el, container.firstChild);
        } else {
            container.appendChild(el);
        }
    });
    if (orders && orders.length) {
        playNewOrderSound();
    }
}


// Attach event listeners to buttons
startButton.addEventListener('click', () => {
    connectToSSE(); // Start SSE
    startButton.style.display = 'none'; // Hide the Start button
    stopButton.style.display = 'block'; // Show the Stop button
    // no explicit user-interaction requirement for sound
});

stopButton.addEventListener('click', () => {
    stopSSE(); // Stop SSE
    startButton.style.display = 'block'; // Show the Start button
    stopButton.style.display = 'none'; // Hide the Stop button
});


// Mark order as ready (keep in list; recolor row)
function markOrderReady(orderId, btn) {
    try {
        if (!orderId) return;
        const row = btn ? btn.closest('.row') : null;
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Ready'; }
        const body = 'id=' + encodeURIComponent(orderId);
        csrfFetch('<?= site_url('home/kitchen_ready') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body
        })
        .then(async (r) => {
            const text = await r.text();
            let d;
            try { d = JSON.parse(text); } catch (e) { d = { success: /^(1|ok|true)$/i.test((text||'').trim()) }; }
            if (d && d.success) {
                if (row) { row.style.background = '#e6ffed'; row.style.borderColor = '#16a34a'; }
                if (btn) { btn.innerHTML = '<i class="fa-solid fa-check"></i> Ready'; }
            } else {
                if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-check"></i> Ready'; }
                console.error('Kitchen ready response:', text);
                alert('Failed to update order status.');
            }
        })
        .catch((err) => {
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-check"></i> Ready'; }
            console.error('Kitchen ready error:', err);
            alert('Error updating order status.');
        });
    } catch (e) {}
}


window.addEventListener('beforeunload', () => {
    if (eventSource) {
        eventSource.close();
        console.log('SSE connection closed before page unload.');
    }
});

// Auto start on page load
document.addEventListener('DOMContentLoaded', () => {
    connectToSSE();
    startButton.style.display = 'none';
    stopButton.style.display = 'block';
});

</script>
