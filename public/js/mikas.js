(() => {
    // Mengambil elemen-elemen utama chatbot Mikas dari halaman.
    const trigger = document.getElementById('mikas-trigger');
    const panel = document.getElementById('mikas-panel');
    const bubble = document.getElementById('mikas-bubble');
    const bubbleText = document.getElementById('mikas-bubble-text');
    const bubbleClose = document.getElementById('mikas-bubble-close');
    const minimize = document.getElementById('mikas-minimize');
    const form = document.getElementById('mikas-form');
    const input = document.getElementById('mikas-input');
    const chatBody = document.getElementById('mikas-chat-body');

    // Menghentikan script jika elemen penting chatbot tidak ditemukan.
    if (!trigger || !panel || !bubble || !bubbleText || !form || !input || !chatBody) {
        return;
    }

    // Daftar sapaan yang ditampilkan secara bergantian pada bubble Mikas.
    const greetings = [
        'Halo! Aku Mikas 👋',
        'Berbicara bersama Mikas',
        'Ada yang ingin kamu tanyakan?',
        'Yuk, temukan hal baru bersama!',
        'Aku siap menemani waktu membacamu.'
    ];

    let greetingIndex = 0;
    let bubbleTimer = null;
    let rotationTimer = null;
    let bubbleDismissed = false;

    // Menyembunyikan bubble sapaan Mikas.
    function hideBubble() {
        bubble.classList.remove('is-visible');
    }

    // Menampilkan sapaan Mikas selama beberapa detik.
    function showBubble() {
        if (panel.classList.contains('is-open') || bubbleDismissed) {
            return;
        }

        bubbleText.textContent = greetings[greetingIndex % greetings.length];
        greetingIndex++;

        bubble.classList.add('is-visible');

        // Mengatur waktu agar bubble menghilang secara otomatis.
        window.clearTimeout(bubbleTimer);
        bubbleTimer = window.setTimeout(hideBubble, 5000);
    }

    // Mengatur jadwal kemunculan bubble sapaan berikutnya.
    function scheduleBubble(delay = 25000) {
        window.clearTimeout(rotationTimer);

        rotationTimer = window.setTimeout(() => {
            showBubble();
            scheduleBubble(30000);
        }, delay);
    }

    // Membuka jendela percakapan Mikas.
    function openChat() {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        trigger.setAttribute('aria-expanded', 'true');

        hideBubble();

        // Menghentikan sementara rotasi sapaan ketika chat dibuka.
        window.clearTimeout(bubbleTimer);
        window.clearTimeout(rotationTimer);

        input.focus();
    }

    // Menutup jendela percakapan Mikas.
    function closeChat() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        trigger.setAttribute('aria-expanded', 'false');

        // Menjadwalkan kembali kemunculan bubble setelah chat ditutup.
        scheduleBubble(25000);
    }

    // Mengatur tombol utama untuk membuka dan menutup chat.
    trigger.addEventListener('click', () => {
        if (panel.classList.contains('is-open')) {
            closeChat();
        } else {
            openChat();
        }
    });

    // Mengatur tombol minimalkan pada jendela percakapan.
    if (minimize) {
        minimize.addEventListener('click', closeChat);
    }

    // Mengatur tombol untuk menutup bubble sapaan secara permanen selama halaman terbuka.
    if (bubbleClose) {
        bubbleClose.addEventListener('click', () => {
            bubbleDismissed = true;
            hideBubble();
            window.clearTimeout(rotationTimer);
        });
    }

    // Menutup jendela chat ketika pengguna menekan tombol Escape.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && panel.classList.contains('is-open')) {
            closeChat();
        }
    });

    // Menampilkan pesan yang dikirim oleh pengguna.
    function addUserMessage(text) {
        const row = document.createElement('div');
        row.className = 'mikas-message-row';
        row.style.justifyContent = 'flex-end';

        const message = document.createElement('div');
        message.className = 'mikas-message';

        // Mengatur tampilan pesan pengguna.
        message.style.cssText = `
            border-radius: 14px 14px 4px 14px;
            background: #e6f4f2;
            color: #174d5a;
        `;

        // Menggunakan textContent agar pesan tidak dianggap sebagai HTML.
        message.textContent = text;

        row.appendChild(message);
        chatBody.appendChild(row);

        // Mengarahkan percakapan ke pesan terbaru.
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    // Menambahkan pesan balasan Mikas ke dalam jendela percakapan.
    function addBotMessage(text) {
        const row = document.createElement('div');
        row.className = 'mikas-message-row';

        // Membuat avatar Mikas.
        const avatar = document.createElement('div');
        avatar.className = 'mikas-message-avatar';
        avatar.textContent = '✦';

        // Membuat tempat untuk menampilkan isi pesan.
        const message = document.createElement('div');
        message.className = 'mikas-message mikas-message-ai';

        // Menampilkan pesan sebagai teks agar HTML tidak dijalankan.
        message.textContent = text;

        // Menggabungkan avatar dan pesan ke dalam satu baris.
        row.append(avatar, message);
        chatBody.appendChild(row);

        // Mengarahkan percakapan ke pesan terbaru.
        chatBody.scrollTop = chatBody.scrollHeight;

        // Mengembalikan elemen pesan agar bisa diperbarui nantinya.
        return message;
    }

    /**
     * Menampilkan informasi buku dengan susunan yang rapi.
     *
     * Informasi yang ditampilkan disesuaikan dengan jenis pertanyaan.
     * Deskripsi panjang dilengkapi tombol untuk membuka dan menutup teks.
     */
    function addBookResponse(target, buku, jenis) {

        // Menghapus teks sementara sebelum menampilkan informasi buku.
        target.textContent = '';

        // Membuat judul buku.
        const title = document.createElement('strong');
        title.className = 'mikas-book-title';
        title.textContent = buku.judul || 'Informasi Buku';

        target.appendChild(title);

        // Jika pengguna hanya meminta deskripsi buku.
        if (jenis === 'deskripsi') {
            addExpandableDescription(target, buku.deskripsi);
            return;
        }

        // Menampilkan informasi lengkap sesuai urutan yang ditentukan.
        if (jenis === 'informasi_lengkap') {

            // Membuat daftar informasi dasar buku.
            const details = [
                ['Tahun', buku.tahun],
                ['Penulis', buku.penulis],
                ['Penerbit', buku.penerbit]
            ];

            details.forEach(([label, value]) => {

                // Membuat baris informasi.
                const item = document.createElement('p');
                item.className = 'mikas-book-detail';

                // Membuat nama kategori informasi.
                const name = document.createElement('span');
                name.textContent = `${label}: `;

                // Membuat nilai informasi.
                const valueText = document.createElement('span');
                valueText.textContent = value || 'Belum tersedia';

                item.append(name, valueText);
                target.appendChild(item);
            });

            // Membuat judul bagian deskripsi.
            const descriptionTitle = document.createElement('p');
            descriptionTitle.className = 'mikas-book-description-title';
            descriptionTitle.textContent = 'Deskripsi';

            target.appendChild(descriptionTitle);

            // Menampilkan deskripsi dengan fitur buka dan tutup.
            addExpandableDescription(target, buku.deskripsi);
        }
    }

    /**
     * Membuat deskripsi buku yang dapat diperluas.
     *
     * Deskripsi ditampilkan dalam keadaan ringkas terlebih dahulu.
     * Pengguna dapat membuka seluruh teks melalui tombol.
     */
    function addExpandableDescription(target, description) {

        // Memeriksa apakah deskripsi tersedia.
        if (!description) {
            const emptyText = document.createElement('p');
            emptyText.textContent = 'Deskripsi buku belum tersedia.';
            target.appendChild(emptyText);
            return;
        }

        // Membuat elemen untuk menampilkan deskripsi.
        const text = document.createElement('p');
        text.className = 'mikas-book-description';
        text.textContent = description;

        // Membuat tombol untuk memperluas deskripsi.
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'mikas-description-toggle';
        button.textContent = 'Baca selengkapnya ↓';

        // Menambahkan deskripsi dan tombol ke dalam pesan.
        target.append(text, button);

        // Mengubah tampilan deskripsi ketika tombol diklik.
        button.addEventListener('click', () => {

            // Mengubah kondisi antara ringkas dan lengkap.
            const expanded = text.classList.toggle('is-expanded');

            // Mengubah tulisan tombol sesuai kondisi deskripsi.
            button.textContent = expanded
                ? 'Tampilkan lebih sedikit ↑'
                : 'Baca selengkapnya ↓';
        });
    }

    // Mengirim pesan pengguna ke backend Laravel.
    async function sendMessage(text) {
        const cleanText = (text || '').trim();

        // Menghentikan proses jika pesan kosong.
        if (!cleanText) {
            return;
        }

        // Mengambil alamat route dan token CSRF dari formulir.
        const chatUrl = form.dataset.chatUrl;
        const csrfToken = form.querySelector('input[name="_token"]')?.value;

        // Memastikan informasi pengiriman tersedia.
        if (!chatUrl || !csrfToken) {
            addBotMessage('Maaf, konfigurasi chatbot belum lengkap.');
            return;
        }

        // Menampilkan pesan pengguna di jendela percakapan.
        addUserMessage(cleanText);

        // Mengosongkan kolom input setelah pesan dikirim.
        input.value = '';

        // Menampilkan pemberitahuan selama Laravel memproses pesan.
        addBotMessage('Sebentar ya, aku sedang mencari informasi...');

        // Mengambil elemen balasan sementara agar bisa diganti.
        const loadingMessage = chatBody.lastElementChild?.querySelector('.mikas-message');

        try {
            // Mengirim pesan ke route Mikas menggunakan metode POST.
            const response = await fetch(chatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    message: cleanText
                })
            });

            // Mengubah respons Laravel menjadi objek JavaScript.
            const result = await response.json();

            // Menangani respons ketika terjadi kesalahan.
            if (!response.ok) {
                throw new Error(
                    result.message || 'Terjadi kesalahan saat menghubungi Mikas.'
                );
            }

            // Mengambil jenis pertanyaan dan data buku dari respons Laravel.
            const jenis = result.data?.jenis;
            const buku = result.data?.buku;

            // Memeriksa apakah respons berisi informasi deskripsi atau informasi lengkap buku.
            if (buku && (jenis === 'deskripsi' || jenis === 'informasi_lengkap')) {

                // Menampilkan informasi buku dengan format khusus.
                if (loadingMessage) {
                    addBookResponse(loadingMessage, buku, jenis);
                }

            } else {

                // Untuk pertanyaan stok, rating, penulis, dan lainnya,
                // cukup tampilkan jawaban singkat dari controller.
                if (loadingMessage) {
                    loadingMessage.textContent = result.message || 'Maaf, belum ada jawaban.';
                }
            }

        } catch (error) {

            // Menampilkan pesan jika koneksi atau proses pengiriman gagal.
            if (loadingMessage) {
                loadingMessage.textContent =
                    error.message || 'Maaf, terjadi kesalahan. Silakan coba lagi.';
            }

            console.error('Kesalahan Mikas:', error);
        }

        // Mengarahkan tampilan ke pesan terbaru.
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    // Mengatur pengiriman pesan melalui formulir chat.
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        sendMessage(input.value);
    });

    // Mengatur tombol pertanyaan cepat agar langsung mengirim pesan.
    document.querySelectorAll('.mikas-suggestion').forEach((button) => {
        button.addEventListener('click', () => {
            sendMessage(button.textContent);
        });
    });

    // Menampilkan bubble pertama dua detik setelah halaman dibuka.
    window.setTimeout(showBubble, 2000);

    // Mengatur rotasi bubble sapaan berikutnya.
    scheduleBubble(30000);
})();
