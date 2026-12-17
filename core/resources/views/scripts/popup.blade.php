<style>
    /* Overlay */
    .custom-popup-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        backdrop-filter: blur(2px);
    }

    /* Popup Box */
    .custom-popup {
        background: #fff;
        border-radius: 20px;
        position: relative; /* Close বাটনটি নিচে বসানোর জন্য */
        width: 90%;
        max-width: 420px;
        text-align: left; /* প্রথম ইমেজের মতো লেফট এলাইন */
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        animation: popupFadeIn 0.4s ease;
    }

    @keyframes popupFadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .custom-popup img {
        width: 100%;
        display: block;
        border-top-left-radius: 20px; /* টপ কর্নার রাউন্ড রাখার জন্য */
        border-top-right-radius: 20px;
    }

    .custom-popup-content {
        padding: 15px 20px 35px 20px; /* নিচে একটু বেশি প্যাডিং দেওয়া হয়েছে Close বাটনের জন্য */
        color: #333;
        font-size: 15px;
        font-weight: 600; /* টেক্সট একটু বোল্ড করা হয়েছে ১ম ইমেজের মতো */
        line-height: 1.6;
    }

    /* CTA Button (Click Button) */
    .custom-popup .popup-btn {
        display: inline-block;
        margin: 10px 0 0 0; /* লেফট এলাইন এবং মার্জিন */
        background: var(--theme-color, #ff0000);
        color: #fff;
        padding: 8px 20px;
        border-radius: 5px; /* ১ম ইমেজের মতো স্কয়ার শেইপ */
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .custom-popup .popup-btn:hover {
        background: color-mix(in srgb, var(--theme-color, #ff0000) 80%, black);
    }

    /* CLOSE Button (Centered at bottom edge) */
    .popup-close-btn {
        position: absolute;
        bottom: -18px; /* পপআপের নিচের বর্ডারে বসানোর জন্য */
        left: 50%;
        transform: translateX(-50%); /* একদম মাঝখানে রাখার জন্য */
        display: inline-block;
        background: var(--theme-color, #ff0000);
        color: #fff;
        border: none;
        padding: 8px 30px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: background 0.2s;
        white-space: nowrap;
    }

    .popup-close-btn:hover {
        background: color-mix(in srgb, var(--theme-color, #ff0000) 80%, black);
    }
</style>

<script>
    $(document).ready(function () {

        function showPopup(url, image_url, content, button_text) {
            const popupHtml = `
                <div class="custom-popup-overlay">
                    <div class="custom-popup">
                        ${image_url ? `<img src="${image_url}" alt="Popup Image">` : ''}
                        <div class="custom-popup-content">
                            ${content || ''}
                            ${url ? `<br><a href="${url}" class="popup-btn">${button_text || 'Click Here'}</a>` : ''}
                        </div>
                        <button class="popup-close-btn">✘ CLOSE</button>
                    </div>
                </div>
            `;

            $('body').append(popupHtml);

            $('.popup-close-btn').on('click', function () {
                $('.custom-popup-overlay').fadeOut(300, function () {
                    $(this).remove();
                });
            });
        }

        function fetchPopups() {
            const popupRoute = '{{ route('popup') }}';
            fetch(popupRoute)
                .then(res => res.json())
                .then(data => {
                    const popups = data.popups;
                    popups.forEach(p => {
                        showPopup(p.url, p.image_url, p.content, p.button_text);
                    });
                })
                .catch(err => console.error('Popup fetch error:', err));
        }

        fetchPopups();
    });
</script>