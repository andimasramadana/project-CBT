const header = document.querySelector('[data-site-header]');

const loadingScreen = document.querySelector('[data-loading-screen]');

if (loadingScreen) {
    if (document.documentElement.dataset.showLoading !== 'true') {
        loadingScreen.remove();
    } else {
        const progressBar = loadingScreen.querySelector('[data-loading-progress]');
        const progressLabel = loadingScreen.querySelector('[data-loading-label]');
        let progress = 0;
        const timer = window.setInterval(() => {
            progress = Math.min(progress + 5, 100);
            progressBar.style.width = `${progress}%`;
            progressLabel.textContent = `${progress}% Loading...`;
            if (progress === 100) {
                window.clearInterval(timer);
            }
        }, 100);

        window.setTimeout(() => {
            loadingScreen.classList.add('opacity-0', 'pointer-events-none');
            window.setTimeout(() => loadingScreen.remove(), 500);
        }, 2500);
    }
}

if (header) {
    const shell = header.querySelector('[data-header-shell]');
    const desktopNav = header.querySelector('[data-desktop-nav]');
    const links = header.querySelectorAll('.site-nav-link');
    const logoName = header.querySelector('[data-logo-name]');
    const logoPlace = header.querySelector('[data-logo-place]');
    const authGroup = header.querySelector('[data-auth-group]');
    const authLogin = header.querySelectorAll('[data-auth-login]');
    const authRegister = header.querySelectorAll('[data-auth-register]');

    const updateHeader = () => {
        const transparent = header.dataset.home === 'true' && window.scrollY <= 20;

        shell.classList.toggle('bg-black/20', transparent);
        shell.classList.toggle('border-white/15', transparent);
        shell.classList.toggle('bg-background/75', !transparent);
        shell.classList.toggle('border-border/60', !transparent);
        shell.classList.toggle('text-white', transparent);
        shell.classList.toggle('text-foreground', !transparent);

        if (desktopNav) {
            desktopNav.classList.toggle('bg-white/10', transparent);
            desktopNav.classList.toggle('border-white/15', transparent);
            desktopNav.classList.toggle('bg-background/60', !transparent);
            desktopNav.classList.toggle('border-border/70', !transparent);
        }

        if (authGroup) {
            authGroup.classList.toggle('bg-white/10', transparent);
            authGroup.classList.toggle('border-white/15', transparent);
            authGroup.classList.toggle('bg-background/60', !transparent);
            authGroup.classList.toggle('border-border/70', !transparent);
        }

        links.forEach((link) => {
            const isActive = link.dataset.active === 'true';
            const lamp = link.querySelector('[data-tubelight-lamp]');
            const bar = link.querySelector('[data-tubelight-bar]');
            const glows = link.querySelectorAll('[data-tubelight-glow]');

            if (isActive) {
                link.classList.toggle('bg-white/15', transparent);
                link.classList.toggle('text-white', transparent);
                link.classList.toggle('bg-muted', !transparent);
                link.classList.toggle('text-primary', !transparent);
                if (lamp) {
                    lamp.classList.toggle('bg-white/10', transparent);
                    lamp.classList.toggle('bg-primary/5', !transparent);
                }
                if (bar) {
                    bar.classList.toggle('bg-white', transparent);
                    bar.classList.toggle('bg-primary', !transparent);
                }
                glows.forEach((glow) => {
                    glow.classList.toggle('bg-white/30', transparent);
                    glow.classList.toggle('bg-primary/20', !transparent);
                });
            } else {
                link.classList.toggle('text-white/80', transparent);
                link.classList.toggle('hover:text-white', transparent);
                link.classList.toggle('hover:bg-white/10', transparent);
                link.classList.toggle('text-foreground/80', !transparent);
                link.classList.toggle('hover:text-primary', !transparent);
                link.classList.toggle('hover:bg-muted/60', !transparent);
            }
        });

        authLogin.forEach((el) => {
            el.classList.toggle('text-white/90', transparent);
            el.classList.toggle('hover:bg-white/15', transparent);
            el.classList.toggle('hover:text-white', transparent);
            el.classList.toggle('text-foreground/85', !transparent);
            el.classList.toggle('hover:bg-muted', !transparent);
            el.classList.toggle('hover:text-primary', !transparent);
        });

        authRegister.forEach((el) => {
            el.classList.toggle('border-white/30', transparent);
            el.classList.toggle('bg-white/15', transparent);
            el.classList.toggle('text-white', transparent);
            el.classList.toggle('hover:bg-white/25', transparent);
            el.classList.toggle('border-border', !transparent);
            el.classList.toggle('bg-background', !transparent);
            el.classList.toggle('text-foreground', !transparent);
            el.classList.toggle('hover:bg-muted', !transparent);
        });

        logoName?.classList.toggle('text-white', transparent);
        logoName?.classList.toggle('text-foreground', !transparent);
        logoPlace?.classList.toggle('text-white/80', transparent);
        logoPlace?.classList.toggle('text-accent', !transparent);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    const menuButton = header.querySelector('[data-menu-toggle]');
    const mobileNav = header.querySelector('[data-mobile-nav]');

    menuButton?.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
        mobileNav.classList.toggle('hidden', isOpen);
        mobileNav.classList.toggle('flex', !isOpen);
        menuButton.innerHTML = isOpen
            ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m18 6-12 12M6 6l12 12"/></svg>';
    });

    mobileNav?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            mobileNav.classList.add('hidden');
            mobileNav.classList.remove('flex');
            menuButton?.setAttribute('aria-expanded', 'false');
        });
    });
}

document.querySelectorAll('[data-cafe-form]').forEach((form) => {
    const cart = new Map();
    const cartContainer = form.querySelector('[data-cart-items]');
    const hiddenInputs = form.querySelector('[data-cart-hidden]');
    const totalOutput = form.querySelector('[data-cart-total]');
    const emptyMessage = form.querySelector('[data-cart-empty]');
    const orderButton = form.querySelector('[data-order-submit]');
    const reservationSelect = form.querySelector('[name="reservation_id"]');

    const renderCart = () => {
        cartContainer.replaceChildren();
        hiddenInputs.replaceChildren();
        let total = 0;

        cart.forEach((item, id) => {
            const line = document.createElement('div');
            line.className = 'flex justify-between items-center py-1';

            const details = document.createElement('div');
            details.className = 'flex flex-col max-w-[140px]';
            const name = document.createElement('span');
            name.className = 'font-medium text-sm leading-tight';
            name.textContent = item.name;
            const price = document.createElement('span');
            price.className = 'text-[11px] text-muted-foreground';
            price.textContent = formatIDR(item.price);
            details.append(name, price);

            const quantity = document.createElement('div');
            quantity.className = 'flex items-center gap-3';
            const count = document.createElement('span');
            count.className = 'text-xs font-bold w-4 text-center';
            count.textContent = String(item.quantity);
            const controls = document.createElement('div');
            controls.className = 'flex items-center border border-border rounded-sm bg-background';
            controls.append(makeQuantityButton('-', id), count, makeQuantityButton('+', id));

            const subtotal = document.createElement('span');
            subtotal.className = 'font-bold text-sm w-[70px] text-right';
            subtotal.textContent = formatIDR(item.price * item.quantity);
            quantity.append(controls, subtotal);
            line.append(details, quantity);
            cartContainer.append(line);

            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `items[${id}][menu_item_id]`;
            idInput.value = String(id);
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `items[${id}][quantity]`;
            quantityInput.value = String(item.quantity);
            hiddenInputs.append(idInput, quantityInput);
            total += item.price * item.quantity;
        });

        totalOutput.textContent = formatIDR(total);
        emptyMessage.classList.toggle('hidden', cart.size > 0);
        orderButton.disabled = cart.size === 0 || !reservationSelect || reservationSelect.value === '';
    };

    reservationSelect?.addEventListener('change', renderCart);

    const makeQuantityButton = (label, id) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'px-2 py-0.5 text-muted-foreground hover:bg-secondary hover:text-foreground transition-colors font-bold';
        button.textContent = label;
        button.addEventListener('click', () => {
            const item = cart.get(id);
            item.quantity += label === '+' ? 1 : -1;
            if (item.quantity <= 0) {
                cart.delete(id);
            }
            renderCart();
        });
        return button;
    };

    form.querySelectorAll('[data-add-to-cart]').forEach((button) => {
        button.addEventListener('click', () => {
            const id = Number(button.dataset.itemId);
            const item = cart.get(id);
            if (item) {
                item.quantity += 1;
            } else {
                cart.set(id, {
                    name: button.dataset.itemName,
                    price: Number(button.dataset.itemPrice),
                    quantity: 1,
                });
            }
            renderCart();
        });
    });

    form.querySelectorAll('[data-cafe-category]').forEach((button) => {
        button.addEventListener('click', () => {
            const selectedCategory = button.dataset.cafeCategory;
            form.querySelectorAll('[data-cafe-category]').forEach((tab) => {
                const active = tab === button;
                tab.classList.toggle('text-primary', active);
                tab.classList.toggle('border-b-2', active);
                tab.classList.toggle('border-primary', active);
                tab.classList.toggle('text-muted-foreground', !active);
            });
            form.querySelectorAll('[data-category-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.categoryPanel !== selectedCategory);
            });
        });
    });

    form.querySelectorAll('[data-payment-tab]').forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.dataset.paymentTab;
            form.querySelectorAll('[data-payment-tab]').forEach((tab) => {
                tab.classList.toggle('bg-primary', tab === button);
                tab.classList.toggle('text-primary-foreground', tab === button);
                tab.classList.toggle('text-muted-foreground', tab !== button);
            });
            form.querySelectorAll('[data-payment-methods]').forEach((methods) => {
                methods.classList.toggle('hidden', methods.dataset.paymentMethods !== category);
            });
        });
    });
});

document.querySelectorAll('[data-booking-form]').forEach((form) => {
    const checkIn = form.querySelector('[name="check_in"]');
    const checkOut = form.querySelector('[name="check_out"]');
    const guestCount = form.querySelector('[name="guest_count"]');
    const roomOptions = form.querySelectorAll('[data-room-option]');
    const selectedRoomName = form.querySelector('[data-summary-room]');
    const nightsOutput = form.querySelector('[data-summary-nights]');
    const guestsOutput = form.querySelector('[data-summary-guests]');
    const totalOutput = form.querySelector('[data-summary-total]');

    const updateSummary = () => {
        const selected = form.querySelector('[data-room-option]:checked');
        if (!selected) {
            return;
        }

        const start = new Date(`${checkIn.value}T00:00:00Z`);
        const end = new Date(`${checkOut.value}T00:00:00Z`);
        const nights = Math.max(1, Math.round((end - start) / 86400000));
        selectedRoomName.textContent = selected.dataset.roomName;
        nightsOutput.textContent = `${nights} Malam`;
        guestsOutput.textContent = `${guestCount.value} Orang`;
        totalOutput.textContent = formatIDR(Number(selected.dataset.roomPrice) * nights);
    };

    roomOptions.forEach((option) => option.addEventListener('change', updateSummary));
    [checkIn, checkOut, guestCount].forEach((field) => field.addEventListener('change', updateSummary));

    form.querySelectorAll('[data-payment-tab]').forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.dataset.paymentTab;
            form.querySelectorAll('[data-payment-tab]').forEach((tab) => {
                tab.classList.toggle('bg-primary', tab === button);
                tab.classList.toggle('text-primary-foreground', tab === button);
                tab.classList.toggle('text-muted-foreground', tab !== button);
            });
            form.querySelectorAll('[data-payment-methods]').forEach((methods) => {
                methods.classList.toggle('hidden', methods.dataset.paymentMethods !== category);
            });
            const firstMethod = form.querySelector(`[data-payment-methods="${category}"] input[name="payment_method"]`);
            if (firstMethod) {
                firstMethod.checked = true;
            }
        });
    });

    updateSummary();
});

function formatIDR(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
}

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

document.querySelectorAll('[data-midtrans-container]').forEach((container) => {
    const payButton = container.querySelector('[data-midtrans-pay]');
    const checkButton = container.querySelector('[data-midtrans-check]');
    const feedback = container.querySelector('[data-payment-feedback]');
    const statusLabel = container.querySelector('[data-payment-status]');
    const reservationStatusLabel = container.querySelector('[data-reservation-status]');

    const showFeedback = (message, isError = false) => {
        if (!feedback) {
            return;
        }
        feedback.textContent = message;
        feedback.classList.remove('hidden', 'bg-red-50', 'border-red-200', 'text-red-800', 'bg-primary/10', 'border-primary/20', 'text-foreground', 'bg-secondary/60', 'border-border', 'text-muted-foreground');
        if (isError) {
            feedback.classList.add('bg-red-50', 'border-red-200', 'text-red-800');
        } else {
            feedback.classList.add('bg-primary/10', 'border-primary/20', 'text-foreground');
        }
    };

    const syncStatus = async (statusUrl) => {
        if (!statusUrl) {
            return null;
        }
        try {
            const response = await fetch(statusUrl, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) {
                return null;
            }
            const data = await response.json();
            const currentStatus = data.status ?? data.payment_status;
            if (statusLabel && currentStatus) {
                const labels = {
                    paid: 'Lunas',
                    expired: 'Kedaluwarsa',
                    rejected: 'Ditolak',
                    refunded: 'Dikembalikan',
                    pending: 'Menunggu Pembayaran',
                };
                statusLabel.textContent = labels[currentStatus] ?? currentStatus;
            }
            if (reservationStatusLabel && data.reservation_status) {
                reservationStatusLabel.textContent =
                    data.reservation_status.charAt(0).toUpperCase() + data.reservation_status.slice(1);
            }
            if (currentStatus === 'paid') {
                window.location.reload();
            }
            return data;
        } catch {
            return null;
        }
    };

    const openSnapPopup = async () => {
        if (!payButton) {
            return;
        }

        if (typeof window.snap?.pay !== 'function') {
            showFeedback('Script Midtrans Snap belum siap. Muat ulang halaman lalu coba lagi.', true);
            return;
        }

        let token = payButton.dataset.snapToken;
        const tokenUrl = payButton.dataset.tokenUrl;
        const statusUrl = payButton.dataset.statusUrl;

        if (!token && tokenUrl) {
            payButton.disabled = true;
            try {
                const response = await fetch(tokenUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                const data = await response.json();
                if (!response.ok || !data.token) {
                    throw new Error(data.message ?? 'Gagal membuat token pembayaran Midtrans.');
                }
                token = data.token;
                payButton.dataset.snapToken = token;
                if (data.order_id && statusUrl) {
                    const updatedStatusUrl = new URL(statusUrl, window.location.origin);
                    updatedStatusUrl.searchParams.set('order_id', data.order_id);
                    payButton.dataset.statusUrl = updatedStatusUrl.toString();
                    if (checkButton) {
                        checkButton.dataset.statusUrl = updatedStatusUrl.toString();
                    }
                }
            } catch (error) {
                showFeedback(error.message ?? 'Gagal menghubungi Midtrans.', true);
                payButton.disabled = false;
                return;
            }
            payButton.disabled = false;
        }

        if (!token) {
            showFeedback('Token pembayaran tidak tersedia.', true);
            return;
        }

        window.snap.pay(token, {
            onSuccess: async () => {
                showFeedback('Pembayaran selesai. Menyinkronkan status dari Midtrans...');
                await syncStatus(statusUrl);
            },
            onPending: async () => {
                showFeedback('Menunggu penyelesaian pembayaran Anda.');
                await syncStatus(statusUrl);
            },
            onError: () => {
                payButton.dataset.snapToken = '';
                showFeedback('Pembayaran gagal atau dibatalkan. Klik "Bayar Sekarang" untuk mencoba lagi.', true);
            },
            onClose: async () => {
                await syncStatus(statusUrl);
            },
        });
    };

    payButton?.addEventListener('click', openSnapPopup);

    checkButton?.addEventListener('click', async () => {
        checkButton.disabled = true;
        const data = await syncStatus(checkButton.dataset.statusUrl);
        checkButton.disabled = false;
        const currentStatus = data?.status ?? data?.payment_status;
        if (currentStatus && currentStatus !== 'paid') {
            showFeedback(`Status pembayaran saat ini: ${currentStatus}.`);
        }
    });

    if (payButton?.dataset.autoOpen === 'true' && typeof window.snap?.pay === 'function') {
        openSnapPopup();
    }
});
