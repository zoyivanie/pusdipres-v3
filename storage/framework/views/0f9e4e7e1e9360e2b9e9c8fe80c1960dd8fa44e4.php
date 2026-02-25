<div id="accessibility-wrapper"
    style="position: fixed; left: 0; top: 35%; z-index: 9999; display: flex; align-items: flex-start; flex-direction: row-reverse;">

    <div id="accessibility-menu"
        style="display: none; background: white; border: 1px solid #ccc; width: 250px; box-shadow: 2px 0 10px rgba(0,0,0,0.1); border-radius: 0 8px 8px 0; overflow: hidden;">
        <div style="padding: 15px; background: #f8f9fa; border-bottom: 1px solid #eee; font-weight: bold; color: #333;">
            Sarana Aksesibilitas
        </div>
        <ul style="list-style: none; margin: 0; padding: 0;">
            <li onclick="accAction('speech')" id="btn-speech"
                style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;">🔊</span> Mode Suara
            </li>
            <li onclick="accAction('zoom-in')"
                style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;">➕</span> Perbesar Text
            </li>
            <li onclick="accAction('zoom-out')"
                style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;">➖</span> Perkecil Text
            </li>
            <li onclick="accAction('grayscale')"
                style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;">🏁</span> Skala Abu-abu
            </li>
            <li onclick="accAction('invert')"
                style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;">◑</span> Klise / Invert
            </li>
            <li onclick="accAction('underline')"
                style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;">🔗</span> Garis Bawahi Tautan
            </li>
            <li onclick="accAction('bold')" style="padding: 12px; cursor: pointer; display: flex; align-items: center;">
                <span style="margin-right: 15px;"><b>A</b></span> Pertegas Text
            </li>
            <li onclick="accAction('reset')"
                style="padding: 12px; border-top: 2px solid #eee; cursor: pointer; display: flex; align-items: center; ">
                <span style="margin-right: 15px;">🔄</span> Reset Semua
            </li>
        </ul>
    </div>

    <button onclick="toggleAccMenu()"
        style="background: #0056b3; color: white; border: none; padding: 15px; border-radius: 0 8px 8px 0; cursor: pointer; box-shadow: 2px 0 5px rgba(0,0,0,0.2);">
        <img src="<?php echo e(asset('assets-fe/images-new/anri/disability.png')); ?>" width="30" style="filter: invert(1);">
    </button>
</div>

<style>
    /* Class Helper yang akan di-toggle via JS */
    body.acc-grayscale {
        filter: grayscale(100%) !important;
    }

    body.acc-invert {
        filter: invert(1) hue-rotate(180deg) !important;
    }

    body.acc-underline a {
        text-decoration: underline !important;
        font-weight: bold !important;
        color: #000 !important;
    }

    body.acc-bold * {
        font-weight: 700 !important;
    }
</style>

<script>
    let currentZoom = 100;
    let isSpeechActive = false;

    function toggleAccMenu() {
        const menu = document.getElementById('accessibility-menu');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }

    function accAction(type) {
        const body = document.body;
        const html = document.documentElement;

        switch (type) {
            case 'grayscale':
                body.classList.toggle('acc-grayscale');
                break;
            case 'invert':
                body.classList.toggle('acc-invert');
                break;
            case 'underline':
                body.classList.toggle('acc-underline');
                break;
            case 'bold':
                body.classList.toggle('acc-bold');
                break;
            case 'zoom-in':
                currentZoom += 10;
                html.style.fontSize = currentZoom + '%';
                break;
            case 'zoom-out':
                currentZoom -= 10;
                html.style.fontSize = currentZoom + '%';
                break;
            case 'speech':
                isSpeechActive = !isSpeechActive; // Toggle status
                const speechBtn = document.getElementById('btn-speech');

                if (isSpeechActive) {
                    document.addEventListener('mouseover', speakOnHover);
                } else {

                    window.speechSynthesis.cancel();
                    document.removeEventListener('mouseover', speakOnHover);
                }
                break;
            case 'reset':

                currentZoom = 100;
                html.style.fontSize = '100%';


                body.classList.remove('acc-grayscale', 'acc-invert', 'acc-underline', 'acc-bold');


                isSpeechActive = false;
                window.speechSynthesis.cancel();
                document.removeEventListener('mouseover', speakOnHover);


                toggleAccMenu();
                break;
        }
    }


    function speakOnHover(e) {
        let targetElement = e.target;
        let textToSpeak = targetElement.innerText || targetElement.textContent;


        if (textToSpeak &&
            !targetElement.closest('#accessibility-wrapper')) {


            if (window.speechSynthesis.speaking && lastSpokenText === textToSpeak.trim()) {
                return;
            }

            window.speechSynthesis.cancel();
            const msg = new SpeechSynthesisUtterance(textToSpeak.trim().toLowerCase());
            msg.lang = 'id-ID';
            msg.rate = 1.0;

            window.speechSynthesis.speak(msg);
            lastSpokenText = textToSpeak.trim();
        }
    }
    let lastSpokenText = "";

    
    document.onmouseup = function() {
        if (isSpeechActive) {
            let selectedText = window.getSelection().toString().trim();
            if (selectedText.length > 0) {
                window.speechSynthesis.cancel();
                const msg = new SpeechSynthesisUtterance(selectedText);
                msg.lang = 'id-ID';
                window.speechSynthesis.speak(msg);
            }
        }
    };
</script>
<?php /**PATH /var/www/resources/views/fe/parts/accessibility-toolbar.blade.php ENDPATH**/ ?>