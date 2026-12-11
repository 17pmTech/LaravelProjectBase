/*
 * DispatchOne PWA client.
 *
 * Registers the narrowly scoped service worker and wires the optional install
 * and update controls. No notification or push APIs are used here.
 */
(() => {
    'use strict';

    const SERVICE_WORKER_URL = '/service-worker.js';
    const UPDATE_BANNER_ID = 'dispatchone-update-banner';
    const IOS_MODAL_NAME = 'pwa-ios-install';
    const INSTALLED_STORAGE_KEY = 'dispatchone.pwa.installed';

    let deferredInstallPrompt = null;
    let installAccepted = false;
    let serviceWorkerRegistration = null;
    let waitingWorker = null;
    let reloadingForUpdate = false;

    function readInstalledFlag() {
        try {
            return window.localStorage.getItem(INSTALLED_STORAGE_KEY) === 'true';
        } catch (error) {
            return false;
        }
    }

    function storeInstalledFlag() {
        try {
            window.localStorage.setItem(INSTALLED_STORAGE_KEY, 'true');
        } catch (error) {
            // Storage can be unavailable in private browsing; ignore it.
        }
    }

    function isStandalone() {
        return (
            window.matchMedia('(display-mode: standalone)').matches ||
            window.navigator.standalone === true
        );
    }

    function isIosSafari() {
        const userAgent = window.navigator.userAgent;

        const isIos = /iPad|iPhone|iPod/.test(userAgent) && !window.MSStream;
        const isSafari = /Safari/.test(userAgent) &&
            !/CriOS|FxiOS|EdgiOS|OPiOS|MicroEdge/.test(userAgent);

        return isIos && isSafari;
    }

    function updateInstallControls() {
        const installed = isStandalone() || installAccepted;
        const chromiumInstallAvailable = Boolean(deferredInstallPrompt) && !installed;
        const iosInstructionsAvailable = isIosSafari() && !installed;

        document.querySelectorAll('[data-pwa-install]').forEach((element) => {
            element.classList.toggle('hidden', !chromiumInstallAvailable);
        });

        document.querySelectorAll('[data-pwa-ios-instructions]').forEach((element) => {
            element.classList.toggle('hidden', !iosInstructionsAvailable);
        });

        document.querySelectorAll('[data-pwa-install-separator]').forEach((element) => {
            element.classList.toggle(
                'hidden',
                !chromiumInstallAvailable && !iosInstructionsAvailable,
            );
        });

        window.DispatchOnePWA.installAvailable = chromiumInstallAvailable;
        window.DispatchOnePWA.installed = installed;
    }

    async function promptInstall() {
        if (!deferredInstallPrompt || isStandalone()) {
            return;
        }

        const promptEvent = deferredInstallPrompt;
        deferredInstallPrompt = null;
        updateInstallControls();

        try {
            promptEvent.prompt();
            const choice = await promptEvent.userChoice;

            if (choice && choice.outcome === 'accepted') {
                installAccepted = true;
            }
        } catch (error) {
            console.warn('[DispatchOne PWA] Install prompt could not be shown.', error);
        }

        updateInstallControls();
    }

    function openIosInstructions() {
        if (window.Flux && typeof window.Flux.modal === 'function') {
            window.Flux.modal(IOS_MODAL_NAME).show();
            return;
        }

        // Fallback for pages where Flux has not booted yet.
        const message = [
            'Add DispatchOne to your Home Screen:',
            '1. Open DispatchOne in Safari.',
            '2. Tap the Share button.',
            '3. Select Add to Home Screen.',
            '4. Confirm the installation.',
        ].join('\n');

        console.info(message);
    }

    function removeUpdateBanner() {
        document.getElementById(UPDATE_BANNER_ID)?.remove();
    }

    function showUpdateBanner(worker) {
        if (worker) {
            waitingWorker = worker;
        }

        if (!document.body || document.getElementById(UPDATE_BANNER_ID)) {
            return;
        }

        const banner = document.createElement('div');
        banner.id = UPDATE_BANNER_ID;
        banner.setAttribute('role', 'status');
        banner.style.cssText = [
            'position:fixed',
            'bottom:1rem',
            'right:1rem',
            'z-index:80',
            'display:flex',
            'align-items:center',
            'gap:0.75rem',
            'max-width:calc(100vw - 2rem)',
            'padding:0.75rem 0.875rem',
            'border-radius:0.75rem',
            'background:#171717',
            'color:#fafafa',
            'box-shadow:0 10px 30px rgba(0,0,0,.3)',
            'font:500 13px/1.4 ui-sans-serif,system-ui,sans-serif',
        ].join(';');

        const message = document.createElement('span');
        message.textContent = 'A DispatchOne update is ready.';

        const laterButton = document.createElement('button');
        laterButton.type = 'button';
        laterButton.textContent = 'Later';
        laterButton.style.cssText = 'border:0;background:transparent;color:#a3a3a3;cursor:pointer;font:inherit';

        const reloadButton = document.createElement('button');
        reloadButton.type = 'button';
        reloadButton.textContent = 'Reload';
        reloadButton.style.cssText = 'border:0;border-radius:0.5rem;background:#2563eb;color:#fff;padding:0.375rem 0.75rem;cursor:pointer;font:inherit';

        laterButton.addEventListener('click', removeUpdateBanner);
        reloadButton.addEventListener('click', applyUpdate);

        banner.append(message, laterButton, reloadButton);
        document.body.appendChild(banner);
    }

    function applyUpdate() {
        removeUpdateBanner();

        const worker = waitingWorker || serviceWorkerRegistration?.waiting;

        if (worker) {
            worker.postMessage({ type: 'SKIP_WAITING' });
        }

        const reload = () => {
            if (reloadingForUpdate) {
                return;
            }

            reloadingForUpdate = true;
            window.location.reload();
        };

        navigator.serviceWorker.addEventListener('controllerchange', reload, { once: true });

        // If no worker is waiting, a plain reload is still enough to refresh assets.
        if (!worker) {
            reload();
        }
    }

    async function registerServiceWorker() {
        if (!('serviceWorker' in navigator)) {
            return;
        }

        if (!window.isSecureContext) {
            console.info(
                '[DispatchOne PWA] Service workers require a secure context. ' +
                'Use HTTPS (or localhost) for installation and offline support.',
            );
            return;
        }

        try {
            serviceWorkerRegistration = await navigator.serviceWorker.register(
                SERVICE_WORKER_URL,
                { scope: '/' },
            );

            console.info('[DispatchOne PWA] Service worker registered for', serviceWorkerRegistration.scope);

            if (serviceWorkerRegistration.waiting && navigator.serviceWorker.controller) {
                showUpdateBanner(serviceWorkerRegistration.waiting);
            }

            serviceWorkerRegistration.addEventListener('updatefound', () => {
                const installingWorker = serviceWorkerRegistration.installing;

                if (!installingWorker) {
                    return;
                }

                installingWorker.addEventListener('statechange', () => {
                    if (installingWorker.state === 'installed' && navigator.serviceWorker.controller) {
                        showUpdateBanner(installingWorker);
                    }
                });
            });

            await serviceWorkerRegistration.update();
        } catch (error) {
            console.warn('[DispatchOne PWA] Service worker registration failed.', error);
        }
    }

    function init() {
        installAccepted = readInstalledFlag();

        window.DispatchOnePWA = {
            installAvailable: false,
            installed: isStandalone() || installAccepted,
            promptInstall,
        };

        updateInstallControls();

        if (typeof navigator.getInstalledRelatedApps === 'function') {
            navigator.getInstalledRelatedApps()
                .then((apps) => {
                    if (apps.length > 0) {
                        installAccepted = true;
                        storeInstalledFlag();
                        updateInstallControls();
                    }
                })
                .catch(() => {});
        }

        document.addEventListener('click', (event) => {
            if (event.target.closest('[data-pwa-install]')) {
                event.preventDefault();
                promptInstall();
                return;
            }

            if (event.target.closest('[data-pwa-ios-instructions]')) {
                event.preventDefault();
                openIosInstructions();
            }
        });

        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            deferredInstallPrompt = event;
            updateInstallControls();
        });

        window.addEventListener('appinstalled', () => {
            deferredInstallPrompt = null;
            installAccepted = true;
            storeInstalledFlag();
            updateInstallControls();
            removeUpdateBanner();
        });

        document.addEventListener('livewire:navigated', updateInstallControls);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && serviceWorkerRegistration) {
                serviceWorkerRegistration.update().catch(() => {});
            }
        });

        registerServiceWorker();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();
