
document.addEventListener('DOMContentLoaded', function () {
    var methodSelect = document.getElementById('payment-method');
    var paymentInfo = document.getElementById('payment-info');
    var content = document.getElementById('payment-info-content');

    if (!methodSelect || !paymentInfo || !content) return;

    var amount = Number(paymentInfo.dataset.amount || 0)
        .toLocaleString('id-ID');

    // Data rekening dan nomor pembayaran untuk pengujian.
    // Ganti dengan data pembayaran resmi sebelum website digunakan.
    var paymentData = {
        qris: {
            heading: 'Pembayaran QRIS',
            qr: true,
            description: 'QRIS belum terhubung ke penyedia pembayaran dan tidak dapat dipindai.',
            note: 'Pembayaran belum diproses atau diverifikasi.'
        },

        bca_va: {
            heading: 'Transfer Bank BCA',
            bank: 'BANK BCA',
            number: '8090092988',
            owner: 'LYDI',
            note: 'Nomor rekening simulasi untuk pengujian.'
        },

        mandiri_va: {
            heading: 'Transfer Bank Mandiri',
            bank: 'BANK MANDIRI',
            number: '0510018988678',
            owner: 'LYDI',
            note: 'Nomor rekening simulasi untuk pengujian.'
        },

        gopay: {
            heading: 'Pembayaran E-Wallet',
            bank: 'GOPAY / OVO / DANA',
            number: '082287617482',
            owner: 'LYDI',
            note: 'Nomor pembayaran simulasi untuk pengujian.'
        },

        cod: {
            heading: 'Bayar di Tempat (COD)',
            description: 'Pembayaran dilakukan secara langsung kepada kurir saat pesanan diterima.',
            note: 'Pastikan alamat dan nomor WhatsApp sudah benar.'
        }
    };

    function createElement(tag, className, text) {
        var element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (text !== undefined) {
            element.textContent = text;
        }

        return element;
    }

    function createQrVisual() {
        var size = 25;
        var qr = createElement('div', 'payment-qris-code');
        var finderOrigins = [[0, 0], [size - 7, 0], [0, size - 7]];

        qr.setAttribute('role', 'img');
        qr.setAttribute('aria-label', 'Kode QRIS visual yang tidak aktif dan tidak dapat dipindai');

        for (var y = 0; y < size; y++) {
            for (var x = 0; x < size; x++) {
                var dark = ((x * 7 + y * 11 + x * y) % 5) < 2;

                finderOrigins.forEach(function (origin) {
                    var localX = x - origin[0];
                    var localY = y - origin[1];
                    if (localX >= 0 && localX < 7 && localY >= 0 && localY < 7) {
                        dark = localX === 0 || localX === 6 || localY === 0 || localY === 6
                            || (localX >= 2 && localX <= 4 && localY >= 2 && localY <= 4);
                    }
                });

                qr.appendChild(createElement(
                    'span',
                    dark ? 'payment-qris-cell is-dark' : 'payment-qris-cell'
                ));
            }
        }

        qr.appendChild(createElement('strong', 'payment-qris-watermark', 'TIDAK AKTIF'));
        return qr;
    }

    function renderPayment() {
        var method = methodSelect.value;
        var data = paymentData[method];

        if (!data) return;

        content.innerHTML = '';

        // QRIS ditampilkan sebagai visual nonaktif, bukan kode pembayaran.
        var heading = createElement('h3', '', data.heading);

        if (data.qr) {
            var qrPanel = createElement('div', 'payment-qris-panel');
            var qrDetails = createElement('div', 'payment-qris-details');

            qrPanel.appendChild(createQrVisual());
            qrDetails.appendChild(heading);
            qrDetails.appendChild(
                createElement('p', '', data.description)
            );
            qrPanel.appendChild(qrDetails);
            content.appendChild(qrPanel);
        } else {
            content.appendChild(heading);
        }

        // Informasi bank
        if (data.bank) {
            content.appendChild(
                createElement('p', 'payment-info-label', data.bank)
            );
        }

        // Nomor rekening atau nomor pembayaran
        if (data.number) {
            content.appendChild(
                createElement('p', 'payment-info-label', 'Nomor Rekening / Pembayaran')
            );

            var accountBox = createElement('div', 'payment-account-number');

            var accountNumber = createElement(
                'span',
                '',
                data.number
            );

            var copyButton = createElement(
                'button',
                'payment-copy',
                'Salin'
            );

            copyButton.type = 'button';

            copyButton.addEventListener('click', function () {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(data.number)
                        .then(function () {
                            copyButton.textContent = 'Tersalin!';
                        })
                        .catch(function () {
                            copyButton.textContent = 'Gagal';
                        });
                } else {
                    copyButton.textContent = 'Salin manual';
                }
            });

            accountBox.appendChild(accountNumber);
            accountBox.appendChild(copyButton);

            content.appendChild(accountBox);

            // Nama pemilik rekening
            var owner = createElement('div', 'payment-owner');

            owner.appendChild(
                createElement('span', '', 'Atas Nama')
            );

            owner.appendChild(
                createElement('strong', '', data.owner)
            );

            content.appendChild(owner);
        }

        // Informasi QRIS atau COD
        if (data.description && !data.qr) {
            content.appendChild(
                createElement('p', '', data.description)
            );
        }

        // Total pembayaran
        var totalBox = createElement('div', 'payment-total');

        totalBox.appendChild(
            createElement('span', '', 'Total Pembayaran')
        );

        totalBox.appendChild(
            createElement('strong', '', 'Rp ' + amount)
        );

        content.appendChild(totalBox);

        // Catatan
        if (data.note) {
            content.appendChild(
                createElement('p', 'payment-note', data.note)
            );
        }
    }

    methodSelect.addEventListener('change', renderPayment);

    renderPayment();
});
