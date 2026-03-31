{{-- Accessibility Widget --}}
<div id="accessibility-wrapper" style="position: fixed; left: 0; top: 40%; z-index: 9999; display: flex; align-items: flex-start;">

    {{-- MOBILE: tab tipis (hidden di desktop) --}}
    <div id="acc-tab" onclick="openMenu()"
        style="width: 15px; height: 60px; background: #0056b3; border-radius: 0 10px 10px 0;
               cursor: pointer; display: none; align-items: center; justify-content: center;
               box-shadow: 2px 0 5px rgba(0,0,0,0.2); transition: width 0.3s ease;">
        <span style="color: white; font-size: 10px;">&#9658;</span>
    </div>

    {{-- MENU: tombol kursi roda + panel --}}
    <div id="acc-container" style="display: none; align-items: flex-start;">
        <button onclick="closeMenu()"
            style="background: #0056b3; color: white; border: none; padding: 12px;
                   border-radius: 0 8px 8px 0; cursor: pointer; display: flex;
                   align-items: center; justify-content: center;">
            <img src="{{ asset('assets-fe/images-new/anri/disability.png') }}" width="25" style="filter: invert(1);">
        </button>
        <div id="accessibility-menu"
            style="background: white; border: 1px solid #ccc; width: 220px;
                   box-shadow: 5px 0 15px rgba(0,0,0,0.15); border-radius: 0 8px 8px 0;
                   overflow: hidden; margin-left: 5px;">
            <div style="padding: 12px; background: #f8f9fa; border-bottom: 1px solid #eee;
                        font-weight: bold; color: #333; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 14px;">Aksesibilitas</span>
                <span onclick="closeMenu()" style="cursor: pointer; font-size: 20px; line-height: 1;">&times;</span>
            </div>
            <ul style="list-style: none; margin: 0; padding: 0; max-height: 350px; overflow-y: auto;">
                <li onclick="accAction('speech')"    class="acc-item"><span class="acc-icon">🔊</span> Mode Suara</li>
                <li onclick="accAction('zoom-in')"   class="acc-item"><span class="acc-icon">➕</span> Perbesar Text</li>
                <li onclick="accAction('zoom-out')"  class="acc-item"><span class="acc-icon">➖</span> Perkecil Text</li>
                <li onclick="accAction('grayscale')" class="acc-item"><span class="acc-icon">🏁</span> Grayscale</li>
                <li onclick="accAction('invert')"    class="acc-item"><span class="acc-icon">◑</span> Invert Warna</li>
                <li onclick="accAction('underline')" class="acc-item"><span class="acc-icon">🔗</span> Garis Bawah</li>
                <li onclick="accAction('reset')"     class="acc-item" style="border-top: 1px solid #eee; background: #fff5f5;">
                    <span class="acc-icon">🔄</span> Reset Semua
                </li>
            </ul>
        </div>
    </div>

    {{-- DESKTOP: ikon kursi roda langsung keliatan --}}
    <button id="acc-btn-desktop" onclick="openMenu()"
        style="display: flex; width: 44px; height: 44px; background: #0056b3; border: none;
               border-radius: 0 10px 10px 0; cursor: pointer; align-items: center;
               justify-content: center; box-shadow: 2px 0 5px rgba(0,0,0,0.2); padding: 0;"
        title="Aksesibilitas" aria-label="Buka menu aksesibilitas">
        <img src="{{ asset('assets-fe/images-new/anri/disability.png') }}" width="25" style="filter: invert(1);">
    </button>

</div>

<style>
    .acc-item {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        display: flex;
        align-items: center;
        font-size: 13px;
    }
    .acc-item:hover { background: #f0f7ff; }
    .acc-icon { margin-right: 12px; width: 20px; text-align: center; }

    #acc-tab:hover { width: 25px; }
    #acc-btn-desktop:hover { background: #0047a0; }

    body.acc-grayscale { filter: grayscale(100%) !important; }
    body.acc-invert    { filter: invert(1) hue-rotate(180deg) !important; }
    body.acc-underline a { text-decoration: underline !important; font-weight: bold !important; color: #000 !important; }

    /* Mobile: tampilkan tab tipis, sembunyikan tombol desktop */
    @media (max-width: 768px) {
        #acc-tab          { display: flex !important; }
        #acc-btn-desktop  { display: none !important; }
        #accessibility-menu { width: 180px; }
    }
</style>

<script>
    let currentZoom    = 100;
    let isSpeechActive = false;

    function openMenu() {
        document.getElementById('acc-tab').style.display         = 'none';
        document.getElementById('acc-btn-desktop').style.display = 'none';
        document.getElementById('acc-container').style.display   = 'flex';
    }

    function closeMenu() {
        document.getElementById('acc-container').style.display = 'none';
        // Kembalikan trigger sesuai ukuran layar
        if (window.innerWidth <= 768) {
            document.getElementById('acc-tab').style.display = 'flex';
        } else {
            document.getElementById('acc-btn-desktop').style.display = 'flex';
        }
    }

    function accAction(type) {
        const body = document.body;
        const html = document.documentElement;
        switch (type) {
            case 'grayscale': body.classList.toggle('acc-grayscale'); break;
            case 'invert':    body.classList.toggle('acc-invert');    break;
            case 'underline': body.classList.toggle('acc-underline'); break;
            case 'zoom-in':
                currentZoom += 10;
                html.style.fontSize = currentZoom + '%';
                break;
            case 'zoom-out':
                currentZoom -= 10;
                html.style.fontSize = currentZoom + '%';
                break;
            case 'speech':
                isSpeechActive = !isSpeechActive;
                if (isSpeechActive) {
                    alert('Mode Suara Aktif. Arahkan kursor ke teks.');
                    document.addEventListener('mouseover', speakOnHover);
                } else {
                    window.speechSynthesis.cancel();
                    document.removeEventListener('mouseover', speakOnHover);
                }
                break;
            case 'reset':
                currentZoom = 100;
                html.style.fontSize = '100%';
                body.classList.remove('acc-grayscale', 'acc-invert', 'acc-underline');
                isSpeechActive = false;
                window.speechSynthesis.cancel();
                document.removeEventListener('mouseover', speakOnHover);
                closeMenu();
                break;
        }
    }

    function speakOnHover(e) {
        const text = e.target.innerText || e.target.textContent;
        if (text && !e.target.closest('#accessibility-wrapper')) {
            window.speechSynthesis.cancel();
            const msg = new SpeechSynthesisUtterance(text.trim());
            msg.lang  = 'id-ID';
            window.speechSynthesis.speak(msg);
        }
    }
</script>
